# CakeDC Compress Cache Plugin for CakePHP

## Versions and branches
| CakePHP |                        CakeDC Compress Cache Plugin                         |  Tag  | Notes  |
|:-------:|:--------------------------------------------------------------------------:|:-----:|:-------|
|  ^5.0   | [2.0.0](https://github.com/CakeDC/cakephp-compress-cache/tree/2.next-cake5) | 2.0.0 | stable |
|  ^4.4   | [1.0.0](https://github.com/CakeDC/cakephp-compress-cache/tree/1.next-cake4) | 1.0.0 | stable |

## Overview

The CakeDC Compress Cache Plugin adds the ability to compress the content of the cache.

## Requirements
* CakePHP 4.5
* PHP 8.1+

## Installation

You can install this plugin into your CakePHP application using [composer](https://getcomposer.org).

The recommended way to install composer package is:
```
composer require cakedc/cakephp-compress-cache
```

## Configuration

Add CakeDC Compress Cache Plugin to your `Application::bootstrap`:
```php
use Cake\Http\BaseApplication;

class Application extends BaseApplication
{
    // ...

    public function bootstrap(): void
    {
        parent::bootstrap();

        $this->addPlugin('CakeDC/CompressCache');
    }

    // ...
}

```

Set up the CakeDC Compress Cache Plugin configuration in your `config/app.php`:
```php
// ...
    'Cache' => [
        // ...

        'your_cache_configuration' => [
            'className' => \CakeDC\CompressCache\Cache\Engine\CompressEngine::class,
            'wrapped' => [
                'className' => \Cake\Cache\Engine\FileEngine::class,
                'prefix' => 'myapp_your_cache_configuration_',
                'path' => CACHE ,
                'serialize' => true,
                'duration' => '+1 years',
                'url' => env('CACHE_YOUR_CACHE_CONFIGURATION_URL', null),
            ],
            'url' => env('CACHE_CAKEMODEL_URL', null),
        ],
        'duration' => '+24 hours',

        // ...
    ],
// ...
```
