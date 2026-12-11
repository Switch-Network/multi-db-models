# Store Eloquent models across multiple databases by date range, and read from all of them in one query.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/switch-network/multi-db-models.svg?style=flat-square)](https://packagist.org/packages/switch-network/multi-db-models)
[![GitHub Tests Action Status](https://github.com/spatie/package-multi-db-models-laravel/actions/workflows/run-tests.yml/badge.svg)](https://github.com/switch-network/multi-db-models/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://github.com/spatie/package-multi-db-models-laravel/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/switch-network/multi-db-models/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/switch-network/multi-db-models.svg?style=flat-square)](https://packagist.org/packages/switch-network/multi-db-models)

This is where your description should go. Limit it to a paragraph or two. Consider adding a small example.

## Support us

[<img src="https://spatie.be/github-ad-image/multi-db-models.jpg" width="419px" />](https://spatie.be/github-ad-click/multi-db-models)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require switch-network/multi-db-models
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="multi-db-models-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="multi-db-models-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="multi-db-models-views"
```

## Usage

```php
$multiDbModels = new SwitchNetwork\MultiDbModels();
echo $multiDbModels->echoPhrase('Hello, SwitchNetwork!');
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [RicardoSwitchNetwork](https://github.com/RicardoSwitchNetwork)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
