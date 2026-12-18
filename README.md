[![Laravel Google Shopping Feed](.github/banner.png)](https://wearepixel.com.au/docs/laravel-google-shopping-feed)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/wearepixel/laravel-google-shopping-feed.svg)](https://packagist.org/packages/wearepixel/laravel-google-shopping-feed)
[![Tests](https://img.shields.io/github/actions/workflow/status/wearepixel/laravel-google-shopping-feed/tests.yml?label=tests)](https://github.com/wearepixel/laravel-google-shopping-feed/actions/workflows/tests.yml)
[![PHP Version](https://img.shields.io/packagist/php-v/wearepixel/laravel-google-shopping-feed.svg)](https://packagist.org/packages/wearepixel/laravel-google-shopping-feed)
[![Total Downloads](https://img.shields.io/packagist/dt/wearepixel/laravel-google-shopping-feed.svg)](https://packagist.org/packages/wearepixel/laravel-google-shopping-feed)
[![License](https://img.shields.io/packagist/l/wearepixel/laravel-google-shopping-feed.svg)](https://packagist.org/packages/wearepixel/laravel-google-shopping-feed)

Generate an XML product feed for Google Merchant Center from your Laravel app. Full documentation is at [wearepixel.com.au/docs/laravel-google-shopping-feed](https://wearepixel.com.au/docs/laravel-google-shopping-feed).

Return the feed from a controller so it is generated on each request and always matches your products.

## Requirements

- PHP 8.4+
- Laravel 10, 11, 12 or 13

## Installation

```bash
composer require wearepixel/laravel-google-shopping-feed
```

## Usage

```php
use Wearepixel\LaravelGoogleShoppingFeed\LaravelGoogleShoppingFeed;

$feed = LaravelGoogleShoppingFeed::init(
    title: 'My Store',
    description: 'My store product feed',
    link: 'https://mystore.com',
);

$feed->addItem([
    'id'           => 'item_001',
    'title'        => 'Blue Nikes',
    'link'         => 'https://mystore.com/products/blue-nikes',
    'g:price'      => '29.99 AUD',
    'g:image_link' => 'https://mystore.com/images/blue-nikes-001.jpg',
]);

return $feed->generate();
```

### Required item fields

| Field          | Description                                      |
| -------------- | ------------------------------------------------ |
| `id`           | Unique product identifier                        |
| `title`        | Product name                                     |
| `link`         | URL to the product page                          |
| `g:price`      | Price including currency code (e.g. `29.99 AUD`) |
| `g:image_link` | URL to the main product image                    |

Any additional fields supported by the [Google Product Data Specification](https://support.google.com/merchants/answer/7052112) can be passed alongside the required fields.

## Upgrading from 4.x or 5.0

See the [upgrade guide](https://wearepixel.com.au/docs/laravel-google-shopping-feed/v5/upgrade-guide).

## Testing

```bash
composer test
```

## License

MIT
