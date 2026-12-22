import { test as base, expect } from '@playwright/test';

// Cada prueba abre contextos propios; si quedan vivos, sus videos acaparan las conexiones de Apache.
// Google Tag Manager nunca sale a internet en las pruebas: ensuciaría las estadísticas reales del cliente.
const sinGoogle = (contexto) => contexto.route(/googletagmanager\.com/, (r) => r.fulfill({ contentType: r.request().resourceType() === 'document' ? 'text/html' : 'application/javascript', body: '' }));

export const test = base.extend({
  context: async ({ context }, use) => { await sinGoogle(context); await use(context); },
  estadisticas: [async ({ browser }, use) => {
    const original = browser.newContext.bind(browser);
    browser.newContext = async (opciones) => { const c = await original(opciones); await sinGoogle(c); return c; };
    await use();
    browser.newContext = original;
  }, { auto: true }],
  limpiar: [async ({ browser }, use) => {
    await use();
    await Promise.all(browser.contexts().map((c) => c.close()));
  }, { auto: true }],
});
export { expect };
