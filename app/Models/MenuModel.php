<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuModel extends Model
{
    use HasFactory;

    protected $table = 'menus';

    public function children()
    {
        return $this->hasMany(MenuModel::class, 'parent_id')->orderBy('order');
    }

    public function roles()
    {
        return $this->belongsToMany(RoleModel::class, 'role_menu', 'menu_id', 'role_id');
    }
}
