import { animate } from 'motion';

const RESORTE = { type: 'spring', stiffness: 420, damping: 36, mass: 0.9 };
const SUAVE = { duration: 0.38, ease: 'easeOut' };

function estadoPorScroll(header) {
	const portada = header.hasAttribute('data-portada');
	const velo = document.querySelector('[data-px="velo"]');
	const logo = header.querySelector('[data-px="logo"]');
	const idioma = header.querySelector('[data-idioma]');
	const aplicar = () => {
		const bajado = window.scrollY > 40;
		const conLogo = !portada || window.scrollY > window.innerHeight * 0.9;
		header.dataset.estado = conLogo ? 'pagina' : 'hero';
		velo.style.opacity = bajado || !portada ? '1' : '0';
		logo.classList.toggle('pointer-events-none', !conLogo);
		logo.classList.toggle('opacity-0', !conLogo);
		logo.classList.toggle('opacity-100', conLogo);
		logo.inert = !conLogo;
		idioma.classList.toggle('hidden', bajado);
		idioma.classList.toggle('flex', !bajado);
	};
	window.addEventListener('scroll', aplicar, { passive: true });
	window.addEventListener('resize', aplicar);
	aplicar();
}

/** La burbuja mide el envoltorio del menú de Servicios, no el botón que lleva dentro. */
const medida = (a) => a.closest('.svn') ?? a;

function burbuja(nav) {
	const bola = nav.querySelector('.gn-bubble');
	const enlaces = [...nav.querySelectorAll('.gn-link')];
	const activo = enlaces.find((a) => a.getAttribute('aria-current') === 'page') ?? null;
	let actual = null;
	let reloj;

	const mover = (destino) => {
		const primera = actual === null && destino !== null;
		const cambio = destino !== actual;
		actual = destino;
		if (destino) {
			const posicion = primera ? { duration: 0 } : RESORTE;
			const caja = medida(destino);
			animate(bola, { x: caja.offsetLeft, width: `${caja.offsetWidth}px` }, posicion);
		}
		animate(bola, { opacity: destino ? 1 : 0, filter: destino ? 'blur(0px)' : 'blur(8px)', scale: destino ? 1 : 0.92 }, SUAVE);
		if (cambio && destino) {
			bola.dataset.moving = 'true';
			clearTimeout(reloj);
			reloj = setTimeout(() => (bola.dataset.moving = 'false'), 650);
		}
	};

	for (const a of enlaces) {
		a.addEventListener('mouseenter', () => mover(a));
		a.addEventListener('focus', () => mover(a));
		a.addEventListener('blur', () => mover(activo));
	}
	nav.addEventListener('mouseleave', () => mover(activo));
	new ResizeObserver(() => {
		if (actual) animate(bola, { x: medida(actual).offsetLeft, width: `${medida(actual).offsetWidth}px` }, { duration: 0 });
	}).observe(nav);
	if (activo) mover(activo);
}

const CHEVRON = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>';

/** "Servicios" pasa de enlace a botón que despliega las verticales. Sin JavaScript queda el enlace. */
function menuServicios(nav) {
	const caja = nav.querySelector('[data-menu-servicios]');
	const enlace = caja?.querySelector('a.gn-link');
	if (!enlace) return;
	const boton = document.createElement('button');
	boton.type = 'button';
	boton.className = enlace.className;
	boton.setAttribute('aria-expanded', 'false');
	if (enlace.hasAttribute('aria-current')) boton.setAttribute('aria-current', 'page');
	boton.style.cssText = 'gap: 6px; background: transparent; border: 0; cursor: pointer; font: inherit; font-size: 15px; font-weight: 600;';
	boton.innerHTML = `${enlace.textContent}${CHEVRON}`;
	enlace.replaceWith(boton);
	const abrir = (si) => {
		caja.classList.toggle('on', si);
		caja.style.zIndex = si ? '3' : '1';
		boton.setAttribute('aria-expanded', String(si));
	};
	boton.addEventListener('click', () => abrir(!caja.classList.contains('on')));
	caja.querySelectorAll('.svn-m a').forEach((a) => a.addEventListener('click', () => abrir(false)));
	document.addEventListener('pointerdown', (e) => caja.classList.contains('on') && !caja.contains(e.target) && abrir(false));
	document.addEventListener('keydown', (e) => e.key === 'Escape' && caja.classList.contains('on') && (abrir(false), boton.focus()));
	// Es un botón que despliega enlaces (no un menú de aplicación): al salir con Tab, se cierra.
	caja.addEventListener('focusout', (e) => caja.classList.contains('on') && e.relatedTarget && !caja.contains(e.relatedTarget) && abrir(false));
	caja.querySelector('.svn-m')?.removeAttribute('role');
	caja.querySelectorAll('.svn-m a').forEach((a) => a.removeAttribute('role'));
}

export function init() {
	const header = document.querySelector('header[data-estado]');
	if (!header) return;
	estadoPorScroll(header);
	menuServicios(header.querySelector('.gn-nav'));
	burbuja(header.querySelector('.gn-nav'));
}
