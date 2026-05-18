<?php

declare(strict_types=1);

namespace App\Services\Excel;

use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Office;
use OpenSpout\Reader\CSV\Reader as CSVReader;
use OpenSpout\Reader\XLSX\Reader as XLSXReader;

class FullImporter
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
     * @return array{employees: array{imported: int, updated: int, errors: list<string>}, hardware: array{imported: int, updated: int, errors: list<string>}, errors: list<string>}
     */
    public function import(string $filePath, Office $office): array
    {
        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        $reader = ($ext === 'csv') ? new CSVReader() : new XLSXReader();
        $reader->open($filePath);

        $employeesResult = ['imported' => 0, 'updated' => 0, 'errors' => []];
        $hardwareResult = ['imported' => 0, 'updated' => 0, 'errors' => []];

        foreach ($reader->getSheetIterator() as $sheet) {
            $sheetName = $sheet->getName();
            if ($sheetName === 'Сотрудники' || $sheetName === 'Employees') {
                $this->processEmployeeSheet($sheet, $office, $employeesResult);
            } elseif ($sheetName === 'Техника' || $sheetName === 'Hardware') {
                $this->processHardwareSheet($sheet, $office, $hardwareResult);
            }
        }

        $reader->close();

        return [
            'employees' => $employeesResult,
            'hardware' => $hardwareResult,
            'errors' => array_merge($employeesResult['errors'], $hardwareResult['errors']),
        ];
    }

    private function processEmployeeSheet($sheet, Office $office, array &$result): void
    {
        $isFirstRow = true;
        $headers = [];
        $rows = [];

        foreach ($sheet->getRowIterator() as $row) {
            $cells = $row->toArray();
            if ($isFirstRow) {
                $headers = array_map(fn ($cell) => trim((string) $cell), $cells);
                $isFirstRow = false;
                continue;
            }
            if (empty(array_filter($cells))) {
                continue;
            }
            $rows[] = $cells;
        }

        $logins = [];
        foreach ($rows as $cells) {
            $data = array_combine($headers, array_pad($cells, count($headers), ''));
            $login = $data['Логин'] ?? $data['login'] ?? null;
            if ($login) {
                $logins[] = $login;
            }
        }

        $existing = Employee::where('office_id', $office->id)
            ->whereIn('login', $logins)
            ->get()
            ->keyBy('login');

        foreach ($rows as $cells) {
            try {
                $data = array_combine($headers, array_pad($cells, count($headers), ''));
                $login = $data['Логин'] ?? $data['login'] ?? null;
                if (! $login) {
                    continue;
                }

                $employee = $existing->get($login);
                $fillData = [
                    'full_name' => $data['ФИО'] ?? $data['full_name'] ?? $login,
                    'position' => $data['Должность'] ?? $data['position'] ?? null,
                    'department' => $data['Отдел'] ?? $data['department'] ?? null,
                    'phone' => $data['Телефон'] ?? $data['phone'] ?? null,
                    'building' => $data['Корпус'] ?? $data['building'] ?? null,
                    'room' => $data['Кабинет'] ?? $data['room'] ?? null,
                    'pc_name' => $data['Имя ПК'] ?? $data['pc_name'] ?? null,
                    'vm_name' => $data['Имя ВМ'] ?? $data['vm_name'] ?? null,
                    'network_socket' => $data['Сетевая розетка'] ?? $data['network_socket'] ?? null,
                    'created_by' => auth()->id(),
                ];

                if ($employee) {
                    $employee->update($fillData);
                    $result['updated']++;
                } else {
                    Employee::create(array_merge($fillData, [
                        'login' => $login,
                        'office_id' => $office->id,
                    ]));
                    $result['imported']++;
                }
            } catch (\Exception $e) {
                $result['errors'][] = 'Сотрудник (строка): ' . $e->getMessage();
            }
        }
    }

    private function processHardwareSheet($sheet, Office $office, array &$result): void
    {
        $isFirstRow = true;
        $headers = [];
        $rows = [];

        foreach ($sheet->getRowIterator() as $row) {
            $cells = $row->toArray();
            if ($isFirstRow) {
                $headers = array_map(fn ($cell) => trim((string) $cell), $cells);
                $isFirstRow = false;
                continue;
            }
            if (empty(array_filter($cells))) {
                continue;
            }
            $rows[] = $cells;
        }

        $serialNumbers = [];
        $inventoryNumbers = [];
        $logins = [];

        foreach ($rows as $cells) {
            $data = array_combine($headers, array_pad($cells, count($headers), ''));
            if ($s = $data['Серийный номер'] ?? $data['serial_number'] ?? null) {
                $serialNumbers[] = $s;
            }
            if ($i = $data['Инвентарный номер'] ?? $data['inventory_number'] ?? null) {
                $inventoryNumbers[] = $i;
            }
            if ($l = $data['Логин сотрудника'] ?? $data['employee_login'] ?? null) {
                $logins[] = $l;
            }
        }

        $existingHw = Hardware::where(function ($q) use ($serialNumbers, $inventoryNumbers) {
            $q->whereIn('serial_number', $serialNumbers)
              ->orWhereIn('inventory_number', $inventoryNumbers);
        })->get();

        $hwBySerial = $existingHw->keyBy('serial_number');
        $hwByInventory = $existingHw->keyBy('inventory_number');

        $employeesByLogin = Employee::where('office_id', $office->id)
            ->whereIn('login', $logins)
            ->get()
            ->keyBy('login');

        foreach ($rows as $cells) {
            try {
                $data = array_combine($headers, array_pad($cells, count($headers), ''));
                $type = $data['Тип'] ?? $data['type'] ?? null;
                $name = $data['Наименование'] ?? $data['name'] ?? null;
                if (! $type || ! $name) {
                    continue;
                }

                $serialNumber = $data['Серийный номер'] ?? $data['serial_number'] ?? ('TMP_' . uniqid());
                $inventoryNumber = $data['Инвентарный номер'] ?? $data['inventory_number'] ?? ('INV_' . uniqid());

                $hardware = $hwBySerial->get($serialNumber) ?? $hwByInventory->get($inventoryNumber);

                $statusInput = mb_strtolower($data['Статус'] ?? $data['status'] ?? 'available');
                $status = $this->statusMap[$statusInput] ?? 'available';

                $employeeLogin = $data['Логин сотрудника'] ?? $data['employee_login'] ?? null;
                $employee = $employeeLogin ? $employeesByLogin->get($employeeLogin) : null;
                if ($employee && $status === 'available') {
                    $status = 'active';
                }

                $hwData = [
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
                    $hardware->update($hwData);

                    if ($oldEmployeeId && ! $employee) {
                        $hardware->unassign('Импорт: снято назначение');
                    } elseif (! $oldEmployeeId && $employee) {
                        $hardware->assignTo($employee, 'Импорт: назначено сотруднику');
                    } elseif ($oldEmployeeId && $employee && $oldEmployeeId != $employee->id) {
                        $hardware->unassign('Импорт: перемещено другому сотруднику');
                        $hardware->assignTo($employee, 'Импорт: назначено сотруднику');
                    }
                    $result['updated']++;
                } else {
                    $hardware = Hardware::create($hwData);
                    if ($employee) {
                        $hardware->assignTo($employee, 'Импорт: назначено сотруднику');
                    }
                    $result['imported']++;
                }
            } catch (\Exception $e) {
                $result['errors'][] = 'Техника (строка): ' . $e->getMessage();
            }
        }
    }
}
