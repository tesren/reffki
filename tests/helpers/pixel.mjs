export const REF = 'http://127.0.0.1:8765/';
// El diseño anterior (v3): sirve de referencia para lo que el diseño nuevo quitó y el sitio conserva (formulario y preguntas de Contacto).
export const REF3 = 'http://127.0.0.1:8766/';
export const WP = 'http://localhost:8888/wordpress-reffki-films/';
export const DEFAULT_PROPS = ['fontFamily', 'fontSize', 'fontWeight', 'lineHeight', 'letterSpacing', 'color', 'backgroundColor', 'borderRadius', 'opacity'];

// Los enlaces al aviso de privacidad (pie y formularios) no están en el diseño: al comparar medidas se ocultan, salvo con `avisos: true`.
export async function abrir(browser, viewport, url, { avisos = false, ...opciones } = {}) {
  const contexto = await browser.newContext({ viewport, ...opciones });
  // Cal.com (la agenda) nunca se pide de verdad en las pruebas: se responde con una página fija y se anota cada petición en page.cal.
  const cal = [];
  await contexto.route('https://cal.com/**', (r) => { cal.push(r.request().url()); return r.fulfill({ contentType: 'text/html', body: '<!doctype html><title>cal</title><p>Calendario de prueba</p>' }); });
  const page = await contexto.newPage();
  page.cal = cal;
  page.setDefaultTimeout(10_000);
  page.setDefaultNavigationTimeout(40_000); // con los videos, "load" tarda más en paralelo
  // Sin JavaScript, "load" espera a que bajen completos todos los videos; basta con el HTML y un respiro.
  const sinJs = opciones.javaScriptEnabled === false;
  await page.goto(url, { waitUntil: sinJs ? 'domcontentloaded' : 'load' });
  if (sinJs) await page.waitForTimeout(5000);
  if (!sinJs) await page.addStyleTag({ content: `[data-edit-ui]{display:none!important}${avisos ? '' : '.gf-b,.stf-aviso,.rf-aviso{display:none!important}'}` }).catch(() => {});
  // Sin JavaScript en la página, una promesa dentro de evaluate() no llega a resolverse.
  if (!sinJs) await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(1200);
  return page;
}

export async function openBoth(browser, viewport, { wpUrl = WP, refUrl = REF, ...opciones } = {}) {
  const [ref, wp] = await Promise.all([abrir(browser, viewport, refUrl, opciones), abrir(browser, viewport, wpUrl, opciones)]);
  return { ref, wp };
}

export async function settle(page, selector) {
  // Margen al final para que el elemento pueda centrarse aunque sea lo último de la página.
  await page.addStyleTag({ content: 'body{padding-bottom:2000px}' });
  await page.locator(selector).first().evaluate((el) => el.scrollIntoView({ block: 'center', behavior: 'instant' }));
  await page.waitForTimeout(2800);
}

export async function scrollAmbos(ref, wp, y, espera = 2800) {
  await Promise.all([ref, wp].map((p) => p.evaluate((top) => window.scrollTo({ top, behavior: 'instant' }), y)));
  await ref.waitForTimeout(espera);
}

export async function setHeroProgress(page, objetivo) {
  const { width, height } = page.viewportSize();
  await page.mouse.move(width / 2, height / 2);
  await page.mouse.wheel(0, objetivo >= 1 ? 600 : objetivo / 0.0024);
  await page.waitForTimeout(2500);
}

