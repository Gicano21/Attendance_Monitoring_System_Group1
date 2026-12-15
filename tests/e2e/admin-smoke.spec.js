const { test, expect } = require('@playwright/test');

test('login layout remains usable on mobile', async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  await page.goto('/myadmin');
  await expect(page.getByRole('heading', { name: 'Administrator sign in' })).toBeVisible();
  await expect(page.locator('.login-layout')).toHaveCSS('display', 'grid');
  await expect(page.getByRole('button', { name: 'Sign in' })).toBeVisible();
});

test('database maintenance page exposes a visible return action', async ({ page }) => {
  await page.goto('/maintenance');
  await expect(page.getByRole('heading', { name: 'Temporary maintenance' })).toBeVisible();
  await expect(page.getByRole('link', { name: 'Return to login' })).toBeVisible();
  await expect(page.getByRole('link', { name: 'Check database status' })).toBeVisible();
});

test('admin resource dialogs open and close on desktop', async ({ page }) => {
  const username = process.env.ATTENDANCE_ADMIN_USERNAME;
  const password = process.env.ATTENDANCE_ADMIN_PASSWORD;
  test.skip(!username || !password, 'Set ATTENDANCE_ADMIN_USERNAME and ATTENDANCE_ADMIN_PASSWORD');

  await page.goto('/myadmin');
  await page.getByLabel('Username').fill(username);
  await page.getByLabel('Password').fill(password);
  await page.getByRole('button', { name: 'Sign in' }).click();

  await page.setViewportSize({ width: 390, height: 844 });
  await expect(page.locator('.nav-toggle')).toBeVisible();
  await page.locator('.nav-toggle').click();
  await expect(page.locator('#main-navigation')).toHaveClass(/is-open/);
  await page.locator('.nav-toggle').click();

  for (const [path, buttonName] of [
    ['/myadmin/instructors', 'Add Instructor'],
    ['/myadmin/students', 'Add Student'],
    ['/myadmin/programs', 'Add Program'],
    ['/myadmin/courses', 'Add Course'],
  ]) {
    await page.goto(path);
    const openButton = page.getByRole('button', { name: buttonName });
    await expect(openButton).toBeVisible();
    await openButton.click();
    await expect(page.locator('dialog.resource-dialog[open]')).toBeVisible();
    await page.locator('dialog.resource-dialog[open] [data-dialog-close]').click();
  }
});
