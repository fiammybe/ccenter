# Contact Center 2.0

## Requirements
ImpressCMS 2.0.4, PHP 8.2 – 8.4. Earlier PHP versions are not supported.

## What changed
 * **PHP 8.2–8.4 and ImpressCMS 2.0.4**: the module no longer uses removed APIs; no deprecations are raised by module code.
 * **Built on the IPF classes**: forms, messages and log lines are `icms_ipf_Object`s with handlers; the administration lists use
   `icms_ipf_view_Table`, the form editor is the IPF form of the object with a few module-defined controls.
 * **JSON storage**: form definitions (`defs`), option variables (`optvars`), message bodies (`body`) and the default options
   (`def_attrs`) are stored as JSON. The module still reads the earlier text formats until the update has converted them.
   The earlier definition syntax stays available: it can be typed in the editor (it is converted on saving), and a definition can be
   shown as lines or as JSON (`?format=json`).
 * **Access** to a form is an ImpressCMS group permission (`form_view`). The `grpperm` column is kept and written in step, so a downgrade works.
 * **Security**: every change needs the security token; uploaded files are served safely; list parameters are validated;
   the administration tables no longer accept arbitrary sort columns; messages of other people stay closed to ordinary members.
 * **Front end**: same URLs, templates and template variables. The form title in message lists is escaped.

## Upgrade notes
 * **Template overrides**: if you override module templates in a theme or in the database, add the token field to your copies:
   `<{$form.token}>` in the form and confirmation templates, `<{$token}>` in the message template. Without it, posting a form
   shows "the form has expired". Custom form templates get the token through `{SUBMIT}`.
 * **Blocks** that show a form must not be cached (the token is per visitor).
 * **Administration forms**: the access groups field is `form_view[]` (was `grpperm[]`), the save button is `create_button` / `modify_button`
   (was `formdefs`); the "Change" button for the contact group is gone (choosing a group reloads the form).
 * **Removed**: the Japanese EUC-JP language pack (`ja_utf8` stays), the FCKeditor option of the description editor, the AJAX
   user search, and the helpers `ListCtrl`, `CcBreadcrumbs`, `cc_message_entry`, `cc_delete_message` of `functions.php`.
 * **Default options** (module preference) are JSON, e.g. `{"size":60,"rows":5,"cols":50,"notify_with_email":0}`.
   `notify_with_email` now really defaults to off.
 * **Core deprecations**: `icms_ipf_view_Table` of ImpressCMS 2.0.4 uses `FILTER_SANITIZE_STRING`, deprecated since PHP 8.1. This can show up
   in the debug log of the administration lists; it comes from the core and is not changed by this module.
 * **Uninstall** removes the module tables and permissions; uploaded attachments in `uploads/ccenter` stay and can be deleted by hand.

## Rollback
Re-install the earlier files. Forms keep their `grpperm`; form definitions can be exported to the earlier line syntax from the editor
(`?format=lines`), and message bodies in JSON are not readable by the earlier version (restore the backup of `ccenter_message`).

## Tests
End-to-end tests on PHP 8.2, 8.3 and 8.4 against ImpressCMS 2.0.4 and against the `main` branch (2.1.0 Beta), unit tests, PHPStan (level 1) and an upgrade test from the earlier version
(including a 0.x table layout). The GitHub workflow in `.github/workflows/ci.yml` has not been run yet; the PHPCompatibility check is therefore unverified.
