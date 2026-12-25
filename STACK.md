# Metro Mall: Tech Stack Versions

## Used by the project

| Layer         | Technology       | Version                                                | How the version is known                                         |
| ------------- | ---------------- | ------------------------------------------------------ | ---------------------------------------------------------------- |
| Language      | PHP              | **5.x only** (5.6 recommended)                         | The code uses `mysql_*` functions, which were removed in PHP 7.0 |
| Database      | MySQL or MariaDB | **5.5.3 or later** (MariaDB 10.x works for this range) | `database/metro.sql` uses `utf8mb4`                              |
| Web server    | Apache           | **2.4 or later**                                       | `database/.htaccess` uses `Require all denied`                   |
| CSS framework | Bootstrap        | **4.0.0**                                              | File header in `css/` and `admin/css/`                           |
| Scripts       | Plain JavaScript | n/a                                                    | `js/hover.js`                                                    |
| Markup        | HTML             | HTML5                                                  | `<!DOCTYPE html>`                                                |

PHP, MySQL/MariaDB and Apache versions are requirements worked out from the code. The repository does not pin them.

## Included but not loaded

No page references these files:

| Library              | Version | Location                  |
| -------------------- | ------- | ------------------------- |
| jQuery               | 1.11.1  | `js/jquery-1.11.1.min.js` |
| Bootstrap JavaScript | 4.0.0   | `admin/js/`               |

## Recommended local setup

XAMPP with PHP 5.6 bundles PHP, Apache 2.4 and MariaDB in one installer.

1. Copy the project into `htdocs`.
2. Import `database/metro.sql` in phpMyAdmin.
3. The code connects to `localhost` as `root` with an empty password, using the database `metro`.

MySQL 8 is best avoided: its default login method is not supported by the old `mysql_*` extension.

## Notes

- PHP 5.6 stopped receiving security updates at the end of 2018. Use this setup for local development only.
- Moving to PHP 8 requires replacing every `mysql_*` call with `mysqli` or PDO.
