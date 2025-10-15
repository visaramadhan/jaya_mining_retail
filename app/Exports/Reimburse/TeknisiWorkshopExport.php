<?php

namespace App\Exports\Reimburse;

use App\Models\DivisiModel;
use App\Models\ReimburseModel;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TeknisiWorkshopExport implements FromView, WithEvents
{

    public function view(): View {
        $divisi = DivisiModel::where('nama', 'Technical Services')->first();
        $reimburses = ReimburseModel::where('reimburse_transport', 0)
            ->where('kode_rfp_reimburse_id', $divisi->kode_rfp_reimburse->id)
            ->get()
            ->map(function($reimburse) {
                // Ensure all fields have values
                $reimburse->keterangan = $reimburse->keterangan ?? '-';
                // ... handle other fields
                if ($reimburse->status_pkp == 1) {
                    $reimburse->kode_rfp_reimburse = $reimburse->kodeRfpReimburse->kode_rfp_pkp;
                } else {
                    $reimburse->kode_rfp_reimburse = $reimburse->kodeRfpReimburse->kode_rfp_non_pkp;
                }
                $tgl_reimburse = Carbon::parse($reimburse->tgl_reimburse)->format('Ymd');
                $nomor_reimburse = str_pad($reimburse->nomor, 4, '0', STR_PAD_LEFT);
                $reimburse->no_reimburse = $reimburse->kode_rfp_reimburse . '-' . $nomor_reimburse . $tgl_reimburse;
                return $reimburse;
            });

        return view('admin.reimburse.daftar_reimburse.export.teknisi_dan_workshop', [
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
                $event->sheet->getStyle('I2:I' . $max_row)->getNumberFormat()->setFormatCode('_-Rp* #,##0.00_-;-Rp* #.##0.00_-;_-Rp* "-"_-;_-@_-');
            }
        ];
    }

}
