<?php

use HirdeshVashishtha\AuditVault\Models\AuditLog;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\Fixtures\Order;

beforeEach(function () {
    $this->artisan('migrate')->assertExitCode(0);
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('password');
        $table->timestamps();
    });
});

it('records changes and redacts sensitive fields', function () {
    $order = Order::create(['name' => 'First', 'password' => 'secret']);
    $created = AuditLog::firstOrFail();

    expect($created->event)->toBe('created')
        ->and($created->new_values['password'])->toBe('[REDACTED]')
        ->and($created->verifyIntegrity())->toBeTrue();

    $order->update(['name' => 'Second']);
    expect(AuditLog::count())->toBe(2);
});

it('rejects updates to audit records through Eloquent', function () {
    Order::create(['name' => 'First', 'password' => 'secret']);
    $log = AuditLog::firstOrFail();
    expect(fn () => $log->update(['event' => 'changed']))->toThrow(LogicException::class);
});
