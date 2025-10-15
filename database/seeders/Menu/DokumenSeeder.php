<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Dokumen
        MenuModel::updateOrInsert([
            'name' => 'Dokumen',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 4,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Kategori Dokumen',
            'route' => 'kategori-dokumen.index',
            'icon' => 'copy',
            'parent_id' => MenuModel::where('name', 'Dokumen')->first()->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Upload Dokumen',
            'route' => 'upload-dokumen.index',
            'icon' => 'upload-cloud',
            'parent_id' => MenuModel::where('name', 'Dokumen')->first()->id,
            'order' => 2,
        ]);

        echo "Dokumen Seeded. \n";
    }
}
