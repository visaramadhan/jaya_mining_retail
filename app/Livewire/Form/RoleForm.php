<?php

namespace App\Livewire\Form;

use App\Models\DivisiModel;
use App\Models\MenuModel;
use App\Models\PermissionModel;
use App\Models\PermissionRoleModel;
use App\Models\RoleMenuModel;
use App\Models\RoleModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;

class RoleForm extends Component
{

    public $id;
    public $jabatan;
    public $divisi_id = null;
    public $permissions = [];
    public $data_permissions;
    public $menus;
    public $data_divisi;

    public function mount($id)
    {
        $this->data_divisi = DivisiModel::get();
        $this->data_permissions = PermissionModel::where('name', 'like',    '%.index')->get();

        foreach ($this->data_permissions as $key => $data_permission)
        {
            $rawName = str_replace('.index', '', $data_permission->name);
            $data_permission->display_name = ucwords(str_replace(['-', '_', '.'], ' ', $rawName));
            $this->permissions[$key]['role'] = 'no_access';
            $this->permissions[$key]['permission'] = $rawName;
            $this->permissions[$key]['role_id'] = null;
            $this->permissions[$key]['permission_id'] = $data_permission->id;
        }
        // dd($this->data_permissions);

        if ($id != null)
        {
            $this->id = $id;
            $role = RoleModel::find($id);
            $this->jabatan = $role->jabatan;
            $this->divisi_id = $role->divisi_id;

            // $permission_role = PermissionRoleModel::where('role_id', $this->id)->get();

            foreach ($this->permissions as $key => $permission)
            {
                $permission_role = PermissionRoleModel::where('role_id', $this->id)
                    ->whereHas('permission', function ($query) use ($permission) {
                        $query->where('name', 'like', $permission['permission'] . '.%');
                    })->first();

                if ($permission_role)
                {
                    $this->permissions[$key]['role_id'] = $permission_role->role_id;
                    // $this->permissions[$key]['permission_id'] = $permission_role->permission_id;
                    $this->permissions[$key]['role'] = 'no_access';

                    if (str_ends_with($permission_role->permission->name, '.index')
                        || str_ends_with($permission_role->permission->name, '.show')
                        || str_ends_with($permission_role->permission->name, '.cetak_*')
                        )
                    {
                        $this->permissions[$key]['role'] = 'viewer';
                    }
                    else if (str_ends_with($permission_role->permission->name, '.*'))
                    {
                        $this->permissions[$key]['role'] = 'editor';
                    }
                }
            }
        }
    }

    public function submit()
    {
        $this->validate([
            'jabatan' => 'required',
            'divisi_id' => 'required',
        ]);

        DB::beginTransaction();

        try {
            if ($this->id)
            {
                $role = RoleModel::find($this->id);
            }

            else
            {
                $role = new RoleModel();
            }
            $role->jabatan = $this->jabatan;
            $role->divisi_id = $this->divisi_id;
            $role->save();

            $permission_role = PermissionRoleModel::where('role_id', $role->id)->delete();
            $role_menu = RoleMenuModel::where('role_id', $role->id)->delete();

            foreach ($this->permissions as $permission)
            {

                if ($permission['role'] == 'viewer')
                {
                    // save index, cetak, dan show
                    $permissionModel = PermissionModel::where('name', $permission['permission'] . '.data')->first();
                    if ($permissionModel) {
                        $permission_role = new PermissionRoleModel();
                        $permission_role->role_id = $role->id;
                        $permission_role->permission_id = $permissionModel->id;
                        $permission_role->save();
                    }
                    $permissionModel = PermissionModel::where('name', $permission['permission'] . '.index')->first();
                    if ($permissionModel) {
                        $permission_role = new PermissionRoleModel();
                        $permission_role->role_id = $role->id;
                        $permission_role->permission_id = $permissionModel->id;
                        $permission_role->save();
                    }

                    $permissionModel = PermissionModel::where('name', $permission['permission'] . '.show')->first();
                    if ($permissionModel) {
                        $permission_role = new PermissionRoleModel();
                        $permission_role->role_id = $role->id;
                        $permission_role->permission_id = $permissionModel->id;
                        $permission_role->save();
                    }

                    $permissionModel = PermissionModel::where('name', $permission['permission'] . '.cetak_*')->first();
                    if ($permissionModel)
                    {
                        $permission_role = new PermissionRoleModel();
                        $permission_role->role_id = $role->id;
                        $permission_role->permission_id = $permissionModel->id;
                        $permission_role->save();
                    }
                }

                else if ($permission['role'] == 'editor')
                {
                    // save all
                    $permissionModel = PermissionModel::where('name', $permission['permission'] . '.*')->first();
                    $permission_role = new PermissionRoleModel();
                    $permission_role->role_id = $role->id;
                    $permission_role->permission_id = $permissionModel->id;
                    $permission_role->save();
                }

                if ($permission['role'] != 'no_access') {

                    $menus = MenuModel::where('route',  $permission['permission'] . '.index')->get();

                    foreach ($menus as $menu)
                    {
                        $role_menu = new RoleMenuModel();
                        $role_menu->role_id = $role->id;
                        $role_menu->menu_id = $menu->id;
                        $role_menu->save();

                        // Insert parent id
                        $parent_menu = MenuModel::where('id', $menu->parent_id)->first();
                        $role_menu = RoleMenuModel::where('role_id', $role->id)->where('menu_id', $parent_menu->id)->first();
                        if (!$role_menu) {
                            $role_menu = new RoleMenuModel();
                            $role_menu->role_id = $role->id;
                            $role_menu->menu_id = $parent_menu->id;
                            $role_menu->save();
                        }

                        if ($parent_menu->parent_id) {
                            $parent_menu = MenuModel::where('id', $parent_menu->parent_id)->first();

                            $role_menu = RoleMenuModel::where('role_id', $role->id)->where('menu_id', $parent_menu->id)->first();
                            if (!$role_menu) {
                                $role_menu = new RoleMenuModel();
                                $role_menu->role_id = $role->id;
                                $role_menu->menu_id = $parent_menu->id;
                                $role_menu->save();
                            }
                        }
                    }
                }
            }

            DB::commit();

            LivewireAlert::title('Sukses')
                ->text('Data Role Berhasil Disimpan')
                ->success()
                ->withConfirmButton()
                ->onConfirm('successSubmit')
                ->show();
        }

        catch (\Throwable $e) {
            DB::rollBack();
            dd($e);
            LivewireAlert::title('Gagal')
                ->text('Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                ->error()
                ->show();
        }
    }

    public function successSubmit()
    {
        return redirect()->route('kelola-role.index');
    }

    public function render()
    {
        return view('livewire.form.role-form');
    }
}
