// Imprime el HTML renderizado de la referencia. Uso: node tools/ref-dom.mjs "<selector>" [ruta] [ancho]
import { chromium } from '@playwright/test';
const [selector, ruta = 'home', ancho = '1440'] = process.argv.slice(2);
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: Number(ancho), height: 900 } });
await page.goto(`http://127.0.0.1:8765/#${ruta}`, { waitUntil: 'load' });
await page.waitForTimeout(1500);
const html = await page.$$eval(selector, (els) => els.map((e) => e.outerHTML).join('\n\n'));
console.log(html.replace(/data:[^"')\s]{80,}/g, 'data:…'));
await browser.close();
