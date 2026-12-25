# Didit PHP SDK

Read [the shared design contract](docs/DESIGN.md) and [contribution and release procedures](CONTRIBUTING.md).

Use PHP 8.1–8.4, Composer, PSR-18/PSR-17 HTTP, and Python 3.10+ (standard library only).

- Install dependencies with `composer install`.
- Run `composer test`, `composer analyse` (PHPStan level max), and `composer lint` (PHP-CS-Fixer).
- Run generator tests with `python3 -m unittest discover -s codegen/tests`.
- Regenerate with `composer generate` and verify with `composer generate:check`.
- Mock HTTP in unit tests. Only `composer test:live` uses the sandbox and requires `DIDIT_SANDBOX_API_KEY`.

Edit the generator or naming overlay for changes to `src/Resources/`, `src/Types/`, `src/DiditClient.php`, `src/Params.php`, and `tests/Generated/`. Spec sync owns the upstream copies in `openapi/`. Core, exceptions, webhooks, Authentication, files, options and version are hand-written. Coordinate public contract changes across the seven SDKs.
