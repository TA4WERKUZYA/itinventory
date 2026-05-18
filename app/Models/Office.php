<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Office extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'database_name',
        'address',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($office) {
            if (empty($office->slug)) {
                $office->slug = Str::slug($office->name);
            }
        });
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function hardware()
    {
        return $this->hasMany(Hardware::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getActiveHardwareCountAttribute()
    {
        return $this->hardware()->where('status', 'active')->count();
    }

    public function getAssignedHardwareCountAttribute()
    {
        return $this->hardware()->whereNotNull('employee_id')->count();
    }

    public function getAvailableHardwareCountAttribute()
    {
        return $this->hardware()->whereNull('employee_id')->where('status', 'available')->count();
    }
}