<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Hardware;
use App\Models\Employee;
use App\Models\Printer;
use App\Models\Cartridge;
use App\Models\HardwareAssignment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $offices = Office::where('is_active', true)->get();
        } else {
            $offices = $user->offices()->where('is_active', true)->get();
        }

        if ($offices->isEmpty()) {
            return view('dashboard.empty');
        }

        $officeIds = $offices->pluck('id');

        // Statistics
        $totalEmployees = Employee::whereIn('office_id', $officeIds)->count();
        $totalHardware = Hardware::whereIn('office_id', $officeIds)->count();
        $totalPrinters = Printer::whereIn('office_id', $officeIds)->count();
        $totalCartridges = Cartridge::whereIn('office_id', $officeIds)->count();

        // Hardware by status
        $hardwareByStatus = Hardware::whereIn('office_id', $officeIds)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $hardwareStatusStats = [
            'active' => $hardwareByStatus['active'] ?? 0,
            'available' => $hardwareByStatus['available'] ?? 0,
            'repair' => $hardwareByStatus['repair'] ?? 0,
            'decommissioned' => $hardwareByStatus['decommissioned'] ?? 0,
        ];

        // Hardware by type
        $hardwareByType = Hardware::whereIn('office_id', $officeIds)
            ->select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->orderByDesc('count')
            ->pluck('count', 'type')
            ->toArray();

        // Cartridges needing attention
        $lowStockCartridges = Cartridge::whereIn('office_id', $officeIds)
            ->whereRaw('quantity <= minimum_stock')
            ->whereRaw('quantity > 0')
            ->with(['model', 'office'])
            ->get();

        $outOfStockCartridges = Cartridge::whereIn('office_id', $officeIds)
            ->where('quantity', 0)
            ->with(['model', 'office'])
            ->get();

        // Recent activity (last 5 hardware assignments/unassignments)
        $recentActivity = HardwareAssignment::whereHas('hardware', function ($query) use ($officeIds) {
                $query->whereIn('office_id', $officeIds);
            })
            ->with(['hardware', 'employee', 'assignedBy'])
            ->orderBy('assigned_at', 'desc')
            ->limit(8)
            ->get();

        // Office cards data
        $officeCards = $offices->map(function ($office) {
            $empCount = Employee::where('office_id', $office->id)->count();
            $hwCount = Hardware::where('office_id', $office->id)->count();
            $hwAssigned = Hardware::where('office_id', $office->id)->whereNotNull('employee_id')->count();
            $printerCount = Printer::where('office_id', $office->id)->count();
            $cartridgeLow = Cartridge::where('office_id', $office->id)
                ->whereRaw('quantity <= minimum_stock')
                ->count();

            return [
                'office' => $office,
                'employees' => $empCount,
                'hardware' => $hwCount,
                'hardware_assigned' => $hwAssigned,
                'printers' => $printerCount,
                'cartridge_alerts' => $cartridgeLow,
            ];
        });

        // Monthly hardware assignments (last 6 months)
        $monthlyAssignments = HardwareAssignment::whereHas('hardware', function ($query) use ($officeIds) {
                $query->whereIn('office_id', $officeIds);
            })
            ->where('assigned_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw("strftime('%Y-%m', assigned_at) as month"),
                DB::raw('count(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        return view('dashboard', compact(
            'offices',
            'totalEmployees',
            'totalHardware',
            'totalPrinters',
            'totalCartridges',
            'hardwareStatusStats',
            'hardwareByType',
            'lowStockCartridges',
            'outOfStockCartridges',
            'recentActivity',
            'officeCards',
            'monthlyAssignments'
        ));
    }
}
