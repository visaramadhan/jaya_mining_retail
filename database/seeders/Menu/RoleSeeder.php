<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        MenuModel::updateOrInsert([
            'name' => 'Role',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 15,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Kelola Role',
            'route' => 'kelola-role.index',
            'icon' => 'paperclip',
            'parent_id' => MenuModel::where('name', 'Role')->first()->id,
            'order' => 1,
        ]);
    }
}
