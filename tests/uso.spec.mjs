// Uso: lo que hace el sitio cuando alguien lo usa. Escritorio salvo lo marcado @movil.
import fs from 'node:fs';
import { execFileSync } from 'node:child_process';
import { test, expect } from './helpers/test.mjs';
import { abrir, openBoth, openRuta, REF, WP } from './helpers/pixel.mjs';
import { AJUSTES } from '../assets/src/js/carrusel-hero.js';

const LOG = '/Applications/MAMP/htdocs/wordpress-reffki-films/wp-content/uploads/reffki-correo.log'; // el mu-plugin local anota aquí lo que no envía
const correos = () => (fs.existsSync(LOG) ? fs.readFileSync(LOG, 'utf8').trim().split('\n').filter(Boolean).map((l) => JSON.parse(l)) : []);
const php = (archivo, ...args) => execFileSync('tools/php.sh', [`tests/php/${archivo}.php`, ...args], { encoding: 'utf8' }).trim();
const video = (accion) => JSON.parse(php('video-prueba', accion).split('\n').at(-1));
const desborde = (p) => p.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
test.describe.configure({ mode: 'serial' });
test.beforeAll(() => { php('galeria-prueba', 'restaurar'); video('limpiar'); php('entrada-prueba', 'borrar'); php('pagina-prueba', 'borrar'); });
test.afterAll(() => { php('galeria-prueba', 'restaurar'); video('limpiar'); php('entrada-prueba', 'borrar'); php('pagina-prueba', 'borrar'); });

// ───────── Carga y sin JavaScript ─────────
test('Inicio carga limpio: fuentes locales, sin errores ni 404, y sin JavaScript todo se ve', async ({ page, browser, viewport }) => {
  const externas = [], rotas = [], errores = [];
  page.on('request', (r) => /fonts\.(googleapis|gstatic)\.com/.test(r.url()) && externas.push(r.url()));
  page.on('response', (r) => r.status() >= 400 && rotas.push(`${r.status()} ${r.url()}`));
  page.on('console', (m) => m.type() === 'error' && errores.push(m.text()));
  page.on('pageerror', (e) => errores.push(e.message));
  await page.goto('./', { waitUntil: 'load' });
  await page.evaluate(() => document.fonts.ready);
  await expect(page.locator('body')).toHaveCSS('background-color', 'rgb(246, 246, 244)');
  for (const f of ['600 16px "Inter Tight"', '400 16px "Instrument Serif"']) expect(await page.evaluate(async (d) => (await document.fonts.load(d)).length, f), f).toBeGreaterThan(0);
  expect([externas, rotas, errores]).toEqual([[], [], []]);
  const sinJs = await abrir(browser, viewport, WP, { javaScriptEnabled: false });
  const invisibles = await sinJs.evaluate(() => [...document.querySelectorAll('main h1, main h2, main h3, main p, main img, footer a')]
    .filter((e) => !e.closest('[aria-hidden="true"]:not([data-hero-carrusel]), .rk-cue-w, [hidden], template, .screen-reader-response, .wpcf7-response-output'))
    .filter((e) => { let o = 1; for (let n = e; n; n = n.parentElement) o *= Number(getComputedStyle(n).opacity); const r = e.getBoundingClientRect(); return o < 0.3 || !r.width || !r.height || getComputedStyle(e).visibility === 'hidden'; })
    .map((e) => `${e.tagName} ${e.textContent.trim().slice(0, 30)}`));
  expect(invisibles).toEqual([]);
  await expect(sinJs.locator('.rk-rs-f video')).toHaveAttribute('controls', '');
  await expect(sinJs.locator('[data-px="respaldo"] img').first()).toBeVisible();
  await expect(sinJs.locator('#contacto-home h2')).toBeVisible();
});

// ───────── Hero y menú ─────────
test('hero: shader y valores del diseño; arrastrar gira solo la fila tocada; la rueda baja la página; la flecha lleva a la siguiente sección', async ({ browser, viewport }) => {
  const ref = fs.readFileSync('docs/design-reference/index.html', 'utf8');
  const literal = ref.match(/var EGH_DEF=(\{[^}]*\})/)[1].replace(/!0/g, 'true').replace(/!1/g, 'false').replace(/([A-Za-z]+):/g, '"$1":');
  expect(AJUSTES).toEqual(JSON.parse(literal));
  const contexto = await browser.newContext({ viewport });
  await contexto.addInitScript(() => addEventListener('DOMContentLoaded', () => document.head.insertAdjacentHTML('beforeend', '<style>body{min-height:5000px}</style>')));
  const wp = await contexto.newPage();
  await wp.goto(WP);
  await wp.waitForTimeout(1500);
  const { width, height } = viewport;
  const paso = AJUSTES.cardWidth + AJUSTES.cardGap, pitch = AJUSTES.cardHeight + AJUSTES.rowGap;
  const lienzo = wp.locator('[data-px="carrusel"]');
  const x = Math.round(width * 0.2); // a un lado de la cápsula del menú
  for (const fila of [0, 2]) {
    const y = height / 2 + (fila - 1) * pitch + (fila === 0 ? 1 : -1) * pitch * 0.25;
    await wp.mouse.move(x, y); await wp.mouse.down(); await wp.mouse.move(x + 40, y, { steps: 4 });
    const antes = Number(await lienzo.getAttribute('data-posicion'));
    await wp.mouse.move(x + 40 + paso, y, { steps: 8 });
    const despues = Number(await lienzo.getAttribute('data-posicion'));
    await wp.mouse.up();
    expect(await lienzo.getAttribute('data-fila')).toBe(String(fila));
    expect(antes - despues, `fila ${fila}: un paso de tarjeta mueve la fila una posición`).toBeCloseTo(1, 1);
  }
  await wp.mouse.move(width / 2, height / 2);
  await wp.mouse.wheel(0, 300);
  await expect.poll(() => wp.evaluate(() => scrollY)).toBeGreaterThan(0);
  await wp.evaluate(() => scrollTo({ top: 0, behavior: 'instant' }));
  await wp.locator('.rk-cue').click();
  await expect.poll(() => wp.evaluate(() => scrollY)).toBeGreaterThan(height * 0.5);
});

