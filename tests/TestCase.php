<?php

namespace Tests;

use HirdeshVashishtha\AuditVault\AuditVaultServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [AuditVaultServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('audit-vault.log_console', true);
        $app['config']->set('app.key', 'test-only-key-for-audit-signatures');
    }
}
