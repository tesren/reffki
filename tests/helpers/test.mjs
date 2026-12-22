import { test as base, expect } from '@playwright/test';

// Cada prueba abre contextos propios; si quedan vivos, sus videos acaparan las conexiones de Apache.
export const test = base.extend({
  limpiar: [async ({ browser }, use) => {
    await use();
    await Promise.all(browser.contexts().map((c) => c.close()));
  }, { auto: true }],
});
export { expect };
