# Gilded Rose Kata - PHP

## Installation

Requirements: PHP 8.0 or later, Composer, and Git to clone the repository.

```shell script
git clone https://github.com/valerianam05/gilded-rose-php.git
cd gilded-rose-php
composer install
```

## Dependencies

The project uses composer to install:

- [PHPUnit](https://phpunit.de/)
- [ApprovalTests.PHP](https://github.com/approvals/ApprovalTests.php)
- [PHPStan](https://github.com/phpstan/phpstan)
- [Easy Coding Standard (ECS)](https://github.com/symplify/easy-coding-standard)

## Folders

- `src` - contains the item model, inventory updater, and item-specific updater classes.
- `tests` - contains characterization tests, Conjured behavior tests, and approved snapshots.
- `fixtures` - contains `texttest_fixture.php`, which prints sample inventory state over multiple days.

## Design

`GildedRose` validates that its inventory contains only `Item` instances, then delegates each update to an `ItemUpdater`
selected by `ItemUpdaterFactory`. `BaseItemUpdater` shares the daily update sequence and quality bounds; specialized
updaters implement the rules for Aged Brie, backstage passes, and Sulfuras.

Items whose names start with `Conjured` use the degrading updater with twice the ordinary quality loss. Other unrecognized
names intentionally use the ordinary degrading behavior, as required by the kata. `Item` remains the data model and is
not modified by this implementation.

## Fixture

To run the fixture from the php directory:

```shell
php .\fixtures\texttest_fixture.php 10
```

Change **10** to the required days.

## Testing

PHPUnit is configured for testing, a composer script has been provided. To run the unit tests, from the root of the PHP
project run:

```shell script
composer tests
```

A Windows a batch file has been created, like an alias on Linux/Mac (e.g. `alias pu="composer tests"`), the same
PHPUnit `composer tests` can be run:

```shell script
pu.bat
```

### Tests with Coverage Report

To run all test and generate a html coverage report run:

```shell script
composer test-coverage
```

The test-coverage report will be created in /builds, it is best viewed by opening /builds/**index.html** in your
browser.

The [XDEbug](https://xdebug.org/download) extension is required for generating the coverage report.

## Code Standard

Easy Coding Standard (ECS) is configured for style checks.

### Check Code

To check code, but not fix errors:

```shell script
composer check-cs
``` 

On Windows a batch file has been created, like an alias on Linux/Mac (e.g. `alias cc="composer check-cs"`), the same
PHPUnit `composer check-cs` can be run:

```shell script
cc.bat
```

### Fix Code

ECS provides may code fixes, automatically, if advised to run --fix, the following script can be run:

```shell script
composer fix-cs
```

On Windows a batch file has been created, like an alias on Linux/Mac (e.g. `alias fc="composer fix-cs"`), the same
PHPUnit `composer fix-cs` can be run:

```shell script
fc.bat
```

## Static Analysis

PHPStan is used to run static analysis checks:

```shell script
composer phpstan
```

On Windows a batch file has been created, like an alias on Linux/Mac (e.g. `alias ps="composer phpstan"`), the same
PHPUnit `composer phpstan` can be run:

```shell script
ps.bat
```

**Happy coding**!
