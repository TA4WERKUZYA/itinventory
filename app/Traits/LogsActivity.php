<?php

namespace App\Traits;

use App\Models\AuditLog;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->logActivity('create', null, $model->getLogAttributes());
        });

        static::updated(function ($model) {
            $model->logActivity('update', $model->getOriginalLogAttributes(), $model->getLogAttributes());
        });

        static::deleted(function ($model) {
            $model->logActivity('delete', $model->getLogAttributes(), null);
        });
    }

    public function logActivity(string $action, $oldValues = null, $newValues = null, string $description = null)
    {
        $officeName = null;
        if (method_exists($this, 'office') && $this->office) {
            $officeName = $this->office->name;
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'user_name' => auth()->user()?->name ?? 'System',
            'action' => $action,
            'entity_type' => $this->getLogEntityType(),
            'entity_id' => $this->id,
            'entity_name' => $this->getLogEntityName(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'office_name' => $officeName,
            'ip_address' => request()->ip(),
            'description' => $description ?? $this->getDefaultDescription($action),
        ]);
    }

    protected function getLogEntityType(): string
    {
        return strtolower(class_basename($this));
    }

    protected function getLogEntityName(): string
    {
        if (isset($this->name)) return $this->name;
        if (isset($this->full_name)) return $this->full_name;
        if (isset($this->title)) return $this->title;
        return '#' . $this->id;
    }

    protected function getLogAttributes(): array
    {
        return $this->makeHidden([])->toArray();
    }

    protected function getOriginalLogAttributes(): array
    {
        return $this->getOriginal();
    }

    protected function getDefaultDescription(string $action): string
    {
        $entityType = $this->getLogEntityType();
        $entityName = $this->getLogEntityName();

        return match($action) {
            'create' => "Создан {$entityType}: {$entityName}",
            'update' => "Изменен {$entityType}: {$entityName}",
            'delete' => "Удален {$entityType}: {$entityName}",
            'assign' => "Назначен {$entityType}: {$entityName}",
            'unassign' => "Откреплен {$entityType}: {$entityName}",
            default => "Действие {$action} над {$entityType}: {$entityName}",
        };
    }
}
