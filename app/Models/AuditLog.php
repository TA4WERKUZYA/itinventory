<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'action',
        'entity_type',
        'entity_id',
        'entity_name',
        'old_values',
        'new_values',
        'office_name',
        'ip_address',
        'description',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'create' => 'Создание',
            'update' => 'Изменение',
            'delete' => 'Удаление',
            'assign' => 'Назначение',
            'unassign' => 'Открепление',
            'export' => 'Экспорт',
            'import' => 'Импорт',
            default => $this->action,
        };
    }

    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'create' => 'bg-green-100 text-green-800',
            'update' => 'bg-blue-100 text-blue-800',
            'delete' => 'bg-red-100 text-red-800',
            'assign' => 'bg-purple-100 text-purple-800',
            'unassign' => 'bg-orange-100 text-orange-800',
            'export' => 'bg-gray-100 text-gray-800',
            'import' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getEntityTypeLabelAttribute(): string
    {
        return match($this->entity_type) {
            'employee' => 'Сотрудник',
            'hardware' => 'Оборудование',
            'printer' => 'Принтер',
            'cartridge' => 'Картридж',
            'user' => 'Пользователь',
            'office' => 'Офис',
            default => $this->entity_type,
        };
    }

    public function scopeFilterByAction($query, $action)
    {
        if ($action) {
            $query->where('action', $action);
        }
        return $query;
    }

    public function scopeFilterByEntityType($query, $type)
    {
        if ($type) {
            $query->where('entity_type', $type);
        }
        return $query;
    }

    public function scopeFilterByUser($query, $userId)
    {
        if ($userId) {
            $query->where('user_id', $userId);
        }
        return $query;
    }

    public function scopeFilterByDateRange($query, $from, $to)
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        return $query;
    }
}
