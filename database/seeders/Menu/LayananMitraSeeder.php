<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LayananMitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $layanan_mitra = MenuModel::updateOrInsert([
            'name' => 'Layanan Mitra',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 8,
        ]);

        $layanan_mitra = MenuModel::where('name', 'Layanan Mitra')->first();

        $sewa = MenuModel::updateOrInsert([
            'name' => 'Sewa',
            'route' => '#',
            'icon' => 'truck',
            'parent_id' => $layanan_mitra->id,
            'order' => 1,
        ]);

        $sewa = MenuModel::where('name', 'Sewa')->where('parent_id', $layanan_mitra->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'sewa.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $sewa->id,
            'order' => 1,
        ]);

        MenuModel::updateOrInsert([
            'name' => 'Pengembalian',
            'route' => 'sewa.pengembalian.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $sewa->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Reminder Pengembalian',
            'route' => 'sewa.reminder-pengembalian.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $sewa->id,
            'order' => 2,
        ]);


        echo "Layanan Sewa Mitra Seeded. \n";

        $jual = MenuModel::updateOrInsert([
            'name' => 'Jual',
            'route' => '#',
            'icon' => 'dollar-sign',
            'parent_id' => $layanan_mitra->id,
            'order' => 2,
        ]);

        $jual = MenuModel::where('name', 'Jual')->where('parent_id', $layanan_mitra->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'jual.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $jual->id,
            'order' => 1,
        ]);

        echo "Layanan Jual Mitra Seeded. \n";

        $jasa = MenuModel::updateOrInsert([
            'name' => 'Jasa',
            'route' => '#',
            'icon' => 'briefcase',
            'parent_id' => $layanan_mitra->id,
            'order' => 3,
        ]);

        $jasa = MenuModel::where('name', 'Jasa')->where('parent_id', $layanan_mitra->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'jasa.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $jasa->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Kategori Jasa',
            'route' => 'jasa.kategori-jasa.index',
            'icon' => null,
            'parent_id' => $jasa->id,
            'order' => 2,
        ]);

        echo "Layanan Jasa Mitra Seeded. \n";

        $service_kalibrasi = MenuModel::updateOrInsert([
            'name' => 'Service dan Kalibrasi',
            'route' => '#',
            'icon' => 'battery-charging',
            'parent_id' => $layanan_mitra->id,
            'order' => 3,
        ]);

        $service_kalibrasi = MenuModel::where('name', 'Service dan Kalibrasi')->where('parent_id', $layanan_mitra->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'service-kalibrasi.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $service_kalibrasi->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Service',
            'route' => 'service-kalibrasi.barang-service.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $service_kalibrasi->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Kalibrasi',
            'route' => 'service-kalibrasi.barang-kalibrasi.index',
            'parameter' => 'mitra',
            'icon' => null,
            'parent_id' => $service_kalibrasi->id,
            'order' => 3,
        ]);

        echo "Layanan Service Kalibrasi Mitra Seeded. \n";
    }
}
