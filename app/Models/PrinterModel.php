<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PrinterModel extends BaseTenantModel
{
    use HasFactory;

    protected $fillable = [
        'brand', 'model', 'type', 'is_color', 'format', 'description'
    ];

    protected $casts = [
        'is_color' => 'boolean',
    ];

    public function printers()
    {
        return $this->hasMany(Printer::class);
    }

    public function compatibleCartridges()
    {
        return $this->belongsToMany(CartridgeModel::class, 'printer_cartridge_compatibilities')
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model}";
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'laser' => 'Лазерный',
            'inkjet' => 'Струйный',
            'mfp' => 'МФУ',
            default => $this->type,
        };
    }
}