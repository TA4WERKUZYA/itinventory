<?php

declare(strict_types=1);

namespace App\Services\Excel;

use App\Models\Hardware;
use Illuminate\Database\Eloquent\Collection;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Options as XLSXOptions;
use OpenSpout\Writer\XLSX\Writer as XLSXWriter;

class HardwareExporter
{
    public function __construct(private ExcelWriter $writer) {}

    /**
     * @param Collection<int, Hardware> $hardware
     */
    public function export(Collection $hardware, string $officeName, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $tempPath = $this->writer->createTempFile();
        $options = new XLSXOptions();
        $writer = new XLSXWriter($options);
        $writer->openToFile($tempPath);

        $writer->addRow(Row::fromValues([$officeName]));
        $writer->addRow(Row::fromValues(['Дата выгрузки: ' . now()->format('d.m.Y H:i:s')]));
        $writer->addRow(Row::fromValues(['']));

        $headers = [
            'ID', 'Тип', 'Наименование', 'Серийный номер', 'Инвентарный номер',
            'Статус', 'Сотрудник', 'Логин сотрудника', 'Дата привязки', 'Дата возврата',
            'Описание', 'Дата добавления', 'Добавил',
        ];
        $writer->addRow(Row::fromValues($headers));

        $statusMap = [
            'active' => 'Назначена',
            'available' => 'Свободна',
            'repair' => 'В ремонте',
            'decommissioned' => 'Списана',
        ];

        foreach ($hardware as $item) {
            $writer->addRow(Row::fromValues([
                $item->id,
                $item->type,
                $item->name,
                $item->serial_number,
                $item->inventory_number,
                $statusMap[$item->status] ?? $item->status,
                $item->employee?->full_name ?? '—',
                $item->employee?->login ?? '—',
                $item->assigned_at?->format('d.m.Y H:i') ?? '—',
                $item->returned_at?->format('d.m.Y H:i') ?? '—',
                $item->description ?? '',
                $item->created_at->format('d.m.Y H:i'),
                $item->creator?->name ?? 'Система',
            ]));
        }

        $writer->close();

        return $this->writer->download($tempPath, $filename);
    }
}
