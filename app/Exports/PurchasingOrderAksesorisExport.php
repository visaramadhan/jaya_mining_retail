<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PurchasingOrderAksesorisExport implements FromView, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $purchasing_orders;

    public function __construct($purchasing_orders)
    {
        $this->purchasing_orders = $purchasing_orders;
    }

    public function view(): View
    {
        return view('admin.purchasing_order.aksesoris_export', [
            'purchasing_orders' => $this->purchasing_orders,
        ]);
    }

    public function registerEvents(): array {

        return [
            AfterSheet::class => function(AfterSheet $event) {
                $max_row = $event->sheet->getDelegate()->getHighestRow();
                $max_column = $event->sheet->getDelegate()->getHighestColumn();
                $event->sheet->getStyle('A3:'.$max_column.$max_row)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ]
                    ]
                ]);

                // Number Format
                $event->sheet->getStyle('J2:N'.$max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('P1')->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('P2:Q'.$max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
            }
        ];

    }
}
