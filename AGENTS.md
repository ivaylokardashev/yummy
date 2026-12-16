<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

---

# Yummy Product Workflow Instructions

These instructions supplement the Laravel Boost guidelines above. Keep the existing Laravel/framework rules intact.

## Design-First Frontend Workflow

Before implementing or changing any frontend/UI feature:

1. Read the project `DESIGN.md` in full.
2. Inspect the relevant reference mockup(s) in `design/references/` and any related assets in `design/assets/`.
3. Identify the page, shared components, responsive behavior, and UI states affected by the feature.
4. If the feature requires a new or materially changed screen/component, create or update its mockup/design reference before implementing its Blade/CSS/JavaScript UI. Save project-owned design references under `design/`.
5. Implement the UI using real responsive and accessible HTML/Blade/CSS components. Never use a full-page screenshot as the implementation of interactive controls.
6. Follow the existing Yummy design tokens and component specifications. Do not invent a competing visual style.
7. If a new reusable component, token, or interaction pattern is introduced, update `DESIGN.md` so it remains the source of truth.
8. Verify the resulting UI against the selected reference and check desktop, tablet, and mobile layouts.

For backend-only changes that do not affect the user interface, do not generate a mockup unnecessarily.

## Test-Driven Development (Required)

Use the Red → Green → Refactor workflow for every feature and bug fix:

1. **Red — Write tests first.** Add or update automated tests describing the expected behavior, validation, authorization (if applicable), success cases, and relevant failure/edge cases.
2. Run the new tests and confirm they fail for the expected reason. Do not proceed based on a test that fails because of a broken test setup or unrelated environment issue.
3. **Green — Implement the feature.** Write the smallest maintainable implementation that makes the tests pass.
4. Run the focused tests again and confirm they pass.
5. **Refactor — Improve safely.** Refactor implementation and tests without changing expected behavior, then rerun the relevant tests.
6. Run the broader relevant regression suite before considering the work complete.

Tests must be written before the production feature code. Do not write the feature first and add tests afterward. For frontend behavior, add suitable automated coverage where the project's test setup supports it, and perform a browser/manual visual check for layout and interaction details.

## Definition of Done

A feature is complete only when:
- Its tests were written before implementation.
- The tests failed for the expected reason before implementation.
- The implementation makes the focused tests pass.
- Relevant regression tests pass.
- Frontend changes follow `DESIGN.md` and the selected mockups.
- Responsive behavior and important interaction/error states have been checked.
- Any changed design tokens or reusable UI patterns are documented.

# Brand Assets and Icon Management

Before implementing any frontend features or Blade templates, adhere to the following asset and iconography guidelines to ensure visual consistency and clean repository organization:

## 1. Asset Inspection & Logo Usage
- **Inspect Existing Assets:** Check the `design/assets/` directory for existing brand assets prior to writing frontend code.
- **Use Official Brand Logo:** Always use the supplied **Yummy** logo located in the design assets directory rather than recreating, redrawing, or replacing it with generic icons or text-only placeholders.
- **Avoid Duplicates:** Do not generate duplicate logo files, create unnecessary variations, or download alternative versions from external sources.

## 2. Laravel Asset Pipeline Integration
- **Runtime Availability:** Expose the supplied Yummy logo to the Laravel application through the appropriate runtime pipeline—either by placing a runtime copy in `public/images/` (referenced via `asset('images/...')`) or importing it through Vite in `resources/images/` (`Vite::asset(...)`).
- **Separation of Concerns:** Keep source design reference assets (`design/assets/`) strictly separate from runtime application assets (`public/` or `resources/`). Do not reference `design/assets/` directly in Blade views.

## 3. Iconography & Dependency Reuse
- **Lucide Icons:** Implement all UI icons using **Lucide Icons** in strict accordance with the iconography specifications in `DESIGN.md` (Outline style, `1.5px` stroke width, `16px–20px` sizing).
- **Reuse First:** Audit existing project dependencies (`package.json`, `composer.json`) and local assets before installing new icon packages or introducing redundant libraries.

# Brand Assets and Icon Management

Before implementing any frontend features or Blade templates, adhere to the following asset and iconography guidelines to ensure visual consistency and clean repository organization.

## 1. Asset Inspection & Logo Usage

* **Inspect Existing Assets:** Check the `design/assets/` directory for existing brand assets prior to writing frontend code.
* **Use Official Brand Logo:** Always use the supplied Yummy logo located in the design assets directory rather than recreating, redrawing, or replacing it with generic icons or text-only placeholders.
* **Avoid Duplicates:** Do not generate duplicate logo files, create unnecessary variations, or download alternative versions from external sources.

## 2. Laravel Asset Pipeline Integration

* **Runtime Availability:** Expose the supplied Yummy logo to Laravel through the project's existing asset pipeline. Use `public/images/` with Laravel's `asset()` helper or Vite with `Vite::asset()`, depending on the existing project configuration.
* **Separation of Concerns:** Keep source design reference assets (`design/assets/`) separate from runtime application assets (`public/` or `resources/`). Do not reference `design/assets/` directly in Blade views.
* **Logo Display:** Display the logo in the application navigation bar, following the sizing, spacing, and responsive guidelines in `DESIGN.md`.

## 3. Iconography & Dependency Reuse

* **Lucide Icons:** Implement UI icons using Lucide Icons in strict accordance with the iconography specifications in `DESIGN.md`, including outline style, approximately 1.5–2px stroke width, and 16–20px standard sizing.
* **Reuse First:** Audit existing project dependencies (`package.json`, `composer.json`) and local assets before installing new icon packages or introducing redundant libraries.
* **Consistency:** Do not mix Lucide with other icon libraries or use emoji as interface icons.
