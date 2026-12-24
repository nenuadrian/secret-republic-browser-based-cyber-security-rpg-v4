<!--
Thank you for contributing to Secret Republic! The contributing guide covers the setup and the guidelines.
https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v4/development/contributing/
-->

## What this changes

<!-- Describe the change and why it is needed. Link the issue if there is one, for example "Fixes #12". -->

## How it was tested

<!-- List the commands you ran and the pages or missions you tried. -->

## Screenshots

<!-- Add before and after screenshots if a page looks different, or delete this section. -->

## Checklist

Tick what you have done and delete the lines that do not apply to your change.

- [ ] `composer lint` and `composer test` pass.
- [ ] `tests/smoke.sh` passes against a fresh stack, for changes to the UI or the database.
- [ ] New routes are covered in `tests/smoke.sh`.
- [ ] User input shown in views is escaped with `e()`.
- [ ] `fuel/app/db.sql` still installs on an empty MySQL 8+ database.
- [ ] The docs in `docs/src/content/docs/` describe the new behavior or configuration.
