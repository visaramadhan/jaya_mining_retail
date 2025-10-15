<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenawaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Penawaran
        MenuModel::updateOrInsert([
            'name' => 'Penawaran',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 5,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Penawaran',
            'route' => '#',
            'icon' => 'tag',
            'parent_id' => MenuModel::where('name', 'Penawaran')->first()->id,
            'order' => 3,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Penawaran Perusahaan',
            'route' => 'penawaran.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Penawaran')->whereNotNull('icon')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Penawaran Toko',
            'route' => 'penawaran.index',
            'parameter' => 'toko',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Penawaran')->whereNotNull('icon')->first()->id,
            'order' => 1,
        ]);

        echo "Penawaran Seeded. \n";
    }
}
