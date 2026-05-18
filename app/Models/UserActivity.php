<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'office_id',
        'action',
        'entity_type',
        'entity_id',
        'description',
    ];

    // ─── Relationships ──────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    // ─── Query Scopes ───────────────────────────────────────────────

    /**
     * Scope to filter activities within the last N days.
     */
    public function scopeForPeriod(Builder $query, int $days): Builder
    {
        return $query->where('user_activities.created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope to filter activities by user ID.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_activities.user_id', $userId);
    }

    /**
     * Scope to filter activities by office ID.
     */
    public function scopeForOffice(Builder $query, int $officeId): Builder
    {
        return $query->where('user_activities.office_id', $officeId);
    }

    /**
     * Scope to filter activities by action type.
     */
    public function scopeForAction(Builder $query, string $action): Builder
    {
        return $query->where('user_activities.action', $action);
    }

    /**
     * Scope to filter activities by entity type.
     */
    public function scopeForEntityType(Builder $query, string $type): Builder
    {
        return $query->where('user_activities.entity_type', $type);
    }
}
