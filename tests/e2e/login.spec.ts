import { test, expect } from '@playwright/test';

// Demo accounts come from `php database/seed.php`, which prints the shared password.
// Run with: E2E_PASSWORD=<printed password> npx playwright test
const email = process.env.E2E_EMAIL ?? 'patient@example.com';
const password = process.env.E2E_PASSWORD ?? '';

test.describe('Authentication', () => {
  test('login page renders', async ({ page }) => {
    await page.goto('login');
    await expect(page.getByRole('heading', { name: 'Connexion' })).toBeVisible();
  });

  test('wrong password is refused', async ({ page }) => {
    await page.goto('login');
    await page.fill('input[name="email"]', email);
    await page.fill('input[name="password"]', 'definitely-wrong-1A');
    await page.getByRole('button', { name: /Se connecter/i }).click();
    await expect(page.getByText(/incorrect/i)).toBeVisible();
  });

  test('valid credentials lead to the 2FA step', async ({ page }) => {
    test.skip(!password, 'Set E2E_PASSWORD to the password printed by database/seed.php');

    await page.goto('login');
    await page.fill('input[name="email"]', email);
    await page.fill('input[name="password"]', password);
    await page.getByRole('button', { name: /Se connecter/i }).click();
    await expect(page).toHaveURL(/\/verify-2fa/);
  });
});

test.describe('Hardening', () => {
  for (const path of ['logs/email.log', '.env', 'views/admin/settings.php', 'config/database.php', 'database/schema.sql', '.git/config']) {
    test(`${path} is not reachable`, async ({ request }) => {
      const response = await request.get(path);
      expect([403, 404]).toContain(response.status());
    });
  }
});
