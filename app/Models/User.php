<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // رابطه با نقش‌ها
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    // اضافه کردن نقش به کاربر
    public function assignRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        return $this->roles()->syncWithoutDetaching($role);
    }

    // حذف نقش از کاربر
    public function removeRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        return $this->roles()->detach($role);
    }

    // بررسی داشتن نقش
    public function hasRole($role)
    {
        return $this->roles->contains('name', $role);
    }

    // بررسی داشتن دسترسی
    public function hasPermission($permission)
    {
        return $this->roles->loadMissing('permissions')
            ->flatMap(function ($role) {
                return $role->permissions;
            })
            ->contains('name', $permission);
    }

    // بررسی داشتن هر یک از نقش‌ها
    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->hasRole($role)) {
                    return true;
                }
            }
        } else {
            return $this->hasRole($roles);
        }

        return false;
    }

    // اسکوپ برای کاربران با نقش خاص
    public function scopeRole($query, $role)
    {
        if (is_array($role)) {
            return $query->whereHas('roles', function ($q) use ($role) {
                $q->whereIn('name', $role);
            });
        }

        return $query->whereHas('roles', function ($q) use ($role) {
            $q->where('name', $role);
        });
    }
    public function hasAnyPermission($permissions)
    {
        if (is_string($permissions)) {
            return $this->hasPermission($permissions);
        }

        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }
}
