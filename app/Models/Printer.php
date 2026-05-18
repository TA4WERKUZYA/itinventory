<?php

namespace App\Models;

use App\Traits\LogsUserActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Printer extends BaseTenantModel
{
    use HasFactory, LogsUserActivity;

    protected $fillable = [
        'office_id',
        'printer_model_id',
        'employee_id',
        'serial_number',
        'inventory_number',
        'location',
        'ip_address',
        'network_name',
        'service_contract',
        'purchase_date',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    // ─── Query Scopes ───────────────────────────────────────────────

    /**
     * Scope to filter active printers.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter printers by model.
     */
    public function scopeByModel(Builder $query, int $printerModelId): Builder
    {
        return $query->where('printer_model_id', $printerModelId);
    }

    /**
     * Scope to filter printers by office.
     */
    public function scopeByOffice(Builder $query, int $officeId): Builder
    {
        return $query->where('office_id', $officeId);
    }

    /**
     * Scope to filter printers by status.
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to search printers by serial, inventory, location, IP, or network name.
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        $like = '%' . $search . '%';
        return $query->where(function ($q) use ($like) {
            $q->where('serial_number', 'like', $like)
              ->orWhere('inventory_number', 'like', $like)
              ->orWhere('location', 'like', $like)
              ->orWhere('ip_address', 'like', $like)
              ->orWhere('network_name', 'like', $like)
              ->orWhereHas('model', function ($mq) use ($like) {
                  $mq->where('brand', 'like', $like)
                     ->orWhere('model', 'like', $like);
              });
        });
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

    public function model()
    {
        return $this->belongsTo(PrinterModel::class, 'printer_model_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Accessors ──────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Active',
            'repair' => 'In Repair',
            'decommissioned' => 'Decommissioned',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'repair' => 'bg-yellow-100 text-yellow-800',
            'decommissioned' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
