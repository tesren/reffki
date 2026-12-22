// Carril de tarjetas: corre con la deriva y con el scroll, y solo mientras está a la vista.
function correr(raiz) {
	const pista = raiz.querySelector('.svl-tr');
	const solo = raiz.dataset.carril === 'solo';
	const reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	let raf = 0;
	let deriva = 0;
	let ultimo = 0;
	let visible = false;
	const cuadro = (ahora) => {
		raf = 0;
		if (!visible) return;
		const dt = ultimo ? Math.min((ahora - ultimo) / 1000, 0.05) : 0;
		ultimo = ahora;
		if (!reducido) deriva += dt * 26;
		const copia = pista.firstElementChild?.offsetWidth || 1;
		const arriba = raiz.getBoundingClientRect().top;
		const recorrido = solo
			? Math.max(innerHeight - arriba, 0)
			: Math.min(Math.max(innerHeight - arriba, 0), raiz.offsetHeight);
		const desplazamiento = deriva + recorrido * (solo ? 0.8 : 1.1);
		pista.style.transform = `translate3d(${-(((desplazamiento % copia) + copia) % copia)}px,0,0)`;
		raf = requestAnimationFrame(cuadro);
	};
	new IntersectionObserver(([entrada]) => {
		visible = entrada.isIntersecting;
		if (visible && !raf) {
			ultimo = 0;
			raf = requestAnimationFrame(cuadro);
		}
	}).observe(raiz);
}

export function init() {
	document.querySelectorAll('[data-carril]').forEach(correr);
}
