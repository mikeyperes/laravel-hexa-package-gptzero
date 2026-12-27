# Changelog

## 2.1.0 - 2026-12-27
- Changed: the settings page is Core's shared one: setup steps, the key, both switches and the test, one below the other. The address, the saved values and the answers of the test are the same. Needs Core 11.20.0.
- Added: each save writes a line to the activity log that says which switch changed. It was only in the system log before.
- Changed: the connection test is at `POST /gptzero/settings/test` (`gptzero.settings.test`). The old address `POST /gptzero/test` is gone; nothing else called it.
- Removed: the save address no longer takes a key. The page saves it through Core's key field, as before.

## 2.0.10 - 2026-12-27
- Removed: the list `setting_keys` in the settings file. Nothing read it.

## 2.0.9 - 2026-12-26
- Added: A test that the package starts in the application with every route behind sign-in, and the ownership file.

## 2.0.8 - 2026-09-08
- Changed: Detection and connection probes use the hardened provider transport.

Earlier release history is available in Git.
