# DigiGAS architecture

## Overview

DigiGAS is a server-rendered web application for a solidarity purchasing group
(*gruppo di acquisto solidale*). It manages members, producers, product
catalogues, ordering windows (called hampers or *panieri*), orders, and related
community content. Administration, reporting, and communications are part of
the same application.

The application now uses the bundled CakePHP 2.0.6 framework in
[lib/Cake](lib/Cake). The old [CakePHP 1.3 tree](cake) remains in the
repository for reference and is not the active runtime. This is a legacy MVC
application, not a CakePHP 4 application: models combine
database access and business logic, and controllers render PHP `.ctp` views.
The active framework version is defined in [lib/Cake/VERSION.txt](lib/Cake/VERSION.txt);
the application version is recorded in [VERSION](VERSION).

## System context

```text
Browser
  | HTTP requests and form submissions
  v
Web server -> app/webroot/index.php -> CakePHP dispatcher and router
                                        |
                                        v
                     Controllers -> Models -> MySQL database
                         |             |
                         |             +-> external RSS feeds (HTTP)
                         +-> Views / layouts -> HTML, RSS, PDF, Excel
                         +-> email via SMTP or PHP mail
                         +-> local files and uploaded images
```

The root [index.php](index.php) provides a fallback entry point when the web
server is not configured to use `app/webroot` as its document root.
[app/Config/routes.php](app/Config/routes.php) maps `/` to the pages home
action, `/digigas` to hampers, `/forum` to forums, and `/admin` to the
administrative order index. CakePHP also resolves conventional controller and
action routes. If the installation marker is absent, the configured root route
points to the installer instead.

## Repository map

| Location | Responsibility |
| --- | --- |
| [app/Controller](app/Controller) | Public and `admin_` actions; orchestration, forms, redirects and output. |
| [app/Model](app/Model) | CakePHP models, associations, validation, query callbacks and domain operations. |
| [app/View](app/View) | Server-rendered templates, shared elements, helpers and layouts. |
| [app/webroot](app/webroot) | Web entry point, JavaScript, styles, images and file storage. |
| [app/Config](app/Config) | Routes, bootstrap, application and database configuration, schema and SQL scripts. |
| [app/Locale](app/Locale) | Translation resources; Italian strings are used throughout the application. |
| [app/Test](app/Test) | Migrated legacy test cases, fixtures and focused migration tests. |
| [app/Vendor](app/Vendor) | Bundled PDF, spreadsheet and image libraries. |
| [app/Console](app/Console) | CakePHP 2 application console and commands. |
| [lib/Cake](lib/Cake) | Active bundled CakePHP 2.0.6 framework. |
| [cake](cake) | Retained CakePHP 1.3 framework; not used by the entry points. |

## Request and rendering flow

1. The dispatcher loads routes and selects a controller action. The `admin`
   routing prefix is configured in [app/Config/core.php](app/Config/core.php).
2. Most controllers inherit [AppController](app/Controller/AppController.php). Its
   `beforeFilter` configures authentication, email and application settings.
   Individual controllers can further restrict their actions.
3. Actions call CakePHP models, set view variables and render templates or
   redirect. Models define associations and contain business rules, including
   `beforeFind` and `beforeSave` callbacks.
4. Views compose templates, elements and helpers into layouts. The default
   layout serves the public site; `digigas` is used for admin routes. Separate
   layouts support installation, email, RSS, PDF and Excel output.

The UI uses server-rendered HTML with bundled jQuery, jQuery UI, CKEditor,
stylesheets and other browser assets. There is no separate frontend build
manifest in the repository root.

## Domain and data relationships

The principal relationships are declared in the models:

- A **Seller** has products and hampers. Users and sellers have a many-to-many
  relationship, used to associate seller representatives with producers.
- A **Product** belongs to a seller and a product category. A **Hamper**
  belongs to a seller and contains many products through `hampers_products`.
- An **OrderedProduct** is an order line linked to a user, seller, product and
  hamper. It stores quantity, value, options and payment/collection state.
- A **MoneyBox** entry belongs to a user and can reference an order line.
- Users belong to user groups. Product categories and user groups use CakePHP
  tree behavior; pages and news categories also have hierarchical features.
- News, forums and comments provide community content; the shared
  `Commentable` behavior also attaches discussions to products and hampers.

