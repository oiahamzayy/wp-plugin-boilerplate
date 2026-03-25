# WP Plugin Boilerplate

[![WordPress](https://img.shields.io/badge/WordPress-6.3%2B-21759B?style=flat-square&logo=wordpress)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php)](https://php.net)
[![PHPUnit](https://img.shields.io/badge/PHPUnit-10-blue?style=flat-square)](https://phpunit.de)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-green?style=flat-square)](LICENSE)

Production-ready WordPress plugin boilerplate. Skip the scaffolding and start building immediately with PSR-4 autoloading, a service container, admin/public separation, PHPUnit test setup, and WordPress Coding Standards enforcement.

---

## What's Included

| Feature | Implementation |
|---|---|
| **PSR-4 Autoloading** | Composer — no manual `require_once` chains |
| **Service Container** | Lightweight singleton container in `Plugin.php` |
| **Admin Separation** | `AdminManager` — menus, settings API, assets |
| **Public Layer** | `PublicManager` — frontend scripts, shortcodes |
| **AJAX Handlers** | `AjaxManager` — nonce-verified handlers for logged-in and public |
| **REST API** | `RestController` extending `WP_REST_Controller` |
| **DB Installer** | `Installer` — `dbDelta()` on activation, option defaults |
| **Settings API** | `register_setting()` / `add_settings_field()` — no custom form parsing |
| **PHPUnit** | Unit tests with WP stubs — no WP install required |
| **Code Standards** | `phpcs` with WordPress standard + PHPStan level 6 |

---

## Quick Start

### 1. Clone and rename

```bash
git clone https://github.com/oiahamzayy/wp-plugin-boilerplate.git my-plugin
cd my-plugin
```

Replace the following across all files (use find-and-replace):

| Placeholder | Replace with |
|---|---|
| `PluginBoilerplate` | `MyPlugin` (PHP namespace) |
| `wpbp` | `myplugin` (text domain, option prefix) |
| `WP Plugin Boilerplate` | `My Plugin` (plugin name) |
| `plugin-name.php` | `my-plugin.php` |

### 2. Install dependencies

```bash
composer install
```

### 3. Run tests

```bash
composer test
```

---

## Project Structure

```
wp-plugin-boilerplate/
├── src/
│   ├── Plugin.php              # Singleton bootstrap + service container
│   ├── Installer.php           # Activation/deactivation + DB setup
│   ├── Admin/
│   │   └── AdminManager.php    # Menus, settings, admin assets
│   ├── Public/
│   │   └── PublicManager.php   # Frontend assets, shortcodes
│   ├── Ajax/
│   │   └── AjaxManager.php     # AJAX handlers with nonce verification
│   └── Api/
│       └── RestController.php  # WP_REST_Controller extension
├── tests/
│   ├── bootstrap.php           # PHPUnit bootstrap with WP stubs
│   └── Unit/
│       └── PluginTest.php
├── templates/
│   └── admin/                  # Admin page templates
├── assets/
│   ├── css/
│   └── js/
├── languages/
├── composer.json
├── phpunit.xml
└── plugin-name.php             # Plugin entry point
```

---

## Service Container

The plugin ships with a minimal service container — no external dependencies:

```php
// Bind a service
wpbp()->bind( MyService::class, fn( $plugin ) => new MyService() );

// Resolve a service (singleton per request)
$service = wpbp()->get( MyService::class );
```

---

## Running Code Quality Tools

```bash
composer test      # PHPUnit
composer lint      # PHP_CodeSniffer (WordPress standard)
composer analyse   # PHPStan level 6
composer fix       # Auto-fix PHPCS issues
```

---

## License

GPL-2.0+ — see [LICENSE](LICENSE).
