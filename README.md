# Laravel Audit Vault

Enterprise-grade immutable Eloquent audit logging with cryptographic SHA-256 tamper detection and JSON diff tracking for Laravel.

## Features

- **Immutable Audit Logging**: Store comprehensive audit logs for all Eloquent model mutations.
- **Cryptographic SHA-256 Tamper Detection**: Each log entry is hashed and chained to prevent unauthorized modifications.
- **JSON Diff Tracking**: Fine-grained change tracking with structured JSON diffs.
- **Zero-Config Eloquent Trait**: Simple integration into existing Laravel models via the `Auditable` trait.

## Installation

```bash
composer require hirdeshvashishtha/laravel-audit-vault
```

## Quick Start

Add the `HasAuditVault` trait to your Eloquent model:

```php
use HirdeshVashishtha\AuditVault\Traits\HasAuditVault;

class Order extends Model
{
    use HasAuditVault;
}
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## Development status

The service provider references a database migrations directory that is not currently included. Review and supply the audit table migration before using this package. Console model events are skipped by default. Automated checks cover syntax, dependencies and provider loading; integration tests are still needed.
