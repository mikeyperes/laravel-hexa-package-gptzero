# laravel-hexa-package-gptzero

Submit text to GPTZero for AI detection and return provider results through a service and a raw test page.

## Identity

- Kind · Laravel package
- Package slug · `gptzero`
- Composer · `hexawebsystems/laravel-hexa-package-gptzero`
- PHP namespace · `hexa_package_gptzero`
- Version · `2.0.8`
- Requires PHP · `^8.2`
- Installed on · Publish

## Features

- Call `GptZeroService::detect()` in `src/Services/GptZeroService.php` to score text. The service also provides a connection probe and records detector usage.
- Use the settings page to save the API credential, toggle the detector or debug mode, and test the connection.

## How it is used

These routes use the application’s authenticated web and role middleware.

| Route | Name |
| --- | --- |
| `GET /gptzero/settings` | `gptzero.settings` |
| `POST /gptzero/settings` | `gptzero.settings.save` |
| `POST /gptzero/test` | `gptzero.test` |
| `GET /raw-gptzero` | `gptzero.raw` |
| `POST /gptzero/detect` | `gptzero.detect` |

## Settings

- `gptzero_enabled` defaults to `true`. `gptzero_debug_mode` defaults to `false`. Change both on the GPTZero settings page.
- The settings page stores the API key in Core credentials. The service can also read the legacy `gptzero_api_key` setting.

## What it calls

GPTZero text prediction API and Hexa Core credential storage, settings, AI transaction recording, and outbound HTTP client.

## Code layout

- `src/` contains the provider and package implementation.
- `routes/` registers the package’s web routes.
- `config/` holds package defaults.
- `resources/` contains the package views and any browser assets.

## Tests

Coverage lives in `tests/Feature/GptZeroServiceTest.php`.

From the Publish application root, run `vendor/bin/phpunit packages/hexawebsystems/laravel-hexa-package-gptzero/tests`.
