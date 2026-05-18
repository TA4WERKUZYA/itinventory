<?php

namespace Database\Seeders;

use App\Models\Cartridge;
use App\Models\CartridgeModel;
use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Office;
use App\Models\Printer;
use App\Models\PrinterCartridgeCompatibility;
use App\Models\PrinterModel;
use App\Models\HardwareAssignment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating demo data...');

        // Wrap in transaction for data consistency
        DB::beginTransaction();

        try {
            // --- Offices ---
            $mainOffice = Office::firstOrCreate(
                ['slug' => 'main-office'],
                [
                    'name' => 'Headquarters',
                    'address' => '1 Lenina St, Moscow',
                    'description' => 'Central company office',
                    'is_active' => true,
                ]
            );

            $southOffice = Office::firstOrCreate(
                ['slug' => 'south-office'],
                [
                    'name' => 'South Office',
                    'address' => '45 Krasnaya St, Rostov-on-Don',
                    'description' => 'Regional office',
                    'is_active' => true,
                ]
            );

            $northOffice = Office::firstOrCreate(
                ['slug' => 'north-office'],
                [
                    'name' => 'North Office',
                    'address' => '100 Nevsky Ave, St. Petersburg',
                    'description' => 'North-West branch',
                    'is_active' => true,
                ]
            );

            $offices = [$mainOffice, $southOffice, $northOffice];
            $this->command->info('Offices created: ' . count($offices));

            // --- Printer Models ---
            $printerModels = [
                ['brand' => 'HP', 'model' => 'LaserJet Pro M404', 'type' => 'laser', 'is_color' => false, 'format' => 'A4'],
                ['brand' => 'HP', 'model' => 'Color LaserJet Pro M454', 'type' => 'laser', 'is_color' => true, 'format' => 'A4'],
                ['brand' => 'Canon', 'model' => 'imageRUNNER C3025', 'type' => 'mfp', 'is_color' => true, 'format' => 'A3'],
                ['brand' => 'Canon', 'model' => 'imageRUNNER 1643', 'type' => 'mfp', 'is_color' => false, 'format' => 'A4'],
                ['brand' => 'Epson', 'model' => 'EcoTank L3150', 'type' => 'inkjet', 'is_color' => true, 'format' => 'A4'],
                ['brand' => 'Epson', 'model' => 'WorkForce Pro WF-C5790', 'type' => 'inkjet', 'is_color' => true, 'format' => 'A4'],
                ['brand' => 'Brother', 'model' => 'HL-L2350DW', 'type' => 'laser', 'is_color' => false, 'format' => 'A4'],
                ['brand' => 'Brother', 'model' => 'MFC-L3770CDW', 'type' => 'mfp', 'is_color' => true, 'format' => 'A4'],
                ['brand' => 'Xerox', 'model' => 'VersaLink C400', 'type' => 'laser', 'is_color' => true, 'format' => 'A4'],
                ['brand' => 'Xerox', 'model' => 'Phaser 6510', 'type' => 'laser', 'is_color' => true, 'format' => 'A4'],
            ];

            $createdPrinterModels = [];
            foreach ($printerModels as $pm) {
                $createdPrinterModels[] = PrinterModel::firstOrCreate(
                    ['brand' => $pm['brand'], 'model' => $pm['model']],
                    $pm
                );
            }
            $this->command->info('Printer models created: ' . count($createdPrinterModels));

            // --- Cartridge Models ---
            $cartridgeModels = [
                ['brand' => 'HP', 'model' => 'CF259A (59A)', 'color' => 'black', 'resource_pages' => 3000],
                ['brand' => 'HP', 'model' => 'CF416A (416A) Black', 'color' => 'black', 'resource_pages' => 2400],
                ['brand' => 'HP', 'model' => 'CF416A (416A) Cyan', 'color' => 'cyan', 'resource_pages' => 2100],
                ['brand' => 'HP', 'model' => 'CF416A (416A) Magenta', 'color' => 'magenta', 'resource_pages' => 2100],
                ['brand' => 'HP', 'model' => 'CF416A (416A) Yellow', 'color' => 'yellow', 'resource_pages' => 2100],
                ['brand' => 'Canon', 'model' => '045H Black', 'color' => 'black', 'resource_pages' => 2800],
                ['brand' => 'Canon', 'model' => '045H Cyan', 'color' => 'cyan', 'resource_pages' => 2200],
                ['brand' => 'Canon', 'model' => '045H Magenta', 'color' => 'magenta', 'resource_pages' => 2200],
                ['brand' => 'Canon', 'model' => '045H Yellow', 'color' => 'yellow', 'resource_pages' => 2200],
                ['brand' => 'Canon', 'model' => 'C-EXV 54 Black', 'color' => 'black', 'resource_pages' => 31000],
                ['brand' => 'Canon', 'model' => 'C-EXV 54 Cyan', 'color' => 'cyan', 'resource_pages' => 26000],
                ['brand' => 'Canon', 'model' => 'C-EXV 54 Magenta', 'color' => 'magenta', 'resource_pages' => 26000],
                ['brand' => 'Canon', 'model' => 'C-EXV 54 Yellow', 'color' => 'yellow', 'resource_pages' => 26000],
                ['brand' => 'Epson', 'model' => '103 Black', 'color' => 'black', 'resource_pages' => 4500],
                ['brand' => 'Epson', 'model' => '103 Cyan', 'color' => 'cyan', 'resource_pages' => 7500],
                ['brand' => 'Epson', 'model' => '103 Magenta', 'color' => 'magenta', 'resource_pages' => 7500],
                ['brand' => 'Epson', 'model' => '103 Yellow', 'color' => 'yellow', 'resource_pages' => 7500],
                ['brand' => 'Brother', 'model' => 'TN-2415', 'color' => 'black', 'resource_pages' => 1200],
                ['brand' => 'Brother', 'model' => 'TN-241C', 'color' => 'cyan', 'resource_pages' => 1400],
                ['brand' => 'Brother', 'model' => 'TN-241M', 'color' => 'magenta', 'resource_pages' => 1400],
                ['brand' => 'Brother', 'model' => 'TN-241Y', 'color' => 'yellow', 'resource_pages' => 1400],
                ['brand' => 'Xerox', 'model' => '106R03585', 'color' => 'black', 'resource_pages' => 2500],
                ['brand' => 'Xerox', 'model' => '106R03488', 'color' => 'cyan', 'resource_pages' => 2400],
                ['brand' => 'Xerox', 'model' => '106R03489', 'color' => 'magenta', 'resource_pages' => 2400],
                ['brand' => 'Xerox', 'model' => '106R03490', 'color' => 'yellow', 'resource_pages' => 2400],
            ];

            $createdCartridgeModels = [];
            foreach ($cartridgeModels as $cm) {
                $createdCartridgeModels[] = CartridgeModel::firstOrCreate(
                    ['brand' => $cm['brand'], 'model' => $cm['model']],
                    $cm
                );
            }
            $this->command->info('Cartridge models created: ' . count($createdCartridgeModels));

            // --- Printer-Cartridge Compatibilities ---
            $compatibilities = [
                // HP LaserJet Pro M404 -> CF259A
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'HP', 'LaserJet Pro M404'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'HP', 'CF259A (59A)')],
                // HP Color LaserJet Pro M454 -> CF416A series
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'HP', 'Color LaserJet Pro M454'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'HP', 'CF416A (416A) Black')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'HP', 'Color LaserJet Pro M454'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'HP', 'CF416A (416A) Cyan')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'HP', 'Color LaserJet Pro M454'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'HP', 'CF416A (416A) Magenta')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'HP', 'Color LaserJet Pro M454'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'HP', 'CF416A (416A) Yellow')],
                // Canon imageRUNNER C3025 -> C-EXV 54 series
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER C3025'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', 'C-EXV 54 Black')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER C3025'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', 'C-EXV 54 Cyan')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER C3025'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', 'C-EXV 54 Magenta')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER C3025'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', 'C-EXV 54 Yellow')],
                // Canon imageRUNNER 1643 -> 045H series
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER 1643'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', '045H Black')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER 1643'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', '045H Cyan')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER 1643'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', '045H Magenta')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Canon', 'imageRUNNER 1643'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Canon', '045H Yellow')],
                // Epson EcoTank L3150 -> 103 series
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Epson', 'EcoTank L3150'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Epson', '103 Black')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Epson', 'EcoTank L3150'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Epson', '103 Cyan')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Epson', 'EcoTank L3150'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Epson', '103 Magenta')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Epson', 'EcoTank L3150'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Epson', '103 Yellow')],
                // Brother HL-L2350DW -> TN-2415
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Brother', 'HL-L2350DW'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Brother', 'TN-2415')],
                // Brother MFC-L3770CDW -> TN-241 series
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Brother', 'MFC-L3770CDW'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Brother', 'TN-241C')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Brother', 'MFC-L3770CDW'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Brother', 'TN-241M')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Brother', 'MFC-L3770CDW'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Brother', 'TN-241Y')],
                // Xerox VersaLink C400 -> 106R03585
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Xerox', 'VersaLink C400'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Xerox', '106R03585')],
                // Xerox Phaser 6510 -> 106R03488 series
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Xerox', 'Phaser 6510'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Xerox', '106R03488')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Xerox', 'Phaser 6510'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Xerox', '106R03489')],
                ['printer_model_id' => $this->findModel($createdPrinterModels, 'Xerox', 'Phaser 6510'), 'cartridge_model_id' => $this->findModel($createdCartridgeModels, 'Xerox', '106R03490')],
            ];

            $compatCount = 0;
            foreach ($compatibilities as $compat) {
                if ($compat['printer_model_id'] && $compat['cartridge_model_id']) {
                    PrinterCartridgeCompatibility::firstOrCreate($compat);
                    $compatCount++;
                }
            }
            $this->command->info('Compatibilities created: ' . $compatCount);

            // --- Employees ---
            $departments = ['IT', 'Sales', 'Marketing', 'Finance', 'HR', 'Operations', 'Legal', 'R&D'];
            $positions = [
                'System Administrator', 'Developer', 'Manager', 'Analyst',
                'Director', 'Specialist', 'Engineer', 'Coordinator',
                'Consultant', 'Support Specialist'
            ];
            $employees = [];

            foreach ($offices as $office) {
                $count = $office->name === 'Headquarters' ? 12 : 6;
                $officeEmployees = Employee::factory()->count($count)->create([
                    'office_id' => $office->id,
                    'department' => fake()->randomElement($departments),
                    'position' => fake()->randomElement($positions),
                ]);
                $employees = array_merge($employees, $officeEmployees->all());
            }
            $this->command->info('Employees created: ' . count($employees));

            // --- Hardware ---
            $hardwareTypes = ['Computer', 'Laptop', 'Monitor', 'Phone', 'Tablet', 'Scanner'];
            $hardwareBrands = ['Dell', 'HP', 'Lenovo', 'Apple', 'Samsung', 'Asus', 'Acer', 'Microsoft'];
            $allHardware = [];

            foreach ($offices as $office) {
                foreach ($hardwareTypes as $type) {
                    $count = fake()->numberBetween(3, 6);
                    for ($i = 0; $i < $count; $i++) {
                        $allHardware[] = Hardware::factory()->create([
                            'office_id' => $office->id,
                            'type' => $type,
                            'name' => fake()->randomElement($hardwareBrands) . ' ' . $type . ' ' . fake()->randomNumber(4),
                            'status' => 'available',
                            'employee_id' => null,
                            'assigned_at' => null,
                        ]);
                    }
                }
            }
            $this->command->info('Hardware units created: ' . count($allHardware));

            // --- Hardware assignments with history ---
            $officeEmployees = collect($employees)->groupBy('office_id');
            $officeHardware = collect($allHardware)->groupBy('office_id');

            foreach ($offices as $office) {
                $emps = $officeEmployees[$office->id] ?? collect();
                $hw = $officeHardware[$office->id] ?? collect();

                if ($emps->isEmpty() || $hw->isEmpty()) {
                    continue;
                }

                // Assign ~60% of hardware to employees
                $toAssign = $hw->shuffle()->take((int) ceil($hw->count() * 0.6));

                foreach ($toAssign as $item) {
                    $employee = $emps->random();
                    $item->assignTo($employee, 'Initial assignment during setup');
                }

                // Create reassignment history for ~30% of assigned items
                $toReassign = $toAssign->shuffle()->take((int) ceil($toAssign->count() * 0.3));
                foreach ($toReassign as $item) {
                    $oldEmployee = $item->employee;
                    $item->unassign('Reassignment between employees');

                    // Assign to a different employee in the same office
                    $availableEmployees = $emps->reject(fn($e) => $e->id === $oldEmployee->id);
                    if ($availableEmployees->isNotEmpty()) {
                        $newEmployee = $availableEmployees->random();
                        $item->assignTo($newEmployee, 'Reassignment after transfer');
                    }
                }

                // Put some hardware in repair
                $toRepair = $hw->where('status', 'available')->shuffle()->take(2);
                foreach ($toRepair as $item) {
                    $item->status = 'repair';
                    $item->save();
                }

                // Decommission some old hardware
                $toDecommission = $hw->where('status', 'available')->shuffle()->take(1);
                foreach ($toDecommission as $item) {
                    $item->status = 'decommissioned';
                    $item->save();
                }
            }

            $assignedCount = Hardware::whereNotNull('employee_id')->count();
            $repairCount = Hardware::where('status', 'repair')->count();
            $decommissionedCount = Hardware::where('status', 'decommissioned')->count();
            $this->command->info("Hardware stats - Assigned: {$assignedCount}, In Repair: {$repairCount}, Decommissioned: {$decommissionedCount}");

            // --- Printers ---
            foreach ($offices as $office) {
                $count = fake()->numberBetween(2, 4);
                for ($i = 0; $i < $count; $i++) {
                    $printerModel = fake()->randomElement($createdPrinterModels);
                    $employee = ($officeEmployees[$office->id] ?? collect())->random();

                    Printer::factory()->create([
                        'office_id' => $office->id,
                        'printer_model_id' => $printerModel->id,
                        'employee_id' => fake()->boolean(70) ? $employee->id : null,
                        'status' => 'active',
                    ]);
                }
            }
            $this->command->info('Printers created: ' . Printer::count());

            // --- Cartridges ---
            foreach ($offices as $office) {
                $selectedModels = fake()->randomElements($createdCartridgeModels, fake()->numberBetween(5, 10));
                foreach ($selectedModels as $cm) {
                    Cartridge::factory()->create([
                        'office_id' => $office->id,
                        'cartridge_model_id' => $cm->id,
                        'quantity' => fake()->numberBetween(1, 20),
                        'minimum_stock' => fake()->numberBetween(2, 5),
                    ]);
                }
            }

            // Create some low-stock and out-of-stock cartridges for testing
            $lowStockCartridges = Cartridge::where('office_id', $mainOffice->id)->take(3)->get();
            foreach ($lowStockCartridges as $cartridge) {
                $cartridge->quantity = 1;
                $cartridge->minimum_stock = 3;
                $cartridge->save();
            }

            $outOfStockCartridges = Cartridge::where('office_id', $southOffice->id)->take(2)->get();
            foreach ($outOfStockCartridges as $cartridge) {
                $cartridge->quantity = 0;
                $cartridge->minimum_stock = 2;
                $cartridge->save();
            }

            $this->command->info('Cartridge records created: ' . Cartridge::count());

            DB::commit();
            $this->command->info('Demo data created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error creating demo data: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Helper to find a model by brand and model name.
     */
    private function findModel(array $models, string $brand, string $model): ?int
    {
        foreach ($models as $m) {
            if ($m->brand === $brand && $m->model === $model) {
                return $m->id;
            }
        }
        return null;
    }
}