test('hero: sin WebGL aparece una rejilla fija de 15 imágenes, y con «reducir movimiento» no se piden videos', async ({ browser, viewport }) => {
  const contexto = await browser.newContext({ viewport });
  await contexto.addInitScript(() => { const o = HTMLCanvasElement.prototype.getContext; HTMLCanvasElement.prototype.getContext = function (t, ...r) { return /webgl/.test(t) ? null : o.call(this, t, ...r); }; });
  const wp = await contexto.newPage();
  await wp.goto(WP);
  await wp.waitForTimeout(2500);
  await expect(wp.locator('[data-px="respaldo"] img')).toHaveCount(15);
  expect(await wp.locator('[data-px="respaldo"] img').evaluateAll((l) => l.filter((i) => !i.complete || !i.naturalWidth).length)).toBe(0);
  expect(await wp.locator('[data-px="carrusel"] video').count()).toBe(0);
  const quieto = await browser.newContext({ viewport, reducedMotion: 'reduce' });
  const p = await quieto.newPage();
  const pedidos = [];
  p.on('request', (r) => r.url().endsWith('.mp4') && pedidos.push(r.url()));
  await p.goto(WP);
  await p.waitForTimeout(2500);
  await expect(p.locator('[data-px="carrusel"]')).toBeHidden();
  await expect(p.locator('[data-px="hero-cta"]')).toBeVisible();
  expect(pedidos).toEqual([]);
});

