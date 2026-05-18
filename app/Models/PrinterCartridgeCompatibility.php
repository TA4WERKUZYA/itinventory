<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PrinterCartridgeCompatibility extends Pivot
{
    use HasFactory;

    protected $table = 'printer_cartridge_compatibilities';

    public $timestamps = true;

    protected $fillable = [
        'printer_model_id',
        'cartridge_model_id',
    ];

    /**
     * Get the printer model for this compatibility.
     */
    public function printerModel()
    {
        return $this->belongsTo(PrinterModel::class, 'printer_model_id');
    }

    /**
     * Get the cartridge model for this compatibility.
     */
    public function cartridgeModel()
    {
        return $this->belongsTo(CartridgeModel::class, 'cartridge_model_id');
    }
}
