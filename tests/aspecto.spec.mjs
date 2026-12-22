// Aspecto: cada página del tema contra el diseño de referencia (medidas, tipografía, colores, texto y orden).
// Un solo bloque por página, en los cuatro anchos. Lo que el diseño nuevo quitó y el sitio conserva (formulario y
// preguntas de Contacto) se compara con el diseño anterior, servido en :8766.
import { execFileSync } from 'node:child_process';
import { test, expect } from './helpers/test.mjs';
import { openBoth, openRuta, expectPagina, expectArbol, expectSame, recorrer, settle, REF, REF3, WP } from './helpers/pixel.mjs';

const seccion = (n) => `main > section:nth-of-type(${n})`;
const arboles = async (ref, wp, selectores, opciones) => { for (const s of selectores) await expectArbol(ref, wp, s, s, opciones); };
const BOTONES_ENLACE = ['.vth-go', '.vtb-cal']; // en el tema son enlaces (sirven sin JavaScript): se miden aparte, sin la etiqueta

test('@visual Inicio: hero, video, logos, Clientes, laureles y footer', async ({ browser, viewport }) => {
  const { ref, wp } = await openBoth(browser, viewport);
  await ref.waitForTimeout(1800); // la flecha entra con un fundido
  await expectSame(ref, wp, [
    ['nav', 'header nav', '[data-px="nav"]'],
    ['idioma', 'header [role="group"]', '[data-px="idioma"]'],
    ['logo', 'section[aria-label="Reffki"] h1 img:first-child', '[data-px="hero-logo"]'],
    ['cta', 'section[aria-label="Reffki"] h1 + a', '[data-px="hero-cta"]'],
    ['flecha', '.rk-cue', '.rk-cue'],
  ], { texto: false });
  await Promise.all([recorrer(ref), recorrer(wp)]);
  const alto = (p) => p.evaluate(() => document.body.scrollHeight);
  expect(Math.abs((await alto(wp)) - (await alto(ref)))).toBeLessThanOrEqual(2);
  await expectSame(ref, wp, [...[1, 2, 3, 4, 5, 6].map((n) => [`seccion-${n}`, seccion(n), seccion(n)]), ['pie', 'footer.gf', 'footer.gf']], { texto: false, props: [] });
  expect(await wp.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)).toBe(0);
  // Logos (44, mismo orden y tamaños), laureles en dos filas, y el footer de la portada sin ilustración.
  await Promise.all([ref, wp].map((p) => p.addStyleTag({ content: '.reffki-marquee{animation:none!important}' })));
  await Promise.all([settle(ref, '.rk-belt'), settle(wp, '.rk-belt')]);
  await expectSame(ref, wp, [['logos', '.rk-belt', '.rk-belt'], ...[0, 10, 43].map((i) => [`logo-${i}`, `.rk-belt ul:first-child li:nth-child(${i + 1}) img`, `.rk-belt ul:first-child li:nth-child(${i + 1}) img`])], { texto: false });
  const nombres = (p) => p.locator('.rk-belt ul:first-child img').evaluateAll((l) => l.map((i) => i.alt));
  expect(await nombres(wp)).toEqual(await nombres(ref));
  await expectSame(ref, wp, [['laureles', seccion(5), seccion(5)], ['fila-1', `${seccion(5)} ul:nth-of-type(1)`, `${seccion(5)} ul:nth-of-type(1)`], ['fila-2', `${seccion(5)} ul:nth-of-type(2)`, `${seccion(5)} ul:nth-of-type(2)`]], { texto: false });
  await expect(wp.locator('.gf-art')).toHaveCount(0);
});