export async function measure(page, selector) {
  const loc = page.locator(selector).first();
  if ((await page.locator(selector).count()) === 0) return null;
  return loc.evaluate((el, props) => {
    const r = el.getBoundingClientRect();
    const cs = getComputedStyle(el);
    const styles = {};
    for (const p of props) styles[p] = p === 'fontFamily' ? cs[p].split(',')[0].replace(/["']/g, '').replace(/ Variable$/, '') : cs[p];
    return { x: r.x, y: r.y, width: r.width, height: r.height, styles, text: (el.innerText || '').replace(/\s+/g, ' ').trim() };
  }, DEFAULT_PROPS);
}

export async function expectSame(ref, wp, pairs, { tolerance = 2, props = DEFAULT_PROPS, caja = ['x', 'y', 'width', 'height'], texto = true } = {}) {
  const fallos = [];
  for (const [nombre, selRef, selWp] of pairs) {
    const [a, b] = [await measure(ref, selRef), await measure(wp, selWp)];
    if (!a) { fallos.push(`${nombre}: no existe en la referencia (${selRef})`); continue; }
    if (!b) { fallos.push(`${nombre}: no existe en wp (${selWp})`); continue; }
    for (const k of caja) if (Math.abs(a[k] - b[k]) > tolerance) fallos.push(`${nombre}: ${k} ref=${a[k].toFixed(1)} wp=${b[k].toFixed(1)}`);
    for (const p of props) if (p === 'opacity' ? Math.abs(a.styles[p] - b.styles[p]) > 0.02 : a.styles[p] !== b.styles[p]) fallos.push(`${nombre}: ${p} ref=${a.styles[p]} wp=${b.styles[p]}`);
    if (texto && a.text !== b.text) fallos.push(`${nombre}: texto ref="${a.text.slice(0, 80)}" wp="${b.text.slice(0, 80)}"`);
  }
  if (fallos.length) throw new Error(`Diferencias con la referencia:\n${fallos.join('\n')}`);
}

/** Recorre la página para que lo que aparece al hacer scroll quede en su estado final, y vuelve arriba. */
export const recorrer = (page) => page.evaluate(async () => {
  for (let y = 0; y < document.body.scrollHeight; y += 400) {
    scrollTo({ top: y, behavior: 'instant' });
    await new Promise((f) => setTimeout(f, 120));
  }
  await new Promise((f) => setTimeout(f, 2500));
  scrollTo({ top: 0, behavior: 'instant' });
  await new Promise((f) => setTimeout(f, 800));
});

/** Abre una ruta del diseño (`REF#ruta`) y su página de WordPress (`WP/ruta/`), recorridas. */
export async function openRuta(browser, viewport, ruta, opciones = {}) {
  const { refRuta = ruta, wpRuta = ruta, ...contexto } = opciones;
  const { ref, wp } = await openBoth(browser, viewport, { refUrl: `${REF}#${refRuta}`, wpUrl: `${WP}${wpRuta}/`, ...contexto });
  await Promise.all([recorrer(ref), recorrer(wp)]);
  return { ref, wp };
}

/** Alto del documento, posición y alto de cada sección de <main>, footer y cero desborde horizontal (±2 px). */
export async function expectPagina(ref, wp, secciones, tolerancia = 2) {
  const medir = (p) => p.evaluate((n) => {
    const caja = (el) => { const r = el.getBoundingClientRect(); return [r.top + scrollY, r.height]; };
    return {
      alto: document.body.scrollHeight,
      secciones: Array.from({ length: n }, (_, i) => { const s = document.querySelector(`main > section:nth-of-type(${i + 1})`); return s ? caja(s) : null; }),
      pie: (() => { const f = document.querySelector('footer.gf'); return f ? caja(f) : null; })(),
      desborde: document.documentElement.scrollWidth - document.documentElement.clientWidth,
    };
  }, secciones);
  const [a, b] = [await medir(ref), await medir(wp)];
  const fallos = [];
  if (Math.abs(a.alto - b.alto) > tolerancia) fallos.push(`alto del documento ref=${a.alto} wp=${b.alto}`);
  [...a.secciones, a.pie].forEach((c, i) => {
    const nombre = i < secciones ? `seccion-${i + 1}` : 'footer';
    const d = i < secciones ? b.secciones[i] : b.pie;
    if (!c) return fallos.push(`${nombre}: no existe en la referencia`);
    if (!d) return fallos.push(`${nombre}: no existe en wp`);
    if (Math.abs(c[0] - d[0]) > tolerancia) fallos.push(`${nombre}: y ref=${c[0].toFixed(1)} wp=${d[0].toFixed(1)}`);
    if (Math.abs(c[1] - d[1]) > tolerancia) fallos.push(`${nombre}: alto ref=${c[1].toFixed(1)} wp=${d[1].toFixed(1)}`);
  });
  if (b.desborde !== 0) fallos.push(`desborde horizontal en wp: ${b.desborde}px`);
  if (fallos.length) throw new Error(`La página no mide igual que el diseño:\n${fallos.join('\n')}`);
}

/**
 * Compara dos árboles de elementos, en orden: etiqueta, caja, estilos y texto de cada uno.
 * Es la prueba más estricta; sirve para una sección entera o una página.
 */
export async function expectArbol(ref, wp, selRef, selWp = selRef, { tolerance = 2, props = DEFAULT_PROPS, ignorar = [], soloTexto = ['p > span[style*="display: inline-block"]'], maxFallos = 14, relativo = false } = {}) {
  const leer = (p, sel) => p.evaluate(({ sel, props, ignorar, soloTexto, relativo }) => {
    const raiz = document.querySelector(sel);
    if (!raiz) return null;
    const origen = relativo ? raiz.getBoundingClientRect() : { x: -scrollX, y: -scrollY }; // con `relativo`, las posiciones se miden desde la esquina del bloque
    const lista = [];
    const saltar = (e) => e.matches('style,script,template,noscript,link,meta') || e.hidden || ignorar.some((s) => e.matches(s));
    const visitar = (e) => {
      if (saltar(e)) return;
      const r = e.getBoundingClientRect();
      const cs = getComputedStyle(e);
      const estilos = {};
      for (const k of props) estilos[k] = k === 'fontFamily' ? cs[k].split(',')[0].replace(/["']/g, '').replace(/ Variable$/, '') : cs[k];
      const propio = [...e.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join('').replace(/\s+/g, ' ').trim();
      lista.push({ solo: soloTexto.some((q) => e.matches(q)), tag: e.tagName.toLowerCase(), x: r.x - origen.x, y: r.y - origen.y, w: r.width, h: r.height, estilos, texto: propio, ruta: e.tagName.toLowerCase() + (e.getAttribute('aria-label') ? `[${e.getAttribute('aria-label').slice(0, 24)}]` : '') + (propio ? `"${propio.slice(0, 24)}"` : '') });
      if (e.tagName.toLowerCase() === 'svg') return;
      for (const h of e.children) visitar(h);
    };
    visitar(raiz);
    return lista;
  }, { sel, props, ignorar, soloTexto, relativo });
  const [a, b] = [await leer(ref, selRef), await leer(wp, selWp)];
  if (!a) throw new Error(`No existe en la referencia: ${selRef}`);
  if (!b) throw new Error(`No existe en wp: ${selWp}`);
  const fallos = [];
  if (a.length !== b.length) fallos.push(`cantidad de elementos ref=${a.length} wp=${b.length}`);
  for (let i = 0; i < Math.min(a.length, b.length) && fallos.length < maxFallos; i++) {
    const [x, y] = [a[i], b[i]];
    const en = `#${i} ${x.ruta}`;
    if (x.tag !== y.tag) { fallos.push(`${en}: etiqueta ref=${x.tag} wp=${y.tag} (se detiene la comparación)`); break; }
    if (x.texto !== y.texto) fallos.push(`${en}: texto ref="${x.texto.slice(0, 50)}" wp="${y.texto.slice(0, 50)}"`);
    if (x.solo) continue; // palabras que suben con el scroll: su estado depende del instante
    for (const k of ['x', 'y', 'w', 'h']) if (Math.abs(x[k] - y[k]) > tolerance) fallos.push(`${en}: ${k} ref=${x[k].toFixed(1)} wp=${y[k].toFixed(1)}`);
    for (const p of props) if (p === 'opacity' ? Math.abs(x.estilos[p] - y.estilos[p]) > 0.02 : x.estilos[p] !== y.estilos[p]) fallos.push(`${en}: ${p} ref=${x.estilos[p]} wp=${y.estilos[p]}`);
  }
  if (fallos.length) throw new Error(`Diferencias con la referencia (${selRef}):\n${fallos.slice(0, maxFallos).join('\n')}`);
}
