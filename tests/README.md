# Tests

Dependency-free unit tests for both plugins. They stub the WordPress and
WooCommerce functions the code under test touches, so no WordPress install or
database is required.

## Run

With a normal PHP 8.0+ CLI, from the repository root:

```sh
php tests/run.php
```

Under the flatpak SDK (see the global AGENTS.md for the PHP invocation), pass the
full path to the runner:

```sh
host-spawn flatpak run --filesystem=host --command=/usr/lib/sdk/php83/bin/php org.freedesktop.Sdk//24.08 /path/to/repo/tests/run.php
```

The runner exits non-zero when a test fails. GitHub Actions runs the lint and
this suite on pull requests (and pushes to `main`) via
`.github/workflows/tests.yml`.

## Layout

- `bootstrap.php` — constants, stubs, and autoloader registration.
- `TestSupport/` — assertions, shared state, and the WordPress/WooCommerce stubs.
- `Base/` — base plugin: fields, payloads, form registry, quotes, cleanup.
- `WooCommerce/` — add-on: product fields, product form, cart, order, downloads.

Each `test_*` function is one test. State is reset before every test, and uploads
go to a per-run temporary directory that is removed on shutdown.

## Scope

These cover the shared and public helper logic. Hook wiring, redirects, headers,
mail delivery, and real file streaming still need manual/live verification.
