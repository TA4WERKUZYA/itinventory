<?php

declare(strict_types=1);

namespace App\Services\Excel;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Options as XLSXOptions;
use OpenSpout\Writer\XLSX\Writer as XLSXWriter;

class ExcelWriter
{
    private string $tempFolder;

    public function __construct()
    {
        $this->tempFolder = storage_path('app/temp');
        if (! is_dir($this->tempFolder)) {
            mkdir($this->tempFolder, 0755, true);
        }
    }

    public function createTempFile(): string
    {
        return $this->tempFolder . DIRECTORY_SEPARATOR . uniqid('export_') . '.xlsx';
    }

    public function download(string $tempPath, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    /**
     * @param array<int, array<int, mixed>> $rows
     */
    public function writeAndDownload(string $filename, array $headerRows, array $dataRows): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $tempPath = $this->createTempFile();
        $options = new XLSXOptions();
        $writer = new XLSXWriter($options);
        $writer->openToFile($tempPath);

        foreach ($headerRows as $headerRow) {
            $writer->addRow(Row::fromValues($headerRow));
        }

        foreach ($dataRows as $row) {
            $writer->addRow(Row::fromValues($row));
        }

        $writer->close();

        return $this->download($tempPath, $filename);
    }
}
