<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Customer
        MenuModel::updateOrInsert([
            'name' => 'Customer',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 2,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Customer',
            'route' => 'customer.index',
            'icon' => 'user',
            'parent_id' => MenuModel::where('name', 'Customer')->first()->id,
            'order' => 1,
        ]);

        echo "Customer Seeded. \n";
    }
}
