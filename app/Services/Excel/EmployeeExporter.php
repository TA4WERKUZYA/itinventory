<?php

declare(strict_types=1);

namespace App\Services\Excel;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Options as XLSXOptions;
use OpenSpout\Writer\XLSX\Writer as XLSXWriter;

class EmployeeExporter
{
    public function __construct(private ExcelWriter $writer) {}

    /**
     * @param Collection<int, Employee> $employees
     */
    public function export(Collection $employees, string $officeName, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $tempPath = $this->writer->createTempFile();
        $options = new XLSXOptions();
        $writer = new XLSXWriter($options);
        $writer->openToFile($tempPath);

        $writer->addRow(Row::fromValues([$officeName]));
        $writer->addRow(Row::fromValues(['Дата выгрузки: ' . now()->format('d.m.Y H:i:s')]));
        $writer->addRow(Row::fromValues(['']));

        $headers = [
            'ID', 'Логин', 'ФИО', 'Должность', 'Отдел', 'Телефон', 'Адрес',
            'Корпус', 'Кабинет', 'Имя ПК', 'Имя ВМ', 'Сетевая розетка',
            'Техника (кол-во)', 'Список техники', 'Дата создания',
        ];
        $writer->addRow(Row::fromValues($headers));

        $statusLabels = Employee::first()?->hardware()->first()?->getStatusLabelAttribute() ?? [];
        // Use Hardware model status labels directly
        $statusMap = [
            'active' => 'Назначена',
            'available' => 'Свободна',
            'repair' => 'В ремонте',
            'decommissioned' => 'Списана',
        ];

        foreach ($employees as $emp) {
            $hardwareList = $emp->hardware->map(function ($hw) use ($statusMap) {
                $status = $statusMap[$hw->status] ?? $hw->status;
                return "{$hw->type}: {$hw->name} [S/N: {$hw->serial_number}, Инв: {$hw->inventory_number}, Статус: {$status}]";
            })->implode("\n");

            $writer->addRow(Row::fromValues([
                $emp->id,
                $emp->login,
                $emp->full_name,
                $emp->position ?? '',
                $emp->department ?? '',
                $emp->phone ?? '',
                $emp->address ?? '',
                $emp->building ?? '',
                $emp->room ?? '',
                $emp->pc_name ?? '',
                $emp->vm_name ?? '',
                $emp->network_socket ?? '',
                $emp->hardware->count(),
                $hardwareList,
                $emp->created_at->format('d.m.Y H:i'),
            ]));
        }

        $writer->close();

        return $this->writer->download($tempPath, $filename);
    }
}
