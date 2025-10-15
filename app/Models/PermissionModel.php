<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermissionModel extends Model
{
    use HasFactory;
    protected $table = 'permissions';

    public function roles()
    {
        return $this->belongsToMany(RoleModel::class, 'permission_role', 'permission_id', 'role_id');
    }
}
