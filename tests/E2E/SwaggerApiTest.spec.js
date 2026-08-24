import { test, expect } from '@playwright/test';

const BASE_URL = 'http://localhost';
const SWAGGER_URL = `${BASE_URL}/api/documentation`;
const TEST_USER = { email: 'test@example.com', password: 'password' };

test.describe('Swagger API Documentation E2E Tests', () => {
  let authToken = '';

  test('should load Swagger UI', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Verify page title and key elements
    await expect(page).toHaveTitle(/Swagger/i);
    await expect(page.locator('text=Task Management System API')).toBeVisible();
  });

  test('should authenticate via Login endpoint', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Find and expand the Login endpoint
    await page.locator('text=POST /api/login').click();
    await page.locator('text=Try it out').first().click();
    
    // Fill in credentials
    await page.locator('[placeholder*="email"]').fill(TEST_USER.email);
    await page.locator('[placeholder*="password"]').fill(TEST_USER.password);
    
    // Execute request
    await page.locator('button:has-text("Execute")').click();
    
    // Wait for response
    await page.waitForTimeout(1000);
    
    // Verify success response (200 status)
    const responseStatus = page.locator('text=/^200$/')
    await expect(responseStatus).toBeVisible();
    
    // Extract token from response body
    const responseBody = page.locator('.responses-inner pre').first();
    const responseText = await responseBody.textContent();
    const tokenMatch = responseText.match(/"token":"([^"]+)"/);
    
    if (tokenMatch) {
      authToken = tokenMatch[1];
      console.log('✓ Login successful, token extracted');
    } else {
      throw new Error('Token not found in login response');
    }
  });

  test('should list projects via Authorize + GET /api/projects', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Click Authorize button
    await page.locator('button:has-text("Authorize")').click();
    
    // Enter token in Bearer field
    await page.locator('[placeholder*="Bearer token"]').fill(authToken);
    await page.locator('button:has-text("Authorize")').click();
    
    // Close modal
    await page.locator('button:has-text("Close")').click();
    
    // Find and expand GET /api/projects
    await page.locator('text=GET /api/projects').click();
    await page.locator('text=Try it out').first().click();
    
    // Execute request
    await page.locator('button:has-text("Execute")').click();
    
    await page.waitForTimeout(1000);
    
    // Verify 200 response
    const responseStatus = page.locator('text=/^200$/').first();
    await expect(responseStatus).toBeVisible();
    
    // Verify response contains project data
    const responseBody = page.locator('.responses-inner pre').first();
    const responseText = await responseBody.textContent();
    
    expect(responseText).toContain('"status":"success"');
    expect(responseText).toContain('"data"');
    console.log('✓ Projects list retrieved successfully');
  });

  test('should get dashboard stats via GET /api/dashboard', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Authorize first (same as above)
    await page.locator('button:has-text("Authorize")').click();
    await page.locator('[placeholder*="Bearer token"]').fill(authToken);
    await page.locator('button:has-text("Authorize")').click();
    await page.locator('button:has-text("Close")').click();
    
    // Find and expand GET /api/dashboard
    await page.locator('text=GET /api/dashboard').click();
    await page.locator('text=Try it out').first().click();
    
    // Execute
    await page.locator('button:has-text("Execute")').click();
    
    await page.waitForTimeout(1000);
    
    // Verify 200 response with stats
    const responseStatus = page.locator('text=/^200$/').first();
    await expect(responseStatus).toBeVisible();
    
    const responseBody = page.locator('.responses-inner pre').first();
    const responseText = await responseBody.textContent();
    
    expect(responseText).toContain('total_projects');
    expect(responseText).toContain('total_tasks');
    expect(responseText).toContain('completed_tasks');
    expect(responseText).toContain('overdue_tasks');
    console.log('✓ Dashboard stats retrieved successfully');
  });

  test('should create a project via POST /api/projects', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Authorize
    await page.locator('button:has-text("Authorize")').click();
    await page.locator('[placeholder*="Bearer token"]').fill(authToken);
    await page.locator('button:has-text("Authorize")').click();
    await page.locator('button:has-text("Close")').click();
    
    // Find and expand POST /api/projects
    await page.locator('text=POST /api/projects').click();
    await page.locator('text=Try it out').first().click();
    
    // Fill in request body
    const requestBody = {
      name: 'Test Project via Swagger',
      description: 'Created via Playwright E2E test',
      status: 'active'
    };
    
    await page.locator('textarea').first().fill(JSON.stringify(requestBody));
    
    // Execute
    await page.locator('button:has-text("Execute")').click();
    
    await page.waitForTimeout(1000);
    
    // Verify 201 Created
    const responseStatus = page.locator('text=/^201$/');
    await expect(responseStatus).toBeVisible();
    
    const responseBody = page.locator('.responses-inner pre').first();
    const responseText = await responseBody.textContent();
    
    expect(responseText).toContain('Test Project via Swagger');
    console.log('✓ Project created successfully');
  });

  test('should return 401 without authentication', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Don't authorize, just try to hit a protected endpoint
    await page.locator('text=GET /api/projects').click();
    await page.locator('text=Try it out').first().click();
    
    // Execute without token
    await page.locator('button:has-text("Execute")').click();
    
    await page.waitForTimeout(1000);
    
    // Verify 401 Unauthorized
    const responseStatus = page.locator('text=/^401$/');
    await expect(responseStatus).toBeVisible();
    
    const responseBody = page.locator('.responses-inner pre').first();
    const responseText = await responseBody.textContent();
    
    expect(responseText).toContain('Unauthenticated');
    console.log('✓ Unauthenticated requests correctly return 401');
  });

  test('should return 404 for non-existent project', async ({ page }) => {
    await page.goto(SWAGGER_URL);
    
    // Authorize
    await page.locator('button:has-text("Authorize")').click();
    await page.locator('[placeholder*="Bearer token"]').fill(authToken);
    await page.locator('button:has-text("Authorize")').click();
    await page.locator('button:has-text("Close")').click();
    
    // Find GET /api/projects/{id}
    await page.locator('text=GET /api/projects/{id}').click();
    await page.locator('text=Try it out').first().click();
    
    // Fill in a non-existent ID
    await page.locator('[placeholder*="id"]').fill('99999');
    
    // Execute
    await page.locator('button:has-text("Execute")').click();
    
    await page.waitForTimeout(1000);
    
    // Verify 404 Not Found
    const responseStatus = page.locator('text=/^404$/');
    await expect(responseStatus).toBeVisible();
    
    const responseBody = page.locator('.responses-inner pre').first();
    const responseText = await responseBody.textContent();
    
    expect(responseText).toContain('Resource not found');
    console.log('✓ Non-existent resource returns 404');
  });
});
