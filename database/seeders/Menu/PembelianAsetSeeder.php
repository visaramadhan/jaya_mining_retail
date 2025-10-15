<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembelianAsetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Create Pembelian Aset
        MenuModel::updateOrInsert([
            'name' => 'Pembelian Aset',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Produk',
            'route' => '#',
            'icon' => 'archive',
            'parent_id' => MenuModel::where('name', 'Pembelian Aset')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Alat',
            'route' => 'alat-produk.index',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Produk')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Brand',
            'route' => 'brand-produk.index',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Produk')->first()->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Tipe',
            'route' => 'tipe-produk.index',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Produk')->first()->id,
            'order' => 3,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Produk',
            'route' => 'produk.index',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Produk')->first()->id,
            'order' => 4,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Aksesoris',
            'route' => '#',
            'icon' => 'feather',
            'parent_id' => MenuModel::where('name', 'Pembelian Aset')->first()->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'SKU Aksesoris',
            'route' => 'sku-aksesoris.index',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Aksesoris')->first()->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'SKU Aksesoris',
            'route' => 'sku-aksesoris.index',
            'icon' => null,
            'parent_id' => MenuModel::where('name', 'Aksesoris')->first()->id,
            'order' => 2,
        ]);

        echo "Menu Pembelian Aset seeded.\n";
    }
}
