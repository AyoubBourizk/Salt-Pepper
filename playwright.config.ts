import { defineConfig } from '@playwright/test';

// End-to-end tests run against a local Apache/XAMPP install.
// BASE_URL must end with a slash, e.g. http://localhost/php/
export default defineConfig({
  testDir: './tests/e2e',
  use: {
    baseURL: process.env.BASE_URL ?? 'http://localhost/php/',
    trace: 'retain-on-failure',
  },
});
