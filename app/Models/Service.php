<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'description',
        'icon_color',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope untuk hanya menampilkan service yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk mengurutkan berdasarkan order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Get color classes for icon background
     */
    public function getIconBgColorAttribute()
    {
        $colors = [
            'blue' => 'bg-blue-50 dark:bg-blue-900/20',
            'green' => 'bg-green-50 dark:bg-green-900/20',
            'purple' => 'bg-purple-50 dark:bg-purple-900/20',
            'orange' => 'bg-orange-50 dark:bg-orange-900/20',
            'red' => 'bg-red-50 dark:bg-red-900/20',
            'yellow' => 'bg-yellow-50 dark:bg-yellow-900/20',
        ];

        return $colors[$this->icon_color] ?? $colors['blue'];
    }

    /**
     * Get color classes for icon text
     */
    public function getIconTextColorAttribute()
    {
        $colors = [
            'blue' => 'text-blue-600 dark:text-blue-400',
            'green' => 'text-green-600 dark:text-green-400',
            'purple' => 'text-purple-600 dark:text-purple-400',
            'orange' => 'text-orange-600 dark:text-orange-400',
            'red' => 'text-red-600 dark:text-red-400',
            'yellow' => 'text-yellow-600 dark:text-yellow-400',
        ];

        return $colors[$this->icon_color] ?? $colors['blue'];
    }
}
