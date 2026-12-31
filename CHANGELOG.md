# Changelog

All notable changes to `asaas-sdk-laravel` will be documented in this file.

## v0.7.0 - 2026-12-30

### Changed requests

These calls keep their signatures, but now send what the Asaas docs specify. Review them before upgrading:

- Creating an installment sends `split` and `externalReference` as `splits` and `paymentExternalReference`. If Asaas was ignoring the old names, **splits you already pass may start to apply**.
- `installments()->updateSplits()` uses `PUT` instead of `POST`.
- `subscriptions()->updateCreditCard()` uses `POST /subscriptions/{id}/updateCreditCard` instead of `PUT /subscriptions/{id}/creditCard`.
- `InstallmentCreate::toArray()` returns the new field names.

### What's Changed

* CI: update the changelog through a pull request by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/32
* Add Pix Automático, bank slip and sandbox endpoints, and align requests with the Asaas API by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/33

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.6.2...v0.7.0

## v0.6.2 - 2026-12-28

### What's Changed

* Add commercial data retrieval and confirmation by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/31

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.6.1...v0.6.2

## v0.6.1 - 2026-12-20

### What's Changed

* CI: test against PHP 8.5 and 8.6 by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/30

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.6.0...v0.6.1

## v0.6.0 - 2026-12-20

### What's Changed

* Support Laravel 13 and Pix Automático subscription opt-out by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/29

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.6...v0.6.0

## v0.5.6 - 2026-07-08

### What's Changed

* Bump ramsey/composer-install from 3 to 4 by @dependabot\[bot\] in https://github.com/leopaulo88/asaas-sdk-laravel/pull/24
* Bump dependabot/fetch-metadata from 2.4.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/leopaulo88/asaas-sdk-laravel/pull/26
* Bump actions/checkout from 6 to 7 by @dependabot\[bot\] in https://github.com/leopaulo88/asaas-sdk-laravel/pull/27
* Refactor `WebhookResource::list` to return response directly by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/28

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.5...v0.5.6

## v0.5.5 - 2026-03-30

### What's Changed

* Access tokens for accounts by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/23

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.4...v0.5.5

## v0.5.4 - 2026-03-25

### What's Changed

* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot\[bot\] in https://github.com/leopaulo88/asaas-sdk-laravel/pull/19
* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/leopaulo88/asaas-sdk-laravel/pull/20
* Access tokens for accounts by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/22

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.3...v0.5.4

## v0.5.3 - 2025-09-14

### What's Changed

* Feature/starting properties nullable by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/18

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.2...v0.5.3

## v0.5.2 - 2025-09-07

### What's Changed

* Feature/fix create collection by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/17

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.1...v0.5.2

## v0.5.1 - 2025-09-07

### What's Changed

* Feature/pix create key by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/16

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.5.0...v0.5.1

## v0.5.0 - 2025-08-25

### What's Changed

* Refactor response properties to use strings instead of enums and add … by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/15

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/V0.4.4...v0.5.0

## V0.4.4 - 2025-08-18

### What's Changed

* fix/webhook-subaccount by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/14

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.4.3...V0.4.4

## v0.4.3 - 2025-08-18

### What's Changed

* implement my account status by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/13

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.4.2...v0.4.3

## v0.4.2 - 2025-08-17

### What's Changed

* Fix/account response by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/12

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.4.1...v0.4.2

## V0.4.1 - 2025-08-14

### What's Changed

* Bump actions/checkout from 4 to 5 by @dependabot\[bot\] in https://github.com/leopaulo88/asaas-sdk-laravel/pull/9
* Feature/finance by @tiagoliveira555 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/11

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.4.0...v0.4.1

## V0.4.0 - 2025-08-13

*No release notes.*

## v0.3.1-beta - 2025-08-07

### What's Changed

* change minimum-stability to stable by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/8

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.3.0-beta...v0.3.1-beta

## v0.3.0-beta - 2025-08-07

### What's Changed

* Add method to retrieve Pix QR code and update documentation by @tiagoliveira555 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/6
* Fix/error when splitting installments by @tiagoliveira555 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/7

### New Contributors

* @tiagoliveira555 made their first contribution in https://github.com/leopaulo88/asaas-sdk-laravel/pull/6

**Full Changelog**: https://github.com/leopaulo88/asaas-sdk-laravel/compare/v0.2.0-alpha...v0.3.0-beta

## v0.2.0-alpha - 2025-07-24

### What's Changed

* Feature/installments by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/3
* Feature/transfer by @leopaulo88 in https://github.com/leopaulo88/asaas-sdk-laravel/pull/4

## v0.1.0-alpha - 2025-07-20

The first stable release of a modern, type-safe Laravel SDK for the Asaas payment gateway.

### ✨ Features

* 🔒 Type-Safe: Fully typed entities with IDE autocompletion
* ⚡ Fluent API: Laravel-style method chaining
* 🏢 Multi-Tenant: Support for multiple API keys and environments
* 🔄 Auto-Hydration: Seamless array ↔ object conversion
* 🛡️ Error Handling: Specific exceptions for different scenarios
* 📦 Laravel Integration: Service providers, facades, and artisan commands

### 🎯 API Coverage

* ✅ Payments - Create, update, retrieve, refunds, splits
* ✅ Customers - Full CRUD operations
* ✅ Subscriptions - Recurring billing management
* ✅ Credit Cards - Secure tokenization
* ✅ Accounts - Balance and transaction info
