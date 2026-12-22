import { T } from './textos.js';
// Contact Form 7 hace el envío; aquí solo se cuida lo que el diseño muestra a su alrededor.

const SIN = 'border-[var(--ink-muted)]/50 text-[var(--ink)] hover:border-[var(--ink)]'.split(' ');
const CON = 'border-[var(--block)] bg-[var(--block)] text-[var(--on-block)]'.split(' ');

/** Inicio: botones de tipo, "Enviar" solo con todo lleno, y al enviarse el agradecimiento ocupa el lugar del formulario. */
function inicio(formulario) {
	const envoltorio = formulario.closest('.wpcf7');
	const chips = [...formulario.querySelectorAll('.stf-chip')];
	const tipo = formulario.querySelector('input[name="reffki_tipo"]');
	const nombre = formulario.querySelector('input[name="reffki_nombre"]');
	const contacto = formulario.querySelector('input[name="reffki_contacto"]');
	const enviar = formulario.querySelector('.stf-send');
	const listo = () => { enviar.disabled = !(nombre.value.trim() && contacto.value.trim() && tipo.value); };
	for (const chip of chips) {
		chip.addEventListener('click', () => {
			for (const otro of chips) otro.setAttribute('aria-pressed', String(otro === chip));
			tipo.value = chip.textContent.trim();
			listo();
		});
	}
	for (const campo of [nombre, contacto]) campo.addEventListener('input', listo);
	listo();

	const restablecer = () => {
		formulario.reset();
		tipo.value = '';
		for (const chip of chips) chip.setAttribute('aria-pressed', 'false');
		formulario.querySelectorAll('.wpcf7-not-valid-tip').forEach((t) => t.remove());
		formulario.querySelectorAll('[aria-invalid]').forEach((c) => c.removeAttribute('aria-invalid'));
		formulario.querySelectorAll('.wpcf7-response-output').forEach((o) => { o.textContent = ''; });
		formulario.dataset.status = 'init';
		formulario.classList.remove('sent');
		listo();
	};
	return (quien) => {
		const ok = document.createElement('div');
		ok.className = 'stf-ok';
		ok.setAttribute('role', 'status');
		const p = document.createElement('p');
		p.style.margin = '0';
		p.textContent = T.gracias(quien);
		const otro = document.createElement('button');
		otro.type = 'button';
		otro.textContent = T.otro;
		otro.addEventListener('click', () => { restablecer(); ok.replaceWith(envoltorio); chips[0].focus({ preventScroll: true }); });
		ok.append(p, otro);
		envoltorio.replaceWith(ok);
		ok.tabIndex = -1;
		ok.focus({ preventScroll: true }); // el botón que tenía el foco desaparece con el formulario
	};
}

/** Contacto: ventana de "Recibido." con botón OK; Escape o clic fuera también cierran. */
function ventanaExito(alCerrar) {
	const molde = document.querySelector('template[data-exito]');
	if (!molde) return;
	const ventana = molde.content.firstElementChild.cloneNode(true);
	const antes = document.activeElement;
	const boton = ventana.querySelector('[data-cerrar]');
	const overflowAntes = document.body.style.overflow;
	document.body.style.overflow = 'hidden';
	const cerrar = () => {
		document.removeEventListener('keydown', teclas);
		document.body.style.overflow = overflowAntes;
		ventana.remove();
		antes?.focus?.();
		alCerrar();
	};
	const teclas = (e) => {
		if (e.key === 'Escape') cerrar();
		else if (e.key === 'Tab') {
			e.preventDefault(); // la ventana solo tiene un botón: el foco no sale hacia la página de atrás
			boton.focus();
		}
	};
	ventana.addEventListener('mousedown', (e) => e.target === ventana && cerrar());
	ventana.querySelector('[data-cerrar]').addEventListener('click', cerrar);
	document.addEventListener('keydown', teclas);
	document.body.append(ventana);
	ventana.querySelector('[data-cerrar]').focus();
}

/** Chips de interés: uno o ninguno; el elegido viaja en el campo oculto reffki_interes. */
function intereses(formulario) {
	const grupo = formulario.querySelector('[data-intereses]');
	const oculto = formulario.querySelector('input[name="reffki_interes"]');
	if (!grupo || !oculto) return () => {};
	const chips = [...grupo.querySelectorAll('[role="radio"]')];
	const marcar = (elegido) => {
		chips.forEach((c) => {
			const on = c === elegido;
			c.setAttribute('aria-checked', String(on));
			c.classList.remove(...(on ? SIN : CON));
			c.classList.add(...(on ? CON : SIN));
		});
		oculto.value = elegido ? elegido.textContent.trim() : '';
	};
	chips.forEach((c) => c.addEventListener('click', () => marcar(c.getAttribute('aria-checked') === 'true' ? null : c)));
	return () => marcar(null);
}

export function init() {
	// Las etiquetas flotantes necesitan un placeholder vacío (un espacio) para saber si el campo tiene texto.
	for (const campo of document.querySelectorAll('.rf-campo')) campo.placeholder = ' ';
	// El campo trampa de Contact Form 7 Apps llega con tabindex=1000: se saca del teclado y de los lectores de pantalla.
	for (const trampa of document.querySelectorAll('.cf7apps-honeypot-wrap')) {
		trampa.setAttribute('aria-hidden', 'true');
		trampa.querySelectorAll('input, textarea').forEach((c) => c.setAttribute('tabindex', '-1'));
	}

	// CF7 quita el aviso de un campo en cuanto cambia y el formulario sube: el clic en el botón de al lado se perdería.
	// Como en el diseño, los avisos se revalidan solo al enviar.
	document.addEventListener('change', (e) => e.target.closest?.('form.rf-form, form.stf-form') && e.stopPropagation(), true);

	const reinicios = new WeakMap();
	for (const formulario of document.querySelectorAll('form.rf-form')) reinicios.set(formulario, intereses(formulario));
	const gracias = new WeakMap();
	for (const formulario of document.querySelectorAll('form.stf-form')) gracias.set(formulario, inicio(formulario));

	document.addEventListener('wpcf7mailsent', (e) => {
		const formulario = e.target.closest?.('form');
		const envoltorio = formulario?.closest('.wpcf7');
		if (!formulario || !envoltorio) return;
		if (formulario.classList.contains('stf-form')) gracias.get(formulario)?.(formulario.querySelector('input[name="reffki_nombre"]').value.trim());
		else if (formulario.classList.contains('rf-form')) ventanaExito(() => reinicios.get(formulario)?.());
	});

	// Mientras se envía, el botón avisa (como el diseño) y no admite otro clic.
	document.addEventListener('wpcf7beforesubmit', (e) => {
		const boton = e.target.querySelector('button[type="submit"]');
		if (!boton || !e.target.classList.contains('rf-form')) return;
		boton.dataset.rotulo = boton.textContent;
		boton.disabled = true;
		boton.innerHTML = '<span class="flex items-center gap-3"><span class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"></span>' + T.enviando + '</span>';
	});
	document.addEventListener('wpcf7submit', (e) => {
		const boton = e.target.querySelector?.('button[type="submit"]');
		if (!boton?.dataset.rotulo) return;
		boton.disabled = false;
		boton.textContent = boton.dataset.rotulo;
		delete boton.dataset.rotulo;
	});
}
