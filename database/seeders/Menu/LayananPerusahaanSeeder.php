<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LayananPerusahaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $layanan_perusahaan = MenuModel::updateOrInsert([
            'name' => 'Layanan Perusahaan',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 6,
        ]);

        $layanan_perusahaan = MenuModel::where('name', 'Layanan Perusahaan')->first();

        $sewa = MenuModel::updateOrInsert([
            'name' => 'Sewa',
            'route' => '#',
            'icon' => 'truck',
            'parent_id' => $layanan_perusahaan->id,
            'order' => 1,
        ]);

        $sewa = MenuModel::where('name', 'Sewa')->where('parent_id', $layanan_perusahaan->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'sewa.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $sewa->id,
            'order' => 1,
        ]);

        MenuModel::updateOrInsert([
            'name' => 'Pengembalian',
            'route' => 'sewa.pengembalian.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $sewa->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Reminder Pengembalian',
            'route' => 'sewa.reminder-pengembalian.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $sewa->id,
            'order' => 2,
        ]);


        echo "Layanan Sewa Perusahaan Seeded. \n";

        $jual = MenuModel::updateOrInsert([
            'name' => 'Jual',
            'route' => '#',
            'icon' => 'dollar-sign',
            'parent_id' => $layanan_perusahaan->id,
            'order' => 2,
        ]);

        $jual = MenuModel::where('name', 'Jual')->where('parent_id', $layanan_perusahaan->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'jual.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $jual->id,
            'order' => 1,
        ]);

        echo "Layanan Jual Perusahaan Seeded. \n";

        $jasa = MenuModel::updateOrInsert([
            'name' => 'Jasa',
            'route' => '#',
            'icon' => 'briefcase',
            'parent_id' => $layanan_perusahaan->id,
            'order' => 3,
        ]);

        $jasa = MenuModel::where('name', 'Jasa')->where('parent_id', $layanan_perusahaan->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'jasa.index',
            'parameter' => 'perusahaan',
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

        echo "Layanan Jasa Perusahaan Seeded. \n";

        $service_kalibrasi = MenuModel::updateOrInsert([
            'name' => 'Service dan Kalibrasi',
            'route' => '#',
            'icon' => 'battery-charging',
            'parent_id' => $layanan_perusahaan->id,
            'order' => 3,
        ]);

        $service_kalibrasi = MenuModel::where('name', 'Service dan Kalibrasi')->where('parent_id', $layanan_perusahaan->id)->first();

        MenuModel::updateOrInsert([
            'name' => 'Transaksi',
            'route' => 'service-kalibrasi.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $service_kalibrasi->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Service',
            'route' => 'service-kalibrasi.barang-service.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $service_kalibrasi->id,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Kalibrasi',
            'route' => 'service-kalibrasi.barang-kalibrasi.index',
            'parameter' => 'perusahaan',
            'icon' => null,
            'parent_id' => $service_kalibrasi->id,
            'order' => 3,
        ]);

        echo "Layanan Service Kalibrasi Perusahaan Seeded. \n";
    }
}
