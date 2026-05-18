<?php

namespace App\Http\Controllers;

use App\Models\HardwareFile;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    public function download(int $id)
    {
        $file = HardwareFile::with(['hardware.office'])->findOrFail($id);
        
        $user = auth()->user();
        $office = $file->hardware->office;
        
        // Проверка доступа
        if (!$user->isAdmin() && !$user->hasAccessToOffice($office)) {
            abort(403, 'Доступ запрещен. У вас нет прав на скачивание этого файла.');
        }
        
        // Проверка существования файла
        if (!Storage::disk('local')->exists($file->path)) {
            abort(404, 'Файл не найден на сервере.');
        }
        
        // Логируем скачивание
        \Log::info('File downloaded', [
            'file_id' => $file->id,
            'file_name' => $file->name,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'hardware_id' => $file->hardware->id,
            'office_id' => $office->id,
            'ip' => request()->ip(),
        ]);
        
        return Storage::disk('local')->download($file->path, $file->name);
    }
}