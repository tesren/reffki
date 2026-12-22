import { iniciar } from './carrusel-hero.js';

/** Interpolación lineal por tramos, limitada a los extremos. */
export function tramo(p, entradas, salidas) {
	if (p <= entradas[0]) return salidas[0];
	for (let i = 1; i < entradas.length; i++) {
		if (p <= entradas[i]) return salidas[i - 1] + ((p - entradas[i - 1]) / (entradas[i] - entradas[i - 1])) * (salidas[i] - salidas[i - 1]);
	}
	return salidas.at(-1);
}

/** Sin WebGL el diseño deja el hero vacío; aquí se muestra una cuadrícula fija con los cuadros de los videos. */
function mostrarRespaldo(carrusel) {
	const molde = carrusel.querySelector('template[data-respaldo]');
	if (molde) carrusel.prepend(molde.content.cloneNode(true));
	carrusel.style.cursor = 'auto';
}

/** La flecha "Seguir bajando" lleva a la sección que sigue al hero. */
function flecha() {
	const boton = document.querySelector('.rk-cue');
	boton?.addEventListener('click', () => boton.closest('.rk-cue-w')?.nextElementSibling?.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' }));
}

export function init() {
	const hero = document.querySelector('[data-hero]');
	if (!hero) return;
	flecha();
	// Con "reducir movimiento" no se reproduce nada: el carrusel no se muestra.
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	const carrusel = hero.querySelector('[data-hero-carrusel]');
	// Los videos del carrusel empiezan a bajar cuando la página ya cargó y el navegador está desocupado.
	// Con «ahorro de datos» activado no bajan: se ve la cuadrícula fija.
	const arrancar = () => {
		const urls = JSON.parse(carrusel.dataset.urls || '[]');
		if (navigator.connection?.saveData || !iniciar(carrusel, urls)) mostrarRespaldo(carrusel);
	};
	const alDesocuparse = () => (window.requestIdleCallback ? requestIdleCallback(arrancar, { timeout: 2000 }) : setTimeout(arrancar, 200));
	if (document.readyState === 'complete') alDesocuparse();
	else window.addEventListener('load', alDesocuparse, { once: true });
}
