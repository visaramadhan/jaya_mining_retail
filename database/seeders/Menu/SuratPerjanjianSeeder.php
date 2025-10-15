<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuratPerjanjianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Surat Perjanjian
        MenuModel::updateOrInsert([
            'name' => 'Surat Perjanjian',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 11,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Sewa',
            'route' => 'surat-perjanjian.index',
            'icon' => 'file-text',
            'parent_id' => MenuModel::where('name', 'Surat Perjanjian')->first()->id,
            'order' => 1,
        ]);
    }
}
