# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v0.6.0] - 2026-12-31

### Added

- Named-slot support on `FluxBackendComponent` (`setSlot()` / `getSlot()` / `setSlots()` / `addToSlot()`), via the upstream `SlotsComponent` contract and `HasSlots` traits (base `^0.3.0`, laravel `^0.14.0`); excluded from `toArray()` like props.

## [v0.5.1] - 2026-12-25

### Changed

- Requires `juaniquillo/base-backend-component: ^0.2.0` (constraint-only; no API changes).

## [v0.5.0] - 2026-12-24

### Changed (breaking)

- Requires PHP `^8.4` (PHP 8.3 is no longer supported).
- Requires `juaniquillo/laravel-backend-component: ^0.13.0`.
- Source modernized with Rector's PHP 8.4 rule set.
