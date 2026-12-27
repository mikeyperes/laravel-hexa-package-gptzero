# laravel-hexa-package-gptzero

Sends a text to GPTZero and returns how likely it is that AI wrote it, for the whole text and per sentence. It does not change the text or decide what to do with the result.

## Identity

- Kind: Laravel package
- Package slug: `gptzero`
- Composer name: `hexawebsystems/laravel-hexa-package-gptzero`
- PHP namespace: `hexa_package_gptzero`
- Version: `2.1.0`
- Installed on: Publish

## Required packages and tools

- PHP `^8.2`: the language, declared in `composer.json`.
- Laravel: routes, views and logging. Not declared in `composer.json`.
- Alpine.js: the buttons and forms on the pages, loaded by the host's layout.
- Hexa Core `^11.20.0`: the settings page, credential and settings storage, page layout, sign-in and role checks, package card, activity log, the record of AI requests and the protected web client.

## Features

- **AI-text check.** `GptZeroService::detect($text)` returns `success`, `message` and, on success, `data` with `completely_generated_prob`, `average_generated_prob`, `overall_burstiness`, `sentences`, `predicted_class` and the full answer in `raw`. Main file: `src/Services/GptZeroService.php`.
- **On and off.** `isEnabled()` reads the setting. When off, `detect()` refuses and sends nothing.
- **Debug mode.** Only the first three sentences are sent.
- **Connection test.** `testConnection()` sends one short sentence with the saved key. It also runs when the check is off.
- **Usage record.** Every request is recorded through Hexa Core with its characters, words and outcome.

## How it is used

Every route needs a signed-in user whose role allows that route name (`web`, `auth`, `locked`, `system_lock`, `two_factor`, `role`).

| Route | Name | What it does |
| --- | --- | --- |
| `GET /gptzero/settings` | `gptzero.settings` | Settings page |
| `POST /gptzero/settings` | `gptzero.settings.save` | Saves the settings |
| `POST /gptzero/settings/test` | `gptzero.settings.test` | Connection test |
| `GET /raw-gptzero` | `gptzero.raw` | Test page for a text |
| `POST /gptzero/detect` | `gptzero.detect` | Checks `text`, at least 10 characters |

The package has no commands.

## Settings

- The GPTZero key: Hexa Core credential `gptzero` / `api_key`, no default. Set it at `/gptzero/settings`. While that is empty, the older setting `gptzero_api_key` is still read; a saved key goes before it.
- `gptzero_enabled`: whether checks run. Default on, changed at `/gptzero/settings`.
- `gptzero_debug_mode`: sends only three sentences. Default off, changed at `/gptzero/settings`.
- `gptzero_status`: the answer of the last connection test, without the key.
- `gptzero.enabled` and `gptzero.api_url` in `config/gptzero.php`: the starting value of the switch, and the address checks are sent to.
- `gptzero.version`: the package version.

## Extension points

- `gptzero.api_url`: the host can send checks to another address.
- The package offers no events and no contracts.

## What it calls

- Hexa Core: `CredentialService`, `Setting`, `SafeOutboundHttpClient`, `AiTransactionRecorder`, `PackageRegistryService` and the shared settings page in `Library\ServiceSettings`, which `SettingsService` fills in.
- GPTZero, at `api.gptzero.me`: its text check, version 2. No redirects, at most 4 MB and 30 seconds (15 for the connection test).

## Code layout

- `src/Services/`: the connection to GPTZero.
- `src/Http/Controllers/`: the pages and their actions.
- `src/Providers/`: the service provider.
- `config/` and `routes/`: defaults and routes.
- `resources/views/`: the settings page, its card on the application's settings page, and the test page.
- `tests/`: the tests.

## Tests

Covered: the request and its limits, the result fields, failures without showing the key, the settings page, its switches and who may open it, and that the package starts with every route behind sign-in.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-gptzero`
