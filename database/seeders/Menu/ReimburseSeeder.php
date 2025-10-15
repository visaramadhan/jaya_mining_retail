<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReimburseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Reimburse
        MenuModel::updateOrInsert([
            'name' => 'Reimburse',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 12,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Request Reimburse',
            'route' => 'request-reimburse.index',
            'icon' => 'file-plus',
            'parent_id' => MenuModel::where('name', 'Reimburse')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Daftar Reimburse',
            'route' => 'daftar-reimburse.index',
            'icon' => 'list',
            'parent_id' => MenuModel::where('name', 'Reimburse')->first()->id,
            'order' => 2,
        ]);
    }
}
