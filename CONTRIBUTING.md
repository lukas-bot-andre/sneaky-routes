# Contributing

Thanks for your interest in improving sneaky-routes! For larger changes, please
open an issue first so the approach can be discussed.

## Workflow

1. Create a branch named `<issue-number>-<short-slug>` from `main`.
2. Keep commits in English and in the imperative mood ("Add nearby search").
3. Add or update tests for your change.
4. Make sure the test suite passes: `vendor/bin/phpunit`.
5. Run the code style fixer: `vendor/bin/pint`.
6. Open a pull request against `main` that references the issue
   ("Closes #12"). A maintainer reviews and merges the PR; please do not
   merge your own pull requests.

## Code style

- PHP 8.3+ / Laravel 13 conventions; Pint is the single source of truth.
- All repository content (code comments, commits, issues, PRs, docs) is
  written in English.
- New UI strings must be added to all four language files
  (`lang/{en,de,fr,es}/app.php`).

## Tests

- Feature tests mock the MOTIS API with recorded fixtures in `tests/fixtures`.
- Never make live API calls from tests.
- Do not include personal data in fixtures.
