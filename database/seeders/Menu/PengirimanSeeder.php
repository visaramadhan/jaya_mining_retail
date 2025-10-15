<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengirimanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Pengiriman
        MenuModel::updateOrInsert([
            'name' => 'Pengiriman',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 9,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Sewa',
            'route' => 'pengiriman.sewa.index',
            'icon' => 'truck',
            'parent_id' => MenuModel::where('name', 'Pengiriman')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Jual',
            'route' => 'pengiriman.jual.index',
            'icon' => 'dollar-sign',
            'parent_id' => MenuModel::where('name', 'Pengiriman')->first()->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Jasa',
            'route' => 'pengiriman.jasa.index',
            'icon' => 'briefcase',
            'parent_id' => MenuModel::where('name', 'Pengiriman')->first()->id,
            'order' => 3,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Service dan Kalibrasi',
            'route' => 'pengiriman.service-kalibrasi.index',
            'icon' => 'battery-charging',
            'parent_id' => MenuModel::where('name', 'Pengiriman')->first()->id,
            'order' => 4,
        ]);

        echo "Pengiriman Seeded. \n";
    }
}
