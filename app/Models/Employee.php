<?php

namespace App\Models;

use App\Traits\LogsUserActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends BaseTenantModel
{
    use HasFactory, LogsUserActivity;

    protected $fillable = [
        'office_id',
        'full_name',
        'login',
        'position',
        'department',
        'phone',
        'address',
        'building',
        'room',
        'pc_name',
        'vm_name',
        'network_socket',
        'created_by',
    ];

    // ─── Query Scopes ───────────────────────────────────────────────

    /**
     * Scope to filter employees who have hardware assigned.
     */
    public function scopeWithHardware(Builder $query): Builder
    {
        return $query->whereHas('hardware', function ($q) {
            $q->whereNotNull('employee_id');
        });
    }

    /**
     * Scope to filter employees without any hardware assigned.
     */
    public function scopeWithoutHardware(Builder $query): Builder
    {
        return $query->whereDoesntHave('hardware');
    }

    /**
     * Scope to filter employees by office.
     */
    public function scopeByOffice(Builder $query, int $officeId): Builder
    {
        return $query->where('office_id', $officeId);
    }

    /**
     * Scope to search employees by name, login, position or department.
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        $like = '%' . $search . '%';
        return $query->where(function ($q) use ($like) {
            $q->where('full_name', 'like', $like)
              ->orWhere('login', 'like', $like)
              ->orWhere('position', 'like', $like)
              ->orWhere('department', 'like', $like);
        });
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function hardware()
    {
        return $this->hasMany(Hardware::class);
    }

    public function printers()
    {
        return $this->hasMany(Printer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
