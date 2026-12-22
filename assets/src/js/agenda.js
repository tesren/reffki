// Ventana de agenda de Contacto: se abre con «Agenda una llamada» o #agenda y muestra el calendario de Cal.com.
/** La ventana: «Agenda una llamada» y /contacto/#agenda la abren; Escape, × y el clic fuera la cierran. */
function ventana(dialogo) {
	let antes = null;
	let overflow = '';
	const marco = dialogo.querySelector('[data-agenda-marco]');
	// Cal.com (un tercero) solo se pide cuando alguien abre la ventana, una vez.
	const cargar = () => {
		if (marco.getAttribute('src')) return;
		const url = new URL(dialogo.dataset.agendaUrl);
		url.searchParams.set('embed', 'true');
		url.searchParams.set('layout', 'month_view');
		url.searchParams.set('theme', 'light'); // el sitio no tiene modo oscuro
		marco.setAttribute('src', url.href);
	};
	const abrir = () => {
		if (dialogo.open) return;
		antes = document.activeElement;
		overflow = document.body.style.overflow;
		document.body.style.overflow = 'hidden';
		dialogo.showModal();
		cargar();
	};
	const cerrar = () => {
		if (!dialogo.open) return;
		dialogo.close();
	};
	dialogo.addEventListener('close', () => {
		document.body.style.overflow = overflow;
		if (location.hash === '#agenda') history.replaceState(null, '', location.pathname + location.search); // al recargar no vuelve a abrirse
		(antes && antes !== document.body ? antes : document.querySelector('.fcb-primary'))?.focus?.();
	});
	dialogo.addEventListener('mousedown', (e) => e.target === dialogo && cerrar());
	dialogo.querySelector('[data-cerrar]').addEventListener('click', cerrar);
	document.querySelectorAll('[data-ir-agenda]').forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); abrir(); }));
	const porHash = () => (location.hash === '#agenda' ? abrir() : cerrar()); // Atrás también la cierra
	window.addEventListener('hashchange', porHash);
	porHash();
}

export function init() {
	const dialogo = document.querySelector('dialog[data-ventana-agenda]');
	if (dialogo) ventana(dialogo);
}
