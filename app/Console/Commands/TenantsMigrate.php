<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Office;
use App\Tenancy\TenantManager;
use Illuminate\Console\Command;

class TenantsMigrate extends Command
{
    protected $signature = 'tenants:migrate {--office= : ID или slug конкретного офиса}';
    protected $description = 'Запустить миграции для баз данных офисов (tenant)';

    public function handle(TenantManager $manager): int
    {
        $query = Office::whereNotNull('database_name');

        if ($this->option('office')) {
            $officeValue = $this->option('office');
            $query->where(function ($q) use ($officeValue) {
                $q->where('id', $officeValue)->orWhere('slug', $officeValue);
            });
        }

        $offices = $query->get();

        if ($offices->isEmpty()) {
            $this->warn('Нет офисов с выделенной базой данных.');
            return self::SUCCESS;
        }

        foreach ($offices as $office) {
            $this->info("Миграция для офиса: {$office->name} ({$office->database_name})");
            $manager->initialize($office);
            $this->call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);
        }

        // Reset tenant connection
        config(['database.connections.tenant.database' => null]);
        \Illuminate\Support\Facades\DB::purge('tenant');

        $this->info('Готово.');
        return self::SUCCESS;
    }
}
