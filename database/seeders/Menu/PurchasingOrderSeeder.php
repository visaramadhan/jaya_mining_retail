<?php

namespace Database\Seeders\Menu;

use App\Models\MenuModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PurchasingOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Purchasing Order
        $purchasing_order = MenuModel::updateOrInsert([
            'name' => 'Purchasing Order',
            'route' => '#',
            'icon' => null,
            'parent_id' => null,
            'order' => 3,
        ]);

        $purchasing_order = MenuModel::where('name', 'Purchasing Order')->first();

        MenuModel::updateOrInsert([
            'name' => 'Vendor',
            'route' => 'vendor.index',
            'icon' => 'globe',
            'parent_id' => $purchasing_order->id,
            'order' => 1,
        ]);
        MenuModel::updateOrInsert([
            'name' => 'Purchasing Order',
            'route' => 'purchasing-order.index',
            'icon' => 'file',
            'parent_id' => $purchasing_order->id,
            'order' => 2,
        ]);

        echo "Purchasing Order Seeded. \n";
    }
}
