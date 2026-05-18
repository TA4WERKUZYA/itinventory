<?php

namespace App\Livewire\Office;

use App\Models\Office;
use App\Models\Printer;
use App\Models\PrinterModel;
use App\Models\Employee;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class PrintersList extends Component
{
    use WithPagination;

    public Office $office;
    public $search = '';
    public $filterStatus = '';
    public $filterModel = '';
    public $perPage = 15;

    public $showCreateModal = false;
    public $showEditModal = false;

    public $editingId;
    public $form = [
        'printer_model_id' => '',
        'serial_number' => '',
        'inventory_number' => '',
        'location' => '',
        'ip_address' => '',
        'network_name' => '',
        'service_contract' => '',
        'purchase_date' => '',
        'employee_id' => null,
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
            'form.printer_model_id' => 'required|exists:printer_models,id',
            'form.serial_number' => 'required|unique:printers,serial_number',
            'form.inventory_number' => 'required|unique:printers,inventory_number',
            'form.ip_address' => ['nullable', 'ipv4'],
        ]);

        $data = $this->form;
        $data['office_id'] = $this->office->id;
        $data['status'] = 'active';
        $data['created_by'] = auth()->id();

        // Handle empty values
        foreach (['purchase_date', 'ip_address', 'network_name', 'service_contract', 'notes', 'employee_id'] as $field) {
            if (empty($data[$field])) $data[$field] = null;
        }

        Printer::create($data);

        $this->reset('form', 'showCreateModal');
        session()->flash('success', 'Printer added successfully.');
    }

    public function edit($id)
    {
        $printer = Printer::where('office_id', $this->office->id)->findOrFail($id);
        $this->editingId = $id;
        $this->form = $printer->only([
            'printer_model_id', 'serial_number', 'inventory_number', 'location',
            'ip_address', 'network_name', 'service_contract', 'purchase_date',
            'employee_id', 'notes'
        ]);
        if ($this->form['purchase_date']) {
            $this->form['purchase_date'] = date('Y-m-d', strtotime($this->form['purchase_date']));
        }
        $this->showEditModal = true;
    }

    public function update()
    {
        $printer = Printer::where('office_id', $this->office->id)->findOrFail($this->editingId);
        $this->validate([
            'form.printer_model_id' => 'required|exists:printer_models,id',
            'form.serial_number' => 'required|unique:printers,serial_number,' . $printer->id,
            'form.inventory_number' => 'required|unique:printers,inventory_number,' . $printer->id,
            'form.ip_address' => ['nullable', 'ipv4'],
        ]);

        $data = $this->form;
        foreach (['purchase_date', 'ip_address', 'network_name', 'service_contract', 'notes', 'employee_id'] as $field) {
            if (empty($data[$field])) $data[$field] = null;
        }

        $printer->update($data);

        $this->reset('form', 'editingId', 'showEditModal');
        session()->flash('success', 'Printer updated successfully.');
    }

    public function updateStatus($id, $status)
    {
        Printer::where('office_id', $this->office->id)->findOrFail($id)->update(['status' => $status]);
        session()->flash('success', 'Status updated.');
    }

    public function delete($id)
    {
        Printer::where('office_id', $this->office->id)->findOrFail($id)->delete();
        session()->flash('success', 'Printer deleted.');
    }

    public function render()
    {
        $printers = Printer::where('office_id', $this->office->id)
            ->select([
                'id', 'office_id', 'printer_model_id', 'employee_id',
                'serial_number', 'inventory_number', 'location',
                'ip_address', 'network_name', 'service_contract',
                'purchase_date', 'status', 'notes', 'created_at', 'created_by'
            ])
            ->when($this->search, function ($query) {
                $search = '%' . $this->search . '%';
                $query->where(function ($q) use ($search) {
                    $q->where('serial_number', 'like', $search)
                      ->orWhere('inventory_number', 'like', $search)
                      ->orWhere('location', 'like', $search)
                      ->orWhere('ip_address', 'like', $search)
                      ->orWhere('network_name', 'like', $search)
                      ->orWhereHas('model', function ($mq) use ($search) {
                          $mq->where('brand', 'like', $search)
                             ->orWhere('model', 'like', $search);
                      });
                });
            })
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterModel, fn($q) => $q->where('printer_model_id', $this->filterModel))
            ->with([
                'model' => function ($q) {
                    $q->select(['id', 'brand', 'model', 'type', 'is_color', 'format']);
                },
                'employee' => function ($q) {
                    $q->select(['id', 'office_id', 'full_name', 'login']);
                },
                'model.compatibleCartridges' => function ($q) {
                    $q->select(['cartridge_models.id', 'brand', 'model', 'color']);
                }
            ])
            ->orderBy('location')
            ->paginate($this->perPage);

        // Cache printer models - they rarely change
        // $printerModels = Cache::remember('printer_models_list', 600, function () {
        //     return PrinterModel::orderBy('brand')->orderBy('model')
        //         ->select(['id', 'brand', 'model', 'type', 'is_color', 'format'])
        //         ->get();
        // });
        $printerModels = PrinterModel::orderBy('brand')->orderBy('model')
            ->select(['id', 'brand', 'model', 'type', 'is_color', 'format'])
            ->get();

        // Get office employees with select columns
        $employees = Employee::where('office_id', $this->office->id)
            ->select(['id', 'office_id', 'full_name', 'login'])
            ->orderBy('full_name')
            ->get();

        return view('livewire.office.printers-list', [
            'printers' => $printers,
            'printerModels' => $printerModels,
            'employees' => $employees,
        ])->layout('layouts.app');
    }
}
