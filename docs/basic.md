# Controller and Template Basics

## Overview

Use HTTP controllers to send JSON responses, render templates, and reuse rendered pages. The examples use a book catalog to show how to pass data to a view, render that view for email, configure caching, and organize templates. The CLI example shows how to register a command in a separate controller.

## Controllers

### HTTP Controllers

Place MVC HTTP controllers in `app/Controllers/Http/` and extend `Luminova\Base\Http\AbstractController`. The base class provides four lazily initialized dependencies.

| Property | Use |
| --- | --- |
| `$this->request` | Read the HTTP request, including its input and headers. |
| `$this->input` | Validate input from the current request. |
| `$this->app` | Access the application instance. |
| `$this->tpl` | Configure and render the controller's views. |

Override `onCreate()` when you need to configure those dependencies before a route handler runs. The HTTP examples use the same attribute routing convention as the [starter controller](../app/Controllers/Http/MainController.php). Set `feature.route.attributes = enable` in your application's `.env` to use the examples. The `Prefix` attribute declares the routing context and its error handler. Each `Route` attribute declares a path and its allowed HTTP methods.

### CLI Controllers

Place routable CLI controllers in `app/Controllers/Cli/` and extend `Luminova\Base\Cli\AbstractController`. Use `Group` and `Command` to register the command with attribute routing, and implement the required `help()` method. Returning `STATUS_ERROR` from `help()` allows the framework to display its standard help output.

```php
<?php
// app/Controllers/Cli/BooksController.php

namespace App\Controllers\Cli;

use Luminova\Attributes\Group;
use Luminova\Command\Terminal;
use Luminova\Attributes\Command;
use Luminova\Base\Cli\AbstractController;

#[Group(name: 'books')]
class BooksController extends AbstractController
{
    protected string $group = 'books';
    protected string $name = 'list';

    public function help(array $helps): int
    {
        return STATUS_ERROR;
    }

    #[Command('list')]
    public function listBooks(): int
    {
        Terminal::write('Basic Programming');

        return STATUS_SUCCESS;
    }
}
```

Run `php public/index.php books list` from the project root. See the [starter CLI controller](../app/Controllers/Cli/DemoController.php) for examples that read command options and prompt for input.

***

## Rendering Controller Responses

Use `$this->send()` for a response built directly from data, or `$this->view()` to render a template with that data. View caching applies to rendered templates. For more control over a direct response, use `$this->response()` or the `Luminova\Funcs\response()` helper.

### JSON Response Example

Add this method to the starter [REST controller](../app/Controllers/Http/RestController.php). That controller already imports `Route` and declares the `/api` prefix.

```php
#[Route('/api/books', methods: ['POST'])]
public function listBooks(): int
{
    return $this->send([
        ['id' => 100, 'name' => 'Basic Programming'],
        ['id' => 1001, 'name' => 'Advanced Programming'],
    ]);
}
```

A `POST /api/books` request receives a JSON array with HTTP status 200. The controller sends arrays and objects as JSON and returns the framework's handler status.

### Rendering a Template

MVC views live under `resources/views/`. The `templateEngine` setting in [the template configuration](../app/Config/Template.php) determines the file extension.

| Template engine | Extension |
| --- | --- |
| Built-in PHP engine (`default`) | `.php` |
| Smarty (`smarty`) | `.tpl` |
| Twig (`twig`) | `.twig` |

The PHP example uses the starter configuration, with template isolation disabled and variable prefixing enabled. The `title` and `books` options are available as `$this->_title` and `$this->_books`.

Create `resources/views/books.php`.

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($this->_title, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($this->_title, ENT_QUOTES, 'UTF-8') ?></h1>
    <ul>
        <?php foreach ($this->_books as $book): ?>
            <li>[<?= (int) $book['id'] ?>] <?= htmlspecialchars($book['name'], ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
```

Pass the template name without its extension. Keep `bookOptions()` in the controller when using the variations below.

```php
<?php
// app/Controllers/Http/BookController.php

namespace App\Controllers\Http;

use Luminova\Attributes\Route;
use Luminova\Attributes\Prefix;
use App\Errors\Controllers\AppError;
use Luminova\Base\Http\AbstractController;

#[Prefix(
    pattern: '/(:base)',
    exclude: ['api', 'webhook'],
    onError: [AppError::class, 'onWebError']
)]
class BookController extends AbstractController
{
    #[Route('/books', methods: ['GET'])]
    public function showBooks(): int
    {
        return $this->view('books', $this->bookOptions());
    }

