// Inglés: las páginas bajo /en/, el selector ESP/ENG y los formularios en inglés.
import fs from 'node:fs';
import { test, expect } from './helpers/test.mjs';
import { abrir, recorrer, WP } from './helpers/pixel.mjs';

const RUTAS = [
  ['', 'en/'], ['servicios/', 'en/services/'], ['servicios/real-estate/', 'en/services/real-estate/'], ['servicios/turismo/', 'en/services/tourism/'],
  ['servicios/storytelling/', 'en/services/storytelling/'], ['servicios/produccion/', 'en/services/production/'], ['nosotros/', 'en/about/'],
  ['contacto/', 'en/contact/'], ['proyectos/', 'en/projects/'], ['fotografia/', 'en/photography/'], ['blog/', 'en/blog/'], ['aviso-de-privacidad/', 'en/privacy-notice/'],
];
// Lo que se escribe igual en los dos idiomas: marcas, nombres propios y palabras que ya son inglesas.
const IGUALES = /^(ESP|ENG|OK|Reffki( Films)?|REFFKI( Films)?|WhatsApp( \+52 322 110 0006)?|WhatsApp · \+52 322 110 0006|Instagram|YouTube|Vimeo|Flickr|Blog|Real [Ee]state|Storytelling|Hospitality|Conrad|Tulum|Villa Bahía Azul|Casa Jaguar( Retreat)?|Redna Aesthetic|El Teocintle Perdido|Diego Ruvalcaba|André González|Villas|CEO|Hotel · San Pancho|@reffkifilms( \d)?|info@reffki\.com|Puerto Vallarta, Jalisco, MX ?C\.P\. 48312|Error 404|404|&|Puerto|Vallarta|Puerto Vallarta, Jalisco, MX|director|André|González|Diego|Ruvalcaba,|\d\d · (Hospitality|Real estate)|Blog - Reffki Films|pll_language|Please leave this field empty\.)$/;
const LOG = '/Applications/MAMP/htdocs/wordpress-reffki-films/wp-content/uploads/reffki-correo.log';
const correos = () => (fs.existsSync(LOG) ? fs.readFileSync(LOG, 'utf8').trim().split('\n').filter(Boolean).map((l) => JSON.parse(l)) : []);

/** Todo lo que una persona lee o le leen: textos, atributos, título y descripción. */
const textos = (p) => p.evaluate(() => {
  const limpio = (s) => (s || '').replace(/\s+/g, ' ').trim();
  const fuera = 'script,style,noscript,svg,.rk-belt,[data-px="laureles-titulo"] ~ ul,.rf-ig'; // .rf-ig: publicaciones de Instagram del cliente
  const lista = [document.title, document.querySelector('meta[name="description"]')?.content];
  const leer = (raiz) => {
    for (const e of raiz.querySelectorAll('*')) {
      if (e.closest(fuera)) continue;
      if (e.tagName === 'TEMPLATE') { leer(e.content); continue; }
      for (const a of ['aria-label', 'alt', 'placeholder', 'title', 'data-texto', 'data-titulo', 'data-antetitulo', 'data-linea', 'data-enlace-texto', 'data-manuscrito']) lista.push(e.getAttribute(a));
      for (const n of e.childNodes) if (n.nodeType === 3) lista.push(n.textContent);
    }
  };
  leer(document.body);
  return [...new Set(lista.map(limpio).filter((s) => /\p{L}{2}/u.test(s)))];
});

