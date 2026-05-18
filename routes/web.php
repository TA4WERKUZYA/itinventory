<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OfficeController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OfficeExportController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\HardwareQrController;
use App\Http\Controllers\PdfExportController;
use App\Livewire\Office\EmployeesList;
use App\Livewire\Office\HardwareList;
use App\Livewire\Office\PrintersList;
use App\Livewire\Office\CartridgesList;
use App\Livewire\Admin\PrinterModelsManager;
use App\Livewire\Admin\CartridgeModelsManager;
use App\Livewire\UserRating;
use Illuminate\Support\Facades\Route;

// Гостевые маршруты
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Маршруты для авторизованных пользователей
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Рейтинг активности пользователей
    Route::get('/rating', UserRating::class)->name('rating');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // QR коды для оборудования
    Route::get('/qr/{hardwareId}', [HardwareQrController::class, 'redirect'])->name('hardware.qr.redirect');
    Route::get('/office/{office:slug}/hardware/{hardware}/qr', [HardwareQrController::class, 'show'])
        ->name('hardware.qr.show')
        ->middleware(['office.access', 'office.tenancy']);

    // PDF экспорт
    Route::get('/office/{office:slug}/employees/{employee}/pdf', [PdfExportController::class, 'exportEmployee'])
        ->name('pdf.employee')
        ->middleware(['office.access', 'office.tenancy']);
    Route::get('/office/{office:slug}/hardware/pdf-report', [PdfExportController::class, 'exportHardwareReport'])
        ->name('pdf.hardware-report')
        ->middleware(['office.access', 'office.tenancy']);

    // Скачивание файлов (защищённое)
    Route::get('/files/{id}/download', [FileDownloadController::class, 'download'])->name('files.download');

    // Маршруты для работы с офисами
    Route::prefix('office/{office:slug}')->name('office.')->middleware(['office.access', 'office.tenancy'])->group(function () {
        // Сотрудники
        Route::get('/employees', EmployeesList::class)->name('employees');

        // Техника
        Route::get('/hardware', HardwareList::class)->name('hardware');

        // Принтеры
        Route::get('/printers', PrintersList::class)->name('printers');

        // Картриджи
        Route::get('/cartridges', CartridgesList::class)->name('cartridges');

        // Экспорт данных
        Route::get('/export/employees', [OfficeExportController::class, 'exportEmployees'])->name('export.employees');
        Route::get('/export/hardware', [OfficeExportController::class, 'exportHardware'])->name('export.hardware');
        Route::get('/export/full', [OfficeExportController::class, 'exportFull'])->name('export.full');

        // Импорт данных
        Route::post('/import/employees', [OfficeExportController::class, 'importEmployees'])->name('import.employees');
        Route::post('/import/hardware', [OfficeExportController::class, 'importHardware'])->name('import.hardware');
        Route::post('/import/full', [OfficeExportController::class, 'importFull'])->name('import.full');
    });

    // Административные маршруты (только для admin)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Управление системными пользователями
        Route::resource('users', UserController::class);

        // Управление офисами
        Route::resource('offices', OfficeController::class);

        // Управление моделями принтеров и картриджей
        Route::get('/printer-models', PrinterModelsManager::class)->name('printer-models');
        Route::get('/cartridge-models', CartridgeModelsManager::class)->name('cartridge-models');

        // Журнал аудита
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log');
    });
});

// Шаблоны для скачивания (доступны без авторизации)
Route::get('/templates/employees-template.xlsx', [OfficeExportController::class, 'downloadEmployeesTemplate'])->name('template.employees');
Route::get('/templates/hardware-template.xlsx', [OfficeExportController::class, 'downloadHardwareTemplate'])->name('template.hardware');
