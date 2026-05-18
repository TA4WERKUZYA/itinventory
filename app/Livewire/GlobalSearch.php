<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\Hardware;
use App\Models\Printer;
use App\Models\Office;
use Livewire\Component;

class GlobalSearch extends Component
{
    public $query = '';
    public $results = [];
    public $isOpen = false;
    public $hasFocus = false;

    public function updatedQuery()
    {
        $this->search();
    }

    public function search()
    {
        if (strlen($this->query) < 2) {
            $this->results = [];
            return;
        }

        $user = auth()->user();
        $officeIds = $user->isAdmin()
            ? Office::where('is_active', true)->pluck('id')
            : $user->offices()->where('is_active', true)->pluck('offices.id');

        $search = $this->query;

        $this->results = [
            'employees' => Employee::whereIn('office_id', $officeIds)
                ->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('login', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%");
                })
                ->with('office')
                ->limit(5)
                ->get(),
            'hardware' => Hardware::whereIn('office_id', $officeIds)
                ->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('serial_number', 'like', "%{$search}%")
                      ->orWhere('inventory_number', 'like', "%{$search}%");
                })
                ->with(['employee', 'office'])
                ->limit(5)
                ->get(),
            'printers' => Printer::whereIn('office_id', $officeIds)
                ->where(function ($q) use ($search) {
                    $q->whereHas('model', function ($mq) use ($search) {
                        $mq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
                })
                ->with(['model', 'office'])
                ->limit(5)
                ->get(),
        ];
    }

    public function open()
    {
        $this->isOpen = true;
    }

    public function close()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
