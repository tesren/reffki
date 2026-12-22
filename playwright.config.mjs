import { defineConfig } from '@playwright/test';


export default defineConfig({
  testDir: './tests',
  timeout: 60_000,
  expect: { timeout: 8_000 },
  workers: 1, // con dos, los videos agotan los procesos de Apache de MAMP y las cargas se cuelgan
  reporter: [['line']],
  use: { baseURL: 'http://localhost:8888/wordpress-reffki-films/', actionTimeout: 10_000 },
  // Aspecto (@visual): los cuatro anchos. Uso: escritorio, y en móvil solo lo marcado @movil.
  projects: [
    { name: 'escritorio', use: { viewport: { width: 1440, height: 900 } } },
    { name: 'movil', use: { viewport: { width: 375, height: 812 } }, grep: /@visual|@movil/ },
    { name: 'tablet', use: { viewport: { width: 768, height: 1024 } }, grep: /@visual/ },
    { name: 'grande', use: { viewport: { width: 1920, height: 1080 } }, grep: /@visual/ },
  ],
  webServer: [
    { command: 'python3 -I -m http.server 8765 --bind 127.0.0.1 --directory docs/design-reference', url: 'http://127.0.0.1:8765/', reuseExistingServer: true },
    // El diseño anterior: referencia de lo que el sitio conserva aunque el diseño nuevo lo quitó.
    { command: 'python3 -I -m http.server 8766 --bind 127.0.0.1 --directory docs/design-reference-v3', url: 'http://127.0.0.1:8766/', reuseExistingServer: true },
  ],
});
