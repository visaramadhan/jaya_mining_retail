<?php

namespace Database\Seeders;

use App\Models\PermissionModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // layanan penawaran dan transaksi
        $modules = ['sewa', 'jual', 'jasa', 'service-kalibrasi', 'penawaran'];

        foreach ($modules as $module)
        {
            PermissionModel::updateOrInsert(['name' => "{$module}.index"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.data"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.show"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.cetak_*"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.*"]);
        }

        echo "Permissions sewa, jual, jasa, sk, penawaran seeded.\n";

        // pembelian aset (produk, etc)
        $modules = ['alat-produk', 'brand-produk', 'tipe-produk', 'produk', 'detail-produk',
            'sku-aksesoris', 'pembelian-aksesoris', 'stok-aksesoris', 'log-aset'];

        foreach ($modules as $module)
        {
            PermissionModel::updateOrInsert(['name' => "{$module}.index"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.data"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.show"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.*"]);
        }

        echo "Permissions pembelian aset seeded.\n";

        // customer
        PermissionModel::updateOrInsert(['name' => "customer.index"]);
        PermissionModel::updateOrInsert(['name' => "customer.data"]);
        PermissionModel::updateOrInsert(['name' => "customer.show"]);
        PermissionModel::updateOrInsert(['name' => "customer.*"]);

        echo "Permissions customer seeded.\n";

        // purchasing order dan vendor untuk procurement
        $modules = ['purchasing-order', 'vendor'];
        foreach ($modules as $module)
        {
            PermissionModel::updateOrInsert(['name' => "{$module}.index"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.show"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.*"]);
        }

        echo "Permission procurement seeded.\n";

        $modules = ['pengiriman.sewa', 'pengiriman.jual', 'pengiriman.jasa', 'pengiriman.service-kalibrasi'];

        foreach ($modules as $module)
        {
            PermissionModel::updateOrInsert(['name' => "{$module}.index"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.show"]);
            PermissionModel::updateOrInsert(['name' => "{$module}.*"]);
        }

        echo "Permissions pengiriman sewa, jual, jasa, sk, penawaran seeded.\n";

        // Pembayaran
        PermissionModel::updateOrInsert(['name' => "pembayaran.index"]);
        PermissionModel::updateOrInsert(['name' => "pembayaran.data"]);
        PermissionModel::updateOrInsert(['name' => "pembayaran.*"]);
        echo "Permissions pembayaran seeded.\n";

        // surat perjanjian
        PermissionModel::updateOrInsert(['name' => "surat-perjanjian.index"]);
        PermissionModel::updateOrInsert(['name' => "surat-perjanjian.data"]);
        PermissionModel::updateOrInsert(['name' => "surat-perjanjian.show"]);
        PermissionModel::updateOrInsert(['name' => "surat-perjanjian.*"]);
        echo "Permissions surat perjanjian seeded.\n";

        // kelola user
        PermissionModel::updateOrInsert(['name' => "kelola-user.index"]);
        PermissionModel::updateOrInsert(['name' => "kelola-user.data"]);
        PermissionModel::updateOrInsert(['name' => "kelola-user.show"]);
        PermissionModel::updateOrInsert(['name' => "kelola-user.*"]);
        echo "Permissions kelola user seeded.\n";

        // kelola role
        PermissionModel::updateOrInsert(['name' => "kelola-role.index"]);
        PermissionModel::updateOrInsert(['name' => "kelola-role.show"]);
        PermissionModel::updateOrInsert(['name' => "kelola-role.*"]);
        echo "Permissions kelola role seeded.\n";

        // kelola divisi
        PermissionModel::updateOrInsert(['name' => "kelola-divisi.index"]);
        PermissionModel::updateOrInsert(['name' => "kelola-divisi.show"]);
        PermissionModel::updateOrInsert(['name' => "kelola-divisi.*"]);
        echo "Permissions kelola divisi seeded.\n";

        // kelola request reimburse
        PermissionModel::updateOrInsert(['name' => "request-reimburse.index"]);
        PermissionModel::updateOrInsert(['name' => "request-reimburse.show"]);
        PermissionModel::updateOrInsert(['name' => "request-reimburse.*"]);
        echo "Permissions kelola request reimburse seeded.\n";

        PermissionModel::updateOrInsert(['name' => "daftar-reimburse.index"]);
        PermissionModel::updateOrInsert(['name' => "daftar-reimburse.show"]);
        PermissionModel::updateOrInsert(['name' => "daftar-reimburse.*"]);
        echo "Permissions kelola daftar reimburse seeded.\n";
    }
}
