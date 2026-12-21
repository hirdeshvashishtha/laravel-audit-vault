<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::connection(config('audit-vault.connection'))->getSchemaBuilder()
            ->create(config('audit-vault.table', 'audit_vault_logs'), function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('event');
                $table->string('auditable_type');
                $table->string('auditable_id');
                $table->string('user_id')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->text('url')->nullable();
                $table->char('signature_hash', 64);
                $table->timestamp('created_at');
                $table->index(['auditable_type', 'auditable_id']);
            });
    }

    public function down(): void
    {
        DB::connection(config('audit-vault.connection'))->getSchemaBuilder()
            ->dropIfExists(config('audit-vault.table', 'audit_vault_logs'));
    }
};
