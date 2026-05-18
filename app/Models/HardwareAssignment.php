<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HardwareAssignment extends BaseTenantModel
{
    use HasFactory;

    protected $fillable = [
        'hardware_id',
        'employee_id',
        'assigned_by',
        'returned_by',
        'assigned_at',
        'returned_at',
        'notes',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // ─── Query Scopes ───────────────────────────────────────────────

    /**
     * Scope to get only active (not returned) assignments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('returned_at');
    }

    /**
     * Scope to get returned assignments only.
     */
    public function scopeReturned(Builder $query): Builder
    {
        return $query->whereNotNull('returned_at');
    }

    /**
     * Scope to get assignments for a specific hardware item.
     */
    public function scopeForHardware(Builder $query, int $hardwareId): Builder
    {
        return $query->where('hardware_id', $hardwareId);
    }

    /**
     * Scope to get assignments for a specific employee.
     */
    public function scopeForEmployee(Builder $query, int $employeeId): Builder
    {
        return $query->where('employee_id', $employeeId);
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function hardware()
    {
        return $this->belongsTo(Hardware::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function returnedBy()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    // ─── Business Methods ───────────────────────────────────────────

    public function isActive(): bool
    {
        return is_null($this->returned_at);
    }

    /**
     * Accessor for assignment duration.
     */
    public function getDurationAttribute(): string
    {
        $end = $this->returned_at ?? now();
        $days = $this->assigned_at->diffInDays($end);
        if ($days > 0) {
            return $days . ' d.';
        }
        $hours = $this->assigned_at->diffInHours($end);
        return $hours . ' h.';
    }
}
