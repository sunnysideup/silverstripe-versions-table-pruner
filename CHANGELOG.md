# Changelog

## [Unreleased] — from start to 198479e (2026-11-29)

### Added
- Initial release of the Versions Table Pruner module for Silverstripe 5. It shrinks the database by thinning out old page version history.
- A command-line task (`delete-old-versions-page`) that prunes the `SiteTree_Versions` table. Recent versions are kept in detail, and older ones are kept less often the further back they go.
  - Default rules keep one version per minute for the first hour, per hour for the first day, per day for three weeks, per week up to 12 weeks, per quarter up to 3 years, per half-year up to 7 years, and per year after that.
  - The rules can be overridden through configuration (`retention_rules`).
  - Optional per-class change tracking (`change_tracking`) keeps every version in which a chosen field, such as a product's `Price`, changed within a given time window.
  - The task adds a composite index on `SiteTree_Versions` to speed up the work, and uses helper tables to decide which versions to keep or delete.
- A command-line task (`delete-old-change-sets`) that deletes ChangeSets older than 3 months, along with orphaned ChangeSetItems and their "referenced by" records.
- Both tasks refuse to run outside the command line.
- Documentation (usage and retention-rule examples), contributing guide, licence, and a configuration stub.
- Project tooling: EditorConfig, PHPCS, PHPStan, PHPUnit configuration, GitHub issue and PR templates, and CI/maintenance workflows.

### Changed
- Code cleanup and alignment of the Sunny Side Up dependencies with Silverstripe 5.

### Dependencies
- Requires `silverstripe/framework` ^5.0 and `silverstripe/admin` ^2.0.
- Dev requirements: `phpunit/phpunit` ^9.6, `squizlabs/php_codesniffer` ^3.7, `silverstripe/standards` ^1, `phpstan/extension-installer` ^1.3, `silverleague/ideannotator`, and `sunnysideup/sswebpack_engine_only` 5.x-dev.
- No composer delta file was provided, so there is no old-to-new version comparison.

### ⚠️ Review carefully
- **Data-destructive:** The page versions task permanently deletes version history from the database. Back up first and test the retention rules on a copy.
- **Data-destructive:** The change-set task deletes ChangeSets older than 3 months, plus orphaned related rows. The 3-month window is hard-coded.
- **Schema changes:** The tasks add the index `idx_lastedited_recordid_version` to `SiteTree_Versions` and create or drop the helper tables `OldPageVersions` and `PageVersionsToDelete`. On large tables, adding the index may be slow and lock the table.
- **Database compatibility:** The raw SQL is MySQL/MariaDB specific, for example `DATE_SUB`, `YEARWEEK`, `information_schema` and multi-table `DELETE`. It is not portable to other databases.
- **Incomplete deletion:** Deletion runs a single batch of at most 500,000 rows per table, so one run may not clear everything. Re-run the task until nothing remains.
- **Cross-table deletion:** The keep/delete keyset is built from `SiteTree_Versions` only, and the same keyset is then applied to each subclass's versions table.
- **SQL built from config:** Retention rule and change-tracking values are interpolated directly into SQL. Only trusted configuration should supply them.
- **Unused change tracking:** `change_tracking` may not work as intended for non-page classes, since the docs note non-page version tables are still a to-do.
- **Packaging metadata:** Placeholder README and badge links point to old Travis, Scrutinizer and Codecov services, and the GitHub cron workflows only run for the `silverstripe` account.