test('menú Servicios @movil: despliega las verticales, se cierra con Escape, clic fuera y Tab; sin JavaScript es un enlace', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, WP);
  const boton = wp.locator('header .svn .gn-link'), menu = wp.locator('header .svn-m');
  await expect(menu.locator('a')).toHaveText(['Real Estate', 'Turismo', 'Storytelling', 'Servicios de producción', 'Fotografía fija']);
  expect(await menu.locator('a').evaluateAll((l) => l.map((a) => a.getAttribute('href').replace(/^.*wordpress-reffki-films\//, '')))).toEqual(['servicios/real-estate/', 'servicios/turismo/', 'servicios/storytelling/', 'servicios/produccion/', 'fotografia/']);
  await expect(menu).not.toHaveAttribute('role', 'menu');
  await boton.focus(); await wp.keyboard.press('Enter');
  await expect(menu).toBeVisible(); await expect(boton).toHaveAttribute('aria-expanded', 'true');
  await wp.keyboard.press('Escape');
  await expect(menu).toBeHidden();
  await boton.click(); await wp.mouse.click(5, viewport.height - 5);
  await expect(menu).toBeHidden();
  await boton.focus(); await wp.keyboard.press('Enter');
  for (let i = 0; i < 6; i++) await wp.keyboard.press('Tab');
  await expect(wp.locator('header .svn')).not.toHaveClass(/\bon\b/);
  expect(await desborde(wp)).toBe(0);
  const sinJs = await abrir(browser, viewport, WP, { javaScriptEnabled: false });
  await expect(sinJs.locator('header .svn a.gn-link')).toHaveAttribute('href', WP + 'servicios/');
});

// ───────── Video de Inicio ─────────
test('video de Inicio: sin nada, o con un archivo borrado, perdido o que no es MP4, se usa el del tema; con un MP4 propio, ese', () => {
  const tema = /\/assets\/media\/inicio\.mp4$/;
  expect(video('limpiar').src).toMatch(tema);
  const propio = video('mp4');
  expect(propio.src).toMatch(/prueba-reffki\.mp4$/);
  expect(propio.poster).toBe('');
  expect(video('poster').poster).toMatch(/prueba-reffki-poster/);
  expect(video('borrar-adjunto').src).toMatch(tema);
  expect(video('sin-archivo').src).toMatch(tema);
  expect(video('mov').src).toMatch(tema);
  const avisos = video('avisos-mov');
  expect(avisos.avisos).toContain('no es un MP4');
  expect(video('avisos-pesado').avisos).toMatch(/pesa 26[,.]0 MB/);
  const bien = video('avisos-ok');
  expect([bien.avisos, bien.cajas_en_portada, bien.cajas_en_otra]).toEqual(['', 1, 0]);
});

test('reproductor: no se pide hasta acercarse, arranca mudo, y tiene controles, atajos y foco que respetan lo nativo', async ({ browser, viewport }) => {
  const MARCO = '.rk-rs-f';
  const contexto = await browser.newContext({ viewport });
  const wp = await contexto.newPage();
  const pedidos = [];
  wp.on('request', (r) => r.url().endsWith('/inicio.mp4') && pedidos.push(r.url()));
  await wp.goto(WP);
  await wp.waitForTimeout(2500);
  expect(pedidos, 'al cargar no se pide').toEqual([]);
  await wp.locator(MARCO).evaluate((e) => e.scrollIntoView({ block: 'center', behavior: 'instant' }));
  const estado = () => wp.locator(`${MARCO} video`).evaluate((v) => ({ pausado: v.paused, mudo: v.muted, t: v.currentTime, d: v.duration || 0, vol: v.volume }));
  await expect.poll(async () => (await estado()).pausado).toBe(false);
  await expect(wp.locator(`${MARCO} video`)).toHaveAttribute('playsinline', '');
  expect((await estado()).mudo).toBe(true);
  await expect.poll(async () => (await estado()).d).toBeGreaterThan(10);
  // Pasado un rato, los controles se ocultan y ya no se pueden pulsar; el foco de teclado los trae de vuelta.
  await wp.mouse.move(2, 2);
  await expect(wp.locator('.rk-vp-ui')).toHaveCSS('opacity', '0', { timeout: 6000 });
  await expect(wp.locator('.rk-vp-ui')).toHaveCSS('pointer-events', 'none');
  await wp.locator(MARCO).focus(); await wp.keyboard.press('Tab');
  await expect(wp.locator('.rk-vp-ui')).toHaveCSS('opacity', '1');
  // Controles con el ratón.
  const caja = await wp.locator(MARCO).boundingBox();
  await wp.mouse.move(caja.x + caja.width / 2, caja.y + caja.height * 0.3);
  const sonido = wp.locator('[data-accion="sonido"]'), reproducir = wp.locator('.rk-vp-ui [data-accion="reproducir"]');
  await sonido.click(); await wp.waitForTimeout(300);
  expect((await estado()).mudo).toBe(false);
  await reproducir.click();
  await expect(reproducir).toHaveAttribute('aria-label', 'Reproducir');
  const t0 = (await estado()).t;
  await wp.locator('[data-accion="adelante"]').click();
  expect((await estado()).t - t0).toBeCloseTo(10, 0);
  await wp.locator('[data-linea]').fill('30');
  expect((await estado()).t).toBeCloseTo(30, 0);
  // Atajos: Espacio sobre un botón lo pulsa (no pausa), las flechas sobre el volumen no saltan 10 s, Ctrl+F sigue siendo del navegador.
  await sonido.focus();
  const antes = await estado();
  await wp.keyboard.press('Space');
  expect((await estado()).mudo).not.toBe(antes.mudo);
  await wp.locator('[data-volumen]').focus();
  const t1 = (await estado()).t;
  await wp.keyboard.press('ArrowRight');
  expect(Math.abs((await estado()).t - t1)).toBeLessThan(2);
  await wp.locator(MARCO).focus();
  await wp.keyboard.press('k');
  await wp.keyboard.press('ArrowRight');
  expect((await estado()).t - t1).toBeGreaterThan(8);
  expect(await wp.evaluate(() => { const e = new KeyboardEvent('keydown', { key: 'f', ctrlKey: true, bubbles: true, cancelable: true }); document.activeElement.dispatchEvent(e); return e.defaultPrevented; })).toBe(false);
  const quieto = await browser.newContext({ viewport, reducedMotion: 'reduce' });
  const q = await quieto.newPage();
  await q.goto(WP);
  await q.locator(MARCO).evaluate((e) => e.scrollIntoView({ block: 'center', behavior: 'instant' }));
  await q.waitForTimeout(1500);
  expect((await q.locator(`${MARCO} video`).evaluate((v) => v.paused))).toBe(true);
});

// ───────── «Cuéntanos tu proyecto» (formulario de Inicio) ─────────
const F = '#contacto-home';
const llenar = async (page, nombre = 'Ana Prueba', contacto = 'ana@example.com') => {
  await page.locator(`${F} .stf-chip`).nth(1).click();
  await page.locator(`${F} input[name="reffki_nombre"]`).fill(nombre);
  await page.locator(`${F} input[name="reffki_contacto"]`).fill(contacto);
};

test('Inicio, formulario @movil: «Enviar» exige tipo, nombre y contacto; al enviar sale el correo y el agradecimiento recibe el foco; «Enviar otro» restablece', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, WP);
  const enviar = wp.locator(`${F} .stf-send`);
  await expect(enviar).toBeDisabled();
  await wp.locator(`${F} .stf-chip`).first().click();
  await wp.locator(`${F} .stf-chip`).nth(2).click();
  await expect(wp.locator(`${F} input[name="reffki_tipo"]`)).toHaveValue('Turismo');
  await wp.locator(`${F} input[name="reffki_nombre"]`).fill('   ');
  await wp.locator(`${F} input[name="reffki_contacto"]`).fill('ana@example.com');
  await expect(enviar, 'espacios no cuentan').toBeDisabled();
  await llenar(wp);
  const antes = correos().length;
  await enviar.click();
  await expect(wp.locator(`${F} .stf-ok[role="status"] p`)).toHaveText('¡Gracias, Ana Prueba! Te escribimos muy pronto.');
  await expect(wp.locator(`${F} .stf-ok`)).toBeFocused();
  const nuevo = correos().slice(antes);
  expect(nuevo).toHaveLength(1);
  expect(nuevo[0].to).toEqual(['info@reffki.com']);
  for (const linea of ['Tipo: Real estate', 'Nombre: Ana Prueba', 'Contacto: ana@example.com']) expect(nuevo[0].message).toContain(linea);
  await wp.getByRole('button', { name: 'Enviar otro' }).click();
  await expect(wp.locator(`${F} input[name="reffki_nombre"]`)).toHaveValue('');
  await expect(wp.locator(`${F} .stf-chip[aria-pressed="true"]`)).toHaveCount(0);
  expect(await desborde(wp)).toBe(0);
});

