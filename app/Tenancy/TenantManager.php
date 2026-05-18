<?php

declare(strict_types=1);

namespace App\Tenancy;

use App\Models\Office;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TenantManager
{
    private ?Office $currentOffice = null;

    public function initialize(Office $office): void
    {
        $this->currentOffice = $office;

        if ($office->database_name) {
            config(['database.connections.tenant.database' => $office->database_name]);
            DB::purge('tenant');
            DB::reconnect('tenant');
            Schema::connection('tenant')->getConnection()->reconnect();
        }
    }

    public function getCurrentOffice(): ?Office
    {
        return $this->currentOffice;
    }

    public function createDatabase(Office $office): void
    {
        $databaseName = $this->generateDatabaseName($office);
        $office->database_name = $databaseName;
        $office->save();

        $masterConnection = config('database.default');

        $schemaPath = database_path('schema/tenant-schema.sql');

        // Skip physical DB creation for SQLite (testing environment)
        if (DB::connection($masterConnection)->getDriverName() === 'sqlite') {
            // Just run tenant migrations on the same SQLite connection for testing
            Artisan::call('migrate', [
                '--database' => $masterConnection,
                '--path' => 'database/migrations/tenant',
                '--schema-path' => $schemaPath,
                '--force' => true,
            ]);
            return;
        }

        // Create database using master connection
        DB::connection($masterConnection)->statement(
            "CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );

        // Run tenant migrations
        config(['database.connections.tenant.database' => $databaseName]);
        DB::purge('tenant');
        DB::reconnect('tenant');

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--schema-path' => $schemaPath,
            '--force' => true,
        ]);

        // Restore config
        config(['database.connections.tenant.database' => null]);
        DB::purge('tenant');
    }

    public function isInitialized(): bool
    {
        return $this->currentOffice !== null && $this->currentOffice->database_name !== null;
    }

    private function generateDatabaseName(Office $office): string
    {
        $base = 'itam_' . preg_replace('/[^a-z0-9_]/', '_', strtolower($office->slug));
        $name = $base;
        $counter = 1;

        while ($this->databaseExists($name)) {
            $name = $base . '_' . $counter;
            $counter++;
        }

        return $name;
    }

    private function databaseExists(string $name): bool
    {
        $masterConnection = config('database.default');

        if (DB::connection($masterConnection)->getDriverName() === 'sqlite') {
            return false;
        }

        $result = DB::connection($masterConnection)
            ->select("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?", [$name]);

        return count($result) > 0;
    }
}
