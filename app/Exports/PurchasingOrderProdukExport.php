<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PurchasingOrderProdukExport implements FromView, WithEvents
{
    /**
    * @return \Illuminate\Contracts\View
    */
    private $purchasing_orders;

    public function __construct($purchasing_orders)
    {
        $this->purchasing_orders = $purchasing_orders;
    }

    public function view(): View
    {
        return view('admin.purchasing_order.produk_export', [
            'purchasing_orders' => $this->purchasing_orders,
        ]);
    }

     public function registerEvents(): array {

        return [
            AfterSheet::class => function(AfterSheet $event) {
                $max_row = $event->sheet->getDelegate()->getHighestRow();
                $max_column = $event->sheet->getDelegate()->getHighestColumn();
                $event->sheet->getStyle('A2:'.$max_column.$max_row)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ]
                    ]
                ]);

                // Number Format
                $event->sheet->getStyle('P2:S'.$max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('R1')->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('S1')->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('V1')->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('V2:W'.$max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
            }
        ];

    }
}
