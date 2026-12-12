# DigiGAS architecture

## Overview

DigiGAS is a server-rendered web application for a solidarity purchasing group
(*gruppo di acquisto solidale*). It manages members, producers, product
catalogues, ordering windows (called hampers or *panieri*), orders, and related
community content. Administration, reporting, and communications are part of
the same application.

The repository bundles CakePHP 1.3.21 and its vendor libraries. This is a
legacy CakePHP MVC application, not a CakePHP 4 application: models combine
database access and business logic, and controllers render PHP `.ctp` views.
The framework version is defined in [cake/config/config.php](cake/config/config.php);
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
[app/config/routes.php](app/config/routes.php) maps `/` to the pages home
action, `/digigas` to hampers, `/forum` to forums, and `/admin` to the
administrative order index. CakePHP also resolves conventional controller and
action routes. If the installation marker is absent, the configured root route
points to the installer instead.

## Repository map

| Location | Responsibility |
| --- | --- |
| [app/controllers](app/controllers) | Public and `admin_` actions; orchestration, forms, redirects and output. |
| [app/models](app/models) | CakePHP models, associations, validation, query callbacks and domain operations. |
| [app/views](app/views) | Server-rendered templates, shared elements, helpers and layouts. |
| [app/webroot](app/webroot) | Web entry point, JavaScript, styles, images and file storage. |
| [app/config](app/config) | Routes, bootstrap, application and database configuration, schema and SQL scripts. |
| [app/locale](app/locale) | Translation resources; Italian strings are used throughout the application. |
| [app/tests](app/tests) | Legacy CakePHP test cases and fixtures. |
| [app/vendors](app/vendors) | Bundled PDF, spreadsheet and image libraries. |
| [cake](cake) | Bundled CakePHP framework, console and framework tests. |

## Request and rendering flow

1. The dispatcher loads routes and selects a controller action. The `admin`
   routing prefix is configured in [app/config/core.php](app/config/core.php).
2. Most controllers inherit [AppController](app/app_controller.php). Its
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

See [Hamper](app/models/hamper.php), [Product](app/models/product.php),
[OrderedProduct](app/models/ordered_product.php), [User](app/models/user.php)
and [MoneyBox](app/models/money_box.php). The base
[SQL schema](app/config/sql/digigas.sql) is supplemented by dated
`update_*.sql` scripts, which add or modify tables and columns. It is not by
itself the complete current schema.

## Main workflows

### Ordering and fulfillment

1. Administrators maintain sellers, categories, products and hampers. A
   hamper defines an ordering period and a set of products.
2. [HampersController](app/controllers/hampers_controller.php) lists active
   hampers and shows their products. Its actions require authentication.
3. [OrderedProductsController](app/controllers/ordered_products_controller.php)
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
[Statistic](app/models/statistic.php). Order summaries, account notifications
and newsletters use CakePHP's Email component.

Product spreadsheets are imported with PHPExcel. Order and hamper reports
have PDF and Excel output paths; PDF support is bundled with FPDF. The file
manager and upload behavior handle local files and images, with phpThumb used
for image operations.

## Authentication and authorization

[AppController](app/app_controller.php) configures CakePHP Auth with an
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

- [bootstrap.php](app/config/bootstrap.php) sets the timezone to
  `Europe/Rome`, loads application configuration and shared date functions.
- [AppController](app/app_controller.php) loads database-backed configuration
  through [Configurator](app/models/configurator.php), caching it with
  CakePHP's file cache. Email uses configured SMTP options when present,
  otherwise PHP mail.
- Database connection settings live in `app/config/database.php`; do not
  include deployed credentials in documentation or source changes.
- When `app/config/installed.txt` is absent, the installer writes configuration,
  runs the base SQL file and dated update scripts, creates an administrator,
  and writes the marker. It also attempts to set permissions on configuration,
  temporary and upload directories. See [Installer](app/models/installer.php)
  and [InstallerController](app/controllers/installer_controller.php).
- Runtime cache data is stored under `app/tmp`; uploads and generated files
  use local filesystem paths under the application webroot. The RSS model
  configures a file cache and retrieves remote feeds.

## Testing and maintenance considerations

Application tests and fixtures use the CakePHP 1.3 test suite and SimpleTest,
not the PHPUnit convention of newer CakePHP releases. The framework includes
a [web test entry point](app/webroot/test.php) and a console test suite; they
require a compatible runtime, SimpleTest and suitable test database
configuration. Several application tests are generated stubs or refer to
older fixtures, so their presence alone does not establish working coverage.

This repository includes legacy framework, JavaScript and PHP libraries. In
particular, the installer calls the removed PHP `mysql_*` API; compatibility
with a modern PHP runtime should be verified before deployment or upgrades.
Installation and schema scripts should be reviewed and tested on a disposable
database before use. The checked-in core configuration enables debug output,
so deployment configuration and exposure of development endpoints require
review.

This document describes the code and configuration in the repository; it does
not assert that the application has been deployed or tested in a particular
environment.