test('Inicio, formulario: contacto inválido, correo que falla y campo trampa no mandan nada; con una falla se conserva lo escrito', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, WP);
  await llenar(wp, 'Ana', '1234');
  await wp.locator(`${F} .stf-send`).click();
  const tip = wp.locator(`${F} .wpcf7-not-valid-tip`);
  await expect(tip).toHaveText('Déjanos un WhatsApp o correo válido.');
  const [t, c] = await Promise.all([tip.boundingBox(), wp.locator(`${F} input[name="reffki_contacto"]`).boundingBox()]);
  expect(t.x, 'el aviso sale bajo su campo').toBeGreaterThanOrEqual(c.x - 1);
  await wp.locator(`${F} input[name="reffki_contacto"]`).fill('ana@example.com');
  await wp.locator(`${F} input[name="reffki_nombre"]`).fill('Falla [simular-falla]');
  await wp.locator(`${F} .stf-send`).click();
  await expect(wp.locator(`${F} .wpcf7-response-output`)).toContainText('No pudimos enviar');
  await expect(wp.locator(`${F} input[name="reffki_nombre"]`)).toHaveValue('Falla [simular-falla]');
  await expect(wp.locator(`${F} .stf-ok`)).toHaveCount(0);
  await wp.locator(`${F} input[name="reffki_nombre"]`).fill('Ana');
  const antesTrampa = correos().length; // el intento que falló también queda anotado
  await wp.locator(`${F} input[name="reffki_web"]`).evaluate((i) => { i.value = 'soy un robot'; });
  await expect(wp.locator(`${F} .cf7apps-honeypot-wrap`)).toHaveAttribute('aria-hidden', 'true');
  await wp.locator(`${F} .stf-send`).click();
  await wp.waitForTimeout(1200);
  expect(correos().length).toBe(antesTrampa);
});

test('Inicio, formulario sin JavaScript: el botón está activo, el correo sale y se da las gracias; con falla conserva lo escrito', async ({ browser, viewport }) => {
  const enviar = async (nombre) => {
    const wp = await abrir(browser, viewport, WP, { javaScriptEnabled: false });
    await expect(wp.locator(`${F} .stf-send`)).toBeEnabled();
    await wp.locator(`${F} input[name="reffki_nombre"]`).fill(nombre);
    await wp.locator(`${F} input[name="reffki_contacto"]`).fill('ana@example.com');
    const [r] = await Promise.all([wp.waitForNavigation({ waitUntil: 'domcontentloaded' }), wp.locator(`${F} .stf-send`).click()]);
    expect(r.status()).toBe(200);
    return wp;
  };
  const antes = correos().length;
  await expect((await enviar('Ana Sin JS')).locator(`${F} .stf-ok[role="status"]`)).toContainText('¡Gracias, Ana Sin JS! Te escribimos muy pronto.');
  expect(correos().length).toBe(antes + 1);
  const falla = await enviar('Sin JS [simular-falla]');
  await expect(falla.locator(`${F} .wpcf7-response-output`)).toContainText('No pudimos enviar');
  await expect(falla.locator(`${F} input[name="reffki_nombre"]`)).toHaveValue('Sin JS [simular-falla]');
});

test('formularios: el servidor rechaza datos manipulados (arreglos, apóstrofos) sin avisos de PHP ni correo', async ({ playwright }) => {
  const api = await playwright.request.newContext();
  const antes = correos().length;
  const r = await api.post(WP + 'wp-json/contact-form-7/v1/contact-forms/21/feedback', { multipart: { _wpcf7_unit_tag: 'wpcf7-f21-p1-o1', 'reffki_nombre[]': 'a', 'reffki_contacto[]': 'x', reffki_mensaje: 'hola' } });
  const cuerpo = await r.text();
  expect(cuerpo).not.toMatch(/Warning|Notice|Deprecated|Array to string/);
  const datos = JSON.parse(cuerpo.slice(cuerpo.indexOf('{')));
  expect(datos.status).toBe('validation_failed');
  const apostrofo = await (await api.post(WP + 'wp-json/contact-form-7/v1/contact-forms/21/feedback', { multipart: { _wpcf7_unit_tag: 'wpcf7-f21-p1-o1', reffki_nombre: "'", reffki_contacto: 'a@b.co' } })).json();
  expect(apostrofo.invalid_fields.map((c) => c.field)).toContain('reffki_nombre');
  expect(correos().length).toBe(antes);
});

test('Inicio: copiar el correo lo deja en el portapapeles y lo anota a mano', async ({ browser, viewport }) => {
  const contexto = await browser.newContext({ viewport, permissions: ['clipboard-read', 'clipboard-write'] });
  const wp = await contexto.newPage();
  await wp.goto(WP);
  await wp.waitForTimeout(1200);
  const copiar = wp.locator(`${F} [data-copiar]`);
  await copiar.scrollIntoViewIfNeeded();
  await expect(copiar).toHaveAccessibleName(/Copiar correo.*info@reffki\.com/);
  await copiar.click();
  expect(await wp.evaluate(() => navigator.clipboard.readText())).toBe('info@reffki.com');
  await expect(wp.locator(`${F} .stf-cap-copied svg`)).toHaveCount(1);
  await expect(wp.locator(`${F} .stf-sr[role="status"]`)).toHaveText('Correo copiado');
});

