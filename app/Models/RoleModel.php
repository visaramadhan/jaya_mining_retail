<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleModel extends Model
{
    use HasFactory;
    protected $table = 'roles';

    public function permissions()
    {
        return $this->belongsToMany(PermissionModel::class, 'permission_role', 'role_id', 'permission_id');
    }

    public function menus()
    {
        return $this->belongsToMany(MenuModel::class, 'role_menu', 'role_id', 'menu_id');
    }

    public function divisi()
    {
        return $this->belongsTo(DivisiModel::class, 'divisi_id', 'id');
    }
}
