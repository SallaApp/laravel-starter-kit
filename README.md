<div align="center">
  <h1>Salla Apps Starter Kit</h1>
  <p>An awesome starter template to create your Salla Apps today!</p>
</div>

## Overview

This is a Laravel 13 starter app with the authorization and webhooks you need to build an app on the [Salla APIs](https://docs.salla.dev/).

## Prerequisites

- PHP 8.3 or higher and [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) 20.19+ or 22.12+
- An app in the [Salla Partners Portal](https://salla.partners/), to get your client ID, client secret and webhook secret

## Installation

```bash
git clone https://github.com/SallaApp/laravel-starter-kit.git
cd laravel-starter-kit
composer install
npm install
cp .env.example .env
touch database/database.sqlite
php artisan setup
npm run build
php artisan serve
```

`php artisan setup` asks for your Salla app credentials, saves them in `.env` and creates the database tables.

SQLite is the default database. To use MySQL, uncomment and fill in the `DB_*` lines in `.env` before running the setup.

## Authorization Modes

Choose the mode during the setup. It must match the mode of your app in the Salla Partners Portal.

- **Easy mode (default):** Salla sends the access token to your `/webhook` URL. See [`StoreAuthorize.php`](app/Actions/App/StoreAuthorize.php).
- **Custom mode:** the merchant is redirected to your `/oauth/callback` URL, where your app requests the access token. See [`OAuthController.php`](app/Http/Controllers/OAuthController.php).

## Calling the Salla API

```php
$salla = app('salla.auth')->forUser($user);

$products = $salla->request('GET', 'https://api.salla.dev/admin/v2/products')['data'];
```

Expired access tokens are refreshed automatically.

## Webhooks

Each webhook event runs a class in [`app/Actions`](app/Actions). For example, `order.created` runs [`Order/Created.php`](app/Actions/Order/Created.php). Add your code to its `handle()` method.

To handle a new event:

```bash
php artisan make:webhook.event invoice.created
```

## Known Limitations

- The kit has no login page and no dashboard view yet, so you need to add them to use `/dashboard` and custom mode.

## Support

Report bugs in the [issue tracker](https://github.com/SallaApp/laravel-starter-kit/issues) or join [Salla Developers](https://t.me/salladev) on Telegram.

## Contributing

Fork the project, create a branch, commit your changes and open a pull request.

## Security

Please report security issues to security@salla.sa instead of the issue tracker.

## License

The MIT License (MIT).
