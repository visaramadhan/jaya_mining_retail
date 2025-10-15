<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function log_aset()
    {
        return $this->hasMany(LogAsetModel::class, 'users_id');
    }

    public function roleUser()
    {
        return $this->hasOne(RoleUserModel::class, 'user_id', 'id');
    }

    public function hasPermissionForRoute($routeName)
    {
        if (!$this->roleUser) return false;

        foreach ($this->roleUser->role->permissions as $permission) {
            if (\Illuminate\Support\Str::is($permission->name, $routeName)) {
                return true;
            }
        }

        return false;
    }
}
