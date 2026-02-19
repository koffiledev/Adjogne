<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'password',
        'shop_name',
        'saas_usage',
        'subscription_plan',
        'trial_ends_at',
        'subscription_paid_at',
        'subscription_expires_at',
        'business_type',
        'sector',
        'company_size',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'trial_ends_at' => 'datetime',
            'subscription_paid_at' => 'datetime',
            'subscription_expires_at' => 'datetime',
        ];
    }

    /**
     * Get the user's permissions.
     */
    public function userPermission(): HasOne
    {
        return $this->hasOne(UserPermission::class);
    }

    /**
     * Get user permissions or default permissions.
     */
    public function getPermissions(): array
    {
        $permission = $this->userPermission;
        return $permission ? $permission->permissions : UserPermission::getDefaultPermissions();
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        $permissions = $this->getPermissions();
        return $permissions[$permission] ?? false;
    }
}
