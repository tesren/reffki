// Letras a mano: el trazado del diseño (STF_G, stfLayout, stfLen y StfScript), sin React.
// Cada letra es un trazo con una pequeña inclinación y desnivel que salen de un número fijo, así que
// el mismo texto y la misma semilla dibujan siempre lo mismo.

const NS = 'http://www.w3.org/2000/svg';
const H = (n) => { const s = Math.sin(n * 127.1 + 311.7) * 43758.5453; return s - Math.floor(s); };
const R = (v) => Math.round(v * 100) / 100;
// Ancho y trazos de cada carácter (alfabeto del diseño).
const G = {A:[6,"M0 10L3 0L6 10M1.2 6.2L4.8 6.2"],B:[5.6,"M0 10L0 0L3.2 0Q5.2 0 5.2 2.4Q5.2 4.8 3 4.8L0 4.8M3 4.8Q5.6 4.8 5.6 7.4Q5.6 10 3 10L0 10"],C:[5.5,"M5.5 1.2Q4.6 0 3 0Q0 0 0 5Q0 10 3 10Q4.6 10 5.5 8.8"],D:[5.6,"M0 0L0 10L2.6 10Q5.6 10 5.6 5Q5.6 0 2.6 0Z"],E:[5,"M5 0L0 0L0 10L5 10M0 5L3.8 5"],F:[5,"M5 0L0 0L0 10M0 5L3.8 5"],G:[6,"M5.6 1.4Q4.6 0 3 0Q0 0 0 5Q0 10 3 10Q6 10 6 6L3.4 6"],H:[5.6,"M0 0L0 10M5.6 0L5.6 10M0 5L5.6 5"],I:[1,"M0.5 0L0.5 10"],J:[4.6,"M4.6 0L4.6 7Q4.6 10 2.3 10Q0 10 0 7.6"],K:[5.4,"M0 0L0 10M5.4 0L0 6.2M1.8 4.6L5.4 10"],L:[4.6,"M0 0L0 10L4.6 10"],M:[7,"M0 10L0.6 0L3.5 7L6.4 0L7 10"],N:[5.6,"M0 10L0 0L5.6 10L5.6 0"],O:[6,"M3 0Q0 0 0 5Q0 10 3 10Q6 10 6 5Q6 0 3 0Z"],P:[5.2,"M0 10L0 0L3 0Q5.2 0 5.2 2.7Q5.2 5.4 3 5.4L0 5.4"],Q:[6.4,"M3 0Q0 0 0 5Q0 10 3 10Q6 10 6 5Q6 0 3 0ZM3.6 7L6.4 10.6"],R:[5.4,"M0 10L0 0L3 0Q5.2 0 5.2 2.7Q5.2 5.4 3 5.4L0 5.4M2.4 5.4L5.4 10"],S:[5.2,"M5 1.2Q4.2 0 2.6 0Q0.2 0 0.2 2.5Q0.2 4.6 2.6 5Q5.2 5.5 5.2 7.6Q5.2 10 2.6 10Q0.8 10 0 8.6"],T:[6,"M0 0L6 0M3 0L3 10"],U:[5.6,"M0 0L0 7Q0 10 2.8 10Q5.6 10 5.6 7L5.6 0"],V:[6,"M0 0L3 10L6 0"],W:[8,"M0 0L1.9 10L4 2.6L6.1 10L8 0"],X:[5.6,"M0 0L5.6 10M5.6 0L0 10"],Y:[5.6,"M0 0L2.8 5L5.6 0M2.8 5L2.8 10"],Z:[5.4,"M0 0L5.4 0L0 10L5.4 10"],"0":[5,"M2.5 0Q0 0 0 5Q0 10 2.5 10Q5 10 5 5Q5 0 2.5 0Z"],"1":[3,"M0 2L2 0L2 10"],"2":[5,"M0 2Q0.6 0 2.6 0Q5 0 5 2.6Q5 4.6 0 10L5 10"],"3":[5.2,"M0 1Q1 0 2.5 0Q5 0 5 2.4Q5 4.8 2.2 4.8Q5.2 4.8 5.2 7.4Q5.2 10 2.5 10Q0.8 10 0 8.8"],"4":[5.4,"M4 10L4 0L0 7L5.4 7"],"5":[5,"M5 0L0.6 0L0.2 4.6Q1.2 4 2.6 4Q5 4 5 7Q5 10 2.4 10Q0.8 10 0 8.8"],"6":[5,"M4.6 0.8Q3.8 0 2.6 0Q0 0 0 5.6Q0 10 2.5 10Q5 10 5 7.2Q5 4.6 2.6 4.6Q0.8 4.6 0 6"],"7":[5,"M0 0L5 0L1.6 10"],"8":[5,"M2.5 4.8Q0.2 4.8 0.2 2.4Q0.2 0 2.5 0Q4.8 0 4.8 2.4Q4.8 4.8 2.5 4.8Q0 4.8 0 7.4Q0 10 2.5 10Q5 10 5 7.4Q5 4.8 2.5 4.8Z"],"9":[5,"M5 4Q4.2 5.4 2.4 5.4Q0 5.4 0 2.7Q0 0 2.5 0Q5 0 5 4L5 6Q5 10 2.4 10Q1 10 0.2 9"],"!":[1,"M0.5 0L0.5 6.8M0.5 9.4L0.5 10"],"?":[4.6,"M0 1.6Q0.6 0 2.4 0Q4.6 0 4.6 2.4Q4.6 4 2.4 5.2L2.4 7M2.4 9.4L2.4 10"],".":[1,"M0.5 9.4L0.5 10"],",":[1.4,"M0.9 9.2L0.3 11"],"'":[1,"M0.5 0L0.5 2.6"],":":[1,"M0.5 3L0.5 3.6M0.5 9.4L0.5 10"],"-":[3.6,"M0 5.4L3.6 5.4"],"/":[4,"M4 0L0 10"],"&":[6,"M6 10L1.4 3.4Q0.6 2 1.6 0.8Q2.6 0 3.6 0.8Q4.4 2 2.6 3.8L1 5.4Q0 6.6 0 8Q0 10 2.2 10Q4 10 5.6 6.6"]};

