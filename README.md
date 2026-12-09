# Contact Center

Contact Center is an ImpressCMS module to create and manage web forms like "Contact us".

## Features
 * Highly customizable contact forms (text, radio, checkbox, select, textarea, mail, file, ... with templates)
 * Messages are stored in the database, with history, comments and attachments
 * Confirmation mails and notifications; response management by a person or a group in charge
 * Staff desk, "my messages", "contact for me", CSV export, blocks
 * Access to a form through ImpressCMS group permissions

## Requirements
 * ImpressCMS 2.0.4 (also tested on the `main` branch, 2.1.0 Beta)
 * PHP 8.2, 8.3 or 8.4
 * MySQL or MariaDB

## Installation
Copy the module to `modules/ccenter` and install it in the ImpressCMS module administration. A sample form is created.

## Update from an earlier version
 1. **Back up** the tables `ccenter_form`, `ccenter_message`, `ccenter_log` (and the `uploads/ccenter` folder).
 2. Replace the module files and run the module update in the ImpressCMS administration. The update can be repeated safely;
    it converts form definitions, option variables, message bodies and the default options to JSON, and the access groups to
    group permissions. The old `grpperm` column is kept in step.
 3. Read [RELEASE-NOTES-2.0.md](RELEASE-NOTES-2.0.md): templates that you have overridden need a small change.

## Languages
english, german, nederlands, ja_utf8, portuguese. Texts that are not translated yet are in English
(Portuguese and Japanese: translations are welcome).

## Development and tests
See [tests/README.md](tests/README.md): Docker stacks for PHP 8.2/8.3/8.4 with ImpressCMS 2.0.4, end-to-end tests
(Playwright), unit tests (PHPUnit), PHPStan and the upgrade test from the earlier version.
The design of this version is in [openspec/changes/refactor-ipf-php84-icms204](openspec/changes/refactor-ipf-php84-icms204).

## License
GPL version 2 or later (see the header of the source files).
