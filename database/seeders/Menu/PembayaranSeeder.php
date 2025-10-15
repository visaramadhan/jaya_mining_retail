<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Pembayaran
        MenuModel::updateOrInsert([
            'name' => 'Pembayaran',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 10,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Pembayaran Perusahaan',
            'route' => 'pembayaran.index',
            'parameter' => 'perusahaan',
            'icon' => 'credit-card',
            'parent_id' => MenuModel::where('name', 'Pembayaran')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Pembayaran Toko',
            'route' => 'pembayaran.index',
            'parameter' => 'toko',
            'icon' => 'credit-card',
            'parent_id' => MenuModel::where('name', 'Pembayaran')->first()->id,
            'order' => 1,
        ]);

        echo "Pembayaran Seeded. \n";
    }
}
