// Carrusel curvo del hero: tres filas de tarjetas de video dibujadas en WebGL.
// Es el componente GridH del diseño, sin React. Los valores y el shader no se tocan.
import { FRAG } from './carrusel-hero.glsl.js';

/** Valores finales del diseño (EGH_DEF). Misma lista y mismo orden que la referencia. */
export const AJUSTES = {
	blur: 3, rows: 3, curve: 23, depth: 17, sharp: 84, smear: 11, speed: 35, radius: 22, rowGap: 80, wobble: 0,
	cardGap: 53, rainbow: 0, stretch: 0, cardWidth: 399, cardHeight: 300, sideFade: 3, edgeFade: 6, backdrop: true,
	backdropOpacity: 100, backdropBlur: 17, backdropWidth: 50, backdropHeight: 46, backdropSoftness: 30,
};

const UNIFORMES = 'uRes uCard uGrid uPos uCnt uOff uRows uPitch uStep uRadius uBlur uStretch uSmear uRainbow uFade uFadeY uTime uWobble uEdge uStart uDepth uCurve uTex'.split(' ');
const COLUMNAS = 4;

function compilar(gl, tipo, fuente) {
	const sh = gl.createShader(tipo);
	gl.shaderSource(sh, fuente);
	gl.compileShader(sh);
	if (gl.getShaderParameter(sh, gl.COMPILE_STATUS)) return sh;
	console.warn(gl.getShaderInfoLog(sh));
	return null;
}

/**
 * Arranca el carrusel en `W`. Devuelve false si el navegador no puede dibujarlo (sin WebGL),
 * para que quien lo llama muestre la cuadrícula fija.
 * @param {HTMLElement} W contenedor con un <canvas> y un elemento [data-videos] oculto
 * @param {string[]} urls videos; se usan hasta 15
 */
