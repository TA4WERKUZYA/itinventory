<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Hardware;
use App\Services\Excel\EmployeeExporter;
use App\Services\Excel\HardwareExporter;
use App\Services\Excel\EmployeeImporter;
use App\Services\Excel\HardwareImporter;
use App\Services\Excel\FullImporter;
use App\Services\Excel\TemplateService;
use Illuminate\Http\Request;

class OfficeExportController extends Controller
{
    public function __construct(
        private EmployeeExporter $employeeExporter,
        private HardwareExporter $hardwareExporter,
        private EmployeeImporter $employeeImporter,
        private HardwareImporter $hardwareImporter,
        private FullImporter $fullImporter,
        private TemplateService $templateService,
    ) {}

    public function exportUsers(Office $office)
    {
        return redirect()->route('office.export.employees', $office);
    }

    public function exportEmployees(Office $office)
    {
        if (! auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен.');
        }

        $employees = \App\Models\Employee::where('office_id', $office->id)
            ->with(['hardware'])
            ->orderBy('full_name')
            ->get();

        $filename = "employees_{$office->slug}_" . date('Y-m-d_His') . '.xlsx';

        return $this->employeeExporter->export($employees, $office->name, $filename);
    }

    public function exportHardware(Office $office)
    {
        if (! auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен.');
        }

        $hardware = Hardware::where('office_id', $office->id)
            ->with(['employee', 'creator'])
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $filename = "hardware_{$office->slug}_" . date('Y-m-d_His') . '.xlsx';

        return $this->hardwareExporter->export($hardware, $office->name, $filename);
    }

    public function exportFull(Office $office)
    {
        if (! auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен.');
        }

        return redirect()->route('office.export.employees', $office);
    }

    public function importUsers(Request $request, Office $office)
    {
        return $this->importEmployees($request, $office);
    }

    public function importEmployees(Request $request, Office $office)
    {
        if (! auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:10240']);
        $fullPath = $this->storeImportFile($request->file('file'), 'import_employees_');

        try {
            $result = $this->employeeImporter->import($fullPath, $office);
            $message = "Импорт завершен. Импортировано: {$result['imported']}, обновлено: {$result['updated']}.";
            if (count($result['errors']) > 0) {
                $message .= ' Ошибки: ' . implode('; ', array_slice($result['errors'], 0, 3));
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ошибка импорта: ' . $e->getMessage());
        } finally {
            @unlink($fullPath);
        }
    }

    public function importHardware(Request $request, Office $office)
    {
        if (! auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:10240']);
        $fullPath = $this->storeImportFile($request->file('file'), 'import_hardware_');

        try {
            $result = $this->hardwareImporter->import($fullPath, $office);
            $message = "Импорт завершен. Импортировано: {$result['imported']}, обновлено: {$result['updated']}.";
            if (count($result['errors']) > 0) {
                $message .= ' Ошибки: ' . implode('; ', array_slice($result['errors'], 0, 3));
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ошибка импорта: ' . $e->getMessage());
        } finally {
            @unlink($fullPath);
        }
    }

    public function importFull(Request $request, Office $office)
    {
        if (! auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен.');
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);
        $fullPath = $this->storeImportFile($request->file('file'), 'import_full_');

        try {
            $result = $this->fullImporter->import($fullPath, $office);
            $message = "Сотрудники: импортировано {$result['employees']['imported']}, обновлено {$result['employees']['updated']}. ";
            $message .= "Техника: импортировано {$result['hardware']['imported']}, обновлено {$result['hardware']['updated']}.";
            if (count($result['errors']) > 0) {
                $message .= ' Ошибки: ' . implode('; ', array_slice($result['errors'], 0, 3));
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ошибка импорта: ' . $e->getMessage());
        } finally {
            @unlink($fullPath);
        }
    }

    public function downloadEmployeesTemplate()
    {
        return $this->templateService->downloadEmployeesTemplate();
    }

    public function downloadHardwareTemplate()
    {
        return $this->templateService->downloadHardwareTemplate();
    }

    private function storeImportFile(\Illuminate\Http\UploadedFile $file, string $prefix): string
    {
        $tempFolder = storage_path('app/temp');
        if (! is_dir($tempFolder)) {
            mkdir($tempFolder, 0755, true);
        }
        $filename = $prefix . time() . '.' . $file->getClientOriginalExtension();
        $file->move($tempFolder, $filename);

        return $tempFolder . DIRECTORY_SEPARATOR . $filename;
    }
}
