<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Office;
use App\Models\User;
use App\Services\Excel\EmployeeExporter;
use App\Services\Excel\EmployeeImporter;
use App\Services\Excel\ExcelWriter;
use App\Services\Excel\HardwareExporter;
use App\Services\Excel\HardwareImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Options as XLSXOptions;
use OpenSpout\Writer\XLSX\Writer as XLSXWriter;
use Tests\TestCase;

class ImportExportTest extends TestCase
{
    use RefreshDatabase;

    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempDir = storage_path('app/temp');
        if (! is_dir($this->tempDir)) {
            mkdir($this->tempDir, 0755, true);
        }
    }

    public function test_employees_export_returns_download_response(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $office = Office::factory()->create();
        Employee::factory()->count(3)->create(['office_id' => $office->id]);

        $exporter = new EmployeeExporter(new ExcelWriter());
        $employees = Employee::where('office_id', $office->id)->with('hardware')->get();

        $response = $exporter->export($employees, $office->name, 'test.xlsx');

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
    }

    public function test_hardware_export_returns_download_response(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $office = Office::factory()->create();
        Hardware::factory()->count(3)->create(['office_id' => $office->id]);

        $exporter = new HardwareExporter(new ExcelWriter());
        $hardware = Hardware::where('office_id', $office->id)->with(['employee', 'creator'])->get();

        $response = $exporter->export($hardware, $office->name, 'test.xlsx');

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_employee_import_creates_and_updates_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        auth()->login($admin);

        $office = Office::factory()->create();
        $existing = Employee::factory()->create([
            'office_id' => $office->id,
            'login' => 'ivanov',
            'full_name' => 'Иванов Иван',
        ]);

        $path = $this->createXlsx([
            ['Логин', 'ФИО', 'Должность'],
            ['ivanov', 'Иванов Иван Петрович', 'Инженер'],
            ['petrov', 'Петров Пётр', 'Менеджер'],
        ]);

        $importer = new EmployeeImporter();
        $result = $importer->import($path, $office);

        $this->assertEquals(1, $result['imported']);
        $this->assertEquals(1, $result['updated']);
        $this->assertCount(0, $result['errors']);

        $this->assertDatabaseHas('employees', [
            'login' => 'ivanov',
            'full_name' => 'Иванов Иван Петрович',
            'position' => 'Инженер',
        ]);
        $this->assertDatabaseHas('employees', [
            'login' => 'petrov',
            'full_name' => 'Петров Пётр',
        ]);
    }

    public function test_hardware_import_creates_and_assigns_hardware(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        auth()->login($admin);

        $office = Office::factory()->create();
        $employee = Employee::factory()->create([
            'office_id' => $office->id,
            'login' => 'sidorov',
        ]);

        $path = $this->createXlsx([
            ['Тип', 'Наименование', 'Серийный номер', 'Инвентарный номер', 'Статус', 'Логин сотрудника', 'Описание'],
            ['Ноутбук', 'ThinkPad X1', 'SN123456', 'INV001', 'Свободна', '', 'Новый'],
            ['Монитор', 'Dell U2720Q', 'SN789012', 'INV002', 'Активна', 'sidorov', 'Б/у'],
        ]);

        $importer = new HardwareImporter();
        $result = $importer->import($path, $office);

        $this->assertEquals(2, $result['imported']);
        $this->assertEquals(0, $result['updated']);

        $this->assertDatabaseHas('hardware', ['serial_number' => 'SN123456', 'status' => 'available']);
        $this->assertDatabaseHas('hardware', ['serial_number' => 'SN789012', 'status' => 'active', 'employee_id' => $employee->id]);
    }

    public function test_template_download_returns_response(): void
    {
        $service = new \App\Services\Excel\TemplateService(new ExcelWriter());

        $response = $service->downloadEmployeesTemplate();
        $this->assertEquals(200, $response->getStatusCode());

        $response = $service->downloadHardwareTemplate();
        $this->assertEquals(200, $response->getStatusCode());
    }

    private function createXlsx(array $rows): string
    {
        $path = $this->tempDir . DIRECTORY_SEPARATOR . uniqid('test_') . '.xlsx';
        $options = new XLSXOptions();
        $writer = new XLSXWriter($options);
        $writer->openToFile($path);

        foreach ($rows as $row) {
            $writer->addRow(Row::fromValues($row));
        }

        $writer->close();

        return $path;
    }
}
