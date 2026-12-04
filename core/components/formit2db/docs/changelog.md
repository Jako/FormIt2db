# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed

- Fix the `fieldname` property being ignored: the row to update/retrieve was always matched against a column named after `paramname` instead of `fieldname` (**note:** this changes behavior on any install where `fieldname` was set to something other than `paramname`, now matching the documented behavior)
- Fix an uncaught `TypeError` (fatal error) on PHP 8 when `arrayFields`, `removeFields`, `allowFields` or `ignoreFields` contain invalid JSON, or a field value has an unexpected type
- Fix a field listed in both `ignoreFields` and `arrayFields` reappearing in the result after being removed

## [1.1.7] - 2026-10-14

### Fixed

- Fix overly strict validation of the `allowFields` property

## [1.1.6] - 2026-09-27

### Changed

- Add the `allowFields` property to the FormIt2db snippet to enhance security

## [1.1.5] - 2019-08-19

### Changed

- PHP/MODX version check
- Normalized/refactored code 

## [1.1.4] - 2015-12-30

### Changed

- Bugfix: Wrong usage of $modx->request->getParameters

## [1.1.3] - 2015-01-17

### Changed

- Bugfix: notFoundRedirect is triggered right
- Bugfix: Don't check/log xPDO Package Errors in db2FormIt hook
- Build by Git-Package-Management

## [1.1.2] - 2014-12-08

### Added

- Add: autoPackage parameter: Package generation is executed in FormIt2db too. Before it was only active in db2FormIt

## [1.1.1] - 2014-12-07

### Added

- Add: Log xPDO Package Errors in MODX Error Log

## [1.1] - 2013-09-29

### Added

- Param autoPackage - Autocreate the xPDO Package with packagename and tablename
- Param tablename - tablename for autocreation of the xPDO Package

## [1.0.1] - 2013-04-12

### Added

- Param ignoreFields to db2FormIt

### Changed

- Paramname/fieldname of db2FormIt are compared with the REQUEST array instead of GET array
- Bugfix: Wrong parameter names in db2FormIt code (now paramname/fieldname as documented)

## [1.0.0] - 2013-01-03

### Added

- Initial release for MODX Revolution
