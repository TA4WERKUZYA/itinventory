<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class HardwareFile extends BaseTenantModel
{
    use HasFactory;

    protected $fillable = [
        'hardware_id',
        'uploaded_by',
        'name',
        'filename',
        'path',
        'mime_type',
        'size',
        'type',
        'description',
    ];

    public function hardware()
    {
        return $this->belongsTo(Hardware::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getSizeForHumansAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIconAttribute(): string
    {
        if (str_contains($this->mime_type, 'image')) {
            return '🖼️';
        } elseif (str_contains($this->mime_type, 'pdf')) {
            return '📄';
        } elseif (str_contains($this->mime_type, 'word') || str_contains($this->mime_type, 'document')) {
            return '📝';
        } elseif (str_contains($this->mime_type, 'excel') || str_contains($this->mime_type, 'spreadsheet')) {
            return '📊';
        } else {
            return '📎';
        }
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'document' => 'Документ',
            'contract' => 'Договор',
            'act' => 'Акт',
            'photo' => 'Фото',
            'other' => 'Прочее',
            default => $this->type,
        };
    }
}