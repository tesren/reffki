// Videos que solo corren a la vista, con un botón que alterna el sonido.
function vigilar(contenedor) {
	const video = contenedor.matches('video') ? contenedor : contenedor.querySelector('video'); // puede ser el propio <video>
	new IntersectionObserver(([entrada]) => {
		if (entrada.isIntersecting) video.play().catch(() => {});
		else video.pause();
	}, { threshold: 0.2 }).observe(contenedor);

	const boton = contenedor.querySelector?.('[data-sonido-de]');
	boton?.addEventListener('click', () => {
		video.muted = !video.muted;
		const conSonido = !video.muted;
		boton.setAttribute('aria-pressed', String(conSonido));
		boton.setAttribute('aria-label', conSonido ? boton.dataset.silenciar : boton.dataset.activar);
		boton.querySelector('[data-icono="mudo"]').style.display = conSonido ? 'none' : '';
		boton.querySelector('[data-icono="sonando"]').style.display = conSonido ? '' : 'none';
	});
}

export function init() {
	document.querySelectorAll('[data-video-visible]').forEach(vigilar);
}
