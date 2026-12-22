import { escribir } from './manuscrito.js';
import { T } from './textos.js';

/** «Cuéntanos tu proyecto»: letras a mano, animación al entrar en pantalla, figuras que siguen al ratón y copiar el correo. */
export function init() {
	const raiz = document.querySelector('[data-cuentanos]');
	if (!raiz) return;
	raiz.querySelectorAll('[data-manuscrito]').forEach(escribir);

	// Las letras y los trazos se animan cuando la sección entra en pantalla.
	if (!('IntersectionObserver' in window)) raiz.classList.add('is-in');
	else {
		const visto = new IntersectionObserver(([x]) => {
			if (!x.isIntersecting) return;
			raiz.classList.add('is-in');
			visto.disconnect();
		}, { threshold: 0.2 });
		visto.observe(raiz);
	}

	// Con ratón, las figuras se desplazan un poco según dónde esté el puntero (de -1 a 1).
	const quieto = matchMedia('(prefers-reduced-motion: reduce)').matches;
	raiz.addEventListener('pointermove', (e) => {
		if (e.pointerType !== 'mouse' || quieto) return;
		const r = raiz.getBoundingClientRect();
		if (!r.width || !r.height) return;
		raiz.style.setProperty('--stf-px', (((e.clientX - r.left) / r.width - 0.5) * 2).toFixed(3));
		raiz.style.setProperty('--stf-py', (((e.clientY - r.top) / r.height - 0.5) * 2).toFixed(3));
	});
	raiz.addEventListener('pointerleave', () => {
		raiz.style.setProperty('--stf-px', '0');
		raiz.style.setProperty('--stf-py', '0');
	});

	// Copiar el correo: se anota "copiado!" a mano y se avisa a los lectores de pantalla; si el navegador no deja, se abre el correo.
	const boton = raiz.querySelector('[data-copiar]');
	if (!boton) return;
	const item = boton.closest('.stf-item');
	const nota = item.querySelector('.stf-cap-copied');
	const aviso = item.querySelector('.stf-sr');
	let reloj;
	boton.addEventListener('click', async () => {
		try {
			await navigator.clipboard.writeText(boton.dataset.copiar);
		} catch {
			location.href = `mailto:${boton.dataset.copiar}`;
			return;
		}
		const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
		svg.setAttribute('class', 'stf-script ');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		Object.assign(svg.dataset, { manuscrito: T.copiado, semilla: '11', cap: '0.78', paso: '0.035' });
		nota.replaceChildren(svg);
		escribir(svg);
		aviso.textContent = T.correoCopiado;
		clearTimeout(reloj);
		reloj = setTimeout(() => { nota.replaceChildren(); aviso.textContent = ''; }, 2400);
	});
}
