import { animate, inView, scroll, springValue, motionValue } from 'motion';
import { tramo } from './hero.js';

/** Aparición suave una sola vez al entrar en pantalla. */
function aparecer(el) {
	const y = Number(el.dataset.y ?? 28);
	el.style.opacity = '0';
	el.style.transform = `translateY(${y}px)`;
	const dejar = inView(el, () => {
		animate(el, { opacity: 1, y: [y, 0] }, { duration: 0.8, delay: Number(el.dataset.delay ?? 0), ease: [0.22, 1, 0.36, 1] });
		dejar();
	}, { margin: '0px 0px -8% 0px' });
}

/** Las palabras suben y se enderezan conforme se hace scroll (el título de Clientes; el efecto `cr` del diseño). */
function palabrasScrub(el) {
	const texto = el.textContent.trim();
	const lista = texto.split(' ');
	const n = lista.length;
	const piezas = lista.map((palabra) => {
		const s = document.createElement('span');
		s.className = 'mr-[0.25em] inline-block origin-left will-change-transform';
		s.textContent = palabra;
		return s;
	});
	el.replaceChildren(...piezas);

	const pintar = (p) => piezas.forEach((pieza, i) => {
		const a = tramo(p, [i / (n + 3), (i + 3) / (n + 3)], [0, 1]);
		pieza.style.opacity = a;
		pieza.style.transform = `translateY(${(1 - a) * 30}%) rotate(${(1 - a) * 8}deg)`;
	});
	const meta = motionValue(0);
	const suave = springValue(meta, { stiffness: 70, damping: 28, restDelta: 0.0005 });
	pintar(0);
	const soltar = suave.on('change', pintar);
	// Mismos límites que el diseño: empieza en `desde` y termina en min(.8, max(hasta + .3, .6)).
	const desde = Number(el.dataset.desde ?? 0.92);
	const hasta = Number(el.dataset.hasta ?? 0.42);
	const parar = scroll((p) => meta.set(p), { target: el, offset: [`start ${desde}`, `end ${Math.min(0.8, Math.max(hasta + 0.3, 0.6))}`] });

	// Si lleva un rato a la vista, queda el texto completo.
	let reloj;
	const observador = new IntersectionObserver(([entrada]) => {
		clearTimeout(reloj);
		if (!entrada.isIntersecting) return;
		reloj = setTimeout(() => {
			observador.disconnect();
			parar();
			soltar();
			el.textContent = texto;
		}, 2200);
	}, { threshold: 0.6 });
	observador.observe(el);
}

/**
 * Las palabras aparecen una tras otra al entrar la frase en pantalla (el efecto WSt del diseño):
 * suben 10px y se enfocan, con un retraso de `data-stagger` segundos por palabra (0.1 por omisión)
 * más `data-delay`. Sin animación, o con "reducir movimiento", salen ya en su estado final.
 */
function palabras(el, ya) {
	const lista = el.textContent.trim().split(' ').filter(Boolean);
	const retraso = Number(el.dataset.delay ?? 0);
	const paso = Number(el.dataset.stagger ?? 0.1);
	const piezas = lista.map((palabra, i) => {
		const s = document.createElement('span');
		const d = retraso + i * paso;
		s.style.cssText = `display: inline-block; transition: opacity 0.5s ease-out ${d}s, transform 0.5s ease-out ${d}s, filter 0.5s ease-out ${d}s;`;
		s.textContent = palabra;
		return s;
	});
	const estado = (visto) => piezas.forEach((s) => {
		s.style.opacity = visto ? '1' : '0';
		s.style.transform = visto ? 'translateY(0)' : 'translateY(10px)';
		s.style.filter = visto ? 'blur(0px)' : 'blur(10px)';
		s.style.willChange = visto ? 'auto' : 'opacity, transform, filter';
	});
	el.replaceChildren(...piezas.flatMap((s, i) => (i < piezas.length - 1 ? [s, ' '] : [s])));
	estado(ya || !('IntersectionObserver' in window));
	if (ya || !('IntersectionObserver' in window)) return;
	const observador = new IntersectionObserver(([entrada]) => {
		if (!entrada.isIntersecting) return;
		estado(true);
		observador.disconnect();
	}, { threshold: 0.25 });
	observador.observe(el);
}

export function init() {
	const quieto = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	document.querySelectorAll('[data-reveal-words]').forEach((el) => palabras(el, quieto));
	if (quieto) return;
	document.querySelectorAll('[data-reveal-scrub]').forEach(palabrasScrub);
	document.querySelectorAll('[data-reveal]').forEach(aparecer);
}
