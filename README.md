<p align="center">
  <img src="https://github.com/luminovang/luminova/raw/main/docs/logo.svg" alt="Luminova PHP Framework" width="100%">
</p>

<h1 align="center">PHP Luminova Framework</h1>

<p align="center">
  A modular PHP framework for building web applications, APIs, and command-line tools.
</p>

<p align="center">
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.1+"></a>
  <a href="https://github.com/luminovang/luminova"><img src="https://img.shields.io/github/tag/luminovang/luminova?label=version" alt="Latest version"></a>
  <a href="https://packagist.org/packages/luminovang/framework"><img src="https://img.shields.io/packagist/dt/luminovang/framework?label=downloads" alt="Packagist downloads"></a>
  <a href="https://github.com/luminovang/luminova/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-2ea44f" alt="MIT license"></a>
  <a href="https://github.com/luminovang/luminova/issues"><img src="https://img.shields.io/github/issues/luminovang/luminova" alt="GitHub issues"></a>
</p>

<p align="center">
  <a href="https://luminova.ng/docs">Documentation</a> ·
  <a href="https://luminova.ng">Website</a> ·
  <a href="https://github.com/luminovang/luminova">Source code</a> ·
  <a href="https://www.youtube.com/@luminovang">Tutorials</a>
</p>

---

## Overview

This repository provides the Luminova project skeleton and application bootstrapping. It includes starter configuration and examples for **MVC** and **HMVC** applications.

## Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Run the application](#run-the-application)
- [Project structure](#project-structure)
- [Quick start](#quick-start)
  - [Attribute-based routing](#attribute-based-routing)
  - [Method-based routing](#method-based-routing)
  - [Render a view](#render-a-view)
- [Novakit commands](#novakit-commands)
- [Configuration](#configuration)
- [Documentation and support](#documentation-and-support)
- [Contributing](#contributing)
- [License](#license)

## Features

- **MVC and HMVC:** Organize application code into controllers, models, views, and optional modules.
- **Flexible routing:** Choose PHP attribute-based routes or register routes in route files.
- **HTTP and CLI applications:** Handle web requests and build command-line commands with routing support.
- **Database tools:** Use the database builder and ORM features for common data operations.
- **PHP templating:** Render native PHP views, with support for optional template engines such as Twig and Smarty.
- **Request and response handling:** Work with HTTP requests, responses, and application middleware.
- **Sessions and authentication support:** Manage session state and application user flows.
- **Storage integrations:** Work with local storage and supported cloud storage drivers.
- **File responses:** Deliver files and use supported temporary or permanent file links.
- **Localization:** Build applications that support multiple languages and locales.
- **Email and encryption:** Use framework integrations for common application needs.
- **SEO utilities:** Generate sitemaps and structured data with the available framework tools.
- **Caching and services:** Share application services and use supported caching integrations.
- **AI integrations:** Access supported AI model integrations when your application needs them.
- **Configurable features:** Adjust framework behavior through application environment settings.

## Requirements

- PHP **8.1 or later**
- [Composer](https://getcomposer.org/)
- PHP extensions:
  - `ext-json`
  - `ext-mbstring`
- Required packages are installed by Composer, including the PSR logging and HTTP client interfaces.
- Apache, Nginx, or the PHP built-in development server.

Some features require additional packages or PHP extensions. Check `composer.json` and the documentation for the requirements of each feature.

## Installation

Create a new project with Composer:

```bash
composer create-project luminovang/luminova my-project
cd my-project
```

Composer installs the project dependencies and runs the configured project setup scripts, including application key generation.

If setup did not generate an application key, run:

```bash
php novakit generate:key
```

## Run the application

Start the built-in development server:

```bash
php novakit server
```

Open the URL printed by Novakit in your browser.

## Project structure

| Path | What to edit |
| --- | --- |
| `app/Application.php` | Application lifecycle hooks and initialization. |
| `app/Kernel.php` | Service registration and resolution. |
| `app/Config/` | Application, database, session, template, and integration settings. |
| `app/Controllers/` and `app/Console/` | HTTP controllers, routable CLI controllers, and Novakit commands. |
| `app/Models/` | Application models. |
| `app/Modules/` | Optional HMVC modules. |
| `app/Tasks/` | Database-backed queues and filesystem schedules. |
| `bootstrap/` | Bootstrap helpers and constants. |
| `bin/` | Console entry points. |
| `resources/Views/` | Application templates. |
| `routes/` | Method-based route definitions. |
| `public/` | Web entry point and public assets. |
| `system/` | Framework system files and installed packages. |
| `writeable/` | Application logs, caches, and other runtime files. |

## Quick start

### Attribute-based routing

Enable attribute routing in your environment configuration:

```ini
feature.route.attributes = true
```

The scaffold provides a home controller in `app/Controllers/Http/MainController.php`. Its route follows this pattern.

```php
// /app/Controllers/Http/MainController.php

namespace App\Controllers\Http;

use Luminova\Attributes\Prefix;
use Luminova\Attributes\Route;
use Luminova\Base\Http\AbstractController;

#[Prefix('/(:base)', exclude: ['api'])]
class MainController extends AbstractController
{
    #[Route('/', methods: ['GET'])]
    public function home(): int
    {
        return $this->view('index');
    }
}
```

This maps `GET /` to the controller’s `home()` method. See [HTTP Routing](https://luminova.ng/docs/0.0.0/routing/http-requests-routing).

### Method-based routing

If you prefer defining routes in route files, disable attribute routing:

```ini
feature.route.attributes = false
```

Keep the controller’s `home()` action and configure the routing contexts in `public/index.php`. Register the route in `routes/web.php`.

```php
use Luminova\Routing\Router;

Router::get('/', 'MainController::home');
```

See [Method-Based Routing](https://luminova.ng/docs/0.0.0/routing/method-based-routing-definition) for context configuration and callback handlers.

### Render a view

A controller action can pass data to a view and specify the response content type and HTTP status.

```php
return $this->view(
    'index',
    ['title' => 'Welcome to PHP Luminova'],
    'html',
    200
);
```

The view name refers to a template in your application's configured view paths. Refer to the [official documentation](https://luminova.ng/docs) for view locations, rendering modes, and template options.

## Novakit commands

Run these commands from the project root.

| Command | Purpose |
| --- | --- |
| `php novakit list` | List available commands. |
| `php novakit server` | Start the local development server. |
| `php novakit generate:key` | Generate a key for a new application. |
| `php novakit task:run` | Process database-backed tasks. |
| `php novakit cron:run` | Run due filesystem tasks. |
| `php novakit sitemap` | Generate the site's XML sitemap. |

## Configuration

Review `.env` and `app/Config/` before deployment. Serve the application from `public/` with Apache or Nginx. See [Web Server Configuration](https://luminova.ng/docs/0.0.0/introduction/installation).

- Keep production secrets and credentials out of source control.
- Ensure `writeable/` is writable by the application process, with permissions limited to what the application needs.
- Configure session and cookie settings for your production domain.
- Set the appropriate production environment mode so assets and runtime behavior use production settings.
- Install optional packages and PHP extensions only for the features your application uses.

## Documentation and support

- **Documentation:** [luminova.ng/docs](https://luminova.ng/docs)
- **Website:** [luminova.ng](https://luminova.ng)
- **Source code:** [github.com/luminovang/luminova](https://github.com/luminovang/luminova)
- **Framework package:** [luminovang/framework on Packagist](https://packagist.org/packages/luminovang/framework)
- **Issues and bug reports:** [GitHub Issues](https://github.com/luminovang/luminova/issues)
- **Tutorials:** [Luminova on YouTube](https://www.youtube.com/@luminovang)
- **Contact:** [peter@luminova.ng](mailto:peter@luminova.ng)

When reporting a problem, include your PHP version, Luminova version, a clear description of the issue, and steps to reproduce it. Remove credentials and other private data from logs before sharing them.

## Contributing

Contributions to the project skeleton are welcome, especially improvements to project structure, default configuration, setup, and developer experience.

1. Open an issue to discuss a significant change or bug.
2. Keep changes focused and consistent with the existing project.
3. Test your changes before opening a pull request.
4. Describe what changed and how you tested it.

For changes to the core framework or its documentation, use the relevant repositories:

- [Framework source code](https://github.com/luminovang/framework)
- [Documentation source](https://github.com/luminovang/documentation)

## License

Luminova is open-source software released under the [MIT License](https://github.com/luminovang/luminova/blob/main/LICENSE).
