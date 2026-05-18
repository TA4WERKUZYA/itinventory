<?php

namespace App\Livewire\Office;

use App\Models\Office;
use App\Models\Hardware;
use App\Models\Employee;
use App\Services\QrCodeService;
use Livewire\Component;
use Livewire\WithPagination;

class HardwareList extends Component
{
    use WithPagination;

    public Office $office;
    public $search = '';
    public $filter = 'all';
    public $type = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $perPage = 20;

    public $showCreateModal = false;
    public $showAssignModal = false;
    public $showHistoryModal = false;
    public $selectedHardwareId;
    public $selectedHardware;

    public $newHardware = [
        'type' => '',
        'name' => '',
        'serial_number' => '',
        'inventory_number' => '',
        'description' => '',
    ];

    public $assignToEmployeeId;
    public $unassignNotes = '';

    // Bulk operations
    public $selectedItems = [];
    public $selectAllPage = false;
    public $bulkAction = '';
    public $bulkAssignEmployeeId;

    public function mount(Office $office)
    {
        $this->office = $office;
        if (!auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'Нет доступа к этому офису.');
        }
        session(['current_office_id' => $office->id]);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function createHardware()
    {
        $this->validate([
            'newHardware.type' => 'required',
            'newHardware.name' => 'required',
            'newHardware.serial_number' => 'required|unique:hardware,serial_number',
            'newHardware.inventory_number' => 'required|unique:hardware,inventory_number',
        ]);

        Hardware::create([
            'office_id' => $this->office->id,
            'type' => $this->newHardware['type'],
            'name' => $this->newHardware['name'],
            'serial_number' => $this->newHardware['serial_number'],
            'inventory_number' => $this->newHardware['inventory_number'],
            'description' => $this->newHardware['description'],
            'status' => 'available',
            'created_by' => auth()->id(),
        ]);

        $this->reset('newHardware', 'showCreateModal');
        session()->flash('success', 'Техника успешно добавлена.');
    }

    public function openAssignModal($hardwareId)
    {
        $this->selectedHardwareId = $hardwareId;
        $this->selectedHardware = Hardware::where('office_id', $this->office->id)->findOrFail($hardwareId);
        $this->assignToEmployeeId = null;
        $this->showAssignModal = true;
    }

