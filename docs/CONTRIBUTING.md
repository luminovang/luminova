# Contributing to Luminova

This repository contains the Luminova project skeleton. Contributions to the starter application, default configuration, sample routes, setup scripts, and developer guides belong here. Send changes to the core framework or the public documentation to their respective repositories. [Framework source](https://github.com/luminovang/framework) · [Documentation source](https://github.com/luminovang/documentation)

## Set up a development checkout

1. Fork the repository on GitHub and clone your fork. Replace `YOUR-USERNAME` with your GitHub username.

   ```bash
   git clone https://github.com/YOUR-USERNAME/luminova.git
   cd luminova
   git switch -c describe-your-change
   ```

2. Install Composer and use a PHP version with the extensions required by [composer.json](../composer.json). The project declares PHP 8.1 or later, `ext-json`, and `ext-mbstring`. Composer also checks the PHP and extension requirements of the packages you install. Install dependencies from the project root.

   ```bash
   composer install
   ```

   If Composer reports that the lock file is out of sync, run `composer validate` to see which dependencies differ. If you need to resolve dependencies to continue, run `composer update` in your development checkout and review the resulting diff. The update script can refresh framework and starter files as well as the lock file. Include those changes in your pull request only when they are part of the contribution.

3. Prepare your local environment. If `.env` is missing, copy `.dev.env` to `.env`. Review the local hostname and environment mode, then generate an application key if `app.key` is empty.

   ```bash
   php novakit generate:key
   ```

4. Start the development server and open `http://localhost:8000`. Use `public/` as the document root if you run the application under Apache or Nginx.

   ```bash
   php novakit server
   ```

## Make and verify your change

- For a bug, reproduce the problem before changing the code. For a larger feature or change to default behavior, open an issue to discuss the use case and proposed approach. [Issue tracker](https://github.com/luminovang/luminova/issues)
- Keep the change focused and follow the conventions in neighboring files. Update the relevant sample or guide when a change affects how developers use the starter. [Controller and template basics](basic.md)
- Exercise the affected entry point. For an HTTP change, check the route, response status, and body. For a CLI change, run the affected command and check its output and exit status. Use local fixtures for changes that need a database or external service.
- Add or update tests when they can cover the behavior. The PHPUnit configuration looks for tests under `tests/`. If PHPUnit reports that the optional Tachycardia extension is unavailable, use the second command to run the suite without extensions. If PHPUnit reports `No tests executed!`, include the manual checks you performed.

  ```bash
  php system/plugins/bin/phpunit
  php system/plugins/bin/phpunit --no-extensions
  ```

- Run the Composer checks relevant to the change. `composer analyse` runs PHPStan, and `composer check` runs Rector in dry-run mode. If you use `composer cs-fix`, review the formatting diff before staging it.

## Open a pull request

Review `git status` and `git diff` before staging. Keep local environment changes, application keys, credentials, databases, and runtime output out of your commits. Put examples of new environment settings in `.dev.env` with safe defaults or placeholders.

Push your branch to your fork and open a pull request against the upstream `main` branch. Include the reason for the change, a short description of the implementation, the checks you ran and their results, and any setup or compatibility impact. Link the related issue if there is one.

## Report a bug

Include the Luminova and PHP versions, the relevant environment or routing mode, the smallest reproduction you can provide, and the expected and actual results. Remove credentials and personal data from any logs or configuration you share. [Issue tracker](https://github.com/luminovang/luminova/issues)
