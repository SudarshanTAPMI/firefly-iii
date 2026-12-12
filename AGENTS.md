# Firefly III agent guide

This working draft applies across the repository. Use it as the shared starting point for Codex, Claude, Gemini, and other coding agents. If your tool needs an explicit instructions file, point it to this document. Keep shared guidance here so it stays consistent.

## Branch workflow

**Never edit files, commit, or push directly on `main`.** This applies to every task, including documentation and small fixes.

1. Run `git status --short --branch` before editing. Check the current branch and preserve any existing work.
2. For a new task, create and switch to a descriptive branch from the intended base. For example, run `git switch -c feature/budget-filters main`. When continuing an existing task, reuse its dedicated branch.
3. Confirm the active branch with `git branch --show-current`. If it shows `main` or returns no branch, resolve that before editing. Keep all changes and commits on the task branch.

## Before editing

1. Inspect existing changes in files you plan to touch.
2. Identify the affected workflow and what a successful change should do. Trace one similar implementation through its route, controller, data access, and response or view.
3. Choose the smallest change that covers the workflow. Keep unrelated refactors, dependency upgrades, and generated files out of the diff.

## Find the right code

Firefly III uses PHP 8.4 or later and Laravel 12. The `FireflyIII\` namespace maps to `app/`.

| Area | Start here |
| --- | --- |
| Web requests | `routes/web.php`, `app/Http/Controllers/`, `resources/views/` |
| API requests | `routes/api.php`, `routes/api-noauth.php`, `app/Api/`, `app/Transformers/` |
| Data and business rules | `app/Models/`, `app/Repositories/`, `app/Services/`, `app/Support/` |
| Validation and access | `app/Http/Requests/`, `app/Validation/`, `app/Policies/`, route middleware |
| Schema changes | `database/migrations/` |

Follow nearby code and `.editorconfig`. Keep strict types and existing license headers in PHP files. Reuse the feature's repository interfaces, validation, and translation helpers. For new UI text, check existing keys in `resources/lang/en_US/` and the translation system used by the component.

## Protect financial data

- Preserve user and user-group scoping on reads and writes. For changes to access control, test both an allowed request and an attempt to access another user's records.
- Keep monetary amounts in the existing decimal representation. Avoid floating-point arithmetic. Check signs, currency precision, and rounding with concrete expected values. For transfers, verify both account balances.
- Distinguish zero from missing data and failed requests. For date-sensitive totals, include a period boundary in the regression test.
- Use synthetic examples and an isolated test database. Keep credentials, account details, and personal transaction data out of commits, logs, screenshots, and reports. Never reset a live database or regenerate an existing application key for setup.
- Use `composer install` for a fresh checkout with the lockfile. Review `composer.json` before changing dependencies. The update hooks include a database upgrade and Passport key commands.

## Work on the UI

Identify the layout used by the route before changing assets. Run workspace commands from the repository root.

| Surface | Where to edit and how to verify |
| --- | --- |
| v1 Twig shell | Start with `resources/views/layout/default.twig` and `resources/views/partials/menu-sidebar.twig`. The browser loads `public/v1/css/instrument-panel*.css` directly. Refresh the page after CSS-only changes. |
| v1 bundled components | Edit `resources/assets/v1/src/`. Run `npm run development --workspace=v1` for Laravel Mix. |
| v2 Blade UI | Check `resources/assets/v2/src/`. Use `npm run dev --workspace=v2` for Vite. Inspect the output directory before `npm run build --workspace=v2` because the build empties it. |

For shared UI changes, check narrow and wide screens, keyboard navigation, zoom, and the affected light, dark, and glass styles. Preserve permission checks and feature flags when moving navigation. For dashboard changes, compare displayed values with known fixture totals.

Use [the UI audit](UI_UX_OVERHAUL_AUDIT.md) and [route inventory](UI_UX_ROUTE_INVENTORY.md) as leads. Confirm the current route and rendered view in code. Prior test results and permissions recorded in those notes apply to the work they describe.

## Verify and hand off

Start with the closest regression test. Add coverage for changed behavior and expand to the relevant suite when shared code changes.

| Check | Command from the repository root |
| --- | --- |
| One PHP file | `php -l path/to/file.php` |
| One test or class | `php vendor/bin/phpunit -c phpunit.xml --filter TestName --no-coverage` |
| Unit suite | `composer unit-test` |
| Integration suite | `composer integration-test` |
| Tracked changes | `git diff --check` and `git diff` |

Check `phpunit.xml` and the effective database connection before database-backed tests. A configured suite can have no active tests. Confirm the executed test count.

Review `git status --short` again, including new files. Summarize the behavior changed, checks run, and anything still unverified. When updating this guide, keep instructions reproducible and move task-specific progress into the relevant audit or issue.
