<?php

namespace Database\Seeders;

use App\Models\MenuModel;
use Database\Seeders\Menu\CustomerSeeder;
use Database\Seeders\Menu\DivisiSeeder;
use Database\Seeders\Menu\DokumenSeeder;
use Database\Seeders\Menu\LayananMitraSeeder;
use Database\Seeders\Menu\LayananPerusahaanSeeder;
use Database\Seeders\Menu\LayananTokoSeeder;
use Database\Seeders\Menu\PembayaranSeeder;
use Database\Seeders\Menu\PembelianAsetSeeder;
use Database\Seeders\Menu\PenawaranSeeder;
use Database\Seeders\Menu\PengirimanSeeder;
use Database\Seeders\Menu\PurchasingOrderSeeder;
use Database\Seeders\Menu\ReimburseSeeder;
use Database\Seeders\Menu\RoleSeeder;
use Database\Seeders\Menu\SuratPerjanjianSeeder;
use Database\Seeders\Menu\UserSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $this->call([
            PembelianAsetSeeder::class,
            CustomerSeeder::class,
            PurchasingOrderSeeder::class,
            DokumenSeeder::class,
            PenawaranSeeder::class,
            LayananPerusahaanSeeder::class,
            LayananTokoSeeder::class,
            LayananMitraSeeder::class,
            PengirimanSeeder::class,
            ReimburseSeeder::class,
            PembayaranSeeder::class,
            SuratPerjanjianSeeder::class,
            ReimburseSeeder::class,
            UserSeeder::class,
            DivisiSeeder::class,
            RoleSeeder::class,
        ]);
    }
}
