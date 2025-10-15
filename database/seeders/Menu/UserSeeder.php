<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        MenuModel::updateOrInsert([
            'name' => 'User',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 13,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Kelola User',
            'route' => 'kelola-user.index',
            'icon' => 'users',
            'parent_id' => MenuModel::where('name', 'User')->first()->id,
            'order' => 1,
        ]);
    }
}
