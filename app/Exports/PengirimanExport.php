<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PengirimanExport implements FromView, WithEvents
{
    private $pengiriman;
    public function __construct($pengiriman)
    {
        $this->pengiriman = $pengiriman;
    }

    public function view(): View
    {
        return view('admin.pengiriman.export', [
            'pengiriman' => $this->pengiriman,
        ]);
    }

    public function registerEvents(): array
    {
        //
        return [
            AfterSheet::class => function(AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                // Buat Set Border
                $max_row = $sheet->getHighestRow();
                $max_column = $sheet->getHighestColumn();
                $event->sheet->getStyle('A1:'.$max_column.$max_row)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ]
                    ]
                ]);

                // Buat format currency
                $event->sheet->getStyle('I2:I'.$max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
            }
        ];
    }
}
