<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartridgeModel extends BaseTenantModel
{
    use HasFactory;

    protected $fillable = [
        'brand', 'model', 'color', 'resource_pages', 'description'
    ];

    public function cartridges()
    {
        return $this->hasMany(Cartridge::class);
    }

    public function compatiblePrinters()
    {
        return $this->belongsToMany(PrinterModel::class, 'printer_cartridge_compatibilities')
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model}";
    }

    public function getColorLabelAttribute(): string
    {
        return match($this->color) {
            'black' => 'Черный',
            'cyan' => 'Голубой',
            'magenta' => 'Пурпурный',
            'yellow' => 'Желтый',
            default => $this->color,
        };
    }

    public function getColorBadgeClassAttribute(): string
    {
        return match($this->color) {
            'black' => 'bg-gray-800 text-white',
            'cyan' => 'bg-cyan-100 text-cyan-800',
            'magenta' => 'bg-pink-100 text-pink-800',
            'yellow' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}