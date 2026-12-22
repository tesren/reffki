// Preguntas frecuentes: se abre una a la vez. Cada botón tiene su respuesta justo después (oculta).
function acordeon(raiz) {
	const botones = [...raiz.querySelectorAll('.svf-b')];
	const poner = (boton, abierta) => {
		const hueco = boton.nextElementSibling; // el <span> vacío que mantiene la rejilla
		const respuesta = hueco.nextElementSibling;
		boton.setAttribute('aria-expanded', String(abierta));
		hueco.hidden = abierta;
		respuesta.hidden = !abierta;
	};
	botones.forEach((boton) => boton.addEventListener('click', () => {
		const abrir = boton.getAttribute('aria-expanded') !== 'true';
		botones.forEach((b) => poner(b, b === boton && abrir));
	}));
}

export function init() {
	document.querySelectorAll('[data-acordeon]').forEach(acordeon);
}
