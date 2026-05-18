<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Office;
use App\Models\UserActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class UserRating extends Component
{
    public int $period = 30;
    public ?int $officeId = null;
    public string $actionFilter = 'all';

    protected $queryString = [
        'period' => ['except' => 30],
        'officeId' => ['except' => null],
        'actionFilter' => ['except' => 'all'],
    ];

    /**
     * Get the human-readable label for the current period.
     */
    public function getPeriodLabel(): string
    {
        return match ($this->period) {
            7 => '7 дней',
            30 => 'Месяц',
            180 => 'Полгода',
            365 => 'Год',
            default => "{$this->period} дней",
        };
    }

    /**
     * Get the human-readable label for the current action filter.
     */
    public function getActionFilterLabel(): string
    {
        return match ($this->actionFilter) {
            'create' => 'Создание',
            'update' => 'Редактирование',
            'delete' => 'Удаление',
            default => 'Все действия',
        };
    }

    /**
     * Check if the given period is currently active.
     */
    public function isPeriodActive(int $days): bool
    {
        return $this->period === $days;
    }

    /**
     * Set the period filter.
     */
    public function setPeriod(int $days): void
    {
        $this->period = $days;
    }

    /**
     * Set the action filter.
     */
    public function setActionFilter(string $filter): void
    {
        $this->actionFilter = $filter;
    }

    public function render()
    {
        $since = Carbon::now()->subDays($this->period);

        // Get all active users with activity counts
        $query = UserActivity::where('user_activities.created_at', '>=', $since)
            ->join('users', 'user_activities.user_id', '=', 'users.id')
            ->select([
                'users.id',
                'users.name',
                'users.login',
                'users.avatar',
                'users.role',
                DB::raw('COUNT(*) as total_actions'),
                DB::raw("SUM(CASE WHEN user_activities.action = 'create' THEN 1 ELSE 0 END) as creates"),
                DB::raw("SUM(CASE WHEN user_activities.action = 'update' THEN 1 ELSE 0 END) as updates"),
                DB::raw("SUM(CASE WHEN user_activities.action = 'delete' THEN 1 ELSE 0 END) as deletes"),
                DB::raw("SUM(CASE WHEN user_activities.action IN ('assign','unassign') THEN 1 ELSE 0 END) as assignments"),
                DB::raw('MAX(user_activities.created_at) as last_activity'),
            ])
            ->groupBy('users.id', 'users.name', 'users.login', 'users.avatar', 'users.role')
            ->orderByDesc('total_actions');

        if ($this->officeId) {
            $query->where('user_activities.office_id', $this->officeId);
        }

        if ($this->actionFilter !== 'all') {
            $query->where('user_activities.action', $this->actionFilter);
        }

        $users = $query->get();

        // Get activity by entity type for top users
        $entityStats = UserActivity::where('user_activities.created_at', '>=', $since)
            ->select(
                'user_id',
                'entity_type',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('user_id', 'entity_type');

        if ($this->officeId) {
            $entityStats->where('office_id', $this->officeId);
        }

        if ($this->actionFilter !== 'all') {
            $entityStats->where('action', $this->actionFilter);
        }

        $entityStats = $entityStats->get()
            ->groupBy('user_id')
            ->map(fn ($items) => $items->pluck('count', 'entity_type'));

        // Office list for filter
        $offices = auth()->user()->isAdmin()
            ? Office::where('is_active', true)->orderBy('name')->get()
            : auth()->user()->offices()->where('is_active', true)->orderBy('name')->get();

        // Daily activity chart data (last 30 days for chart, or period days)
        $chartDays = min($this->period, 30);
        $chartSince = Carbon::now()->subDays($chartDays);

        $dailyActivity = UserActivity::where('user_activities.created_at', '>=', $chartSince)
            ->select(
                DB::raw('DATE(user_activities.created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date');

        if ($this->officeId) {
            $dailyActivity->where('office_id', $this->officeId);
        }

        if ($this->actionFilter !== 'all') {
            $dailyActivity->where('action', $this->actionFilter);
        }

        $dailyActivity = $dailyActivity->get()
            ->mapWithKeys(fn ($item) => [$item->date => $item->count]);

        // Fill missing dates with 0
        $chartData = collect();
        for ($i = $chartDays; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartData->push([
                'date' => Carbon::parse($date)->format('d.m'),
                'count' => $dailyActivity->get($date, 0),
            ]);
        }

        // Calculate max value for chart scaling
        $maxChartValue = $chartData->max('count') ?: 1;

        return view('livewire.user-rating', [
            'users' => $users,
            'entityStats' => $entityStats,
            'offices' => $offices,
            'chartData' => $chartData,
            'maxChartValue' => $maxChartValue,
            'totalActions' => $users->sum('total_actions'),
            'activeUsersCount' => $users->count(),
            'averageActions' => $users->count() > 0 ? round($users->sum('total_actions') / $users->count(), 1) : 0,
        ])->layout('layouts.app');
    }
}
