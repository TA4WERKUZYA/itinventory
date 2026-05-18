<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Cartridge;
use App\Models\Employee;
use App\Models\Hardware;
use App\Models\HardwareAssignment;
use App\Models\Office;
use App\Models\Printer;
use App\Models\UserActivity;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BackfillUserActivities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user-activities:backfill
                            {--office= : Office slug to backfill (default: all offices)}
                            {--dry-run : Show what would be created without inserting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill user_activities table from existing model data';

    /**
     * Counters for summary.
     */
    private array $counters = [
        'employees' => 0,
        'hardware' => 0,
        'printers' => 0,
        'cartridges' => 0,
        'assignments' => 0,
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting user activities backfill...');

        if ($this->option('dry-run')) {
            $this->warn('DRY RUN MODE — no records will be inserted');
        }

        // Determine which office(s) to process
        $officeSlug = $this->option('office');
        $offices = $this->getOffices($officeSlug);

        if ($offices->isEmpty()) {
            $this->error('No offices found to process.');

            return self::FAILURE;
        }

        foreach ($offices as $office) {
            $this->info("Processing office: {$office->name} (ID: {$office->id})");

            // Process each model type for this office
            $this->processEmployees($office);
            $this->processHardware($office);
            $this->processPrinters($office);
            $this->processCartridges($office);
            $this->processAssignments($office);
        }

        // Print summary
        $this->newLine();
        $this->info('Backfill complete!');
        $this->table(
            ['Entity Type', 'Created Activities'],
            [
                ['Employees', $this->counters['employees']],
                ['Hardware', $this->counters['hardware']],
                ['Printers', $this->counters['printers']],
                ['Cartridges', $this->counters['cartridges']],
                ['Assignments', $this->counters['assignments']],
                ['TOTAL', array_sum($this->counters)],
            ]
        );

        return self::SUCCESS;
    }

    /**
     * Get offices to process.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Office>
     */
    private function getOffices(?string $slug)
    {
        if ($slug) {
            $office = Office::where('slug', $slug)->where('is_active', true)->first();

            return $office ? collect([$office]) : collect();
        }

        return Office::where('is_active', true)->get();
    }

    /**
     * Process employees table and create activity logs.
     */
    private function processEmployees(Office $office): void
    {
        if (!Schema::connection($this->getConnectionForOffice($office))->hasTable('employees')) {
            $this->warn("  Employees table not found for office {$office->name}");

            return;
        }

        $employees = Employee::on($this->getConnectionForOffice($office))
            ->where('office_id', $office->id)
            ->whereNotNull('created_by')
            ->get();

        $bar = $this->output->createProgressBar($employees->count());
        $bar->setFormat("  Employees: %current%/%max% [%bar%] %percent:3s%%");
        $bar->start();

        foreach ($employees as $employee) {
            $this->createActivity(
                userId: $employee->created_by,
                officeId: $office->id,
                action: 'create',
                entityType: 'employee',
                entityId: $employee->id,
                createdAt: $employee->created_at,
            );
            $this->counters['employees']++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * Process hardware table and create activity logs.
     */
    private function processHardware(Office $office): void
    {
        if (!Schema::connection($this->getConnectionForOffice($office))->hasTable('hardware')) {
            $this->warn("  Hardware table not found for office {$office->name}");

            return;
        }

        $hardwareItems = Hardware::on($this->getConnectionForOffice($office))
            ->where('office_id', $office->id)
            ->whereNotNull('created_by')
            ->get();

        $bar = $this->output->createProgressBar($hardwareItems->count());
        $bar->setFormat("  Hardware:  %current%/%max% [%bar%] %percent:3s%%");
        $bar->start();

        foreach ($hardwareItems as $item) {
            $this->createActivity(
                userId: $item->created_by,
                officeId: $office->id,
                action: 'create',
                entityType: 'hardware',
                entityId: $item->id,
                createdAt: $item->created_at,
            );
            $this->counters['hardware']++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * Process printers table and create activity logs.
     */
    private function processPrinters(Office $office): void
    {
        if (!Schema::connection($this->getConnectionForOffice($office))->hasTable('printers')) {
            $this->warn("  Printers table not found for office {$office->name}");

            return;
        }

        $printers = Printer::on($this->getConnectionForOffice($office))
            ->where('office_id', $office->id)
            ->whereNotNull('created_by')
            ->get();

        $bar = $this->output->createProgressBar($printers->count());
        $bar->setFormat("  Printers:  %current%/%max% [%bar%] %percent:3s%%");
        $bar->start();

        foreach ($printers as $printer) {
            $this->createActivity(
                userId: $printer->created_by,
                officeId: $office->id,
                action: 'create',
                entityType: 'printer',
                entityId: $printer->id,
                createdAt: $printer->created_at,
            );
            $this->counters['printers']++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * Process cartridges table and create activity logs.
     */
    private function processCartridges(Office $office): void
    {
        if (!Schema::connection($this->getConnectionForOffice($office))->hasTable('cartridges')) {
            $this->warn("  Cartridges table not found for office {$office->name}");

            return;
        }

        $cartridges = Cartridge::on($this->getConnectionForOffice($office))
            ->where('office_id', $office->id)
            ->whereNotNull('created_by')
            ->get();

        $bar = $this->output->createProgressBar($cartridges->count());
        $bar->setFormat("  Cartridges:%current%/%max% [%bar%] %percent:3s%%");
        $bar->start();

        foreach ($cartridges as $cartridge) {
            $this->createActivity(
                userId: $cartridge->created_by,
                officeId: $office->id,
                action: 'create',
                entityType: 'cartridge',
                entityId: $cartridge->id,
                createdAt: $cartridge->created_at,
            );
            $this->counters['cartridges']++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * Process hardware assignments and create 'assign' activity logs.
     */
    private function processAssignments(Office $office): void
    {
        if (!Schema::connection($this->getConnectionForOffice($office))->hasTable('hardware_assignments')) {
            $this->warn("  Hardware assignments table not found for office {$office->name}");

            return;
        }

        $assignments = HardwareAssignment::on($this->getConnectionForOffice($office))
            ->whereHas('hardware', function ($q) use ($office) {
                $q->where('office_id', $office->id);
            })
            ->whereNotNull('assigned_by')
            ->get();

        $bar = $this->output->createProgressBar($assignments->count());
        $bar->setFormat("  Assignments: %current%/%max% [%bar%] %percent:3s%%");
        $bar->start();

        foreach ($assignments as $assignment) {
            $this->createActivity(
                userId: $assignment->assigned_by,
                officeId: $office->id,
                action: 'assign',
                entityType: 'hardware',
                entityId: $assignment->hardware_id,
                createdAt: $assignment->assigned_at,
            );
            $this->counters['assignments']++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * Create a user activity record.
     */
    private function createActivity(
        int $userId,
        int $officeId,
        string $action,
        string $entityType,
        int $entityId,
        ?\Illuminate\Support\Carbon $createdAt = null,
    ): void {
        if ($this->option('dry-run')) {
            return;
        }

        $actionLabels = [
            'create' => 'Создано',
            'update' => 'Изменено',
            'delete' => 'Удалено',
            'assign' => 'Назначено',
            'unassign' => 'Снято',
        ];
        $actionLabel = $actionLabels[$action] ?? $action;

        $entityLabels = [
            'employee' => 'сотрудник',
            'hardware' => 'оборудование',
            'printer' => 'принтер',
            'cartridge' => 'картридж',
        ];
        $entityLabel = $entityLabels[$entityType] ?? $entityType;

        UserActivity::create([
            'user_id' => $userId,
            'office_id' => $officeId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => "{$actionLabel}: {$entityLabel} #{$entityId}",
            'created_at' => $createdAt ?? now(),
            'updated_at' => $createdAt ?? now(),
        ]);
    }

    /**
     * Get the database connection name for a given office.
     */
    private function getConnectionForOffice(Office $office): string
    {
        // Check if tenant connection exists and the office has a tenant database
        if ($office->database_name && config()->has("database.connections.tenant")) {
            // Temporarily set the tenant database and check connectivity
            config(["database.connections.tenant.database" => $office->database_name]);
            DB::purge('tenant');

            try {
                DB::connection('tenant')->getPdo();

                return 'tenant';
            } catch (\Exception $e) {
                // Tenant DB not accessible, fall back to default
            }
        }

        // Fall back to the default connection
        return config('database.default', 'mysql');
    }
}