export function iniciar(W, urls) {
	const C = W.querySelector('canvas');
	const VH = W.querySelector('[data-videos]');
	if (!C || !VH) return false;
	const gl = C.getContext('webgl', { premultipliedAlpha: true, antialias: false, alpha: true });
	if (!gl) return false;
	const vs = compilar(gl, gl.VERTEX_SHADER, 'attribute vec2 aPos;void main(){gl_Position=vec4(aPos,0.0,1.0);}');
	const fs = compilar(gl, gl.FRAGMENT_SHADER, FRAG);
	if (!vs || !fs) return false;
	const pg = gl.createProgram();
	gl.attachShader(pg, vs);
	gl.attachShader(pg, fs);
	gl.linkProgram(pg);
	if (!gl.getProgramParameter(pg, gl.LINK_STATUS)) return false;
	gl.useProgram(pg);

	const buf = gl.createBuffer();
	gl.bindBuffer(gl.ARRAY_BUFFER, buf);
	gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
	const loc = gl.getAttribLocation(pg, 'aPos');
	gl.enableVertexAttribArray(loc);
	gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
	const tex = gl.createTexture();
	gl.bindTexture(gl.TEXTURE_2D, tex);
	[gl.TEXTURE_WRAP_S, gl.TEXTURE_WRAP_T].forEach((k) => gl.texParameteri(gl.TEXTURE_2D, k, gl.CLAMP_TO_EDGE));
	gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
	gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
	const U = {};
	UNIFORMES.forEach((k) => (U[k] = gl.getUniformLocation(pg, k)));

	// En pantallas angostas las tarjetas son chicas: cuadros más pequeños y 30 por segundo cuidan batería y fluidez.
	const angosta = W.clientWidth < 810;
	const CELDA_W = angosta ? 240 : 320;
	const CELDA_H = angosta ? 180 : 240;
	// Atlas: un cuadro de cada video en una rejilla de 4 columnas.
	const N = Math.min(15, urls.length);
	const rws = Math.ceil(N / COLUMNAS);
	const atlas = document.createElement('canvas');
	atlas.width = COLUMNAS * CELDA_W;
	atlas.height = rws * CELDA_H;
	const ctx = atlas.getContext('2d');
	ctx.fillStyle = '#e9e7e2';
	ctx.fillRect(0, 0, atlas.width, atlas.height);
	const vids = [];
	for (let i = 0; i < N; i++) {
		const v = document.createElement('video');
		v.muted = true;
		v.loop = true;
		v.playsInline = true;
		v.setAttribute('playsinline', '');
		v.autoplay = true;
		v.preload = 'auto';
		v.src = urls[i];
		VH.appendChild(v);
		v.play?.().catch(() => {});
		vids.push(v);
	}

	const S = AJUSTES;
	const pos = [0.15, 0.55, 0.35, 0];
	const vel = [0, 0, 0, 0];
	const dirs = [-1, 1, -1];
	let drag = { on: false, r: 0, x: 0, start: 0, lx: 0, lt: 0, v: 0 };
	let raf = 0;
	let last = 0;
	let vis = true;
	let acc = 0;
	const dpr = Math.min(devicePixelRatio || 1, 1.5);
	let P = {};

	const dims = () => {
		const w = W.clientWidth;
		const h = W.clientHeight;
		const sm = w < 810;
		const k = sm ? 170 / 360 : 1;
		P = {
			w, h,
			cw: Math.max(24, Math.round(S.cardWidth * k)),
			chh: Math.max(24, Math.round(S.cardHeight * (sm ? 130 / 270 : 1))),
			gx: sm ? Math.round(S.cardGap * 0.6) : S.cardGap,
			gy: sm ? Math.round(S.rowGap * 0.6) : S.rowGap,
		};
		P.step = P.cw + P.gx;
		P.pitch = P.chh + P.gy;
		P.edge = Math.max(w / 2, 300);
	};
	const geo = () => {
		C.width = Math.round(W.clientWidth * dpr);
		C.height = Math.round(W.clientHeight * dpr);
		dims();
	};
	geo();
	new ResizeObserver(geo).observe(W);

	const actualizar = () => {
		for (let i = 0; i < N; i++) {
			const v = vids[i];
			if (v.readyState < 2) continue;
			const x = (i % COLUMNAS) * CELDA_W;
			const y = Math.floor(i / COLUMNAS) * CELDA_H;
			const vw = v.videoWidth;
			const vhh = v.videoHeight;
			const s = Math.max(CELDA_W / vw, CELDA_H / vhh);
			const sw = CELDA_W / s;
			const sh = CELDA_H / s;
			ctx.drawImage(v, (vw - sw) / 2, (vhh - sh) / 2, sw, sh, x, y, CELDA_W, CELDA_H);
		}
		gl.bindTexture(gl.TEXTURE_2D, tex);
		gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, atlas);
	};

	const dibujar = (tm) => {
		dims();
		const Wd = C.width;
		const Hd = C.height;
		gl.viewport(0, 0, Wd, Hd);
		gl.clearColor(0, 0, 0, 0);
		gl.clear(gl.COLOR_BUFFER_BIT);
		gl.uniform2f(U.uRes, Wd, Hd);
		gl.uniform2f(U.uCard, P.cw * dpr, P.chh * dpr);
		gl.uniform2f(U.uGrid, COLUMNAS, rws);
		gl.uniform4f(U.uPos, pos[0], pos[1], pos[2], 0);
		gl.uniform4f(U.uCnt, 5, 5, 5, 1);
		gl.uniform4f(U.uOff, 0, 5, 10, 0);
		gl.uniform1f(U.uRows, S.rows);
		gl.uniform1f(U.uPitch, P.pitch * dpr);
		gl.uniform1f(U.uStep, P.step * dpr);
		gl.uniform1f(U.uRadius, Math.min(S.radius, P.cw / 2, P.chh / 2) * dpr);
		gl.uniform1f(U.uBlur, S.blur * dpr);
		gl.uniform1f(U.uStretch, S.stretch / 100);
		gl.uniform1f(U.uDepth, S.depth / 100);
		gl.uniform1f(U.uCurve, S.curve / 100);
		gl.uniform1f(U.uSmear, S.smear / 100);
		gl.uniform1f(U.uRainbow, S.rainbow / 100);
		gl.uniform1f(U.uFade, Math.max(S.sideFade / 100, 1e-4));
		gl.uniform1f(U.uFadeY, Math.max(S.edgeFade / 100, 1e-4));
		gl.uniform1f(U.uTime, tm / 1e3);
		gl.uniform1f(U.uWobble, S.wobble / 100);
		gl.uniform1f(U.uEdge, P.edge * dpr);
		gl.uniform1f(U.uStart, Math.min(0.95, Math.max(0, S.sharp / 100)));
		gl.uniform1i(U.uTex, 0);
		gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
	};

	const bucle = (tm) => {
		raf = 0;
		if (!vis) return;
		if (angosta && last && tm - last < 32) {
			raf = requestAnimationFrame(bucle);
			return;
		}
		const dt = last ? Math.min(0.05, (tm - last) / 1e3) : 0;
		last = tm;
		const ease = 1 - Math.exp(-dt * 2.5);
		for (let r = 0; r < 3; r++) {
			if (drag.on && drag.r === r) continue;
			const tg = dirs[r] * S.speed / P.step;
			vel[r] += (tg - vel[r]) * ease;
			pos[r] += vel[r] * dt;
		}
		acc += dt;
		if (acc > 0.033) {
			acc = 0;
			actualizar();
		}
		dibujar(tm);
		raf = requestAnimationFrame(bucle);
	};
	new IntersectionObserver(([x]) => {
		vis = x.isIntersecting;
		// Fuera de pantalla no hace falta decodificar 15 videos a la vez (batería y tirones en móvil).
		vids.forEach((v) => (vis ? v.play?.().catch(() => {}) : v.pause?.()));
		if (vis && !raf) {
			last = 0;
			raf = requestAnimationFrame(bucle);
		}
	}).observe(W);

	// Arrastrar una fila la gira; al soltar conserva el impulso.
	const filaEn = (cy) => {
		const b = W.getBoundingClientRect();
		const y = cy - b.top - b.height / 2;
		return Math.min(S.rows - 1, Math.max(0, Math.floor(y / P.pitch + S.rows / 2)));
	};
	W.addEventListener('pointerdown', (ev) => {
		if (ev.button !== 0 || ev.target.closest('a,button')) return;
		const r = filaEn(ev.clientY);
		drag = { on: true, r, x: ev.clientX, start: pos[r], lx: ev.clientX, lt: performance.now(), v: 0 };
		W.setPointerCapture?.(ev.pointerId);
		W.style.cursor = 'grabbing';
	});
	W.addEventListener('pointermove', (ev) => {
		if (!drag.on) return;
		const now = performance.now();
		drag.v = drag.v * 0.4 + ((ev.clientX - drag.lx) / Math.max(1, now - drag.lt)) * 0.6;
		drag.lx = ev.clientX;
		drag.lt = now;
		pos[drag.r] = drag.start - (ev.clientX - drag.x) / P.step;
		W.dataset.fila = drag.r; // lo leen las pruebas
		W.dataset.posicion = pos[drag.r].toFixed(3);
	});
	const soltar = () => {
		if (!drag.on) return;
		const impulso = Math.max(-25, Math.min(25, (-drag.v * 1e3) / P.step));
		vel[drag.r] = performance.now() - drag.lt > 80 ? 0 : impulso;
		drag.on = false;
		W.style.cursor = 'grab';
	};
	W.addEventListener('pointerup', soltar);
	W.addEventListener('pointercancel', soltar);
	return true;
}
