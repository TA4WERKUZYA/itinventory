<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\UserActivity;

trait LogsUserActivity
{
    /**
     * Boot the LogsUserActivity trait for a model.
     * Automatically logs Eloquent events (created, updated, deleted).
     */
    public static function bootLogsUserActivity(): void
    {
        static::created(function ($model) {
            $model->logActivity('create');
        });

        static::updated(function ($model) {
            $model->logActivity('update');
        });

        static::deleted(function ($model) {
            $model->logActivity('delete');
        });
    }

    /**
     * Create a user activity log entry for the given action.
     */
    public function logActivity(string $action): ?UserActivity
    {
        $userId = auth()->id();

        // Skip if no authenticated user (e.g., console commands, tests, seeders)
        if ($userId === null) {
            return null;
        }

        $entityType = $this->getActivityEntityType();
        $officeId = $this->getActivityOfficeId();
        $description = $this->getActivityDescription($action);

        return UserActivity::create([
            'user_id' => $userId,
            'office_id' => $officeId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $this->getKey(),
            'description' => $description,
        ]);
    }

    /**
     * Get the entity type for activity logging.
     * Uses the $activityEntityType property if set, otherwise derives from table name.
     */
    public function getActivityEntityType(): string
    {
        if (property_exists($this, 'activityEntityType')) {
            return $this->activityEntityType;
        }

        // Strip tenant prefix from table name if present
        $table = $this->getTable();
        $parts = explode('.', $table);
        $tableName = end($parts);

        return $tableName;
    }

    /**
     * Get the office ID for activity logging.
     * Uses session('current_office_id') or the model's office_id attribute.
     */
    public function getActivityOfficeId(): ?int
    {
        // Check if model has office_id attribute
        if (isset($this->office_id)) {
            return $this->office_id;
        }

        // Fall back to session
        $sessionOfficeId = session('current_office_id');

        return $sessionOfficeId ? (int) $sessionOfficeId : null;
    }

    /**
     * Get the human-readable description for the activity.
     */
    public function getActivityDescription(string $action): string
    {
        $entityType = $this->getActivityEntityType();
        $actionLabels = [
            'create' => 'Создано',
            'update' => 'Изменено',
            'delete' => 'Удалено',
            'assign' => 'Назначено',
            'unassign' => 'Снято',
        ];

        $actionLabel = $actionLabels[$action] ?? $action;
        $entityLabel = $this->getActivityEntityLabel();

        return "{$actionLabel}: {$entityLabel} ({$entityType})";
    }

    /**
     * Get a human-readable label for this entity.
     * Uses the model's display name, full_name, name, or other identifiable attribute.
     */
    public function getActivityEntityLabel(): string
    {
        $label = null;

        // Try common label attributes
        foreach (['full_name', 'name', 'login', 'serial_number', 'inventory_number', 'title'] as $attr) {
            if (isset($this->{$attr}) && !empty($this->{$attr})) {
                $label = $this->{$attr};
                break;
            }
        }

        // Fall back to model identifier
        if ($label === null) {
            $label = '#' . $this->getKey();
        }

        return $label;
    }
}
