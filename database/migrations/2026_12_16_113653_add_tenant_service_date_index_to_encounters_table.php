<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // PostgreSQL does not allow CREATE INDEX CONCURRENTLY
    // inside a transaction.
    public $withinTransaction = false;

    public function up(): void
    {
        DB::statement('
            CREATE INDEX CONCURRENTLY IF NOT EXISTS
            encounters_tenant_service_date_idx
            ON encounters (tenant_id, service_date)
            WHERE deleted_at IS NULL
        ');
    }

    public function down(): void
    {
        DB::statement('
            DROP INDEX CONCURRENTLY IF EXISTS
            encounters_tenant_service_date_idx
        ');
    }
};
