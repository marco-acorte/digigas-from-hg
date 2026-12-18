# Installing DigiGAS

These instructions are for a **new, empty installation**, not an upgrade of
an existing DigiGAS database. The application bundles CakePHP 2.0.6 and
other legacy libraries; Composer is only needed for development tests.

**Use an isolated development or test environment.** PHP 5.6 and CakePHP
2.0 are obsolete and unsupported. The migration has only received targeted
testing and is not ready to be assumed safe for production.

## 1. Prepare the prerequisites

- PHP 5.6 with PDO MySQL and mbstring enabled. The migrated application was
  tested with PHP 5.6.40; PHP 7 and 8 compatibility has not been established.
- MySQL with a new, empty database and an account permitted to create and
  alter tables and read and write data in that database. A disposable MySQL
  8 instance was used for migration testing with `mysql_native_password`,
  `utf8mb3_unicode_ci`, and an empty SQL mode. Some scripts and data use
  zero dates; strict SQL modes may reject them. Configure compatibility on
  the isolated instance, not on a shared database server.
- Apache with PHP, `mod_rewrite`, and permission to use `.htaccess` rewrite
  rules. Other web servers need equivalent routing to the front controller.
- PHP sessions enabled and a browser that accepts session cookies.

The framework and PHPExcel are included in the repository. Real email
delivery and Windows PDF export were not verified; PDF export uses
`money_format()`, which is unavailable on Windows PHP.

## 2. Create the database

Create a **new empty database** and a dedicated database user using your
database administration tool. Grant the user the privileges needed to create
and modify the application's tables and data. Record the host, port,
database name, username, and password for the installer. Do not use an
existing application database: the installer runs schema and update scripts.

## 3. Prepare the application files

1. Copy or clone the repository into the isolated environment. This guide
   refers to that copy as the application directory.
2. The repository contains `app/Config/installed.txt`. In the **new copy
   only**, remove this marker to enable the installer. Never remove it from
   an existing installation merely to change settings: doing so exposes the
   installer and can overwrite configuration and modify its database.
3. The repository also tracks `app/Config/database.php` and
   `app/Config/config.php`. The installer **overwrites both files**; back up
   any configuration you need before proceeding. Do not commit generated
   credentials or local configuration changes.
4. Create `app/tmp/cache/models`, `app/tmp/cache/persistent`,
   `app/tmp/cache/rss`, `app/tmp/cache/views`, `app/tmp/logs`,
   `app/tmp/sessions`, `app/tmp/tests`, and `app/webroot/documents` if they
   do not exist. Ensure the web server user can write to `app/Config`,
   `app/tmp` and its subdirectories, and `app/webroot/documents`. The
   installer also attempts to change directory permissions, so check ownership
   and permissions if it fails.
5. Before creating any accounts, replace the example `Security.salt` and
   `Security.cipherSeed` values in `app/Config/core.php` with unique,
   private values appropriate to CakePHP 2. Keep a secure backup of them.
   Do not change the salt on an existing installation without a password
   migration plan: it affects password hashes.

## 4. Configure the web server

Point the site's document root to `app/webroot`, not the repository root.
Enable Apache rewrite rules and allow `.htaccess` overrides for that directory;
the supplied `app/webroot/.htaccess` directs application URLs to
`index.php`. Start Apache, PHP, and the isolated MySQL instance.

Access the installer only from a trusted local environment or over a secured
connection. The installer asks for database and administrator passwords, and
its password fields are displayed as text.

## 5. Run the installer

1. Open the site's root URL in a browser. Without the installation marker,
   the Italian-language installer should appear.
2. Under **Configurazione di base del sito**, enter the site name and
   general sender email address.
3. Under **Dati del database**, enter the database host, database name,
   username, and password. For a non-default port, enter the host as
   `hostname:port`; otherwise port 3306 is used.
4. Under **Dati dell'utente amministratore**, enter the administrator's
   username, password, email, first name, and last name. Save the credentials
   securely.
5. Select **Avanti**. The installer writes the configuration, runs
   `app/Config/sql/digigas.sql` followed by the `update_*.sql` scripts,
   creates the administrator, and creates `app/Config/installed.txt`.

The installer does not reliably stop when an individual SQL statement fails.
Even if it reports success, inspect the database and PHP/CakePHP logs for
errors and verify that the schema and dated updates were applied. If the
installation fails, diagnose the error and start again with a fresh empty
test database; a partial attempt may already have changed files and tables.

## 6. Verify and configure the installation

1. Confirm the site home page loads and the installation marker exists.
   Sign in with the administrator account and open `/admin`.
2. Check that the database contains the expected tables, then exercise the
   features you intend to use. The migration has not had a full regression
   test.
3. Configure SMTP in `app/Config/config.php` if needed; otherwise the
   application uses PHP mail. Test actual delivery separately.
4. Confirm the web server can still write runtime cache, logs, sessions and
   uploads after installation. Restrict access to configuration and
   credentials; the installer may have changed directory permissions.
5. Set `debug` to `0` in `app/Config/core.php` outside development, and
   restrict access to development and test endpoints. Review the obsolete
   runtime and application security before any deployment beyond an isolated
   environment.

For architecture and known migration limitations, see
[ARCHITECTURE.md](ARCHITECTURE.md).

## 7. Run the tests

The development dependencies include patched PHPUnit 8.5.52. The bundled
CakePHP 2.0.6 test runner is not compatible with this PHPUnit version or its
required PHP runtime: CakePHP 2.0.6 cannot run on PHP 7.2 and later, while
patched PHPUnit requires PHP 7.2 or later. Do not downgrade PHPUnit or bypass
Composer's security checks to run the legacy suite.

1. Install Composer dependencies from the repository root:

   ```sh
   composer install
   ```

   PHPUnit is installed as a development-only dependency in `vendor/`.
   Composer resolves dependencies against PHP 7.4.33 as configured in
   `composer.json`.
2. Verify the installed test runner and dependencies:

   ```sh
   vendor/bin/phpunit --version
   composer audit
   ```

The existing CakePHP 2 test suite must be migrated to a supported framework
and test-runner combination before it can be executed. Its fixtures also
require a dedicated, disposable test database; never point tests at a
production or shared database.
