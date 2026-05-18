<?php

namespace App\Livewire\Admin;

use App\Models\CartridgeModel;
use Livewire\Component;
use Livewire\WithPagination;

class CartridgeModelsManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editingId = null;
    
    public $form = [
        'brand' => '',
        'model' => '',
        'color' => 'black',
        'resource_pages' => null,
        'description' => '',
    ];

    protected $rules = [
        'form.brand' => 'required|string|max:255',
        'form.model' => 'required|string|max:255',
        'form.color' => 'required|in:black,cyan,magenta,yellow',
    ];

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $model = CartridgeModel::findOrFail($id);
        $this->editingId = $id;
        $this->form = $model->only(['brand', 'model', 'color', 'resource_pages', 'description']);
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $model = CartridgeModel::findOrFail($this->editingId);
            $model->update($this->form);
            session()->flash('success', 'Модель картриджа обновлена.');
        } else {
            CartridgeModel::create($this->form);
            session()->flash('success', 'Модель картриджа добавлена.');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $model = CartridgeModel::findOrFail($id);
        
        if ($model->cartridges()->count() > 0) {
            session()->flash('error', 'Нельзя удалить модель, так как есть картриджи этой модели на складе.');
            return;
        }
        
        $model->delete();
        session()->flash('success', 'Модель картриджа удалена.');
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
            'color' => 'black',
            'resource_pages' => null,
            'description' => '',
        ];
    }

    public function render()
    {
        $models = CartridgeModel::when($this->search, function ($query) {
            $query->where(function ($q) {
                $q->where('brand', 'like', '%' . $this->search . '%')
                  ->orWhere('model', 'like', '%' . $this->search . '%');
            });
        })
        ->orderBy('brand')
        ->orderBy('model')
        ->orderBy('color')
        ->paginate(15);

        return view('livewire.admin.cartridge-models-manager', [
            'models' => $models,
        ])->layout('layouts.app');
    }
}