test('inglés @movil: cada página existe en /en/, sin texto en español, sin enlaces a páginas en español y sin desborde', async ({ browser, viewport }) => {
  test.setTimeout(240_000);
  const fallos = [];
  for (const [es, en] of RUTAS) {
    const esp = await abrir(browser, viewport, WP + es, { avisos: true });
    const español = new Set(await textos(esp));
    await esp.context().close();
    const p = await abrir(browser, viewport, WP + en, { avisos: true });
    if (p.url() !== WP + en) fallos.push(`${en}: terminó en ${p.url()}`);
    await recorrer(p);
    const lang = await p.locator('html').getAttribute('lang');
    if (!lang.startsWith('en')) fallos.push(`${en}: lang="${lang}"`);
    const nombres = new Set((await p.locator('.bl-c h3').allTextContents()).map((t) => t.trim())); // los proyectos se llaman igual en los dos idiomas
    for (const t of await textos(p)) if (español.has(t) && !IGUALES.test(t) && !nombres.has(t)) fallos.push(`${en}: sigue en español «${t.slice(0, 70)}»`);
    const enlaces = await p.evaluate((wp) => [...document.querySelectorAll('a[href]:not([data-idioma] a)')].map((a) => a.href)
      .filter((h) => h.startsWith(wp) && !h.startsWith(`${wp}en/`) && !h.startsWith(`${wp}wp-`)), WP);
    for (const h of new Set(enlaces)) fallos.push(`${en}: enlaza a ${h.replace(WP, '/')}`);
    const desborde = await p.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    if (desborde) fallos.push(`${en}: desborde ${desborde}px`);
    await p.context().close();
  }
  expect(fallos).toEqual([]);
});

test('inglés: ESP/ENG lleva a la misma página en el otro idioma', async ({ browser, viewport }) => {
  const p = await abrir(browser, viewport, `${WP}nosotros/`);
  const grupo = p.locator('[data-px="idioma"]');
  await expect(grupo.locator('[aria-current="true"]')).toHaveText('ESP');
  for (const [desde, hacia] of [['nosotros/', 'en/about/'], ['servicios/turismo/', 'en/services/tourism/'], ['', 'en/'], ['blog/', 'en/blog/']]) {
    await p.goto(WP + desde);
    await grupo.getByRole('link', { name: 'ENG' }).click();
    await expect(p).toHaveURL(WP + hacia);
    await expect(grupo.locator('[aria-current="true"]')).toHaveText('ENG');
    await grupo.getByRole('link', { name: 'ESP' }).click();
    await expect(p).toHaveURL(WP + desde);
  }
});

test('inglés, formularios: avisos y agradecimiento en inglés, y el correo llega diciendo de qué idioma vino', async ({ browser, viewport }) => {
  const F = '#contacto-home';
  const inicio = await abrir(browser, viewport, `${WP}en/`);
  await inicio.locator(`${F} .stf-chip`, { hasText: 'Tourism' }).click();
  await inicio.locator(`${F} input[name="reffki_nombre"]`).fill('Ann');
  await inicio.locator(`${F} input[name="reffki_contacto"]`).fill('1234');
  await inicio.locator(`${F} .stf-send`).click();
  await expect(inicio.locator(`${F} .wpcf7-not-valid-tip`)).toHaveText('Please leave a valid WhatsApp or email.');
  await inicio.locator(`${F} input[name="reffki_contacto"]`).fill('ann@example.com');
  const antes = correos().length;
  await inicio.locator(`${F} .stf-send`).click();
  await expect(inicio.locator(`${F} .stf-ok p`)).toHaveText("Thanks, Ann! We'll be in touch soon.");
  await expect(inicio.getByRole('button', { name: 'Send another' })).toBeVisible();

  const contacto = await abrir(browser, viewport, `${WP}en/contact/`);
  const f = 'form.rf-form';
  await expect(contacto.locator(`${f} .rf-aviso a`)).toHaveAttribute('href', `${WP}en/privacy-notice/`);
  await contacto.locator(`${f} button[type="submit"]`).click();
  await expect(contacto.locator(`${f} .wpcf7-not-valid-tip`)).toHaveText(['Please enter your name.', 'Please leave a valid WhatsApp or email.']);
  await contacto.locator('#contacto-name').fill('Ann');
  await contacto.locator('#contacto-contact').fill('ann@example.com');
  await contacto.locator(`${f} button[type="submit"]`).click();
  await expect(contacto.locator('div[role="dialog"]')).toContainText('Received.');
  const nuevos = correos().slice(antes);
  expect(nuevos).toHaveLength(2);
  for (const m of nuevos) expect(m.subject).toContain('sitio en inglés');
  expect(nuevos[0].message).toContain('Tipo: Tourism');
});
