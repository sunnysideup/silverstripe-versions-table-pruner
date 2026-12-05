# Versions Table Pruner

[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-versions-table-pruner.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-versions-table-pruner)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-versions-table-pruner/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-versions-table-pruner/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-versions-table-pruner/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-versions-table-pruner?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/versions-table-pruner/version)](https://packagist.org/packages/sunnysideup/versions-table-pruner)
[![License](https://poser.pugx.org/sunnysideup/versions-table-pruner/license)](https://packagist.org/packages/sunnysideup/versions-table-pruner)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/versions-table-pruner/d/monthly)](https://packagist.org/packages/sunnysideup/versions-table-pruner)

## TL;DR

First set the rentention rules:

```yml

Sunnysideup\VersionsTablePruner\Tasks\DeleteOldVersionsPage:
  retention_rules:
    FirstHour:
      From: null
      To: "1 HOUR"
      GroupBy: "MINUTE(LastEdited)"

    FirstDay:
      From: "1 HOUR"
      To: "1 DAY"
      GroupBy: "HOUR(LastEdited)"

    FirstThreeWeeks:
      From: "1 DAY"
      To: "3 WEEK"
      GroupBy: "DATE(LastEdited)"

    FirstTwelveWeeks:
      From: "3 WEEK"
      To: "12 WEEK"
      GroupBy: "YEARWEEK(LastEdited)"

    TwelveWeeksToThreeYears:
      From: "12 WEEK"
      To: "36 MONTH"
      GroupBy: "YEAR(LastEdited), QUARTER(LastEdited)"

    ThreeToSevenYears:
      From: "36 MONTH"
      To: "84 MONTH"
      GroupBy: "YEAR(LastEdited), FLOOR((MONTH(LastEdited)-1)/6)"

    SevenYearsPlus:
      From: "84 MONTH"
      To: null
      GroupBy: "YEAR(LastEdited)"

  change_tracking:
    MyVendor\MyApp\MyProduct:
      fields:
        - "Price"
      upTo: "12 MONTH"
```

then run:

```shell
vendor/bin/sake dev/tasks/delete-old-versions-page
```

This deletes all version records based on the set retention rules

you can also delete the old change sets to reduce the size of your database even more. 

```shell
vendor/bin/sake dev/tasks/delete-old-change-sets
```

### TO DO

Do non-page version tables. 

#### Outstanding issues (Silverstripe 6 review)

- src/Tasks/DeleteOldVersionsPage.php: deleteTableUsingKeyset deletes only one batch of 500000 rows per table (keyset rows are never removed), so very large tables are only partly pruned - minor.
- composer.json: silverstripe/cms is used (SiteTree) but not required - minor.

## Requirements

See [composer.json](composer.json) for details.

### Suggested modules

See [composer.json](composer.json) for details.

## Installation

```shell
composer require sunnysideup/versions-table-pruner
```

### Configuration

In the `_config` folder you will find the `versions-table-pruner.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

1. copy these `versions-table-pruner.yml.example` files into your
   `app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
2. remove the .example extension,
3. delete the lines you do not care about, and
4. adjust the configurations that you would like to use.

## Contributing

We welcome any contributions.
See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance

You can pay us to create an improved / adapted version of this module for your own projects.
Please contact us if you like to find out more: [www.sunnysideup.co.nz](https://www.sunnysideup.co.nz).
For example, we can write tests for this module.

## Author

Sunny Side Up Ltd.

## Looking for Silverstripe Modules?

To find other modules, please visit [ssmods.com](https://ssmods.com/).