    private function bookOptions(): array
    {
        return [
            'title' => 'My Book Website',
            'books' => [
                ['id' => 100, 'name' => 'Basic Programming'],
                ['id' => 1001, 'name' => 'Advanced Programming'],
            ],
        ];
    }
}
```

### Retrieving View Content

Use `$this->contents()` to render a template into a string for email, file output, or further processing. The method returns `null` when there is no rendered output. The example uses the configured mailer and disables caching for the email render so it uses the supplied data.

Add `use Luminova\Components\Email\Mailer;` to the book controller and add this helper. Call it from your mail-sending action with the recipient address selected by your application.

```php
private function emailBooks(string $email): bool
{
    $this->tpl->cacheable(false);
    $content = $this->contents('books', $this->bookOptions());

    return $content !== null && Mailer::to($email)
        ->subject('Book catalog')
        ->isHtml()
        ->send($content);
}
```

After a successful send, an HTTP action can redirect with `$this->response()->redirect('/thank-you')`.

### Custom View Headers

Set headers on `$this->tpl` before rendering. Use `header()` for one header or `headers()` for an associative array. For example, add either of these calls before the return statement in `showBooks()`.

```php
$this->tpl->header('X-Catalog', 'books');
```

```php
$this->tpl->headers([
    'X-Catalog' => 'books',
    'Content-Language' => 'en',
]);
```

***

## View Caching

Enable automatic view caching in `.env`.

```ini
page.caching = true
page.cache.expiry = 3600
page.caching.immutable = false
```

`page.cache.expiry` is a duration in seconds. A value of `0` gives cached content a five-year lifetime. Set `page.caching.immutable` to `true` to add `immutable` to the cache-control header for content that stays unchanged during its lifetime.

### Automatic Caching

With caching enabled, the view looks for a valid cache entry when you call `$this->view()`. On a cache miss it renders the template and saves eligible output. The controller still runs, so any work done before `$this->view()`, such as fetching catalog entries, also runs.

### Manual Caching with Automatic Renewal

Use `onExpired()` to defer work until the view needs to be refreshed. Replace the body of `showBooks()` with the following code. The callback is the first argument. The optional second argument provides callback options, and the optional third argument selects the content type, which defaults to HTML.

```php
return $this->tpl->cache(3600)->onExpired(
    fn (array $options): int => $this->view('books', $this->bookOptions())
);
```

### Manual Caching and Renewal

For explicit control over the same workflow, replace the body of `showBooks()` with this version. `cache()` enables caching for the view, `expired()` checks whether the entry needs refreshing, and `reuse()` sends a valid cached response.

```php
$this->tpl->cache(3600);

if ($this->tpl->expired()) {
    return $this->view('books', $this->bookOptions());
}

return $this->tpl->reuse();
```

### Serving Cached Content Before Routing

With page caching enabled, configure the URL suffixes eligible for static cache delivery.

```ini
page.caching.statics = html
```

For `GET /books.html`, the framework can serve a valid matching HTML cache entry before invoking the controller. On a cache miss it strips the configured suffix for route matching and dispatches `GET /books`. The handler still determines the response type.

### Cache Exclusions and Inclusions

Set a cache policy in the controller's `onCreate()` method. Use `cacheExclude()` to omit named templates from automatic caching.

```php
protected function onCreate(): void
{
    $this->tpl->cacheExclude(['edit_book', 'book_payment', 'book_cart']);
}
```

Use `cacheOnly()` to restrict automatic caching to a list of templates. Both methods accept a template name or an array of names. An explicit `cache()` call forces caching for that view and bypasses these policies.

```php
protected function onCreate(): void
{
    $this->tpl->cacheOnly('books');
}
```

***

## View Directory Structure

Place templates shared by the main site directly under `resources/views/`. As the site grows, give sections such as the admin interface or API their own subdirectories when those sections use templates. For example, an admin controller can configure its view folder before rendering.

```php
protected function onCreate(): void
{
    $this->tpl->setFolder('admins');
}
```

A subsequent call to `$this->view('books', $options)` resolves `resources/views/admins/books.php` with the PHP engine. An API controller with its own templates can use `$this->tpl->setFolder('apis')`. In an HMVC application, view paths resolve under the controller's module `Views/` directory.

***

## Output Minification

Set `output.minify.html = true` in `.env` to minify HTML template output. Configure `output.minify.preserve.tags` to retain formatting inside tags such as `pre`, `code`, and `textarea`. You can also enable code block actions through `output.minify.codeblock.buttons`. The [starter environment file](../.dev.env) shows these settings.

To configure minification for a specific controller, use its `onCreate()` hook. This example preserves formatting in the listed tags and enables the copy action for code blocks.

```php
protected function onCreate(): void
{
    $this->tpl->htmlMinification(
        true,
        preserveTags: ['pre', 'code', 'textarea'],
        codeBlockButtons: ['copy']
    );
}
```

***

## Exporting Objects to PHP Templates

Enable `templateIsolation` in `app/Config/Template.php` to render PHP templates with the `$self` scope. With the default variable prefixing, use `$self->_title` for a view option in isolation mode. With isolation disabled, use `$this->_title`.

Call `$this->tpl->export()` to make a service available by name in templates. This example exposes an existing formatter instance and registers a class that implements `__invoke()` for lazy creation. Replace the formatter classes with services defined in your application.

```php
protected function onCreate(): void
{
    $this->tpl->export(new \App\Utils\BookFormatter(), 'bookFormatter');
    $this->tpl->export(\App\Utils\PriceFormatter::class, 'priceFormatter', shared: true);
}
```

With isolation enabled, access the existing object through `$self->bookFormatter` and invoke the lazy formatter with `$self->priceFormatter($amount)`. With isolation disabled, use the same aliases on `$this`. Reading a class export as a property gives you its class name, which you can use for static calls. Use `shared: true` to reuse the stored instance across calls to the alias. If you omit the alias, the class's short name becomes the export name.
