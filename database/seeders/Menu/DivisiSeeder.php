<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        MenuModel::updateOrInsert([
            'name' => 'Divisi',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 14,
        ]);

        MenuModel::updateOrInsert([
            'name' => 'Kelola Divisi',
            'route' => 'kelola-divisi.index',
            'icon' => 'paperclip',
            'parent_id' => MenuModel::where('name', 'Divisi')->first()->id,
            'order' => 1,
        ]);
    }
}
