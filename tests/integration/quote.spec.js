import { test, expect } from '@playwright/test';

test.describe('ksf_FA_Quote Quote Module', () => {
  test('should load quote list page', async ({ page }) => {
    await page.goto('/modules/ksf_FA_Quote/pages/quotes.php');
    await expect(page.locator('h1, h2')).toContainText(/Quote/i);
  });
});
