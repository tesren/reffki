// Copia a assets/ lo que el diseño trae dentro: medios, logos, SVG del footer, hojas de estilo y posters.
// Uso: node tools/extract-assets.mjs   (la referencia debe estar servida en :8765)
import { chromium } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import http from 'node:http';
import path from 'node:path';

const raiz = path.resolve(import.meta.dirname, '..');
const de = (...p) => path.join(raiz, ...p);
const escribir = (rel, datos) => { fs.mkdirSync(path.dirname(de(rel)), { recursive: true }); fs.writeFileSync(de(rel), datos); };
const slug = (s) => s.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

// 1. Medios que la referencia trae como archivos (sin el bundle ni lo que se trata aparte).
const aparte = ['index.html', 'demo-industria-web.mp4', 'nosotros-cta-422-web.mp4', 'sel', 'fx', 'cart', 'perfil-diego.jpg', 'perfil-andre.jpg'];
fs.cpSync(de('docs/design-reference'), de('assets/media'), { recursive: true, filter: (f) => !aparte.includes(path.relative(de('docs/design-reference'), f)) });
// Cuadrícula de verticales y Fotografía: las "grid" a 1000 px (se ven a ~470), las "ban" tal cual.
fs.mkdirSync(de('assets/img/galeria'), { recursive: true });
for (const f of fs.readdirSync(de('docs/design-reference/sel'))) {
  const origen = de('docs/design-reference/sel', f), destino = de('assets/img/galeria', f);
  if (f.includes('-grid-')) execFileSync('sips', ['-Z', '1000', '-s', 'format', 'jpeg', '-s', 'formatOptions', '80', origen, '--out', destino], { stdio: 'ignore' });
  else fs.copyFileSync(origen, destino);
}
fs.cpSync(de('docs/design-reference/cart'), de('assets/img/cart'), { recursive: true });
// El video de Inicio, comprimido (el original pesa 54 MB): 720p, H.264, 14 MB.
execFileSync('ffmpeg', ['-y', '-loglevel', 'error', '-i', de('docs/design-reference/demo-industria-web.mp4'), '-vf', 'scale=1280:-2', '-c:v', 'libx264', '-crf', '29', '-preset', 'medium', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '96k', '-movflags', '+faststart', de('assets/media/inicio.mp4')]);

// Sirve la referencia por sí mismo (si ya hay un servidor en el puerto, usa ese).
const tipos = { '.html': 'text/html; charset=utf-8', '.jpg': 'image/jpeg', '.png': 'image/png', '.mp4': 'video/mp4' };
const servidor = http.createServer((req, res) => {
  const f = path.join(de('docs/design-reference'), req.url.split('?')[0] === '/' ? 'index.html' : decodeURIComponent(req.url.split('?')[0]));
  if (!f.startsWith(de('docs/design-reference')) || !fs.existsSync(f)) { res.writeHead(404).end(); return; }
  res.writeHead(200, { 'content-type': tipos[path.extname(f)] || 'application/octet-stream' });
  fs.createReadStream(f).pipe(res);
});
await new Promise((ok) => servidor.once('error', ok).listen(8765, '127.0.0.1', ok));

const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
await page.goto('http://127.0.0.1:8765/#home', { waitUntil: 'load' });
await page.waitForTimeout(2500);

