<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PurchasingOrderExport implements WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $purchasing_orders;

    public function __construct($purchasing_orders)
    {
        $this->purchasing_orders = $purchasing_orders;
    }

    public function sheets(): array
    {
        return [
            new PurchasingOrderAksesorisExport($this->purchasing_orders),
            new PurchasingOrderProdukExport($this->purchasing_orders),
        ];
    }
}
