# my-package

[![CI](https://github.com/winplaybox-npm/my-package/actions/workflows/ci.yml/badge.svg)](https://github.com/winplaybox-npm/my-package/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/winplaybox/my-package.svg)](https://packagist.org/packages/winplaybox/my-package)

One-sentence description of what the package does and why it exists.

## Install

```sh
composer require winplaybox/my-package
```

## Usage

```php
use Winplaybox\MyPackage\Greeter;

Greeter::greet('world'); // 'Hello, world!'
```

## API

Document every public function or type, its parameters, return value and errors.

## Development

```sh
composer update
composer validate --strict
vendor/bin/phpunit
vendor/bin/phpstan analyse
vendor/bin/php-cs-fixer fix --dry-run --diff
```

## Releasing

Update the version and `CHANGELOG.md`, then create a GitHub release `vX.Y.Z`. Push a tag `vX.Y.Z`. Packagist picks it up through the GitHub webhook, and `publish.yml` runs the tests and creates the GitHub release.

## License

MIT