    public function assignToEmployee()
    {
        $this->validate([
            'assignToEmployeeId' => 'required|exists:employees,id',
        ]);

        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($this->selectedHardwareId);
        $employee = Employee::where('office_id', $this->office->id)->findOrFail($this->assignToEmployeeId);

        try {
            $hardware->assignTo($employee);
            $this->reset('selectedHardwareId', 'selectedHardware', 'assignToEmployeeId', 'showAssignModal');
            session()->flash('success', 'Техника успешно привязана к сотруднику.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function openUnassignConfirm($hardwareId)
    {
        $this->selectedHardwareId = $hardwareId;
        $this->selectedHardware = Hardware::where('office_id', $this->office->id)->findOrFail($hardwareId);
        $this->unassignNotes = '';
    }

    public function unassignHardware()
    {
        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($this->selectedHardwareId);

        try {
            $hardware->unassign($this->unassignNotes);
            $this->reset('selectedHardwareId', 'selectedHardware', 'unassignNotes');
            session()->flash('success', 'Техника откреплена от сотрудника.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function updateStatus($hardwareId, $status)
    {
        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($hardwareId);
        $hardware->status = $status;
        $hardware->save();
        session()->flash('success', 'Статус обновлен.');
    }

    public function showHistory($hardwareId)
    {
        $this->selectedHardwareId = null;
        $this->selectedHardware = Hardware::with(['assignments.employee', 'assignments.assignedBy', 'assignments.returnedBy'])
            ->where('office_id', $this->office->id)
            ->findOrFail($hardwareId);
        $this->showHistoryModal = true;
    }

    public function deleteHardware($hardwareId)
    {
        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($hardwareId);
        if ($hardware->isAssigned()) {
            session()->flash('error', 'Нельзя удалить привязанную технику.');
            return;
        }
        $hardware->delete();
        session()->flash('success', 'Техника удалена.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Bulk operations
    public function toggleSelectAll()
    {
        if ($this->selectAllPage) {
            $currentIds = $this->getHardwareQuery()->pluck('id')->map(fn($id) => (string)$id)->toArray();
            $this->selectedItems = array_values(array_unique(array_merge($this->selectedItems, $currentIds)));
        } else {
            $currentIds = $this->getHardwareQuery()->pluck('id')->map(fn($id) => (string)$id)->toArray();
            $this->selectedItems = array_values(array_diff($this->selectedItems, $currentIds));
        }
    }

    public function selectAll()
    {
        $this->selectedItems = [];
        $this->selectAllPage = false;
    }

    public function executeBulkAction()
    {
        if (empty($this->selectedItems)) {
            session()->flash('error', 'Выберите хотя бы один элемент.');
            return;
        }

        if (empty($this->bulkAction)) {
            session()->flash('error', 'Выберите действие.');
            return;
        }

        $items = Hardware::where('office_id', $this->office->id)
            ->whereIn('id', $this->selectedItems)
            ->get();

        $count = 0;

        switch ($this->bulkAction) {
            case 'delete':
                foreach ($items as $item) {
                    if (!$item->isAssigned()) {
                        $item->delete();
                        $count++;
                    }
                }
                session()->flash('success', "Удалено {$count} единиц техники.");
                break;

            case 'status_available':
                $count = $items->count();
                Hardware::where('office_id', $this->office->id)
                    ->whereIn('id', $this->selectedItems)
                    ->update(['status' => 'available']);
                session()->flash('success', "Статус обновлен на 'Свободна' для {$count} единиц.");
                break;

            case 'status_active':
                $count = $items->count();
                Hardware::where('office_id', $this->office->id)
                    ->whereIn('id', $this->selectedItems)
                    ->update(['status' => 'active']);
                session()->flash('success', "Статус обновлен на 'Активна' для {$count} единиц.");
                break;

            case 'status_repair':
                $count = $items->count();
                Hardware::where('office_id', $this->office->id)
                    ->whereIn('id', $this->selectedItems)
                    ->update(['status' => 'repair']);
                session()->flash('success', "Статус обновлен на 'В ремонте' для {$count} единиц.");
                break;

            case 'status_decommissioned':
                $count = $items->count();
                Hardware::where('office_id', $this->office->id)
                    ->whereIn('id', $this->selectedItems)
                    ->update(['status' => 'decommissioned']);
                session()->flash('success', "Статус обновлен на 'Списана' для {$count} единиц.");
                break;

            case 'assign':
                if (empty($this->bulkAssignEmployeeId)) {
                    session()->flash('error', 'Выберите сотрудника для назначения.');
                    return;
                }
                $employee = Employee::where('office_id', $this->office->id)->find($this->bulkAssignEmployeeId);
                if (!$employee) {
                    session()->flash('error', 'Сотрудник не найден.');
                    return;
                }
                foreach ($items as $item) {
                    if (!$item->isAssigned()) {
                        try {
                            $item->assignTo($employee);
                            $count++;
                        } catch (\Exception $e) {
                            // skip
                        }
                    }
                }
                session()->flash('success', "Назначено {$count} единиц техники сотруднику {$employee->full_name}.");
                break;
        }

        $this->selectedItems = [];
        $this->selectAllPage = false;
        $this->bulkAction = '';
        $this->bulkAssignEmployeeId = null;
    }

    private function getHardwareQuery()
    {
        return Hardware::where('office_id', $this->office->id)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('serial_number', 'like', '%' . $this->search . '%')
                      ->orWhere('inventory_number', 'like', '%' . $this->search . '%')
                      ->orWhere('type', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->type, function ($query) {
                $query->where('type', $this->type);
            })
            ->when($this->filter !== 'all', function ($query) {
                switch ($this->filter) {
                    case 'assigned':
                        $query->whereNotNull('employee_id');
                        break;
                    case 'available':
                        $query->whereNull('employee_id')->where('status', 'available');
                        break;
                    default:
                        $query->where('status', $this->filter);
                }
            });
    }

    public function render()
    {
        $hardware = $this->getHardwareQuery()
            ->with(['employee', 'creator'])
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Get employees
        $employees = Employee::where('office_id', $this->office->id)
            ->orderBy('full_name')
            ->get();

        $hardwareTypes = Hardware::where('office_id', $this->office->id)
            ->distinct()
            ->pluck('type')
            ->toArray();

        $stats = Hardware::where('office_id', $this->office->id)
            ->selectRaw('count(*) as total')
            ->selectRaw('sum(case when employee_id is not null then 1 else 0 end) as assigned')
            ->selectRaw('sum(case when employee_id is null and status = ? then 1 else 0 end) as available', ['available'])
            ->selectRaw('sum(case when status = ? then 1 else 0 end) as repair', ['repair'])
            ->selectRaw('sum(case when status = ? then 1 else 0 end) as decommissioned', ['decommissioned'])
            ->first();

        $statistics = [
            'total' => (int) ($stats->total ?? 0),
            'assigned' => (int) ($stats->assigned ?? 0),
            'available' => (int) ($stats->available ?? 0),
            'repair' => (int) ($stats->repair ?? 0),
            'decommissioned' => (int) ($stats->decommissioned ?? 0),
        ];

        $allTypes = ['Компьютер', 'Ноутбук', 'Монитор', 'Принтер', 'Сканер', 'Телефон', 'Планшет', 'Другое'];

        return view('livewire.office.hardware-list', [
            'hardware' => $hardware,
            'employees' => $employees,
            'hardwareTypes' => $hardwareTypes,
            'allTypes' => $allTypes,
            'statistics' => $statistics,
        ])->layout('layouts.app');
    }
}
