# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: tests/E2E/SwaggerApiTest.spec.js >> Swagger API Documentation E2E Tests >> should get dashboard stats via GET /api/dashboard
- Location: tests/E2E/SwaggerApiTest.spec.js:87:3

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: locator.click: Test timeout of 30000ms exceeded.
Call log:
  - waiting for locator('button:has-text("Authorize")')

```

# Page snapshot

```yaml
- generic [active] [ref=e1]: "{\"status\":\"error\",\"message\":\"Something went wrong\",\"errors\":null}"
```

# Test source

```ts
  1   | import { test, expect } from '@playwright/test';
  2   | 
  3   | const BASE_URL = 'http://localhost';
  4   | const SWAGGER_URL = `${BASE_URL}/api/documentation`;
  5   | const TEST_USER = { email: 'test@example.com', password: 'password' };
  6   | 
  7   | test.describe('Swagger API Documentation E2E Tests', () => {
  8   |   let authToken = '';
  9   | 
  10  |   test('should load Swagger UI', async ({ page }) => {
  11  |     await page.goto(SWAGGER_URL);
  12  |     
  13  |     // Verify page title and key elements
  14  |     await expect(page).toHaveTitle(/Swagger/i);
  15  |     await expect(page.locator('text=Task Management System API')).toBeVisible();
  16  |   });
  17  | 
  18  |   test('should authenticate via Login endpoint', async ({ page }) => {
  19  |     await page.goto(SWAGGER_URL);
  20  |     
  21  |     // Find and expand the Login endpoint
  22  |     await page.locator('text=POST /api/login').click();
  23  |     await page.locator('text=Try it out').first().click();
  24  |     
  25  |     // Fill in credentials
  26  |     await page.locator('[placeholder*="email"]').fill(TEST_USER.email);
  27  |     await page.locator('[placeholder*="password"]').fill(TEST_USER.password);
  28  |     
  29  |     // Execute request
  30  |     await page.locator('button:has-text("Execute")').click();
  31  |     
  32  |     // Wait for response
  33  |     await page.waitForTimeout(1000);
  34  |     
  35  |     // Verify success response (200 status)
  36  |     const responseStatus = page.locator('text=/^200$/')
  37  |     await expect(responseStatus).toBeVisible();
  38  |     
  39  |     // Extract token from response body
  40  |     const responseBody = page.locator('.responses-inner pre').first();
  41  |     const responseText = await responseBody.textContent();
  42  |     const tokenMatch = responseText.match(/"token":"([^"]+)"/);
  43  |     
  44  |     if (tokenMatch) {
  45  |       authToken = tokenMatch[1];
  46  |       console.log('✓ Login successful, token extracted');
  47  |     } else {
  48  |       throw new Error('Token not found in login response');
  49  |     }
  50  |   });
  51  | 
  52  |   test('should list projects via Authorize + GET /api/projects', async ({ page }) => {
  53  |     await page.goto(SWAGGER_URL);
  54  |     
  55  |     // Click Authorize button
  56  |     await page.locator('button:has-text("Authorize")').click();
  57  |     
  58  |     // Enter token in Bearer field
  59  |     await page.locator('[placeholder*="Bearer token"]').fill(authToken);
  60  |     await page.locator('button:has-text("Authorize")').click();
  61  |     
  62  |     // Close modal
  63  |     await page.locator('button:has-text("Close")').click();
  64  |     
  65  |     // Find and expand GET /api/projects
  66  |     await page.locator('text=GET /api/projects').click();
  67  |     await page.locator('text=Try it out').first().click();
  68  |     
  69  |     // Execute request
  70  |     await page.locator('button:has-text("Execute")').click();
  71  |     
  72  |     await page.waitForTimeout(1000);
  73  |     
  74  |     // Verify 200 response
  75  |     const responseStatus = page.locator('text=/^200$/').first();
  76  |     await expect(responseStatus).toBeVisible();
  77  |     
  78  |     // Verify response contains project data
  79  |     const responseBody = page.locator('.responses-inner pre').first();
  80  |     const responseText = await responseBody.textContent();
  81  |     
  82  |     expect(responseText).toContain('"status":"success"');
  83  |     expect(responseText).toContain('"data"');
  84  |     console.log('✓ Projects list retrieved successfully');
  85  |   });
  86  | 
  87  |   test('should get dashboard stats via GET /api/dashboard', async ({ page }) => {
  88  |     await page.goto(SWAGGER_URL);
  89  |     
  90  |     // Authorize first (same as above)
> 91  |     await page.locator('button:has-text("Authorize")').click();
      |                                                        ^ Error: locator.click: Test timeout of 30000ms exceeded.
  92  |     await page.locator('[placeholder*="Bearer token"]').fill(authToken);
  93  |     await page.locator('button:has-text("Authorize")').click();
  94  |     await page.locator('button:has-text("Close")').click();
  95  |     
  96  |     // Find and expand GET /api/dashboard
  97  |     await page.locator('text=GET /api/dashboard').click();
  98  |     await page.locator('text=Try it out').first().click();
  99  |     
  100 |     // Execute
  101 |     await page.locator('button:has-text("Execute")').click();
  102 |     
  103 |     await page.waitForTimeout(1000);
  104 |     
  105 |     // Verify 200 response with stats
  106 |     const responseStatus = page.locator('text=/^200$/').first();
  107 |     await expect(responseStatus).toBeVisible();
  108 |     
  109 |     const responseBody = page.locator('.responses-inner pre').first();
  110 |     const responseText = await responseBody.textContent();
  111 |     
  112 |     expect(responseText).toContain('total_projects');
  113 |     expect(responseText).toContain('total_tasks');
  114 |     expect(responseText).toContain('completed_tasks');
  115 |     expect(responseText).toContain('overdue_tasks');
  116 |     console.log('✓ Dashboard stats retrieved successfully');
  117 |   });
  118 | 
  119 |   test('should create a project via POST /api/projects', async ({ page }) => {
  120 |     await page.goto(SWAGGER_URL);
  121 |     
  122 |     // Authorize
  123 |     await page.locator('button:has-text("Authorize")').click();
  124 |     await page.locator('[placeholder*="Bearer token"]').fill(authToken);
  125 |     await page.locator('button:has-text("Authorize")').click();
  126 |     await page.locator('button:has-text("Close")').click();
  127 |     
  128 |     // Find and expand POST /api/projects
  129 |     await page.locator('text=POST /api/projects').click();
  130 |     await page.locator('text=Try it out').first().click();
  131 |     
  132 |     // Fill in request body
  133 |     const requestBody = {
  134 |       name: 'Test Project via Swagger',
  135 |       description: 'Created via Playwright E2E test',
  136 |       status: 'active'
  137 |     };
  138 |     
  139 |     await page.locator('textarea').first().fill(JSON.stringify(requestBody));
  140 |     
  141 |     // Execute
  142 |     await page.locator('button:has-text("Execute")').click();
  143 |     
  144 |     await page.waitForTimeout(1000);
  145 |     
  146 |     // Verify 201 Created
  147 |     const responseStatus = page.locator('text=/^201$/');
  148 |     await expect(responseStatus).toBeVisible();
  149 |     
  150 |     const responseBody = page.locator('.responses-inner pre').first();
  151 |     const responseText = await responseBody.textContent();
  152 |     
  153 |     expect(responseText).toContain('Test Project via Swagger');
  154 |     console.log('✓ Project created successfully');
  155 |   });
  156 | 
  157 |   test('should return 401 without authentication', async ({ page }) => {
  158 |     await page.goto(SWAGGER_URL);
  159 |     
  160 |     // Don't authorize, just try to hit a protected endpoint
  161 |     await page.locator('text=GET /api/projects').click();
  162 |     await page.locator('text=Try it out').first().click();
  163 |     
  164 |     // Execute without token
  165 |     await page.locator('button:has-text("Execute")').click();
  166 |     
  167 |     await page.waitForTimeout(1000);
  168 |     
  169 |     // Verify 401 Unauthorized
  170 |     const responseStatus = page.locator('text=/^401$/');
  171 |     await expect(responseStatus).toBeVisible();
  172 |     
  173 |     const responseBody = page.locator('.responses-inner pre').first();
  174 |     const responseText = await responseBody.textContent();
  175 |     
  176 |     expect(responseText).toContain('Unauthenticated');
  177 |     console.log('✓ Unauthenticated requests correctly return 401');
  178 |   });
  179 | 
  180 |   test('should return 404 for non-existent project', async ({ page }) => {
  181 |     await page.goto(SWAGGER_URL);
  182 |     
  183 |     // Authorize
  184 |     await page.locator('button:has-text("Authorize")').click();
  185 |     await page.locator('[placeholder*="Bearer token"]').fill(authToken);
  186 |     await page.locator('button:has-text("Authorize")').click();
  187 |     await page.locator('button:has-text("Close")').click();
  188 |     
  189 |     // Find GET /api/projects/{id}
  190 |     await page.locator('text=GET /api/projects/{id}').click();
  191 |     await page.locator('text=Try it out').first().click();
```