test('@visual Inicio: «Cuéntanos tu proyecto» (titular con figuras, frase a mano, formulario y enlaces)', async ({ browser, viewport }) => {
  const S = '#contacto-home';
  const { ref, wp } = await openBoth(browser, viewport);
  await Promise.all([settle(ref, `${S} .stf-form`), settle(wp, `${S} .stf-form`)]);
  await expectSame(ref, wp, [
    ['seccion', S, S], ['formulario', `${S} .stf-form`, `${S} .stf-form`], ['chips', `${S} .stf-chips`, `${S} .stf-chips`],
    ...[1, 4].map((n) => [`chip-${n}`, `${S} .stf-chip:nth-of-type(${n})`, `${S} .stf-chip:nth-of-type(${n})`]),
    ['nombre', `${S} .stf-fi:nth-of-type(1)`, `${S} input[name="reffki_nombre"]`], ['contacto', `${S} .stf-fi:nth-of-type(2)`, `${S} input[name="reffki_contacto"]`], ['enviar', `${S} .stf-send`, `${S} .stf-send`],
  ], { texto: false });
  // El vapor del café y la mano que señala se mueven sin parar: su fase cambia de un instante a otro.
  await expectArbol(ref, wp, `${S} .stf-h`, `${S} .stf-h`, { ignorar: ['.stf-sr', '.stf-steam'] });
  await expectArbol(ref, wp, `${S} .stf-tag`, `${S} .stf-tag`);
  await expectArbol(ref, wp, `${S} .stf-links`, `${S} .stf-links`, { ignorar: ['.stf-sr', '.stf-hand', '.stf-hand *'] });
});

test('@visual Nosotros', async ({ browser, viewport }) => {
  const { ref, wp } = await openRuta(browser, viewport, 'nosotros');
  await expectPagina(ref, wp, 3);
  await arboles(ref, wp, [seccion(1), seccion(2), seccion(3)]);
});

test('@visual Servicios', async ({ browser, viewport }) => {
  const { ref, wp } = await openRuta(browser, viewport, 'servicios', { reducedMotion: 'reduce' });
  await expectPagina(ref, wp, 3);
  await arboles(ref, wp, [seccion(1), seccion(2), seccion(3)]);
});

test('@visual Proyectos', async ({ browser, viewport }) => {
  const { ref, wp } = await openRuta(browser, viewport, 'proyectos');
  await expectPagina(ref, wp, 2);
  await arboles(ref, wp, ['main > div:first-child', seccion(1)]);
});

test('@visual Blog (con las tarjetas «Próximamente»)', async ({ browser, viewport }) => {
  test.skip(Number(execFileSync('tools/php.sh', ['tests/php/entrada-prueba.php', 'contar'], { encoding: 'utf8' }).trim()) > 0, 'ya hay entradas reales publicadas');
  const { ref, wp } = await openRuta(browser, viewport, 'blog');
  await expectPagina(ref, wp, 0);
  await arboles(ref, wp, ['main > div:nth-of-type(1)', 'main > div:nth-of-type(2)']);
});

