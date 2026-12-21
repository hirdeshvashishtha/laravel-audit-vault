# Laravel Audit Vault

Enterprise-grade immutable Eloquent audit logging with cryptographic SHA-256 tamper detection and JSON diff tracking for Laravel.

## Features

- **Audit Logging**: Store comprehensive audit logs for all Eloquent model mutations.
- **Cryptographic SHA-256 Tamper Detection**: Each entry is authenticated with an HMAC using the application key.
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


## Setup and verification

The service provider loads the included migration when running Artisan. Review the schema and run `php artisan migrate` in your application. Console events are disabled by default. Set `AUDIT_VAULT_LOG_CONSOLE` to enable them when appropriate.

The HMAC checks individual entries. Eloquent update/delete guards can be bypassed by direct database access. Protect the application key, restrict database permissions, and avoid logging sensitive URLs or fields. Review the design before using it for compliance requirements.

For development, run `composer install`, `php vendor/bin/pest` and `php vendor/bin/phpstan analyse`.
