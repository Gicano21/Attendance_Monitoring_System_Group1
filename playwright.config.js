const { defineConfig } = require('@playwright/test');

module.exports = defineConfig({
  testDir: './tests/e2e',
  timeout: 30_000,
  fullyParallel: false,
  retries: 0,
  reporter: 'line',
  use: {
    baseURL: process.env.APP_BASE_URL || 'http://127.0.0.1:8085',
    trace: 'retain-on-failure',
  },
});
