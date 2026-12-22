// Videos de YouTube del blog: el reproductor se carga al dar play (antes solo se ve la miniatura).
export function init() {
	document.querySelectorAll('a.rf-yt').forEach((enlace) => enlace.addEventListener('click', (ev) => {
		if (ev.metaKey || ev.ctrlKey || ev.shiftKey) return; // abrir en otra pestaña sigue funcionando
		ev.preventDefault();
		const marco = document.createElement('iframe');
		marco.referrerPolicy = 'strict-origin-when-cross-origin'; // sin referente, YouTube no reproduce
		marco.src = `https://www.youtube-nocookie.com/embed/${enlace.dataset.yt}?autoplay=1&rel=0`;
		marco.title = enlace.dataset.titulo;
		marco.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		marco.allowFullscreen = true;
		enlace.replaceWith(marco);
		marco.focus();
	}));
}
