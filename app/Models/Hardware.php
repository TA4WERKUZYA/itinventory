<?php

namespace App\Models;

use App\Traits\LogsUserActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hardware extends BaseTenantModel
{
    use HasFactory, LogsUserActivity;

     protected $fillable = [
        'office_id',
        'employee_id',
        'type',
        'name',
        'serial_number',
        'inventory_number',
        'description',
        'status',
        'assigned_at',
        'returned_at',
        'created_by',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // ─── Query Scopes ───────────────────────────────────────────────

    /**
     * Scope to filter available (unassigned) hardware.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereNull('employee_id')
            ->where('status', 'available');
    }

    /**
     * Scope to filter currently assigned hardware.
     */
    public function scopeAssigned(Builder $query): Builder
    {
        return $query->whereNotNull('employee_id')
            ->where('status', 'active');
    }

    /**
     * Scope to filter hardware in repair.
     */
    public function scopeInRepair(Builder $query): Builder
    {
        return $query->where('status', 'repair');
    }

    /**
     * Scope to filter hardware by office.
     */
    public function scopeByOffice(Builder $query, int $officeId): Builder
    {
        return $query->where('office_id', $officeId);
    }

    /**
     * Scope to filter hardware by type.
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignments()
    {
        return $this->hasMany(HardwareAssignment::class)->orderBy('assigned_at', 'desc');
    }

    public function currentAssignment()
    {
        return $this->hasOne(HardwareAssignment::class)->whereNull('returned_at')->latest('assigned_at');
    }

    public function files()
    {
        return $this->hasMany(HardwareFile::class)->orderBy('created_at', 'desc');
    }

    // ─── Business Methods ───────────────────────────────────────────

    public function isAssigned(): bool
    {
        return !is_null($this->employee_id);
    }

    public function assignTo(Employee $employee, $notes = null)
    {
        if ($this->isAssigned()) {
            throw new \Exception('Hardware already assigned to an employee');
        }

        $this->employee_id = $employee->id;
        $this->assigned_at = now();
        $this->returned_at = null;
        $this->status = 'active';
        $this->save();

        $this->assignments()->create([
            'employee_id' => $employee->id,
            'assigned_by' => auth()->id(),
            'assigned_at' => now(),
            'notes' => $notes,
        ]);

        return $this;
    }

    public function unassign($notes = null)
    {
        if (!$this->isAssigned()) {
            throw new \Exception('Hardware is not assigned to any employee');
        }

        $currentAssignment = $this->currentAssignment()->first();
        if ($currentAssignment) {
            $currentAssignment->update([
                'returned_at' => now(),
                'returned_by' => auth()->id(),
                'notes' => $notes ?: 'Unassigned',
            ]);
        }

        $this->employee_id = null;
        $this->returned_at = now();
        $this->status = 'available';
        $this->save();

        return $this;
    }

    // ─── Accessors ──────────────────────────────────────────────────

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'available' => 'bg-blue-100 text-blue-800',
            'repair' => 'bg-yellow-100 text-yellow-800',
            'decommissioned' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Assigned',
            'available' => 'Available',
            'repair' => 'In Repair',
            'decommissioned' => 'Decommissioned',
            default => $this->status,
        };
    }
}
