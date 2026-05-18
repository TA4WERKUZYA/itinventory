<?php

declare(strict_types=1);

namespace App\Services\Excel;

use App\Models\Employee;
use App\Models\Office;
use OpenSpout\Reader\CSV\Reader as CSVReader;
use OpenSpout\Reader\XLSX\Reader as XLSXReader;

class EmployeeImporter
{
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

        // Batch preload existing employees by login
        $logins = [];
        foreach ($rows as $rowData) {
            $cells = array_pad($rowData['cells'], count($headers), '');
            $data = array_combine($headers, $cells);
            $login = $data['Логин'] ?? $data['login'] ?? $data['Login'] ?? null;
            if ($login) {
                $logins[] = $login;
            }
        }

        $existingEmployees = Employee::where('office_id', $office->id)
            ->whereIn('login', $logins)
            ->get()
            ->keyBy('login');

        foreach ($rows as $rowData) {
            $cells = array_pad($rowData['cells'], count($headers), '');
            $data = array_combine($headers, $cells);

            $login = $data['Логин'] ?? $data['login'] ?? $data['Login'] ?? null;
            if (! $login) {
                continue;
            }

            try {
                $employeeData = [
                    'full_name' => $data['ФИО'] ?? $data['fio'] ?? $login,
                    'position' => $data['Должность'] ?? $data['position'] ?? null,
                    'department' => $data['Отдел'] ?? $data['department'] ?? null,
                    'building' => $data['Корпус'] ?? $data['building'] ?? null,
                    'room' => $data['Кабинет'] ?? $data['room'] ?? null,
                    'pc_name' => $data['Имя ПК'] ?? $data['pc_name'] ?? null,
                    'vm_name' => $data['Имя ВМ'] ?? $data['vm_name'] ?? null,
                    'network_socket' => $data['Сетевая розетка'] ?? $data['network_socket'] ?? null,
                    'phone' => $data['Телефон'] ?? $data['phone'] ?? null,
                    'address' => $data['Адрес'] ?? $data['address'] ?? null,
                ];

                $employee = $existingEmployees->get($login);

                if ($employee) {
                    $employee->update($employeeData);
                    $updated++;
                } else {
                    Employee::create(array_merge($employeeData, [
                        'login' => $login,
                        'office_id' => $office->id,
                        'created_by' => auth()->id(),
                    ]));
                    $imported++;
                }
            } catch (\Exception $e) {
                $errors[] = "Строка {$rowData['num']}: " . $e->getMessage();
            }
        }

        return compact('imported', 'updated', 'errors');
    }
}
