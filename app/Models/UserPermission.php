<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermission extends Model
{
    protected $fillable = [
        'user_id',
        'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    /**
     * Get the user that owns the permissions.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get default permissions structure.
     */
    public static function getDefaultPermissions(): array
    {
        return [
            'view_stock' => false,
            'modify_stock' => false,
            'view_products' => true,
            'modify_products' => false,
            'view_clients' => true,
            'modify_clients' => false,
            'view_sales' => true,
            'modify_sales' => false,
            'view_categories' => false,
            'modify_categories' => false,
            'view_reports' => false,
        ];
    }
}
