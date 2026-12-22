import { animate } from 'motion';

const CURVA = [0.22, 1, 0.36, 1];
let abierta = null;

/** @param {{titulo:string, antetitulo:string, linea:string, video:string, poster:string, enlace:string}} datos */
export function open(datos) {
	const plantilla = document.querySelector('[data-ventana]');
	if (!plantilla || abierta) return;
	const fondo = plantilla.content.firstElementChild.cloneNode(true);
	const panel = fondo.querySelector('[data-panel]');
	const campo = (nombre) => fondo.querySelector(`[data-campo="${nombre}"]`);
	for (const nombre of ['titulo', 'antetitulo', 'linea']) campo(nombre).textContent = datos[nombre] ?? '';
	if (datos.enlace) {
		campo('enlace').href = datos.enlace;
		if (datos.enlaceTexto) campo('enlace').textContent = datos.enlaceTexto;
	} else {
		campo('enlace').hidden = true; // sin enlace no hay "Ver video completo"
	}
	const video = campo('video');
	video.poster = datos.poster;
	video.src = datos.video;
	video.muted = true;
	fondo.setAttribute('aria-label', datos.titulo);

	const volverA = document.activeElement;
	const scrollPrevio = document.body.style.overflow;
	// El diálogo nativo deja salir el Tab hacia el navegador; aquí da la vuelta.
	const vuelta = (e) => {
		if (e.key !== 'Tab') return;
		const enfocables = [...panel.querySelectorAll('button, a[href], video')];
		const destino = e.shiftKey ? enfocables.at(-1) : enfocables[0];
		const borde = e.shiftKey ? enfocables[0] : enfocables.at(-1);
		if (document.activeElement === borde || !panel.contains(document.activeElement)) {
			e.preventDefault();
			destino.focus();
		}
	};
	const cerrar = () => {
		if (!abierta) return;
		abierta = null;
		document.body.style.overflow = scrollPrevio;
		fondo.close(); // libera la página para poder devolver el foco
		fondo.show(); // sigue visible mientras se desvanece
		volverA?.focus?.();
		animate(panel, { opacity: 0, y: 12 }, { duration: 0.3, ease: CURVA });
		animate(fondo, { opacity: 0 }, { duration: 0.3 }).then(() => fondo.remove());
		fondo.removeAttribute('role'); // deja de ser diálogo en cuanto se cierra
	};

	fondo.addEventListener('keydown', vuelta);
	fondo.addEventListener('mousedown', (e) => e.target === fondo && cerrar());
	fondo.querySelector('[data-cerrar]').addEventListener('click', cerrar);
	// Escape lo maneja el navegador, incluso con el foco en los controles del video.
	fondo.addEventListener('cancel', (e) => {
		e.preventDefault();
		cerrar();
	});
	document.body.style.overflow = 'hidden';
	// Dentro del contenedor del sitio, para heredar su tipografía.
	(document.querySelector('[data-raiz]') ?? document.body).append(fondo);
	fondo.showModal();
	abierta = fondo;
	fondo.querySelector('[data-cerrar]').focus();
	video.play().catch(() => {});
	animate(fondo, { opacity: [0, 1] }, { duration: 0.3 });
	animate(panel, { opacity: [0, 1], y: [24, 0], scale: [0.98, 1] }, { duration: 0.45, ease: CURVA });
}

export function init() {
	const abrirDesde = (el) => open({ ...el.dataset });
	document.addEventListener('click', (e) => {
		const disparador = e.target.closest('[data-video-abrir]');
		if (disparador) abrirDesde(disparador);
	});
	document.addEventListener('keydown', (e) => {
		if ((e.key === 'Enter' || e.key === ' ') && e.target.matches?.('[data-video-abrir]')) {
			e.preventDefault();
			abrirDesde(e.target);
		}
	});
}
