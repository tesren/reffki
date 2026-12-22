// Vuelca el HTML renderizado de <main> de una ruta de la referencia, ya recorrida (para que las apariciones queden en su estado final).
// Uso: node tools/ref-pagina.mjs <ruta> [ancho] > archivo.html     (la referencia debe estar servida en :8765)
import { chromium } from '@playwright/test';
const [ruta, ancho = '1440'] = process.argv.slice(2);
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: Number(ancho), height: 900 } });
await page.goto(`http://127.0.0.1:8765/#${ruta}`, { waitUntil: 'load' });
await page.waitForTimeout(1500);
await page.evaluate(async () => {
  for (let y = 0; y < document.body.scrollHeight; y += 300) {
    scrollTo({ top: y, behavior: 'instant' });
    await new Promise((f) => setTimeout(f, 150));
  }
  await new Promise((f) => setTimeout(f, 2800));
  scrollTo({ top: 0, behavior: 'instant' });
});
await page.waitForTimeout(800);
const html = await page.$eval('main', (m) => m.innerHTML);
console.log(html.replace(/<style>.*?<\/style>/gs, '').replace(/data:[^"')\s]{80,}/g, 'data:…'));
await browser.close();
