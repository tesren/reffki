// Pestañas de la página Servicios: cada una cambia el texto de arriba. Flechas, Inicio y Fin mueven la selección.
function pestanas(lista) {
	const botones = [...lista.querySelectorAll('[role="tab"]')];
	const texto = lista.parentElement.querySelector('[aria-live]');
	const elegir = (i, enfocar) => {
		botones.forEach((b, n) => {
			b.setAttribute('aria-selected', String(n === i));
			b.tabIndex = n === i ? 0 : -1;
		});
		texto.textContent = botones[i].dataset.texto;
		if (enfocar) botones[i].focus();
	};
	botones.forEach((b, i) => b.addEventListener('click', () => elegir(i, false)));
	lista.addEventListener('keydown', (e) => {
		const actual = botones.findIndex((b) => b === document.activeElement);
		if (actual < 0) return;
		const destino = { ArrowRight: (actual + 1) % botones.length, ArrowLeft: (actual - 1 + botones.length) % botones.length, Home: 0, End: botones.length - 1 }[e.key];
		if (destino === undefined) return;
		e.preventDefault();
		elegir(destino, true);
	});
}

export function init() {
	document.querySelectorAll('[data-pestanas]').forEach(pestanas);
}
