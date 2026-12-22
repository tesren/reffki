// Galería de las verticales: los filtros de Real Estate ocultan las fotos de otra categoría.
export function init() {
	for (const galeria of document.querySelectorAll('[data-galeria]')) {
		const botones = [...galeria.querySelectorAll('.vtg-f button')];
		const fotos = [...galeria.querySelectorAll('.vtg-i')];
		for (const boton of botones) {
			boton.addEventListener('click', () => {
				const filtro = boton.dataset.filtro;
				for (const otro of botones) otro.setAttribute('aria-pressed', String(otro === boton));
				for (const foto of fotos) foto.classList.toggle('off', Boolean(filtro) && foto.dataset.cat !== filtro);
			});
		}
	}
}