test('@visual Fotografía y las cuatro verticales, con las mismas fotos en el mismo orden', async ({ browser, viewport }) => {
  const base = (s) => (s || '').split('/').pop().replace(/["')]/g, '');
  const archivos = (p) => p.evaluate(() => [...document.querySelectorAll('.vtg-i img, .vtc-m img')].map((i) => i.getAttribute('src')).concat(getComputedStyle(document.querySelector('.vtc-bg')).backgroundImage.replace(/^url\(["']?|["']?\)$/g, '')));
  for (const [hash, ruta] of [['fotografia', 'fotografia'], ['vertical-real-estate', 'servicios/real-estate'], ['vertical-turismo', 'servicios/turismo'], ['vertical-storytelling', 'servicios/storytelling'], ['vertical-produccion', 'servicios/produccion']]) {
    const { ref, wp } = await openRuta(browser, viewport, hash, { refRuta: hash, wpRuta: ruta });
    await expectPagina(ref, wp, 3);
    await arboles(ref, wp, [seccion(1), seccion(2), seccion(3)], { ignorar: BOTONES_ENLACE });
    await expectSame(ref, wp, [['conoce-mas', '.vth-go', '.vth-go'], ['agenda', '.vtb-cal', '.vtb-cal']]);
    expect((await archivos(wp)).map(base), ruta).toEqual((await archivos(ref)).map(base));
    await Promise.all([ref.context().close(), wp.context().close()]);
  }
});

test('@visual Contacto: el banner nuevo; el formulario y las preguntas, como en el diseño anterior', async ({ browser, viewport }) => {
  const { ref, wp } = await openRuta(browser, viewport, 'contacto', { reducedMotion: 'reduce' });
  await expectArbol(ref, wp, seccion(1), seccion(1), { ignorar: ['canvas', 'template'] });
  const { ref: v3, wp: wp3 } = await openBoth(browser, viewport, { refUrl: `${REF3}#contacto`, wpUrl: `${WP}contacto/`, reducedMotion: 'reduce' });
  await Promise.all([recorrer(v3), recorrer(wp3)]);
  await expectArbol(v3, wp3, 'main > section:nth-of-type(3) .md\\:col-span-5', 'main > section:nth-of-type(2) .md\\:col-span-5', { relativo: true });
  await expectArbol(v3, wp3, 'main > section:nth-of-type(5)', 'main > section:nth-of-type(3)', { relativo: true, ignorar: ['p.svf-a[hidden]'] });
  const campos = ['input#contacto-name', 'input#contacto-contact', 'textarea#contacto-goal', '[role="radiogroup"]'];
  const desde = (p, sec, sel) => p.evaluate(({ sec, sel }) => { const o = document.querySelector(sec).getBoundingClientRect(); const r = document.querySelector(sel).getBoundingClientRect(); return [r.x - o.x, r.y - o.y, r.width, r.height]; }, { sec, sel });
  for (const sel of campos) {
    const [a, b] = [await desde(v3, 'main > section:nth-of-type(3)', sel), await desde(wp3, 'main > section:nth-of-type(2)', sel)];
    a.forEach((n, i) => expect(Math.abs(n - b[i]), `${sel} [${i}]`).toBeLessThanOrEqual(2));
  }
});

// El diseño trae el inglés del cliente: se pulsa ENG en la referencia y se compara con la página de /en/.
test('@visual Inglés: cada página mide y dice lo mismo que el diseño con ENG pulsado', async ({ browser, viewport }) => {
  test.setTimeout(420_000);
  const paginas = [
    ['', 'home', 0, []],
    ['en/about/', 'nosotros', 3, [1, 2, 3]],
    ['en/services/', 'servicios', 3, [1, 2, 3]],
    ['en/projects/', 'proyectos', 2, [1]],
    ['en/photography/', 'fotografia', 3, [1, 2, 3]],
    ['en/services/real-estate/', 'vertical-real-estate', 3, [1, 2, 3]],
    ['en/services/tourism/', 'vertical-turismo', 3, [1, 2, 3]],
    ['en/services/storytelling/', 'vertical-storytelling', 3, [1, 2, 3]],
    ['en/services/production/', 'vertical-produccion', 3, [1, 2, 3]],
    ['en/contact/', 'contacto', 0, [1]],
  ];
  const fallos = [];
  for (const [ruta, hash, secciones, comparar] of paginas) {
    const { ref, wp } = await openBoth(browser, viewport, { refUrl: `${REF}#${hash}`, wpUrl: WP + (ruta || 'en/'), reducedMotion: 'reduce' });
    await ref.getByRole('button', { name: 'ENG', exact: true }).first().click();
    await Promise.all([recorrer(ref), recorrer(wp)]);
    try {
      if (secciones) await expectPagina(ref, wp, secciones);
      if (hash === 'home') {
        const h = (p) => p.evaluate(() => document.body.scrollHeight);
        expect(Math.abs((await h(wp)) - (await h(ref))), 'alto de Inicio').toBeLessThanOrEqual(2);
        await Promise.all([settle(ref, '#contacto-home .stf-form'), settle(wp, '#contacto-home .stf-form')]);
        await expectArbol(ref, wp, '#contacto-home .stf-h', '#contacto-home .stf-h', { ignorar: ['.stf-sr', '.stf-steam'] });
        await expectArbol(ref, wp, '#contacto-home .stf-links', '#contacto-home .stf-links', { ignorar: ['.stf-sr', '.stf-hand', '.stf-hand *'] });
        await expectSame(ref, wp, [['chips', '#contacto-home .stf-chips', '#contacto-home .stf-chips'], ['enviar', '#contacto-home .stf-send', '#contacto-home .stf-send']]);
      }
      for (const n of comparar) await expectArbol(ref, wp, seccion(n), seccion(n), { ignorar: hash === 'contacto' ? ['canvas', 'template'] : BOTONES_ENLACE });
    } catch (e) {
      fallos.push(`${hash}: ${e.message.slice(0, 700)}`);
    }
    await Promise.all([ref.context().close(), wp.context().close()]);
  }
  expect(fallos.join('\n\n')).toBe('');
});
