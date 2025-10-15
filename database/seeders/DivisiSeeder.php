<?php

namespace Database\Seeders;

use App\Models\DivisiModel;
use App\Models\KodeRfpReimburseModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data_divisi = [
            [
                'nama' => 'Sales',
                'kode_rfp_pkp' => '1201',
                'kode_rfp_non_pkp' => '1101',
            ],
            [
                'nama' => 'Teknisi dan Workshop',
                'kode_rfp_pkp' => '1204',
                'kode_rfp_non_pkp' => '1104',
            ],
            [
                'nama' => 'Survey',
                'kode_rfp_pkp' => '1205',
                'kode_rfp_non_pkp' => '1105',
            ],
            [
                'nama' => 'Marketing',
                'kode_rfp_pkp' => '1208',
                'kode_rfp_non_pkp' => '1108',
            ],
            [
                'nama' => 'Operasional',
                'kode_rfp_pkp' => '1207',
                'kode_rfp_non_pkp' => '1107',
            ],
            [
                'nama' => 'Procurement',
                'kode_rfp_pkp' => '1202',
                'kode_rfp_non_pkp' => '1102',
            ],
            [
                'nama' => 'Collection',
                'kode_rfp_pkp' => '1206',
                'kode_rfp_non_pkp' => '1106',
            ],
        ];

        foreach ($data_divisi as $data) {
            // Check divisi
            $divisi = DivisiModel::where('nama', $data['nama'])->first();
            if (!$divisi) {
                $divisi = new DivisiModel();
            }
            $divisi->nama = $data['nama'];
            $divisi->save();

            // Kode RFP Reimburse
            $kode_rfp_reimburse = KodeRfpReimburseModel::where('divisi_id', $divisi->id)->first();
            if (!$kode_rfp_reimburse) {
                $kode_rfp_reimburse = new KodeRfpReimburseModel();
                $kode_rfp_reimburse->divisi_id = $divisi->id;
            }
            $kode_rfp_reimburse->kode_rfp_pkp = $data['kode_rfp_pkp'];
            $kode_rfp_reimburse->kode_rfp_non_pkp = $data['kode_rfp_non_pkp'];
            $kode_rfp_reimburse->save();

            echo "Divisi {$data['nama']} and Kode RFP Reimburse seeded \n";
        }

        // Create divisi, terus create kode rfp reimburse
        // $divisi = new DivisiModel();
        // $divisi->nama = 'Sales';
        // $divisi->save();

        // $kode_rfp_reimburse = new KodeRfpReimburseModel();
        // $kode_rfp_reimburse->divisi_id = $divisi->id;
        // $kode_rfp_reimburse->kode_rfp_pkp = '1201';
        // $kode_rfp_reimburse->kode_rfp_non_pkp = '1101';
        // $kode_rfp_reimburse->save();

        // echo "Divisi and Kode RFP Reimburse Sales Seeded \n";
    }
}
