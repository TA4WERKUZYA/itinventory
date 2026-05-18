<?php

namespace App\Models;

use App\Traits\LogsUserActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cartridge extends BaseTenantModel
{
    use HasFactory, LogsUserActivity;

    protected $fillable = [
        'office_id',
        'cartridge_model_id',
        'quantity',
        'minimum_stock',
        'location',
        'notes',
        'created_by',
    ];

    // ─── Query Scopes ───────────────────────────────────────────────

    /**
     * Scope to filter cartridges with low stock (quantity <= minimum_stock but > 0).
     */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereRaw('quantity <= minimum_stock AND quantity > 0');
    }

    /**
     * Scope to filter cartridges out of stock (quantity = 0).
     */
    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('quantity', 0);
    }

    /**
     * Scope to filter cartridges in stock (quantity > minimum_stock).
     */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->whereRaw('quantity > minimum_stock');
    }

    /**
     * Scope to filter cartridges by office.
     */
    public function scopeByOffice(Builder $query, int $officeId): Builder
    {
        return $query->where('office_id', $officeId);
    }

    /**
     * Scope to filter cartridges by cartridge model.
     */
    public function scopeByModel(Builder $query, int $cartridgeModelId): Builder
    {
        return $query->where('cartridge_model_id', $cartridgeModelId);
    }

    /**
     * Scope to search cartridges by model brand or model name.
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        $like = '%' . $search . '%';
        return $query->whereHas('model', function ($q) use ($like) {
            $q->where('brand', 'like', $like)
              ->orWhere('model', 'like', $like);
        });
    }

    // ─── Relationships ──────────────────────────────────────────────

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function model()
    {
        return $this->belongsTo(CartridgeModel::class, 'cartridge_model_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Accessors ──────────────────────────────────────────────────

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity == 0) return 'out';
        if ($this->quantity <= $this->minimum_stock) return 'low';
        return 'ok';
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match($this->stock_status) {
            'out' => 'Out of Stock',
            'low' => 'Low Stock',
            'ok' => 'In Stock',
            default => 'Unknown',
        };
    }

    public function getStockBadgeClassAttribute(): string
    {
        return match($this->stock_status) {
            'out' => 'bg-red-100 text-red-800',
            'low' => 'bg-yellow-100 text-yellow-800',
            'ok' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
