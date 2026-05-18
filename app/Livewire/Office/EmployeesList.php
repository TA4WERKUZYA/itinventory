<?php

namespace App\Livewire\Office;

use App\Models\Employee;
use App\Models\Office;
use App\Models\Hardware;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeesList extends Component
{
    use WithPagination;

    public Office $office;
    public $search = '';
    public $viewMode = 'table';
    public $sortField = 'full_name';
    public $sortDirection = 'asc';
    public $perPage = 10;

    public $showCreateEmployeeModal = false;
    public $showEditEmployeeModal = false;
    public $showAddHardwareModal = false;
    public $showAssignExistingHardwareModal = false;
    public $hardwareSearch = '';

    public $newEmployee = [
        'full_name' => '',
        'login' => '',          // <-- required field
        'position' => '',
        'department' => '',
        'phone' => '',
        'address' => '',
        'building' => '',
        'room' => '',
        'pc_name' => '',
        'vm_name' => '',
        'network_socket' => '',
    ];

    public $editingEmployeeId;
    public $editEmployee = [
        'full_name' => '',
        'login' => '',          // <-- required field
        'position' => '',
        'department' => '',
        'phone' => '',
        'address' => '',
        'building' => '',
        'room' => '',
        'pc_name' => '',
        'vm_name' => '',
        'network_socket' => '',
    ];

    public $selectedEmployeeId;
    public $selectedEmployeeName;
    public $newHardware = [
        'type' => '',
        'name' => '',
        'serial_number' => '',
        'inventory_number' => '',
        'description' => '',
    ];
    public $selectedHardwareId;
    public $availableHardware = [];

    protected function rules(): array
    {
        return [
            'newEmployee.full_name' => 'required|min:3',
            'newEmployee.login' => 'required|unique:employees,login',
            'editEmployee.full_name' => 'required|min:3',
            'editEmployee.login' => 'required|unique:employees,login,' . ($this->editingEmployeeId ?? 'NULL'),
            'newHardware.type' => 'required',
            'newHardware.name' => 'required',
            'newHardware.serial_number' => 'required|unique:hardware,serial_number',
            'newHardware.inventory_number' => 'required|unique:hardware,inventory_number',
            'selectedHardwareId' => 'required|exists:hardware,id',
        ];
    }

    public $expandedRows = [];

    public function toggleRow($employeeId)
    {
        if (in_array($employeeId, $this->expandedRows)) {
            $this->expandedRows = array_diff($this->expandedRows, [$employeeId]);
        } else {
            $this->expandedRows[] = $employeeId;
        }
    }
    public function mount(Office $office)
    {
        $this->office = $office;
        if (!auth()->user()->hasAccessToOffice($office)) {
            abort(403);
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

    public function createEmployee()
    {
        $this->validate([
            'newEmployee.full_name' => 'required|min:3',
            'newEmployee.login' => 'required|unique:employees,login',
        ]);

        $data = $this->newEmployee;
        $data['office_id'] = $this->office->id;
        $data['created_by'] = auth()->id();

        // Ensure login is present
        if (empty($data['login'])) {
            session()->flash('error', 'Employee login is required.');
            return;
        }

        Employee::create($data);

        $this->reset('newEmployee', 'showCreateEmployeeModal');
        session()->flash('success', 'Employee added.');
    }

    public function editEmployee($id)
    {
        $emp = Employee::where('office_id', $this->office->id)->findOrFail($id);
        $this->editingEmployeeId = $id;
        $this->editEmployee = $emp->only(array_keys($this->editEmployee));
        $this->showEditEmployeeModal = true;
    }

    public function updateEmployee()
    {
        $this->validate([
            'editEmployee.full_name' => 'required|min:3',
            'editEmployee.login' => 'required|unique:employees,login,' . $this->editingEmployeeId,
        ]);

        $emp = Employee::where('office_id', $this->office->id)->findOrFail($this->editingEmployeeId);
        $emp->update($this->editEmployee);

        $this->reset('editEmployee', 'editingEmployeeId', 'showEditEmployeeModal');
        session()->flash('success', 'Employee updated.');
    }

    // Methods for hardware
    public function openAddHardwareModal($employeeId, $employeeName)
    {
        $this->selectedEmployeeId = $employeeId;
        $this->selectedEmployeeName = $employeeName;
        $this->reset('newHardware');
        $this->showAddHardwareModal = true;
    }

    public function openAssignExistingHardwareModal($employeeId, $employeeName)
    {
        $this->selectedEmployeeId = $employeeId;
        $this->selectedEmployeeName = $employeeName;
        $this->selectedHardwareId = null;
        $this->hardwareSearch = '';
        $this->loadAvailableHardware();
        $this->showAssignExistingHardwareModal = true;
    }

    public function loadAvailableHardware()
    {
        $query = Hardware::where('office_id', $this->office->id)
            ->whereNull('employee_id')
            ->where('status', 'available')
            ->select(['id', 'type', 'name', 'serial_number', 'inventory_number', 'office_id', 'employee_id', 'status']);

        if ($this->hardwareSearch) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->hardwareSearch . '%')
                  ->orWhere('type', 'like', '%' . $this->hardwareSearch . '%')
                  ->orWhere('serial_number', 'like', '%' . $this->hardwareSearch . '%')
                  ->orWhere('inventory_number', 'like', '%' . $this->hardwareSearch . '%');
            });
        }

        $this->availableHardware = $query->orderBy('type')->orderBy('name')->get();
    }

    public function updatedHardwareSearch()
    {
        $this->loadAvailableHardware();
    }

    public function assignHardware()
    {
        $this->validate([
            'newHardware.type' => 'required',
            'newHardware.name' => 'required',
            'newHardware.serial_number' => 'required|unique:hardware,serial_number',
            'newHardware.inventory_number' => 'required|unique:hardware,inventory_number',
        ]);

        $hardware = Hardware::create([
            'office_id' => $this->office->id,
            'type' => $this->newHardware['type'],
            'name' => $this->newHardware['name'],
            'serial_number' => $this->newHardware['serial_number'],
            'inventory_number' => $this->newHardware['inventory_number'],
            'description' => $this->newHardware['description'] ?? null,
            'status' => 'available',
            'created_by' => auth()->id(),
        ]);

        $employee = Employee::findOrFail($this->selectedEmployeeId);
        $hardware->assignTo($employee);

        $this->reset('newHardware', 'selectedEmployeeId', 'selectedEmployeeName', 'showAddHardwareModal');
        session()->flash('success', 'Hardware added and assigned to employee.');
    }

    public function assignExistingHardware()
    {
        $this->validate(['selectedHardwareId' => 'required|exists:hardware,id']);
        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($this->selectedHardwareId);

        if ($hardware->isAssigned()) {
            $hardware->unassign('Transferred to another employee');
        }

        $employee = Employee::findOrFail($this->selectedEmployeeId);
        $hardware->assignTo($employee);

        $this->reset('selectedHardwareId', 'selectedEmployeeId', 'selectedEmployeeName', 'showAssignExistingHardwareModal', 'hardwareSearch', 'availableHardware');
        session()->flash('success', 'Hardware assigned to employee.');
    }

    public function unassignHardware($hardwareId)
    {
        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($hardwareId);
        $hardware->unassign();
        session()->flash('success', 'Hardware unassigned.');
    }

    public function deleteHardware($hardwareId)
    {
        $hardware = Hardware::where('office_id', $this->office->id)->findOrFail($hardwareId);
        if ($hardware->employee_id) {
            session()->flash('error', 'Cannot delete assigned hardware.');
            return;
        }
        $hardware->delete();
        session()->flash('success', 'Hardware deleted.');
    }

    public $showEmployeeDetailModal = false;
    public $detailEmployee = null;

    public function showEmployeeDetail($employeeId)
    {
        $this->detailEmployee = Employee::with(['hardware', 'hardware.files'])
            ->where('office_id', $this->office->id)
            ->findOrFail($employeeId);
        $this->showEmployeeDetailModal = true;
    }

    public function editFromDetail()
    {
        if ($this->detailEmployee) {
            $this->editEmployee($this->detailEmployee->id);
            $this->showEmployeeDetailModal = false;
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Cache hardware types - they rarely change
        $hardwareTypes = Cache::remember('hardware_types_list', 3600, function () {
            return ['Computer', 'Laptop', 'Monitor', 'Printer', 'Scanner', 'Phone', 'Tablet', 'Other'];
        });

        $employees = Employee::where('office_id', $this->office->id)
            ->select(['id', 'office_id', 'full_name', 'login', 'position', 'department', 'phone', 'address', 'building', 'room', 'pc_name', 'vm_name', 'network_socket', 'created_at', 'updated_at'])
            ->when($this->search, function ($query) {
                $search = '%' . $this->search . '%';
                $query->where('full_name', 'like', $search)
                      ->orWhere('login', 'like', $search)
                      ->orWhere('position', 'like', $search)
                      ->orWhere('department', 'like', $search);
            })
            ->with(['hardware' => function ($query) {
                $query->select(['id', 'employee_id', 'type', 'name', 'serial_number', 'status']);
            }])
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.office.employees-list', [
            'employees' => $employees,
            'hardwareTypes' => $hardwareTypes,
        ])->layout('layouts.app');
    }
}
