// Filtros de Proyectos: se muestran solo las tarjetas de la categoría elegida, con la transición del diseño.
import { animate } from 'motion';

const CURVA = [0.22, 1, 0.36, 1];
const SIN = 'border-[var(--ink-muted)]/50 text-[var(--ink)] hover:border-[var(--ink)]'.split(' ');
const CON = 'border-[var(--block)] bg-[var(--block)] text-[var(--on-block)]'.split(' ');

function filtros(lista) {
	const botones = [...lista.querySelectorAll('[role="tab"]')];
	const rejilla = document.querySelector('[data-filtrable]');
	const tarjetas = [...rejilla.children];
	const reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	botones.forEach((boton) => boton.addEventListener('click', () => {
		const clave = boton.dataset.filtro;
		botones.forEach((b) => {
			const on = b === boton;
			b.setAttribute('aria-selected', String(on));
			b.classList.remove(...(on ? SIN : CON));
			b.classList.add(...(on ? CON : SIN));
		});
		for (const t of tarjetas) {
			const mostrar = clave === 'todos' || t.dataset.cat === clave;
			t.hidden = !mostrar;
			if (mostrar && !reducido) animate(t, { opacity: [0, 1], y: [20, 0] }, { duration: 0.5, ease: CURVA });
		}
	}));
}

export function init() {
	const lista = document.querySelector('[data-filtros]');
	if (lista && document.querySelector('[data-filtrable]')) filtros(lista);
}
