<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Office;
use App\Tenancy\TenantManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TenantsMigrateData extends Command
{
    protected $signature = 'tenants:migrate-data
                            {--office= : ID или slug конкретного офиса}
                            {--cleanup : Удалить данные из master БД после переноса}';

    protected $description = 'Перенести данные существующих офисов из master БД в отдельные tenant БД';

    private array $tenantTables = [
        'cartridges',
        'printers',
        'hardware_files',
        'hardware_assignments',
        'hardware',
        'employees',
        'printer_cartridge_compatibilities',
        'cartridge_models',
        'printer_models',
    ];

    public function handle(TenantManager $manager): int
    {
        $query = Office::query();

        if ($this->option('office')) {
            $value = $this->option('office');
            $query->where(function ($q) use ($value) {
                $q->where('id', $value)->orWhere('slug', $value);
            });
        }

        $offices = $query->get();

        if ($offices->isEmpty()) {
            $this->warn('Офисы не найдены.');
            return self::SUCCESS;
        }

        $cleanup = $this->option('cleanup');
        $masterConnection = config('database.default');

        foreach ($offices as $office) {
            $this->info("=== Офис: {$office->name} (ID: {$office->id}) ===");

            // Создаём tenant БД если её ещё нет
            if (! $office->database_name) {
                $manager->createDatabase($office);
                $office->refresh();
                $this->info("Создана БД: {$office->database_name}");
            } else {
                $this->info("Используется существующая БД: {$office->database_name}");
            }

            // Читаем данные из master
            $printerModels = DB::connection($masterConnection)->table('printer_models')->get();
            $cartridgeModels = DB::connection($masterConnection)->table('cartridge_models')->get();
            $compatibilities = DB::connection($masterConnection)->table('printer_cartridge_compatibilities')->get();

            $employees = DB::connection($masterConnection)->table('employees')->where('office_id', $office->id)->get();
            $hardware = DB::connection($masterConnection)->table('hardware')->where('office_id', $office->id)->get();
            $assignments = DB::connection($masterConnection)->table('hardware_assignments')
                ->whereIn('hardware_id', $hardware->pluck('id'))
                ->get();
            $files = DB::connection($masterConnection)->table('hardware_files')
                ->whereIn('hardware_id', $hardware->pluck('id'))
                ->get();
            $printers = DB::connection($masterConnection)->table('printers')->where('office_id', $office->id)->get();
            $cartridges = DB::connection($masterConnection)->table('cartridges')->where('office_id', $office->id)->get();

            // Подключаемся к tenant
            $manager->initialize($office);
            $tenant = DB::connection('tenant');

            $isMysql = $tenant->getDriverName() === 'mysql';

            if ($isMysql) {
                $tenant->statement('SET FOREIGN_KEY_CHECKS = 0');
            }

            try {
                // Очищаем tenant таблицы перед вставкой (на случай повторного запуска)
                foreach ($this->tenantTables as $table) {
                    if ($tenant->getSchemaBuilder()->hasTable($table)) {
                        $tenant->table($table)->delete();
                    }
                }

                // Вставляем данные
                $this->insertBatch($tenant, 'printer_models', $printerModels);
                $this->insertBatch($tenant, 'cartridge_models', $cartridgeModels);
                $this->insertBatch($tenant, 'printer_cartridge_compatibilities', $compatibilities);
                $this->insertBatch($tenant, 'employees', $employees);
                $this->insertBatch($tenant, 'hardware', $hardware);
                $this->insertBatch($tenant, 'hardware_assignments', $assignments);
                $this->insertBatch($tenant, 'hardware_files', $files);
                $this->insertBatch($tenant, 'printers', $printers);
                $this->insertBatch($tenant, 'cartridges', $cartridges);
            } finally {
                if ($isMysql) {
                    $tenant->statement('SET FOREIGN_KEY_CHECKS = 1');
                }
            }

            // Очистка master
            if ($cleanup) {
                DB::connection($masterConnection)->table('cartridges')->where('office_id', $office->id)->delete();
                DB::connection($masterConnection)->table('printers')->where('office_id', $office->id)->delete();
                DB::connection($masterConnection)->table('hardware_files')->whereIn('hardware_id', $hardware->pluck('id'))->delete();
                DB::connection($masterConnection)->table('hardware_assignments')->whereIn('hardware_id', $hardware->pluck('id'))->delete();
                DB::connection($masterConnection)->table('hardware')->where('office_id', $office->id)->delete();
                DB::connection($masterConnection)->table('employees')->where('office_id', $office->id)->delete();
                $this->warn("  Данные офиса удалены из master БД");
            }

            // Сброс tenant connection
            config(['database.connections.tenant.database' => null]);
            DB::purge('tenant');
        }

        $this->info('Перенос завершён.');
        return self::SUCCESS;
    }

    private function insertBatch($connection, string $table, $rows): void
    {
        if ($rows->isEmpty()) {
            return;
        }

        $data = $rows->map(fn ($row) => (array) $row)->toArray();

        foreach (array_chunk($data, 500) as $chunk) {
            $connection->table($table)->insert($chunk);
        }

        $this->info("  Перенесено {$table}: {$rows->count()}");
    }
}
