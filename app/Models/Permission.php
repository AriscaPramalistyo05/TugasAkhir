<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'group',
        'guard_name',
    ];

    /**
     * Get display name or fallback to formatted name
     */
    public function getDisplayNameAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Fallback: convert 'users.view' to 'Users View'
        return ucwords(str_replace(['.', '-', '_'], ' ', $this->name));
    }

    /**
     * Get grouped permissions
     */
    public static function getGrouped()
    {
        return static::all()->groupBy('group');
    }
}