// ───────── Contacto ─────────
const AGENDA = 'dialog[data-ventana-agenda]';
test('Contacto, agenda @movil: se abre con el botón o con #agenda; Escape, × y clic fuera la cierran; Atrás también; el foco y el scroll se restauran; Cal.com solo se pide al abrirla, una vez', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, `${WP}contacto/`);
  expect(wp.cal).toEqual([]); // nada de Cal.com hasta que alguien abre la ventana
  const abrirVentana = async () => { await wp.locator('.fcb-primary').click(); await expect(wp.locator(AGENDA)).toBeVisible(); await wp.waitForTimeout(500); };
  await abrirVentana();
  expect(await wp.evaluate(() => document.body.style.overflow)).toBe('hidden');
  await expect(wp.locator(AGENDA)).toHaveAccessibleName('Agenda una llamada de 15 minutos');
  await expect.poll(() => wp.cal.length).toBe(1);
  expect(wp.cal[0]).toBe('https://cal.com/reffki-films-a1w8hr/15min?embed=true&layout=month_view&theme=light');
  await expect(wp.frameLocator('[data-agenda-marco]').getByText('Calendario de prueba')).toBeVisible();
  await wp.keyboard.press('Escape');
  await expect(wp.locator(AGENDA)).toBeHidden();
  await expect.poll(() => wp.evaluate(() => document.body.style.overflow)).toBe('');
  await expect(wp.locator('.fcb-primary')).toBeFocused();
  await abrirVentana(); await wp.getByRole('button', { name: 'Cerrar' }).click(); await expect(wp.locator(AGENDA)).toBeHidden();
  await abrirVentana(); await wp.mouse.click(4, 4); await expect(wp.locator(AGENDA)).toBeHidden();
  await abrirVentana(); await wp.locator('#cal-sec').click({ position: { x: 20, y: 80 } }); await expect(wp.locator(AGENDA)).toBeVisible();
  await wp.keyboard.press('Escape');
  // Por enlace: /contacto/#agenda abre al cargar, al cerrar ya no vuelve al recargar, y Atrás la cierra.
  const por = await abrir(browser, viewport, `${WP}contacto/#agenda`);
  await expect(por.locator(AGENDA)).toBeVisible();
  await por.keyboard.press('Escape');
  await expect.poll(() => por.evaluate(() => location.hash)).toBe('');
  await expect(por.locator('.fcb-primary')).toBeFocused();
  await por.reload(); await por.waitForTimeout(600);
  await expect(por.locator(AGENDA)).toBeHidden();
  await por.evaluate(() => { location.hash = 'agenda'; });
  await expect(por.locator(AGENDA)).toBeVisible();
  await por.goBack();
  await expect(por.locator(AGENDA)).toBeHidden();
  expect(wp.cal).toHaveLength(1); // abrirla varias veces no vuelve a pedir el calendario
});

test('Contacto, formulario: validaciones con sus mensajes, envío real con ventana de recibido, botones de interés con teclado y preguntas en acordeón', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, `${WP}contacto/`);
  const f = 'form.rf-form';
  const antes = correos().length;
  await wp.locator(`${f} button[type="submit"]`).click();
  await expect(wp.locator(`${f} .wpcf7-not-valid-tip`)).toHaveText(['Escribe tu nombre.', 'Déjanos un WhatsApp o correo válido.']);
  await wp.locator('#contacto-name').fill('Ana');
  await wp.locator('#contacto-contact').fill('1234');
  await wp.locator(`${f} button[type="submit"]`).click();
  await expect(wp.locator(`${f} .wpcf7-not-valid-tip`)).toHaveText(['Déjanos un WhatsApp o correo válido.']);
  await wp.locator('#contacto-contact').fill('ana@example.com');
  const chip = wp.locator('[data-intereses] [role="radio"]').nth(1);
  await chip.focus(); await wp.keyboard.press('Enter');
  await expect(chip).toHaveAttribute('aria-checked', 'true');
  await wp.keyboard.press('Space');
  await expect(chip).toHaveAttribute('aria-checked', 'false');
  await chip.click();
  await wp.locator('#contacto-goal').fill('Un video de mi hotel.');
  await wp.locator(`${f} button[type="submit"]`).click();
  const ventana = wp.locator('div[role="dialog"]');
  await expect(ventana).toContainText('Recibido.');
  await expect(ventana).toHaveAccessibleName('Recibido.');
  await wp.keyboard.press('Tab');
  await expect(wp.getByRole('button', { name: 'OK' })).toBeFocused();
  const nuevos = correos().slice(antes);
  expect(nuevos).toHaveLength(1);
  expect(nuevos[0].message).toContain('Real estate');
  expect(nuevos[0].message).toContain('Un video de mi hotel.');
  await wp.getByRole('button', { name: 'OK' }).click();
  await expect(ventana).toHaveCount(0);
  await expect(wp.locator('#contacto-name')).toHaveValue('');
  const botones = wp.locator('.svf-b');
  await expect(botones).toHaveCount(6);
  await botones.nth(0).click();
  await botones.nth(2).click();
  await expect(botones.nth(0)).toHaveAttribute('aria-expanded', 'false');
  await expect(wp.locator('.svf-a:visible')).toHaveCount(1);
});

test('Contacto: sin JavaScript no hay agenda, queda WhatsApp, y el formulario envía; el banner cae a una tarjeta oscura sin WebGL2', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, `${WP}contacto/`, { javaScriptEnabled: false });
  const antes = correos().length;
  await expect(wp.locator(AGENDA)).toBeHidden();
  await expect(wp.locator('.fcb-primary')).toBeHidden();
  await expect(wp.locator('.fcb-secondary')).toHaveAttribute('href', /^https:\/\/wa\.me\/523221100006/);
  await wp.locator('#contacto-name').fill('Ana Sin JS');
  await wp.locator('#contacto-contact').fill('ana@example.com');
  await Promise.all([wp.waitForNavigation({ waitUntil: 'domcontentloaded' }), wp.locator('form.rf-form button[type="submit"]').click()]);
  await expect(wp.getByText('Gracias. Te escribimos muy pronto.')).toBeVisible();
  expect(correos().length).toBe(antes + 1);
  const contexto = await browser.newContext({ viewport });
  await contexto.addInitScript(() => { const o = HTMLCanvasElement.prototype.getContext; HTMLCanvasElement.prototype.getContext = function (t, ...r) { return /webgl/.test(t) ? null : o.call(this, t, ...r); }; });
  const sin = await contexto.newPage();
  await sin.goto(`${WP}contacto/`);
  await sin.waitForTimeout(1200);
  expect(await sin.locator('.fcb-banner').evaluate((e) => getComputedStyle(e).backgroundColor)).toBe('rgb(11, 10, 8)');
  await expect(sin.locator('.fcb-heading')).toBeVisible();
});

test('persianas: el shader del banner de Contacto es el del diseño', () => {
  const modulo = fs.readFileSync('assets/src/js/persianas.glsl.js', 'utf8'), html = fs.readFileSync('docs/design-reference/index.html', 'utf8');
  const de = (texto, marca, fin) => { const a = texto.indexOf(marca) + marca.length; return texto.slice(a, texto.indexOf(fin, a)); };
  expect(de(modulo, 'FRAG = `', '`;')).toBe(de(html, 'F=`', '`;'));
  expect(de(modulo, 'VERT = `', '`;')).toBe(de(html, 'V=`', '`,F='));
});

