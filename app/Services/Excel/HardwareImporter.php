<?php

declare(strict_types=1);

namespace App\Services\Excel;

use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Office;
use OpenSpout\Reader\CSV\Reader as CSVReader;
use OpenSpout\Reader\XLSX\Reader as XLSXReader;

class HardwareImporter
{
    private array $statusMap = [
        'назначена' => 'active',
        'активна' => 'active',
        'active' => 'active',
        'свободна' => 'available',
        'available' => 'available',
        'в ремонте' => 'repair',
        'ремонт' => 'repair',
        'repair' => 'repair',
        'списана' => 'decommissioned',
        'decommissioned' => 'decommissioned',
    ];

    /**
     * @return array{imported: int, updated: int, errors: list<string>}
     */
    public function import(string $filePath, Office $office): array
    {
        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        $reader = ($ext === 'csv') ? new CSVReader() : new XLSXReader();
        $reader->open($filePath);

        $imported = 0;
        $updated = 0;
        $errors = [];
        $isFirstRow = true;
        $headers = [];
        $rows = [];

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $rowNum => $row) {
                $cells = $row->toArray();

                if ($isFirstRow) {
                    $headers = array_map(fn ($cell) => trim((string) $cell), $cells);
                    $isFirstRow = false;
                    continue;
                }

                if (empty(array_filter($cells))) {
                    continue;
                }

                $rows[] = ['num' => $rowNum, 'cells' => $cells];
            }
            break;
        }

        $reader->close();

        // Collect keys for batch preload
        $serialNumbers = [];
        $inventoryNumbers = [];
        $logins = [];

        foreach ($rows as $rowData) {
            $cells = array_pad($rowData['cells'], count($headers), '');
            $data = array_combine($headers, $cells);

            $serial = $data['Серийный номер'] ?? $data['serial_number'] ?? null;
            $inventory = $data['Инвентарный номер'] ?? $data['inventory_number'] ?? null;
            $login = $data['Логин сотрудника'] ?? $data['Логин пользователя'] ?? $data['user_login'] ?? null;

            if ($serial) {
                $serialNumbers[] = $serial;
            }
            if ($inventory) {
                $inventoryNumbers[] = $inventory;
            }
            if ($login) {
                $logins[] = $login;
            }
        }

        $existingHardware = Hardware::where(function ($q) use ($serialNumbers, $inventoryNumbers) {
            $q->whereIn('serial_number', $serialNumbers)
              ->orWhereIn('inventory_number', $inventoryNumbers);
        })->get()->keyBy('id');

        // Index by serial and inventory for fast lookup
        $hardwareBySerial = $existingHardware->keyBy('serial_number');
        $hardwareByInventory = $existingHardware->keyBy('inventory_number');

        $employeesByLogin = Employee::where('office_id', $office->id)
            ->whereIn('login', $logins)
            ->get()
            ->keyBy('login');

        foreach ($rows as $rowData) {
            $cells = array_pad($rowData['cells'], count($headers), '');
            $data = array_combine($headers, $cells);

            try {
                $type = $data['Тип'] ?? $data['type'] ?? null;
                $name = $data['Наименование'] ?? $data['name'] ?? null;
                if (! $type || ! $name) {
                    continue;
                }

                $serialNumber = $data['Серийный номер'] ?? $data['serial_number'] ?? ('TMP_' . uniqid());
                $inventoryNumber = $data['Инвентарный номер'] ?? $data['inventory_number'] ?? ('INV_' . uniqid());

                $hardware = $hardwareBySerial->get($serialNumber)
                    ?? $hardwareByInventory->get($inventoryNumber);

                $statusInput = mb_strtolower($data['Статус'] ?? $data['status'] ?? 'available');
                $status = $this->statusMap[$statusInput] ?? 'available';

                $employeeLogin = $data['Логин сотрудника'] ?? $data['Логин пользователя'] ?? $data['user_login'] ?? null;
                $employee = $employeeLogin ? $employeesByLogin->get($employeeLogin) : null;
                if ($employee && $status === 'available') {
                    $status = 'active';
                }

                $hardwareData = [
                    'office_id' => $office->id,
                    'type' => $type,
                    'name' => $name,
                    'serial_number' => $serialNumber,
                    'inventory_number' => $inventoryNumber,
                    'description' => $data['Описание'] ?? $data['description'] ?? null,
                    'status' => $status,
                    'created_by' => auth()->id(),
                ];

                if ($hardware) {
                    $oldEmployeeId = $hardware->employee_id;
                    $hardware->update($hardwareData);

                    if ($oldEmployeeId && ! $employee) {
                        $hardware->unassign('Импорт: снято назначение');
                    } elseif (! $oldEmployeeId && $employee) {
                        $hardware->assignTo($employee, 'Импорт: назначено сотруднику');
                    } elseif ($oldEmployeeId && $employee && $oldEmployeeId != $employee->id) {
                        $hardware->unassign('Импорт: перемещено другому сотруднику');
                        $hardware->assignTo($employee, 'Импорт: назначено сотруднику');
                    }
                    $updated++;
                } else {
                    $hardware = Hardware::create($hardwareData);
                    if ($employee) {
                        $hardware->assignTo($employee, 'Импорт: назначено сотруднику');
                    }
                    $imported++;
                }
            } catch (\Exception $e) {
                $errors[] = "Строка {$rowData['num']}: " . $e->getMessage();
            }
        }

        return compact('imported', 'updated', 'errors');
    }
}
