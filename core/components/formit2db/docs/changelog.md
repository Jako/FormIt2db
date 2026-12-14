# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.2.0] - 2026-12-11

### Added

- Add the `autoPackage` support for MODX 3 (the `packagename` is used as PHP namespace of the generated classes)

### Changed

- Compare the field names strictly with the `arrayFields`, `removeFields`, `allowFields` and `ignoreFields` properties

## [1.1.8] - 2026-12-11

### Added

- Add the `updateOnly` property to the FormIt2db snippet: stop with an error instead of creating a new row

### Fixed

- Fix the `fieldname` property being ignored (**note:** this changes behavior, if `fieldname` differs from `paramname`)
- Fix PHP 8 errors with invalid JSON in `arrayFields`, `removeFields` and `ignoreFields` and with single values in array fields
- Stop FormIt2db with an error if `allowFields` contains invalid JSON, instead of allowing all fields
- Don't change the primary key of an existing row, ignore empty and array values of the `paramname` param and an empty `where` in FormIt2db
- Fix ignored fields being restored by `arrayFields` and empty array fields in db2FormIt
- Fix the `autoPackage` model being generated in every request and the permissions of its folders
- Fix the `prefix` property definition and the repository links in the documentation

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