// ───────── Páginas con contenido propio ─────────
test('Servicios: las pestañas cambian el texto y se operan con flechas; Proyectos: los filtros y la ventana de video son los del diseño', async ({ browser, viewport }) => {
  const wp = await abrir(browser, viewport, WP + 'servicios/');
  const pestanas = wp.locator('[role="tab"]');
  await pestanas.nth(1).click();
  await expect(wp.locator('.svh-p')).toContainText('Fotografía fija con el mismo criterio de nuestro cine');
  await pestanas.nth(1).focus(); await wp.keyboard.press('ArrowLeft');
  await expect(pestanas.nth(0)).toHaveAttribute('aria-selected', 'true');
  await wp.keyboard.press('ArrowRight'); await wp.keyboard.press('Home');
  await expect(pestanas.nth(0)).toBeFocused();
  const { ref, wp: pr } = await openRuta(browser, viewport, 'proyectos');
  const visibles = (p) => p.locator('main .grid > div:visible h3').allTextContents();
  for (const [i, filtro] of ['todos', 'retratos', 'marcas', 'lugares', 'experiencias'].entries()) {
    await Promise.all([ref, pr].map((p) => p.locator('[role="tab"]').nth(i).click()));
    await pr.waitForTimeout(900);
    expect(await visibles(pr), filtro).toEqual(await visibles(ref));
  }
  await Promise.all([ref, pr].map((p) => p.locator('[role="tab"]').first().click()));
  await Promise.all([ref, pr].map((p) => p.getByRole('button', { name: 'Ver proyecto: Casa Jaguar' }).click()));
  await pr.waitForTimeout(900);
  expect(await pr.locator('[role="dialog"] h3').textContent()).toBe(await ref.locator('[role="dialog"] h3').textContent());
  await expect(pr.locator('[role="dialog"] [data-campo="enlace"]')).toHaveAttribute('href', await ref.locator('[role="dialog"] a[href*="drive.google"], [role="dialog"] a[href*="vimeo"]').first().getAttribute('href'));
  await pr.keyboard.press('Escape');
  await expect(pr.locator('[role="dialog"]')).toHaveCount(0);
});

