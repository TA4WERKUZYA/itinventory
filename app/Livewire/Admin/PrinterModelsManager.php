<?php

namespace App\Livewire\Admin;

use App\Models\PrinterModel;
use App\Models\CartridgeModel;
use Livewire\Component;
use Livewire\WithPagination;

class PrinterModelsManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $showCompatibilityModal = false;
    public $editingId = null;
    public $selectedModelId = null;
    
    public $form = [
        'brand' => '',
        'model' => '',
        'type' => 'laser',
        'is_color' => false,
        'format' => 'A4',
        'description' => '',
    ];

    public $compatibleCartridgeIds = [];

    protected $rules = [
        'form.brand' => 'required|string|max:255',
        'form.model' => 'required|string|max:255',
        'form.type' => 'required|in:laser,inkjet,mfp',
    ];

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $model = PrinterModel::findOrFail($id);
        $this->editingId = $id;
        $this->form = $model->only(['brand', 'model', 'type', 'is_color', 'format', 'description']);
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $model = PrinterModel::findOrFail($this->editingId);
            $model->update($this->form);
            session()->flash('success', 'Модель принтера обновлена.');
        } else {
            PrinterModel::create($this->form);
            session()->flash('success', 'Модель принтера добавлена.');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $model = PrinterModel::findOrFail($id);
        
        if ($model->printers()->count() > 0) {
            session()->flash('error', 'Нельзя удалить модель, так как есть принтеры этой модели.');
            return;
        }
        
        $model->delete();
        session()->flash('success', 'Модель принтера удалена.');
    }

    public function openCompatibility($id)
    {
        $this->selectedModelId = $id;
        $model = PrinterModel::findOrFail($id);
        $this->compatibleCartridgeIds = $model->compatibleCartridges()->pluck('cartridge_models.id')->toArray();
        $this->showCompatibilityModal = true;
    }

    public function saveCompatibility()
    {
        $model = PrinterModel::findOrFail($this->selectedModelId);
        $model->compatibleCartridges()->sync($this->compatibleCartridgeIds);
        
        $this->showCompatibilityModal = false;
        session()->flash('success', 'Совместимые картриджи обновлены.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingId = null;
        $this->form = [
            'brand' => '',
            'model' => '',
            'type' => 'laser',
            'is_color' => false,
            'format' => 'A4',
            'description' => '',
        ];
    }

    public function render()
    {
        $models = PrinterModel::when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('brand', 'like', '%' . $this->search . '%')
                  ->orWhere('model', 'like', '%' . $this->search . '%');
            });
        })
        ->orderBy('brand')
        ->orderBy('model')
        ->paginate(15);

        $cartridgeModels = CartridgeModel::orderBy('brand')->orderBy('model')->get();

        return view('livewire.admin.printer-models-manager', [
            'models' => $models,
            'cartridgeModels' => $cartridgeModels,
        ])->layout('layouts.app');
    }
}