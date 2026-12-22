// Reproductor del video de Inicio (ReelScrub del diseño, sin React). Controles propios, atajos de teclado y,
// antes de tocar nada, recorrer el video moviendo el ratón sobre él. El archivo no se pide hasta acercarse.

const ICONOS = {
	play: '<polygon points="6 3 20 12 6 21 6 3"/>',
	pause: '<rect x="14" y="4" width="4" height="16" rx="1"/><rect x="6" y="4" width="4" height="16" rx="1"/>',
	vol: '<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>',
	mute: '<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="22" y1="9" x2="16" y2="15"/><line x1="16" y1="9" x2="22" y2="15"/>',
	max: '<path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M21 8V5a2 2 0 0 0-2-2h-3"/><path d="M3 16v3a2 2 0 0 0 2 2h3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/>',
	min: '<path d="M8 3v3a2 2 0 0 1-2 2H3"/><path d="M21 8h-3a2 2 0 0 1-2-2V3"/><path d="M3 16h3a2 2 0 0 1 2 2v3"/><path d="M16 21v-3a2 2 0 0 1 2-2h3"/>',
};
const T = {
	es: { pausar: 'Pausar', reproducir: 'Reproducir', silenciar: 'Silenciar', sonido: 'Activar sonido', pantalla: 'Pantalla completa', salir: 'Salir de pantalla completa' },
};

const formato = (t) => {
	t = Math.max(0, t || 0);
	const h = Math.floor(t / 3600), m = Math.floor((t % 3600) / 60), s = Math.floor(t % 60);
	const dos = (x) => String(x).padStart(2, '0');
	return h > 0 ? `${h}:${dos(m)}:${dos(s)}` : `${m}:${dos(s)}`;
};
const relleno = (pct) => `linear-gradient(to right,#fff 0%,#fff ${pct}%,rgba(255,255,255,.3) ${pct}%,rgba(255,255,255,.3) 100%)`;

