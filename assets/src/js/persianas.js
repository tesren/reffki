// Persianas doradas del banner de Contacto, dibujadas en WebGL2. Es el componente GBlinds del diseño, sin React.
// Con "reducir movimiento" se dibuja un solo cuadro; sin WebGL2 no se dibuja nada y el banner queda como tarjeta oscura.
import { VERT, FRAG } from './persianas.glsl.js';

const COLORES = ['#f3e6c0', '#C8A96E', '#6b5226', '#120d06'];

const compilar = (gl, tipo, fuente) => {
	const sh = gl.createShader(tipo);
	gl.shaderSource(sh, fuente);
	gl.compileShader(sh);
	if (gl.getShaderParameter(sh, gl.COMPILE_STATUS)) return sh;
	console.warn(gl.getShaderInfoLog(sh));
	return null;
};
const hex = (h) => {
	const c = h.replace('#', '');
	return [parseInt(c.slice(0, 2), 16) / 255, parseInt(c.slice(2, 4), 16) / 255, parseInt(c.slice(4, 6), 16) / 255];
};

/** @returns {boolean} false si el navegador no puede dibujarlas */
export function iniciar(contenedor, canvas) {
	const gl = canvas.getContext('webgl2', { alpha: false, antialias: false, depth: false, stencil: false, premultipliedAlpha: false, preserveDrawingBuffer: true });
	if (!gl) return false;
	const vs = compilar(gl, gl.VERTEX_SHADER, VERT);
	const fs = compilar(gl, gl.FRAGMENT_SHADER, FRAG);
	if (!vs || !fs) return false;
	const pg = gl.createProgram();
	gl.attachShader(pg, vs);
	gl.attachShader(pg, fs);
	gl.linkProgram(pg);
	if (!gl.getProgramParameter(pg, gl.LINK_STATUS)) return false;

	const u = {};
	const n = gl.getProgramParameter(pg, gl.ACTIVE_UNIFORMS);
	for (let i = 0; i < n; i++) {
		const nombre = gl.getActiveUniform(pg, i).name.replace(/\[0\]$/, '');
		u[nombre] = gl.getUniformLocation(pg, nombre);
	}
	const vao = gl.createVertexArray();
	const cs = COLORES.slice(0, 8);
	const planos = new Float32Array(24);
	for (let i = 0; i < 8; i++) planos.set(hex(cs[Math.min(i, cs.length - 1)]), i * 3);

	const reducir = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
	const vista = { w: 1, h: 1, r: 1 };
	const puntero = { x: 0, y: 0, dentro: false };
	const luz = { x: 0, y: 0, vx: 0, vy: 0, tx: 0, ty: 0, lista: false };
	const ondas = new Float32Array(16);
	let wi = 0;
	let hover = 0;
	let tiempo = 0;
	let vaiven = 0;
	let grano = 0;
	let intro = reducir ? 1 : 0;
	let raf = 0;
	let ultimo = 0;
	let visible = true;

	const dibujar = () => {
		gl.viewport(0, 0, canvas.width, canvas.height);
		gl.useProgram(pg);
		gl.bindVertexArray(vao);
		gl.uniform2f(u.uResolution, canvas.width, canvas.height);
		gl.uniform1f(u.uTime, tiempo);
		gl.uniform2f(u.uMouse, luz.x * vista.r, (vista.h - luz.y) * vista.r);
		gl.uniform1f(u.uAngle, (20 * Math.PI) / 180);
		gl.uniform1f(u.uNoise, 0.3);
		gl.uniform1f(u.uBlindCount, Math.max(1, Math.min(16, Math.floor(vista.w / 60))));
		gl.uniform1f(u.uSpotlightRadius, 0.5);
		gl.uniform1f(u.uSpotlightSoftness, 1);
		gl.uniform1f(u.uSpotlightOpacity, 1);
		gl.uniform3fv(u.uColors, planos);
		gl.uniform1i(u.uColorCount, Math.max(2, cs.length));
		gl.uniform1f(u.uShine, 0.4);
		gl.uniform1f(u.uRelief, 0.5);
		gl.uniform1f(u.uGlow, 0.4);
		gl.uniform1f(u.uSway, reducir ? 0 : 0.35);
		gl.uniform1f(u.uSwayTime, vaiven);
		gl.uniform1f(u.uHover, hover * 0.6);
		gl.uniform4fv(u.uWaves, ondas);
		gl.uniform1f(u.uIntro, intro);
		gl.uniform1f(u.uGrainTime, grano);
		gl.uniform3fv(u.uLightColor, [1, 1, 1]);
		gl.drawArrays(gl.TRIANGLES, 0, 3);
		gl.bindVertexArray(null);
	};
	const despertar = () => {
		if (!raf && visible && !document.hidden) {
			ultimo = 0;
			raf = requestAnimationFrame(cuadro);
		}
	};
	const ajustar = () => {
		vista.w = Math.max(1, contenedor.clientWidth);
		vista.h = Math.max(1, contenedor.clientHeight);
		vista.r = Math.min(window.devicePixelRatio || 1, 2);
		canvas.width = Math.round(vista.w * vista.r);
		canvas.height = Math.round(vista.h * vista.r);
		if (!luz.lista) {
			luz.lista = true;
			luz.x = luz.tx = vista.w / 2;
			luz.y = luz.ty = vista.h / 2;
		}
		dibujar();
		despertar();
	};
	const cuadro = (ahora) => {
		raf = 0;
		if (!visible || document.hidden) return;
		const dt = ultimo ? Math.min(Math.max((ahora - ultimo) / 1e3, 0.001), 0.05) : 1 / 60;
		ultimo = ahora;
		tiempo += dt;
		if (!reducir) vaiven += dt;
		grano = Math.floor(tiempo * 24) * 17.13;
		if (intro < 1) intro = Math.min(1, intro + dt / 1.8);
		hover += ((puntero.dentro ? 1 : 0) - hover) * (1 - Math.exp(-dt / 0.35));
		if (puntero.dentro) {
			luz.tx = puntero.x;
			luz.ty = puntero.y;
		} else if (!reducir) {
			luz.tx = vista.w * (0.5 + 0.22 * Math.sin(vaiven * 0.23) + 0.05 * Math.sin(vaiven * 0.61 + 1.3));
			luz.ty = vista.h * (0.5 + 0.16 * Math.sin(vaiven * 0.31 + 0.7) + 0.04 * Math.sin(vaiven * 0.83));
		}
		const om = 2.4 / 0.15;
		const k = om * om;
		const c = 2 * om;
		const pasos = Math.max(1, Math.ceil(dt / 0.008));
		const h = dt / pasos;
		for (let i = 0; i < pasos; i++) {
			luz.vx += (k * (luz.tx - luz.x) - c * luz.vx) * h;
			luz.vy += (k * (luz.ty - luz.y) - c * luz.vy) * h;
			luz.x += luz.vx * h;
			luz.y += luz.vy * h;
		}
		for (let i = 0; i < 4; i++) if (ondas[i * 4 + 3] > 0 && tiempo - ondas[i * 4 + 2] > 1.6) ondas[i * 4 + 3] = 0;
		dibujar();
		if (!reducir || intro < 1 || Math.abs(luz.vx) + Math.abs(luz.vy) > 0.05) raf = requestAnimationFrame(cuadro);
	};
	const lugar = (e) => {
		const r = contenedor.getBoundingClientRect();
		const x = e.clientX - r.left;
		const y = e.clientY - r.top;
		return { x, y, dentro: x >= 0 && y >= 0 && x <= r.width && y <= r.height };
	};
	window.addEventListener('pointermove', (e) => {
		const q = lugar(e);
		puntero.x = q.x;
		puntero.y = q.y;
		puntero.dentro = q.dentro;
		if (q.dentro) despertar();
	}, { passive: true });
	window.addEventListener('pointerdown', (e) => {
		const q = lugar(e);
		if (!q.dentro || reducir) return;
		const o = wi * 4;
		ondas[o] = q.x * vista.r;
		ondas[o + 1] = (vista.h - q.y) * vista.r;
		ondas[o + 2] = tiempo;
		ondas[o + 3] = 1;
		wi = (wi + 1) % 4;
		despertar();
	}, { passive: true });
	document.addEventListener('visibilitychange', () => { ultimo = 0; despertar(); });
	new ResizeObserver(ajustar).observe(contenedor);
	new IntersectionObserver((es) => {
		visible = es.some((x) => x.isIntersecting);
		if (visible) despertar();
	}).observe(contenedor);
	ajustar();
	return true;
}

export function init() {
	const banner = document.querySelector('[data-persianas]');
	if (banner) iniciar(banner.firstElementChild, banner.querySelector('canvas'));
}