See [Hamper](app/Model/Hamper.php), [Product](app/Model/Product.php),
[OrderedProduct](app/Model/OrderedProduct.php), [User](app/Model/User.php)
and [MoneyBox](app/Model/MoneyBox.php). The base
[SQL schema](app/Config/sql/digigas.sql) is supplemented by dated
`update_*.sql` scripts, which add or modify tables and columns. It is not by
itself the complete current schema.

## Main workflows

### Ordering and fulfillment

1. Administrators maintain sellers, categories, products and hampers. A
   hamper defines an ordering period and a set of products.
2. [HampersController](app/Controller/HampersController.php) lists active
   hampers and shows their products. Its actions require authentication.
3. [OrderedProductsController](app/Controller/OrderedProductsController.php)
   submits an order to `OrderedProduct::buildOrder`, which checks the hamper
   is active and that the product belongs to the submitted seller, assigns the
   user and calculates the value. `OrderedProduct::save` merges matching order
   lines, including their options and note.
4. Administrators manage orders by user, seller or hamper, change paid and
   collected (`retired`) states, and produce summaries. Payment operations
   also attempt to write money-box entries.

### Content, reporting and communication

Pages, news, news categories, forums and comments provide the content and
community areas. News can be published as RSS; configured external RSS sources
are fetched using CakePHP's `HttpSocket`. Administrative statistics aggregate
paid and collected order lines by seller or user and by month; see
[Statistic](app/Model/Statistic.php). Order summaries, account notifications
and newsletters use CakePHP's Email component, with templates in
[app/View/Emails](app/View/Emails) and layouts in
[app/View/Layouts/Emails](app/View/Layouts/Emails).

Product spreadsheets are imported with PHPExcel. Order and hamper reports
have PDF and Excel output paths; PDF support is bundled with FPDF. The file
manager and upload behavior handle local files and images, with phpThumb used
for image operations.

## Authentication and authorization

[AppController](app/Controller/AppController.php) configures CakePHP Auth with an
active-user scope and controller authorization. It allows non-admin actions
by default; individual controllers explicitly deny or allow actions as needed.
Admin access is restricted by role: the shared authorization method rejects
roles above 2, and role 2 representatives are limited to configured controllers
and associated sellers. Seller restrictions are also applied in model
`beforeFind` callbacks for sellers, products, hampers and order lines.

Consequently, access behavior must be understood from both the base controller
and each action's controller and model; public access should not be inferred
solely from a URL. Sessions use PHP session storage. This description is of
the implemented controls, not a security assessment.

## Configuration, storage and installation

- [bootstrap.php](app/Config/bootstrap.php) sets the timezone to
  `Europe/Rome`, loads application configuration and shared date functions.
- [AppController](app/Controller/AppController.php) loads database-backed configuration
  through [Configurator](app/Model/Configurator.php), caching it with
  CakePHP's file cache. Email uses configured SMTP options when present,
  otherwise PHP mail.
- Database connection settings live in `app/Config/database.php` and use the
  CakePHP 2 `Database/Mysql` datasource, which requires PDO MySQL. Keep
  deployed credentials out of documentation and source changes.
- When `app/Config/installed.txt` is absent, the installer writes configuration,
  runs the base SQL file and dated update scripts, creates an administrator,
  and writes the marker. It also attempts to set permissions on configuration,
  temporary and upload directories. See [Installer](app/Model/Installer.php)
  and [InstallerController](app/Controller/InstallerController.php).
- Runtime cache data is stored under `app/tmp`; uploads and generated files
  use local filesystem paths under the application webroot. The RSS model
  configures a file cache and retrieves remote feeds.

## Testing and maintenance considerations

CakePHP 2 uses PHPUnit rather than SimpleTest. The
[web test entry point](app/webroot/test.php) and `app/Console/cake testsuite`
require a compatible PHPUnit installation and, for database-backed tests, a
separate test datasource. Many migrated application tests are generated stubs
or refer to older fixtures, so their presence does not establish working coverage.

The migration has been exercised with PHP 5.6 and PDO MySQL, not modern PHP.
The bundled framework and vendor libraries are obsolete; do not assume PHP 7
or 8 compatibility. Some legacy SQL uses zero dates and may need compatible
database SQL modes. PDF export uses `money_format()`, which is unavailable on
Windows PHP; PDF export was not fully verified there.
Installation and schema scripts should be reviewed and tested on a disposable
database before use. The checked-in core configuration enables debug output,
so deployment configuration and exposure of development endpoints require
review.

The migration has received targeted checks, not a complete regression test.
Email template rendering was checked using a debug transport, not real delivery.
Review the remaining features and deployment environment before production use.
