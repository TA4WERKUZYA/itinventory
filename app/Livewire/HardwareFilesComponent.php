<?php

namespace App\Livewire;

use App\Models\Hardware;
use App\Models\HardwareFile;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class HardwareFilesComponent extends Component
{
    use WithFileUploads;

    public Hardware $hardware;
    public $showModal = false;
    public $showDeleteConfirm = false;
    public $fileToDelete = null;
    
    public $file = null;
    public $description = '';
    public $type = 'document';

    protected $rules = [
        'file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip',
        'description' => 'nullable|string|max:255',
        'type' => 'required|in:document,contract,act,photo,other',
    ];

    protected $messages = [
        'file.mimes' => 'Разрешены только файлы: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG, ZIP',
        'file.max' => 'Максимальный размер файла - 10 МБ',
    ];

    protected $listeners = ['refreshFiles' => '$refresh'];

    public function mount(Hardware $hardware)
    {
        $this->hardware = $hardware;

        $user = auth()->user();
        if (!$user || (!$user->isAdmin() && !$user->hasAccessToOffice($hardware->office))) {
            abort(403, 'Доступ запрещен.');
        }
    }

    public function updatedFile()
    {
        $this->validateOnly('file');
    }

    public function save()
    {
        $this->validate();

        if (!$this->file) {
            session()->flash('error', 'Выберите файл для загрузки.');
            return;
        }

        try {
            $originalName = $this->file->getClientOriginalName();
            $extension = $this->file->extension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = $this->file->storeAs('hardware_files/' . $this->hardware->id, $filename, 'local');

            HardwareFile::create([
                'hardware_id' => $this->hardware->id,
                'uploaded_by' => auth()->id(),
                'name' => $originalName,
                'filename' => $filename,
                'path' => $path,
                'mime_type' => $this->file->getMimeType(),
                'size' => $this->file->getSize(),
                'type' => $this->type,
                'description' => $this->description,
            ]);

            $this->reset('file', 'description', 'type', 'showModal');
            $this->dispatch('file-uploaded');
            session()->flash('success', 'Файл успешно загружен.');
        } catch (\Exception $e) {
            session()->flash('error', 'Ошибка при загрузке файла: ' . $e->getMessage());
        }
    }

    public function confirmDelete($fileId)
    {
        $this->fileToDelete = $fileId;
        $this->showDeleteConfirm = true;
    }

    public function deleteFile()
    {
        $file = HardwareFile::findOrFail($this->fileToDelete);
        
        // Проверяем права на удаление (только админ или загрузивший)
        if (!auth()->user()->isAdmin() && $file->uploaded_by !== auth()->id()) {
            session()->flash('error', 'У вас нет прав на удаление этого файла.');
            $this->reset('fileToDelete', 'showDeleteConfirm');
            return;
        }
        
        if (Storage::disk('local')->exists($file->path)) {
            Storage::disk('local')->delete($file->path);
        }
        
        $file->delete();
        
        $this->reset('fileToDelete', 'showDeleteConfirm');
        $this->dispatch('file-uploaded');
        session()->flash('success', 'Файл удален.');
    }

    public function download($fileId)
    {
        $file = HardwareFile::findOrFail($fileId);
        
        // Проверяем доступ
        $user = auth()->user();
        $office = $this->hardware->office;
        
        if (!$user->isAdmin() && !$user->hasAccessToOffice($office)) {
            session()->flash('error', 'Доступ запрещен.');
            return;
        }
        
        // Используем защищенный маршрут для скачивания
        return redirect()->route('files.download', $file->id);
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset('file', 'description', 'type');
        $this->resetValidation();
    }

    public function render()
    {
        $files = $this->hardware->files()
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('livewire.hardware-files', [
            'files' => $files,
        ]);
    }
}