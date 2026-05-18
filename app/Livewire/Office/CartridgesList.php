<?php

namespace App\Livewire\Office;

use App\Models\Office;
use App\Models\Cartridge;
use App\Models\CartridgeModel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CartridgesList extends Component
{
    use WithPagination;

    public Office $office;
    public $search = '';
    public $filterStock = '';
    public $filterColor = '';
    public $perPage = 15;

    public $showCreateModal = false;
    public $showEditModal = false;

    public $editingId;
    public $form = [
        'cartridge_model_id' => '',
        'quantity' => 0,
        'minimum_stock' => 1,
        'location' => '',
        'notes' => '',
    ];

    public function mount(Office $office)
    {
        $this->office = $office;

        if (!auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Access denied to this office.');
        }

        session(['current_office_id' => $office->id]);
    }

    public function create()
    {
        $this->validate([
            'form.cartridge_model_id' => 'required|exists:cartridge_models,id',
            'form.quantity' => 'required|integer|min:0',
            'form.minimum_stock' => 'required|integer|min:1',
        ]);

        // Check if this model already exists in this office
        $existing = Cartridge::where('office_id', $this->office->id)
            ->where('cartridge_model_id', $this->form['cartridge_model_id'])
            ->first();

        if ($existing) {
            session()->flash('error', 'This cartridge model already exists in the office. Use edit instead.');
            return;
        }

        $data = $this->form;
        $data['office_id'] = $this->office->id;
        $data['created_by'] = auth()->id();

        Cartridge::create($data);

        $this->reset('form', 'showCreateModal');
        session()->flash('success', 'Cartridge added successfully.');
    }

    public function edit($id)
    {
        $cartridge = Cartridge::where('office_id', $this->office->id)->findOrFail($id);
        $this->editingId = $id;
        $this->form = $cartridge->only([
            'cartridge_model_id', 'quantity', 'minimum_stock', 'location', 'notes'
        ]);
        $this->showEditModal = true;
    }

    public function update()
    {
        $cartridge = Cartridge::where('office_id', $this->office->id)->findOrFail($this->editingId);

        $this->validate([
            'form.cartridge_model_id' => 'required|exists:cartridge_models,id',
            'form.quantity' => 'required|integer|min:0',
            'form.minimum_stock' => 'required|integer|min:1',
        ]);

        $cartridge->update($this->form);

        $this->reset('form', 'editingId', 'showEditModal');
        session()->flash('success', 'Cartridge updated successfully.');
    }

    public function delete($id)
    {
        Cartridge::where('office_id', $this->office->id)->findOrFail($id)->delete();
        session()->flash('success', 'Cartridge deleted.');
    }

    public function render()
    {
        // Use join-based ordering instead of subquery closure for database compatibility
        $cartridges = Cartridge::where('office_id', $this->office->id)
            ->select([
                'cartridges.id',
                'cartridges.office_id',
                'cartridges.cartridge_model_id',
                'cartridges.quantity',
                'cartridges.minimum_stock',
                'cartridges.location',
                'cartridges.notes',
                'cartridges.created_at',
                'cartridges.updated_at',
                'cartridges.created_by'
            ])
            ->when($this->search, function ($query) {
                $search = '%' . $this->search . '%';
                $query->whereHas('model', function ($q) use ($search) {
                    $q->where('brand', 'like', $search)
                      ->orWhere('model', 'like', $search);
                });
            })
            ->when($this->filterColor, function ($query) {
                $query->whereHas('model', function ($q) {
                    $q->where('color', $this->filterColor);
                });
            })
            ->join('cartridge_models', 'cartridge_models.id', '=', 'cartridges.cartridge_model_id')
            ->with(['model' => function ($q) {
                $q->select(['id', 'brand', 'model', 'color', 'resource_pages']);
            }, 'model.compatiblePrinters' => function ($q) {
                $q->select(['printer_models.id', 'brand', 'model']);
            }])
            ->orderBy('cartridge_models.brand')
            ->orderBy('cartridge_models.model')
            ->paginate($this->perPage);

        // Cache cartridge models - they rarely change
        $cartridgeModels = CartridgeModel::orderBy('brand')->orderBy('model')
            ->select(['id', 'brand', 'model', 'color', 'resource_pages'])
            ->get();

        // Cache colors - they never change
        $colors = Cache::remember('cartridge_colors_list', 3600, function () {
            return [
                'black' => 'Black',
                'cyan' => 'Cyan',
                'magenta' => 'Magenta',
                'yellow' => 'Yellow',
            ];
        });

        // Optimized statistics with selectRaw
        $statistics = [
            'total' => Cartridge::where('office_id', $this->office->id)->sum('quantity'),
            'low_stock' => Cartridge::where('office_id', $this->office->id)
                ->whereRaw('quantity <= minimum_stock AND quantity > 0')
                ->count(),
            'out_of_stock' => Cartridge::where('office_id', $this->office->id)
                ->where('quantity', 0)
                ->count(),
        ];

        return view('livewire.office.cartridges-list', [
            'cartridges' => $cartridges,
            'cartridgeModels' => $cartridgeModels,
            'colors' => $colors,
            'statistics' => $statistics,
        ])->layout('layouts.app');
    }
}