function reproductor(marco) {
	const v = marco.querySelector('video');
	const centro = marco.querySelector('[data-centro]');
	const ui = marco.querySelector('[data-controles]');
	const linea = marco.querySelector('[data-linea]');
	const volumen = marco.querySelector('[data-volumen]');
	const q = (a) => marco.querySelectorAll(`[data-accion="${a}"]`);
	const quieto = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	let comprometido = false; // ya tocó los controles: se acaba el recorrido con el ratón
	let mostrar = true;
	let reloj = 0;
	let objetivo = -1, raf = 0, recorriendo = false;
	let pausaUsuario = false;

	// Con JavaScript se quitan los controles nativos y entran los propios.
	v.controls = false;
	v.muted = true;
	centro.hidden = false;
	ui.hidden = false;

	// El dibujo solo se cambia si es otro: reescribirlo cada vez borraba el elemento sobre el que se había pulsado
	// y el navegador descartaba el clic (pasaba si el video avanzaba entre pulsar y soltar).
	const icono = (boton, nombre) => {
		if (boton.dataset.icono === nombre) return;
		boton.dataset.icono = nombre;
		boton.querySelector('svg').innerHTML = ICONOS[nombre];
	};
	const pintar = () => {
		const jugando = !v.paused;
		const silenciado = v.muted || v.volume === 0;
		for (const b of [...q('reproducir')]) {
			icono(b, jugando ? 'pause' : 'play');
			b.setAttribute('aria-label', jugando ? T.es.pausar : T.es.reproducir);
		}
		for (const b of q('sonido')) {
			icono(b, silenciado ? 'mute' : 'vol');
			b.setAttribute('aria-label', silenciado ? T.es.sonido : T.es.silenciar);
		}
		const enPantalla = document.fullscreenElement === marco;
		for (const b of q('pantalla')) {
			icono(b, enPantalla ? 'min' : 'max');
			b.setAttribute('aria-label', enPantalla ? T.es.salir : T.es.pantalla);
		}
		marco.classList.toggle('sc', !comprometido);
		ui.classList.toggle('rk-vp-hid', !(mostrar || !jugando));
		centro.classList.toggle('rk-vp-hid', !((!jugando || mostrar) && !recorriendo));
		const d = v.duration || 0;
		linea.max = d;
		linea.value = v.currentTime;
		linea.style.background = relleno(d ? (v.currentTime / d) * 100 : 0);
		marco.querySelector('[data-tiempo]').textContent = formato(v.currentTime);
		marco.querySelector('[data-duracion]').textContent = formato(d);
		const vol = silenciado ? 0 : v.volume;
		volumen.value = vol;
		volumen.style.background = relleno(vol * 100);
	};
	const armar = () => {
		clearTimeout(reloj);
		if (!v.paused) reloj = setTimeout(() => { mostrar = false; pintar(); }, 3000);
	};
	const comprometer = () => { comprometido = true; recorriendo = false; objetivo = -1; };

	const alternar = () => {
		comprometer();
		if (v.paused) { pausaUsuario = false; v.play().catch(() => {}); } else { pausaUsuario = true; v.pause(); }
	};
	const saltar = (n) => { comprometer(); v.currentTime = Math.max(0, Math.min(v.duration || 0, v.currentTime + n)); };
	const silencio = () => { comprometer(); v.muted = !v.muted; if (!v.muted && v.volume === 0) v.volume = 1; };
	const pantalla = () => {
		if (document.fullscreenElement) { document.exitFullscreen(); return; }
		if (marco.requestFullscreen) marco.requestFullscreen().catch(() => {});
		else if (v.webkitEnterFullscreen) { try { v.webkitEnterFullscreen(); } catch { /* sin datos todavía */ } } // iPhone: el video pasa a su propio reproductor
	};
	const acciones = { reproducir: alternar, atras: () => saltar(-10), adelante: () => saltar(10), sonido: silencio, pantalla };
	marco.addEventListener('click', (e) => {
		const b = e.target.closest('[data-accion]');
		if (b) { e.stopPropagation(); acciones[b.dataset.accion](); }
		else if (e.target === v) alternar();
	});
	for (const campo of [linea, volumen]) campo.addEventListener('click', (e) => e.stopPropagation());
	linea.addEventListener('input', () => { comprometer(); v.currentTime = parseFloat(linea.value); pintar(); });
	volumen.addEventListener('input', () => { comprometer(); const n = parseFloat(volumen.value); v.volume = n; v.muted = n === 0; });

	for (const ev of ['loadedmetadata', 'durationchange', 'timeupdate', 'volumechange']) v.addEventListener(ev, pintar);
	v.addEventListener('play', () => { armar(); pintar(); });
	v.addEventListener('pause', () => { mostrar = true; clearTimeout(reloj); pintar(); });
	document.addEventListener('fullscreenchange', pintar);

	marco.addEventListener('mousemove', () => { mostrar = true; pintar(); armar(); });
	marco.addEventListener('mouseleave', () => { if (!v.paused) { mostrar = false; pintar(); } });

	// Antes de tocar los controles, mover el ratón por el video lo recorre (solo con ratón, no en pantalla completa).
	const sigue = () => {
		raf = 0;
		if (!recorriendo || objetivo < 0 || !(v.duration > 0)) return;
		if (!v.seeking && Math.abs(v.currentTime - objetivo) > 0.03) {
			const c = v.currentTime + (objetivo - v.currentTime) * 0.45;
			v.currentTime = Math.abs(objetivo - c) < 0.08 ? objetivo : c;
		}
		raf = requestAnimationFrame(sigue);
	};
	const parar = () => {
		if (!recorriendo) return;
		recorriendo = false; objetivo = -1;
		pintar();
		if (!comprometido && !pausaUsuario && !quieto) v.play().catch(() => {});
	};
	marco.addEventListener('pointermove', (e) => {
		if (comprometido || (e.pointerType && e.pointerType !== 'mouse') || !(v.duration > 0) || document.fullscreenElement) return;
		if (e.target.closest('.rk-vp-ui, .rk-vp-c button')) { parar(); return; }
		const r = marco.getBoundingClientRect();
		objetivo = Math.max(0, Math.min(1, (e.clientX - r.left) / r.width)) * (v.duration - 0.05);
		if (!recorriendo) { recorriendo = true; v.pause(); pintar(); }
		if (!raf) raf = requestAnimationFrame(sigue);
	});
	marco.addEventListener('pointerleave', parar);

	// Atajos con el foco dentro del marco. Lo nativo manda: con un modificador (Ctrl+F, Alt+←) no se hace nada,
	// sobre un botón Espacio e Intro lo pulsan, y sobre un deslizador las flechas lo mueven.
	document.addEventListener('keydown', (e) => {
		if (!marco.contains(document.activeElement) || e.ctrlKey || e.metaKey || e.altKey) return;
		const foco = document.activeElement;
		if (foco.matches('button') && (e.key === ' ' || e.key === 'Enter')) return;
		if (foco.matches('input[type="range"]') && e.key.startsWith('Arrow')) return;
		const mapa = {
			' ': alternar, k: alternar, m: silencio, f: pantalla,
			ArrowLeft: () => saltar(-10), ArrowRight: () => saltar(10),
			ArrowUp: () => { comprometer(); v.muted = false; v.volume = Math.min(1, v.volume + 0.1); },
			ArrowDown: () => { comprometer(); v.volume = Math.max(0, v.volume - 0.1); },
		};
		const accion = mapa[e.key];
		if (accion) { e.preventDefault(); accion(); }
	});
	// Con el teclado, el foco muestra los controles (si no, se quedaría en uno que no se ve).
	marco.addEventListener('focusin', () => { mostrar = true; pintar(); armar(); });

	// El archivo se pide cuando el marco empieza a entrar en pantalla (el hero pesa menos y va primero).
	const cerca = new IntersectionObserver(([x]) => {
		if (!x.isIntersecting) return;
		cerca.disconnect();
		v.preload = 'auto';
		v.load();
	}, { rootMargin: '0px 0px -40px 0px' }); // la sección va pegada al hero: hay que bajar un poco para que cuente
	cerca.observe(marco.closest('section') ?? marco);

	// Reproduce solo si se ve, hay datos y nadie lo pausó ni lo está recorriendo. "canplay" cubre el caso en que la
	// sección ya está a la vista cuando termina de cargar (llamar a play() durante load() lo cancela).
	let visible = false;
	const intentar = () => {
		if (visible && !quieto && !pausaUsuario && !recorriendo && v.paused && v.readyState >= 2) v.play().catch(() => {});
	};
	v.addEventListener('canplay', intentar);
	const visto = new IntersectionObserver(([x]) => {
		visible = x.isIntersecting;
		if (visible) intentar();
		else if (!v.paused && !document.fullscreenElement) v.pause();
	}, { threshold: 0.25 });
	visto.observe(marco);
	pintar();
}

export function init() {
	document.querySelectorAll('[data-reproductor]').forEach(reproductor);
}