// 2. Imágenes incrustadas.
const guardar = (rel, dataUri) => escribir(rel, Buffer.from(dataUri.split(',')[1], 'base64'));
const ext = (uri) => ({ 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp', 'image/svg+xml': 'svg' })[uri.match(/^data:([^;,]+)[;,]/)[1]];
const guardarImg = (base, uri) => { const e = ext(uri); guardar(`${base}.${e}`, uri); return `${base}.${e}`; };

const imgs = await page.evaluate(() => {
  const toma = (sel) => [...document.querySelectorAll(sel)].map((i) => ({ alt: i.alt, src: i.getAttribute('src'), ig: (i.closest('a')?.getAttribute('href') || '').replace(/^https:\/\/www\.instagram\.com\/([^/]+)\/$/, '$1') }));
  const seccionLaureles = [...document.querySelectorAll('main > section')].find((s) => /FESTIVALES/i.test(s.innerText));
  return {
    laureles: [...seccionLaureles.querySelectorAll('ul')].flatMap((ul, fila) => [...ul.querySelectorAll('img')].map((i) => ({ alt: i.alt, src: i.getAttribute('src'), fila }))),
    logos: toma('.rk-belt ul:first-child img'),
    cabecera: toma('header a[href="#home"] img'),
  };
});
for (const l of imgs.laureles) l.archivo = guardarImg(`assets/img/laureles/${slug(l.alt)}`, l.src).split('/').pop();
for (const l of imgs.logos) l.archivo = guardarImg(`assets/img/logos/${slug(l.alt)}`, l.src).split('/').pop();
// Orden, nombres, fila y usuario de Instagram: los lee inc/content.php.
escribir('assets/img/logos/logos.json', JSON.stringify(imgs.logos.map((l) => ({ name: l.alt, archivo: l.archivo, ig: l.ig })), null, 1));
escribir('assets/img/laureles/laureles.json', JSON.stringify(imgs.laureles.map((l) => ({ name: l.alt, archivo: l.archivo, fila: l.fila })), null, 1));
guardar('assets/img/reffki-negro.png', imgs.cabecera[0].src);
guardar('assets/img/reffki-blanco.png', imgs.cabecera[1].src);
// La portada ya no lleva la ilustración del footer: se toma de otra página.
await page.evaluate(() => { location.hash = 'nosotros'; });
await page.waitForTimeout(1200);
escribir('assets/img/footer-art.svg', await page.$eval('.gf-art svg', (s) => s.outerHTML));
await page.evaluate(() => { location.hash = 'home'; });
await page.waitForTimeout(1200);
escribir('assets/img/icono-whatsapp.svg', await page.$eval('a.rk-fab svg', (s) => s.outerHTML));

// 3. Hojas de estilo del diseño, tal cual las aplica la referencia.
const estilos = await page.$$eval('style', (els) => els.map((e) => e.textContent));
const sinImports = (css) => css.replace(/@import url\([^)]*\);?/g, '');
const usadas = new Set();
const busca = (marca) => { const c = estilos.find((x) => x.includes(marca) && !x.includes('[data-edit-ui]{display:none')); usadas.add(c); return sinImports(c); };
const principal = busca('--paper-raised');
const inicioBase = principal.indexOf('*,:after,:before{--tw');
const inicioPropio = principal.indexOf('html{scroll-behavior:auto}');
const finPropio = principal.indexOf('.placeholder\\:text-transparent');
escribir('assets/src/css/ref/tokens.css', principal.slice(0, inicioBase) + '\n');
escribir('assets/src/css/ref/propio.css', principal.slice(inicioPropio, finPropio) + '\n');
for (const [nombre, marca] of Object.entries({ nav: '@property --gn-angle', logos: '.rk-belt img{', carril: '.svh{background', continuo: '.svl{position:relative', clientes: '.rk-ch{', fab: '.rk-fab{', footer: '.gf-top{', menu: '.svn{position:relative}', flecha: '.rk-cue-w{', video: '.rk-rs-st{', cuentanos: '.stf-ch.has-fig{', 'cuentanos-form': '.stf-form{' })) {
  escribir(`assets/src/css/ref/${nombre}.css`, busca(marca) + '\n');
}
// Estilos de las demás páginas: cada ruta inyecta los suyos; se guardan los que aún no están, sin repetir.
const conocidos = new Set(estilos.map((c) => sinImports(c).trim()));
const nuevos = [];
// Lo que Inicio inyecta y no tiene marcador propio.
for (const css of estilos) {
  const limpio = sinImports(css).trim();
  if (!limpio || usadas.has(css) || css.includes('[data-edit-ui]{display:none') || /--paper-raised\s*:/.test(css) || css.startsWith('window.') || limpio.startsWith(':root{color-scheme') || limpio.startsWith('body::after')) continue; // los dos últimos son del marco del artifact (reinicio blanco y grano), no del diseño
  nuevos.push(`/* home */\n${limpio}`);
}
for (const ruta of ['servicios', 'nosotros', 'contacto', 'proyectos', 'fotografia', 'blog', 'vertical-real-estate', 'vertical-turismo']) {
  await page.evaluate((r) => { location.hash = r; }, ruta);
  await page.waitForTimeout(1500);
  for (const css of await page.$$eval('style', (els) => els.map((e) => e.textContent))) {
    const limpio = sinImports(css).trim();
    if (!limpio || conocidos.has(limpio) || css.includes('[data-edit-ui]{display:none') || /--paper-raised\s*:/.test(css)) continue;
    conocidos.add(limpio);
    nuevos.push(`/* ${ruta} */\n${limpio}`);
  }
}
// Las imágenes que el CSS pide por ruta relativa al diseño se apuntan a donde las guarda el tema (el CSS va en assets/dist/).
const rutas = (css) => css.replace(/url\(cart\//g, 'url(../img/cart/').replace(/buceo-dk\.png/g, 'buceo-dk.webp').replace(/url\(logo-1x1-letras\.png\)/g, 'url(../media/logo-1x1-letras.png)');
escribir('assets/src/css/ref/paginas.css', rutas(nuevos.join('\n')) + '\n');

// Imágenes incrustadas en otras páginas: se guardan con su extensión real.
await page.evaluate(() => { location.hash = 'nosotros'; });
await page.waitForTimeout(1500);
await page.evaluate(() => scrollTo({ top: document.body.scrollHeight, behavior: 'instant' }));
await page.waitForTimeout(1500);
const instagram = await page.$$eval('a[aria-label^="@reffkifilms"] img', (l) => l.map((i) => i.getAttribute('src')));
instagram.forEach((uri, i) => console.log('instagram', guardarImg(`assets/img/instagram/${i + 1}`, uri)));
// Los seis proyectos de la página Proyectos traen su video y su cuadro incrustados.
await page.evaluate(() => { location.hash = 'proyectos'; });
await page.waitForTimeout(2000);
const proyectos = await page.$$eval('main button[aria-label^="Ver proyecto"] video', (l) => l.map((v) => ({ src: v.getAttribute('src'), poster: v.getAttribute('poster') })));
['conrad', 'tulum', 'villa', 'jaguar', 'redna', 'teocintle'].forEach((clave, i) => {
  guardar(`assets/media/proyectos/${clave}.mp4`, proyectos[i].src);
  console.log('proyecto', clave, guardarImg(`assets/media/proyectos/${clave}`, proyectos[i].poster));
});
await browser.close();
servidor.close();

// 4. Posters: primer cuadro de cada video.
const videos = [...fs.readdirSync(de('assets/media/hv')).map((f) => `hv/${f}`), 'inicio.mp4'].filter((f) => f.endsWith('.mp4'));
fs.mkdirSync(de('assets/media/poster'), { recursive: true });
for (const v of videos) {
  execFileSync('ffmpeg', ['-y', '-loglevel', 'error', '-i', de('assets/media', v), '-frames:v', '1', '-q:v', '4', de('assets/media/poster', path.basename(v, '.mp4') + '.jpg')]);
}
console.log('logos', imgs.logos.length, 'laureles', imgs.laureles.length, 'posters', videos.length);

// 5. Tipografías propias, con los nombres de familia que usa el diseño.
const fuentes = [
  ['@fontsource-variable/inter-tight/index.css', 'Inter Tight'],
  ['@fontsource/instrument-serif/400.css', 'Instrument Serif'],
  ['@fontsource-variable/archivo/wdth.css', 'Archivo'],
  ['@fontsource-variable/archivo/wdth-italic.css', 'Archivo'],
];
let css = '';
for (const [archivo, familia] of fuentes) {
  const origen = de('node_modules', archivo);
  for (const bloque of fs.readFileSync(origen, 'utf8').match(/@font-face\s*{[^}]*}/g)) {
    const url = bloque.match(/url\(\.\/files\/([^)]+\.woff2)\)/)?.[1];
    if (!url || !/-(latin|latin-ext)-/.test(url)) continue;
    fs.mkdirSync(de('assets/fonts'), { recursive: true });
    fs.copyFileSync(path.join(path.dirname(origen), 'files', url), de('assets/fonts', url));
    css += bloque.replace(/font-family:[^;]+;/, `font-family: '${familia}';`).replace(/src:[^;]+;/, `src: url('../fonts/${url}') format('woff2');`) + '\n';
  }
}
escribir('assets/src/css/fonts.css', css);
console.log('tipografías listas');