test('galerías (vertical y Fotografía fija): se ve lo elegido en sus campos, en orden y también en inglés; sin fotos, las del tema', async ({ browser, viewport }) => {
  const fotos = async (ruta) => {
    const p = await abrir(browser, viewport, WP + ruta);
    const datos = await p.evaluate(() => ({
      galeria: [...document.querySelectorAll('.vtg-i img')].map((i) => i.getAttribute('src').split('/').pop()),
      alt: [...document.querySelectorAll('.vtg-i img')].map((i) => i.alt).join('|'),
      filtros: document.querySelectorAll('.vtg-f button').length,
      fondo: getComputedStyle(document.querySelector('.vtc-bg')).backgroundImage.split('/').pop().replace(/["')]/g, ''),
    }));
    await p.context().close();
    return datos;
  };
  for (const [cual, rutas, prefijo] of [['turismo', ['servicios/turismo/', 'en/services/tourism/'], 'tur'], ['fotografia', ['fotografia/', 'en/photography/'], 'foto']]) {
    php('galeria-prueba', 'poner', cual);
    for (const ruta of rutas) expect(await fotos(ruta), ruta).toEqual({ galeria: ['prueba-reffki-b.jpg', 'prueba-reffki-a.jpg'], alt: '|Texto alternativo de prueba', filtros: 0, fondo: 'prueba-reffki-fondo.jpg' });
    expect(JSON.parse(php('galeria-prueba', 'cajas', cual)), cual).toEqual({ es: 1, en: 0 });
    php('galeria-prueba', 'vaciar', cual);
    const sin = await fotos(rutas[0]);
    expect([sin.galeria, sin.fondo], cual).toEqual([Array.from({ length: 9 }, (_, i) => `${prefijo}-grid-${i + 1}.jpg`), `${prefijo}-ban-2.jpg`]);
    php('galeria-prueba', 'restaurar');
  }
});

test('SEO: cada página tiene un solo h1 con texto y los datos estructurados no anuncian un buscador que no existe', async ({ request }) => {
  const rutas = ['', 'en/', 'servicios/', 'en/services/', 'nosotros/', 'contacto/', 'proyectos/', 'blog/', 'fotografia/', 'aviso-de-privacidad/', 'servicios/turismo/', 'hold-it-back/'];
  for (const ruta of rutas) {
    const html = await (await request.get(WP + ruta)).text();
    const h1 = [...html.matchAll(/<h1[^>]*>(.*?)<\/h1>/gs)].map((m) => m[1].replace(/<img[^>]*alt="([^"]*)"[^>]*>/g, '$1').replace(/<[^>]+>/g, '').trim());
    expect(h1.length, `/${ruta}: ${h1}`).toBe(1);
    expect(h1[0].length, `/${ruta}: ${h1[0]}`).toBeGreaterThan(3);
    expect(html.includes('SearchAction'), ruta).toBe(false);
  }
});

test('Google Tag Manager: está en todas las páginas y carga cuando la página ya terminó', async ({ browser, viewport }) => {
  const contexto = await browser.newContext({ viewport });
  for (const ruta of ['', 'en/', 'nosotros/']) {
    const html = await (await contexto.request.get(WP + ruta)).text();
    expect(html, ruta).toContain('googletagmanager.com/ns.html?id=GTM-TTWVHL3L');
    expect(html, ruta).not.toMatch(/<script[^>]+src=["'][^"']*googletagmanager/);
  }
  const p = await contexto.newPage();
  let cargada = false;
  const pedidos = [];
  p.on('load', () => { cargada = true; });
  p.on('request', (r) => r.url().includes('googletagmanager.com/gtm.js?id=GTM-TTWVHL3L') && pedidos.push(cargada));
  await p.goto(WP, { waitUntil: 'load' });
  await expect.poll(() => pedidos.length).toBe(1);
  expect(pedidos).toEqual([true]);
  expect(await p.evaluate(() => window.dataLayer[0].event)).toBe('gtm.js');
  await contexto.close();
});

test('rendimiento: cada página baja solo lo que usa, imágenes ligeras y YouTube no carga hasta dar play', async ({ browser, viewport }) => {
  const ver = async (ruta) => {
    const contexto = await browser.newContext({ viewport });
    const p = await contexto.newPage();
    const pedidos = [];
    p.on('request', (r) => pedidos.push(r.url()));
    await p.goto(WP + ruta, { waitUntil: 'load' });
    return { p, pide: (re) => pedidos.filter((u) => re.test(u)), cerrar: () => contexto.close() };
  };
  const inicio = await ver('');
  expect(inicio.pide(/sbi-styles|sb-tokens/)).toEqual([]);
  expect(inicio.pide(/assets\/(media\/[\w-]+|img\/(cart|logos|laureles)\/[\w-]+|img\/reffki-\w+)\.(png|jpg)/)).toEqual([]);
  await expect(inicio.p.locator('[data-px="hero-logo"]')).toHaveAttribute('fetchpriority', 'high');
  await inicio.cerrar();
  const nosotros = await ver('nosotros/');
  expect(nosotros.pide(/sbi-styles/).length).toBe(1);
  await nosotros.cerrar();
  const galeria = await ver('servicios/real-estate/');
  expect(await galeria.p.locator('.vtg-i img, .vtc-m img').evaluateAll((l) => l.filter((i) => !/\.webp \d+w/.test(i.srcset) || !i.sizes).length)).toBe(0);
  await galeria.cerrar();
  const blog = await ver('blog/');
  await expect(blog.p.locator('.bl-i img').first()).not.toHaveAttribute('loading', 'lazy');
  await blog.cerrar();
  const entrada = await ver('hold-it-back/');
  expect(entrada.pide(/youtube(-nocookie)?\.com/)).toEqual([]);
  await expect(entrada.p.locator('.reffki-contenido iframe')).toHaveCount(0);
  await entrada.p.locator('a.rf-yt').click();
  await expect(entrada.p.locator('.reffki-contenido iframe')).toHaveAttribute('src', /youtube-nocookie\.com\/embed\/PyKIsAWZV0k\?.*autoplay=1/);
  await entrada.cerrar();
});

test('verticales y Fotografía: Real Estate filtra como el diseño, «Conoce más» y «agenda» llevan a la agenda, WhatsApp abre en pestaña nueva y un slug desconocido da 404', async ({ browser, viewport }) => {
  const { ref, wp } = await openRuta(browser, viewport, 'real-estate', { refRuta: 'vertical-real-estate', wpRuta: 'servicios/real-estate' });
  const visibles = (p) => p.locator('.vtg-i').evaluateAll((l) => l.map((e) => getComputedStyle(e).opacity));
  for (const filtro of ['Rentas', 'Ventas', 'Villas', 'Todo']) {
    for (const p of [ref, wp]) await p.locator('.vtg-f button', { hasText: filtro }).click();
    await wp.waitForTimeout(500);
    expect(await visibles(wp), filtro).toEqual(await visibles(ref));
  }
  const t = await abrir(browser, viewport, `${WP}servicios/turismo/`);
  await expect(t.locator('.vtg-f')).toHaveCount(0);
  await expect(t.locator('.vth-go')).toHaveAttribute('href', `${WP}contacto/#agenda`);
  await expect(t.locator('.vtb-cal')).toHaveAttribute('href', `${WP}contacto/#agenda`);
  const go = t.locator('.vtc-go');
  await expect(go).toHaveAttribute('href', /^https:\/\/wa\.me\/523221100006\?text=/);
  await expect(go).toHaveAttribute('target', '_blank');
  expect(await t.locator('.vtg-i img, .vtc-m img').evaluateAll((l) => l.every((i) => i.loading === 'lazy' && i.decoding === 'async' && i.alt === ''))).toBe(true);
  expect((await t.request.get(WP + 'servicios/no-existe/')).status()).toBe(404);
});

test('Blog: una entrada publicada sale en el listado, su página muestra categoría, fecha y contenido, y el 404 está centrado', async ({ browser, viewport }) => {
  const url = php('entrada-prueba', 'crear');
  const lista = await abrir(browser, viewport, WP + 'blog/');
  await expect(lista.locator('.bl-s')).toHaveCount(0);
  const tarjeta = lista.locator('a.bl-c').first(); // la de prueba es la más nueva
  await expect(tarjeta.locator('h3')).toHaveText('Entrada de prueba Reffki');
  await expect(tarjeta).toHaveAttribute('href', url);
  const e = await abrir(browser, viewport, url);
  await expect(e.locator('h1')).toHaveText('Entrada de prueba Reffki');
  await expect(e.locator('article .bl-m span').first()).toHaveText('Prueba Reffki');
  await expect(e.locator('.reffki-contenido')).toContainText('Contenido de prueba.');
  await expect(e.locator('.bl-volver')).toHaveAttribute('href', WP + 'blog/');
  php('entrada-prueba', 'borrar');
  const sin = php('entrada-prueba', 'crear-simple');
  const s = await abrir(browser, viewport, sin);
  await expect(s.locator('article .pg-sub')).toHaveCount(0);
  await expect(s.locator('article .bl-m span')).toHaveCount(1);
  php('entrada-prueba', 'borrar');
  const c = await browser.newContext({ viewport });
  const p404 = await c.newPage();
  expect((await p404.goto(WP + 'esta-pagina-no-existe/')).status()).toBe(404);
  const centro = viewport.width / 2;
  for (const sel of ['.vt-k', 'h1.vt-h', '.vt-cta h2', '.vt-nx']) {
    const b = await p404.locator(sel).first().boundingBox();
    expect(Math.abs(b.x + b.width / 2 - centro), sel).toBeLessThanOrEqual(2);
  }
  expect(await desborde(p404)).toBe(0);
});

// ───────── Servidor y privacidad ─────────
test('aviso de privacidad: el pie y los dos formularios lo enlazan y la página existe', async ({ browser, viewport, request }) => {
  const enlaces = {};
  for (const [nombre, url, sel] of [['inicio', WP, '.stf-aviso a'], ['contacto', `${WP}contacto/`, '.rf-aviso a']]) {
    const p = await abrir(browser, viewport, url, { avisos: true });
    enlaces[nombre] = [await p.locator(sel).getAttribute('href'), await p.locator('footer .gf-b a').getAttribute('href')];
    await p.context().close();
  }
  const aviso = `${WP}aviso-de-privacidad/`;
  expect(enlaces).toEqual({ inicio: [aviso, aviso], contacto: [aviso, aviso] });
  const r = await request.get(aviso);
  expect(r.status()).toBe(200);
  expect(await r.text()).toContain('<h1');
});

test('servidor: scripts solo por terminal, archivos de desarrollo bloqueados, páginas genéricas con contenido, archivos al blog, y sin lista de usuarios', async ({ playwright, browser, viewport }) => {
  const api = await playwright.request.newContext();
  for (const f of [...fs.readdirSync('tools').filter((x) => x.endsWith('.php')).map((x) => `tools/${x}`), ...fs.readdirSync('tests/php').map((x) => `tests/php/${x}`)]) {
    expect(fs.readFileSync(f, 'utf8').split('\n').filter((l) => !l.startsWith('//') && !l.startsWith('<?php') && l.trim()).at(0), f).toMatch(/^'cli' === PHP_SAPI \|\| exit;/);
    const r = await api.get(`${WP}wp-content/themes/reffki/${f}`);
    expect([200, 403]).toContain(r.status());
    if (r.status() === 200) expect((await r.text()).trim()).toBe('');
  }
  for (const ruta of ['.git/config', 'docs/despliegue.md', 'tests/uso.spec.mjs', 'tools/php.sh', 'package.json', 'assets/img/']) expect((await api.get(`${WP}wp-content/themes/reffki/${ruta}`)).status(), ruta).toBe(403);
  expect((await api.get(`${WP}wp-content/themes/reffki/assets/dist/app.css`)).status()).toBe(200);
  const pagina = await abrir(browser, viewport, php('pagina-prueba', 'crear'));
  await expect(pagina.locator('main h1')).toHaveText('Aviso de prueba');
  await expect(pagina.locator('main .reffki-contenido')).toContainText('Texto legal de prueba.');
  php('pagina-prueba', 'borrar');
  for (const ruta of ['?s=hola', '?author=1', 'author/erick/', 'category/sin-categoria/']) {
    const r = await api.get(WP + ruta, { maxRedirects: 0 });
    expect([301, 302], ruta).toContain(r.status());
    expect(r.headers().location, ruta).toBe(WP + 'blog/');
  }
  const usuarios = await api.get(WP + 'wp-json/wp/v2/users');
  expect([401, 404]).toContain(usuarios.status());
  expect(await usuarios.text()).not.toContain('"slug"');
});

test('clases: el CSS compilado no genera utilidades que el diseño no tiene (ni en palabras sueltas de un class)', () => {
  const html = fs.readFileSync('docs/design-reference/index.html', 'utf8');
  const hojas = [...html.matchAll(/<style[^>]*>([\s\S]*?)<\/style>/g)].map((m) => m[1]).join('\n') + fs.readdirSync('assets/src/css/ref').map((f) => fs.readFileSync(`assets/src/css/ref/${f}`, 'utf8')).join('\n');
  const propio = fs.readFileSync('assets/dist/app.css', 'utf8');
  const escapar = (c) => c.replace(/([^a-zA-Z0-9_-])/g, '\\$1').replace(/\\,/g, '\\2c ');
  const existe = (css, c) => new RegExp('\\.' + escapar(c).replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '(?![\\w-])').test(css);
  const carpetas = ['.', 'inc', 'assets/src/js', 'formularios', 'template-parts', ...fs.readdirSync('template-parts', { withFileTypes: true }).filter((d) => d.isDirectory()).map((d) => `template-parts/${d.name}`)];
  const candidatos = new Set(), enClass = new Set();
  for (const dir of carpetas) for (const f of fs.readdirSync(dir).filter((x) => /\.(php|js|html)$/.test(x) && !x.includes('config'))) {
    const codigo = fs.readFileSync(`${dir}/${f}`, 'utf8');
    for (const c of codigo.split(/[\s"'`<>=;{}]+/)) if (/[a-z]/i.test(c)) candidatos.add(c);
    for (const [, lista] of codigo.replace(/<\?php[\s\S]*?\?>/g, ' ').matchAll(/class="([^"]*)"/g)) lista.split(/\s+/).forEach((c) => enClass.add(c));
  }
  const propias = new Set(['motion-reduce:hidden', 'rf-fila', 'rf-flot', 'rf-campo', 'rf-etiqueta', 'rf-form', 'bl-pag', 'bl-volver', 'reffki-contenido', 'rf-aviso', 'stf-aviso', 'rf-ig', 'rf-yt']);
  expect([...candidatos].filter((c) => !propias.has(c) && (/[-:[/]/.test(c) || enClass.has(c)) && existe(propio, c) && !existe(hojas, c))).toEqual([]);
});