/** Posición, desnivel e inclinación de cada letra del texto. */
export function disponer(texto, semilla = 1, tracking = 1.9, jitter = 1) {
	const c = String(texto ?? '').normalize('NFD').toUpperCase();
	const glifos = [];
	let x = 0;
	for (let i = 0; i < c.length; i++) {
		if (/[\u0300-\u036f]/.test(c[i])) {
			const p = glifos[glifos.length - 1];
			if (p && c[i] === '\u0301') {
				const m = p.w / 2;
				p.d += 'M' + R(m - 0.7) + ' -1.3L' + R(m + 1.1) + ' -3.6';
			}
			continue;
		}
		const g = G[c[i]];
		if (!g) { x += 3.2; continue; }
		glifos.push({ d: g[1], x: R(x), w: g[0], dy: R((H(i * 7.31 + semilla * 13.7) - 0.5) * 1.1 * jitter), rot: R((H(i * 3.17 + semilla * 5.3) - 0.5) * 8 * jitter) });
		x += g[0] + tracking;
	}
	const ultimo = glifos[glifos.length - 1];
	return { glifos, ancho: ultimo ? R(ultimo.x + ultimo.w) : 0 };
}

/**
 * Dibuja en un <svg> vacío el texto de su `data-manuscrito`. Lee `data-semilla`, `data-cap` (tamaño),
 * `data-retraso` y `data-paso` (segundos antes del primer trazo y entre trazos).
 */
export function escribir(svg) {
	const { glifos, ancho } = disponer(svg.dataset.manuscrito, Number(svg.dataset.semilla ?? 1));
	const cap = Number(svg.dataset.cap);
	const retraso = Number(svg.dataset.retraso ?? 0);
	const paso = Number(svg.dataset.paso ?? 0.06);
	const vw = ancho + 6;
	const vh = 14;
	svg.setAttribute('viewBox', `-3 -2 ${vw} ${vh}`);
	svg.style.height = `${(cap * vh) / 10}em`;
	svg.style.width = `${(cap * vw) / 10}em`;
	const grupo = document.createElementNS(NS, 'g');
	grupo.setAttribute('transform', 'skewX(-12)');
	glifos.forEach((g, i) => {
		const trazo = document.createElementNS(NS, 'path');
		trazo.setAttribute('d', g.d);
		trazo.setAttribute('transform', `translate(${g.x} ${g.dy}) rotate(${g.rot} ${g.w / 2} 5)`);
		trazo.style.animationDelay = `${retraso + i * paso}s`;
		grupo.append(trazo);
	});
	svg.replaceChildren(grupo);
	// El largo de cada trazo lo usa la animación que lo "escribe".
	svg.querySelectorAll('path').forEach((p) => p.style.setProperty('--l', String(Math.ceil(p.getTotalLength()) + 1)));
}
