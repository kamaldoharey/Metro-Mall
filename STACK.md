# Metro Mall: Tech Stack Versions

## Used by the project

| Layer         | Technology       | Version                                                | How the version is known                                         |
| ------------- | ---------------- | ------------------------------------------------------ | ---------------------------------------------------------------- |
| Language      | PHP              | **5.6 or later** (tested on 5.6 and 8.3)               | `db.php` uses `mysqli`, `password_hash` and `...` arguments      |
| Database      | MySQL or MariaDB | **5.5.3 or later** (tested on MariaDB 10.11)           | `database/metro.sql` uses `utf8mb4`                              |
| Web server    | Apache           | **2.4 or later**                                       | `database/.htaccess` uses `Require all denied`                   |
| CSS framework | Bootstrap        | **4.0.0**                                              | File header in `css/` and `admin/css/`                           |
| Scripts       | Plain JavaScript | n/a                                                    | `js/hover.js`                                                    |
| Markup        | HTML             | HTML5                                                  | `<!DOCTYPE html>`                                                |

The repository does not pin versions. Apache was not part of the testing, which used PHP's built-in server. PHP needs the `mysqli` (with `mysqlnd`) and `openssl` extensions.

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
3. The code connects to `localhost` as `root` with an empty password, using the database `metro`. Set `DB_HOST`, `DB_USER`, `DB_PASS` or `DB_NAME` to change this.

With PHP 5.6, avoid MySQL 8: its default login method is not supported there.

## Notes

- PHP 5.6 stopped receiving security updates at the end of 2018. Use this setup for local development only.
- PHP 8 also works. Prefer a supported PHP 8 version for anything beyond local development.
