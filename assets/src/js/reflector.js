// El buzo del banner de Contacto aparece bajo el puntero mientras este pasa por el banner (solo con ratón).
export function init() {
	const buzo = document.querySelector('[data-buzo]');
	if (!buzo || !matchMedia('(hover: hover)').matches) return;
	const banner = buzo.parentElement;
	let raf = 0;
	let ultimo = null;
	addEventListener('pointermove', (e) => {
		ultimo = e;
		if (raf) return;
		raf = requestAnimationFrame(() => {
			raf = 0;
			const r = buzo.getBoundingClientRect();
			const b = banner.getBoundingClientRect();
			const dentro = ultimo.clientX >= b.left && ultimo.clientX <= b.right && ultimo.clientY >= b.top && ultimo.clientY <= b.bottom;
			buzo.style.setProperty('--mx', `${ultimo.clientX - r.left}px`);
			buzo.style.setProperty('--my', `${ultimo.clientY - r.top}px`);
			buzo.classList.toggle('on', dentro);
		});
	}, { passive: true });
}
