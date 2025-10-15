<?php

namespace App\Exports\Reimburse;

use App\Models\ReimburseModel;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TransportExport implements FromView, WithEvents
{

    public function view(): View {
        $reimburses = ReimburseModel::where('reimburse_transport', 1)
            ->get()
            ->map(function($reimburse) {
                // Ensure all fields have values
                $reimburse->keterangan = $reimburse->keterangan ?? '-';
                $reimburse->pengisian_e_toll = $reimburse->pengisian_e_toll ?? 0;
                $reimburse->pengisian_bensin = $reimburse->pengisian_bensin ?? 0;
                // ... handle other fields
                return $reimburse;
            });

        return view('admin.reimburse.daftar_reimburse.export.transport', [
            'reimburses' => $reimburses,
        ]);
    }

    public function registerEvents(): array
    {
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
                $event->sheet->getStyle('N1')->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('F3:G' . $max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
                $event->sheet->getStyle('K3:M' . $max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
            }
        ];
    }

}
