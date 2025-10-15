<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupBarangKalibrasiModel;
use App\Models\KalibrasiAutolevelModel;
use App\Models\KalibrasiTheodoliteModel;
use App\Models\KalibrasiTotalStationModel;
use App\Models\KalibrasiTribachModel;
use App\Models\ServiceKalibrasiModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class GroupBarangKalibrasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        //
        $title = 'Barang Kalibrasi';
        return view('admin.layanan.service_kalibrasi.barang_kalibrasi.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        $group_barang_kalibrasi = GroupBarangKalibrasiModel::leftJoin('service_kalibrasi', 'group_barang_kalibrasi.service_kalibrasi_id', '=', 'service_kalibrasi.id')
            ->select('group_barang_kalibrasi.*', 'service_kalibrasi.no_transaksi', 'service_kalibrasi.status_pkp')
            ->where('service_kalibrasi.status_pkp', $request->status_pkp)
            ->orderBy('group_barang_kalibrasi.id', 'desc')
            ->get();

        foreach ($group_barang_kalibrasi as $item)
        {
            $item->kategori = str_replace('_', ' ', $item->kategori);
            $item->kategori = ucwords($item->kategori);

            if ($item->status_pkp == 1)
            {
                $item->ppn = $item->harga * 11 / 100;
                $item->harga = $item->harga + $item->ppn;
                $item->harga =  'Rp. ' . number_format($item->harga, 0, ',', '.');
                $item->status_pkp_text = 'perusahaan';
            }
            else if ($item->status_pkp == 0)
            {
                $item->harga =  'Rp. ' . number_format($item->harga, 0, ',', '.');
                $item->status_pkp_text = 'toko';
            }
        }

        return DataTables::of($group_barang_kalibrasi)
        ->addIndexColumn()
        ->addColumn('Aksi', function ($group_barang_kalibrasi){
            $html = '
            <a href="'.route('service-kalibrasi.barang-kalibrasi.edit', ['id' => $group_barang_kalibrasi->id, 'status_pkp' => $group_barang_kalibrasi->status_pkp_text]).'"
                class="btn btn-sm btn-primary my-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                <i class="link-icon" height="19" width="19" data-feather="edit"></i>
            </a>';

            if ($group_barang_kalibrasi->kategori == 'Tribach' || $group_barang_kalibrasi->kategori == 'Gnss')
            {
                $html .= '
                <button class="btn btn-sm btn-danger" type="button" disabled data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                    <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                </button>';
            }
            else
            {
                $html.= '
                <a href="'.route('service-kalibrasi.barang-kalibrasi.cetak_sertifikat', ['id' => $group_barang_kalibrasi->id, 'status_pkp' => $group_barang_kalibrasi->status_pkp_text]).'"
                    class="btn btn-sm btn-danger" target="_blank" data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                    <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                </a>';
            }
            return $html;
        })
        ->rawColumns(['Aksi'])
        ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // dd($id);
    }

    public function cetak_sertifikat(string $status_pkp, $id)
    {
        $group_barang_kalibrasi = GroupBarangKalibrasiModel::leftJoin('service_kalibrasi', 'group_barang_kalibrasi.service_kalibrasi_id', '=', 'service_kalibrasi.id')
            ->leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->select('group_barang_kalibrasi.*', 'service_kalibrasi.no_transaksi', 'service_kalibrasi.tgl_masuk',
                    'customer.nama_customer', 'customer.alamat_customer', 'customer.nama_perusahaan')
            ->where('group_barang_kalibrasi.id', $id)
            ->first();

        $group_barang_kalibrasi->kategori = str_replace('_', ' ', $group_barang_kalibrasi->kategori);
        $group_barang_kalibrasi->kategori = ucwords($group_barang_kalibrasi->kategori);

        Date::setLocale('id');

        $group_barang_kalibrasi->tgl_masuk = Date::parse($group_barang_kalibrasi->tgl_masuk)->format('d F Y');
        $group_barang_kalibrasi->tgl_kalibrasi = Date::parse($group_barang_kalibrasi->tgl_kalibrasi)->format('d F Y');
        $group_barang_kalibrasi->tgl_diterbitkan = $group_barang_kalibrasi->tgl_kalibrasi;
        $group_barang_kalibrasi->kalibrasi_ulang = Date::parse($group_barang_kalibrasi->tgl_kalibrasi)->addMonth(6)->format('d F Y');

        // Total Station
        $kalibrasi_total_station = KalibrasiTotalStationModel::where('group_barang_kalibrasi_id', $id)->first();
        if ($kalibrasi_total_station != null)
        {
            $pdf = PDF::loadView('admin.layanan.service_kalibrasi.barang_kalibrasi.cetak_sertifikat_total_station', compact('group_barang_kalibrasi', 'kalibrasi_total_station'));
            return $pdf->stream('Sertifikat Kalibrasi ' . $group_barang_kalibrasi->serial_number . '.pdf');
        }

        // Theodolite
        $kalibrasi_theodolite = KalibrasiTheodoliteModel::where('group_barang_kalibrasi_id', $id)->first();
        if ($kalibrasi_theodolite != null)
        {
            $pdf = PDF::loadView('admin.layanan.service_kalibrasi.barang_kalibrasi.cetak_sertifikat_theodolite', compact('group_barang_kalibrasi', 'kalibrasi_theodolite'));
            return $pdf->stream('Sertifikat Kalibrasi ' . $group_barang_kalibrasi->serial_number . '.pdf');
        }

        // Autolevel
        $kalibrasi_autolevel = KalibrasiAutolevelModel::where('group_barang_kalibrasi_id', $id)->first();
        if ($kalibrasi_autolevel != null)
        {
            $pdf = PDF::loadView('admin.layanan.service_kalibrasi.barang_kalibrasi.cetak_sertifikat_autolevel', compact('group_barang_kalibrasi', 'kalibrasi_autolevel'));
            return $pdf->stream('Sertifikat Kalibrasi ' . $group_barang_kalibrasi->serial_number . '.pdf');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $group_barang_kalibrasi = GroupBarangKalibrasiModel::where('group_barang_kalibrasi.id', $id)
            ->select('group_barang_kalibrasi.*')->first();

        $group_barang_kalibrasi->kategori_text = str_replace('_', ' ', $group_barang_kalibrasi->kategori);
        $group_barang_kalibrasi->kategori_text = ucwords($group_barang_kalibrasi->kategori_text);

        if ($group_barang_kalibrasi->kategori == 'total_station')
        {
            $kalibrasi = KalibrasiTotalStationModel::where('group_barang_kalibrasi_id', $id)->first();
            // dd($kalibrasi->vertical_angle_before);
        }

        else if ($group_barang_kalibrasi->kategori == 'theodolite')
        {
            $kalibrasi = KalibrasiTheodoliteModel::where('group_barang_kalibrasi_id', $id)->first();
        }

        else if ($group_barang_kalibrasi->kategori == 'autolevel')
        {
            $kalibrasi = KalibrasiAutolevelModel::where('group_barang_kalibrasi_id', $id)->first();
        }

        else
        {
            $kalibrasi = null;
        }

        $title = 'Edit Kalibrasi ' . $group_barang_kalibrasi->kategori_text . ' ' . $group_barang_kalibrasi->brand . ' ' . $group_barang_kalibrasi->tipe;

        return view('admin.layanan.service_kalibrasi.barang_kalibrasi.edit', compact('group_barang_kalibrasi', 'kalibrasi', 'title', 'status_pkp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        DB::beginTransaction();

        try {
            $group_barang_kalibrasi = GroupBarangKalibrasiModel::where('group_barang_kalibrasi.id', $id)->first();

            if ($group_barang_kalibrasi->kategori == 'total_station')
            {
                $kalibrasi_total_station = KalibrasiTotalStationModel::where('group_barang_kalibrasi_id', $id)->first();
                if ($kalibrasi_total_station == null)
                {
                    $kalibrasi_total_station = new KalibrasiTotalStationModel;
                    $kalibrasi_total_station->group_barang_kalibrasi_id = $id;
                    $kalibrasi_total_station->vertical_angle_before = $request->vertical_angle_before;
                    $kalibrasi_total_station->vertical_angle_after = $request->vertical_angle_after;
                    $kalibrasi_total_station->horizontal_angle_before = $request->horizontal_angle_before;
                    $kalibrasi_total_station->horizontal_angle_after = $request->horizontal_angle_after;
                    $kalibrasi_total_station->save();
                }
                else if ($kalibrasi_total_station != null)
                {
                    $kalibrasi_total_station->vertical_angle_before = $request->vertical_angle_before;
                    $kalibrasi_total_station->vertical_angle_after = $request->vertical_angle_after;
                    $kalibrasi_total_station->horizontal_angle_before = $request->horizontal_angle_before;
                    $kalibrasi_total_station->horizontal_angle_after = $request->horizontal_angle_after;
                    $kalibrasi_total_station->save();

                }
            }

            if ($group_barang_kalibrasi->kategori == 'theodolite')
            {
                $kalibrasi_theodolite = KalibrasiTheodoliteModel::where('group_barang_kalibrasi_id', $id)->first();
                if ($kalibrasi_theodolite == null)
                {
                    $kalibrasi_theodolite = new KalibrasiTheodoliteModel();
                    $kalibrasi_theodolite->group_barang_kalibrasi_id = $id;
                    $kalibrasi_theodolite->vertical_angle_before = $request->vertical_angle_before;
                    $kalibrasi_theodolite->vertical_angle_after = $request->vertical_angle_after;
                    $kalibrasi_theodolite->horizontal_angle_before = $request->horizontal_angle_before;
                    $kalibrasi_theodolite->horizontal_angle_after = $request->horizontal_angle_after;
                    $kalibrasi_theodolite->save();
                }
                else if ($kalibrasi_theodolite != null)
                {
                    $kalibrasi_theodolite->vertical_angle_before = $request->vertical_angle_before;
                    $kalibrasi_theodolite->vertical_angle_after = $request->vertical_angle_after;
                    $kalibrasi_theodolite->horizontal_angle_before = $request->horizontal_angle_before;
                    $kalibrasi_theodolite->horizontal_angle_after = $request->horizontal_angle_after;
                    $kalibrasi_theodolite->save();

                }
            }

            if ($group_barang_kalibrasi->kategori == 'autolevel')
            {
                $kalibrasi_autolevel = KalibrasiAutolevelModel::where('group_barang_kalibrasi_id', $id)->first();

                if ($kalibrasi_autolevel == null)
                {
                    $kalibrasi_autolevel = new KalibrasiAutolevelModel;
                    $kalibrasi_autolevel->group_barang_kalibrasi_id = $id;

                    $kalibrasi_autolevel->circular_bubble_standard = $request->circular_bubble_standard;
                    $kalibrasi_autolevel->circular_bubble_before = $request->circular_bubble_before;
                    $kalibrasi_autolevel->circular_bubble_after = $request->circular_bubble_after;

                    $kalibrasi_autolevel->collimation_horizontal_standard = $request->collimation_horizontal_standard;
                    $kalibrasi_autolevel->collimation_horizontal_before = $request->collimation_horizontal_before;
                    $kalibrasi_autolevel->collimation_horizontal_after = $request->collimation_horizontal_after;

                    $kalibrasi_autolevel->compensator_standard = $request->compensator_standard;
                    $kalibrasi_autolevel->compensator_before = $request->compensator_before;
                    $kalibrasi_autolevel->compensator_after = $request->compensator_after;

                    $kalibrasi_autolevel->deviation_angle_standard = $request->deviation_angle_standard;
                    $kalibrasi_autolevel->deviation_angle_before = $request->deviation_angle_before;
                    $kalibrasi_autolevel->deviation_angle_after = $request->deviation_angle_after;

                    $kalibrasi_autolevel->uncertainty = $request->uncertainty;
                    $kalibrasi_autolevel->save();
                }
                else if ($kalibrasi_autolevel != null)
                {
                    $kalibrasi_autolevel->circular_bubble_standard = $request->circular_bubble_standard;
                    $kalibrasi_autolevel->circular_bubble_before = $request->circular_bubble_before;
                    $kalibrasi_autolevel->circular_bubble_after = $request->circular_bubble_after;

                    $kalibrasi_autolevel->collimation_horizontal_standard = $request->collimation_horizontal_standard;
                    $kalibrasi_autolevel->collimation_horizontal_before = $request->collimation_horizontal_before;
                    $kalibrasi_autolevel->collimation_horizontal_after = $request->collimation_horizontal_after;

                    $kalibrasi_autolevel->compensator_standard = $request->compensator_standard;
                    $kalibrasi_autolevel->compensator_before = $request->compensator_before;
                    $kalibrasi_autolevel->compensator_after = $request->compensator_after;

                    $kalibrasi_autolevel->deviation_angle_standard = $request->deviation_angle_standard;
                    $kalibrasi_autolevel->deviation_angle_before = $request->deviation_angle_before;
                    $kalibrasi_autolevel->deviation_angle_after = $request->deviation_angle_after;

                    $kalibrasi_autolevel->uncertainty = $request->uncertainty;
                    $kalibrasi_autolevel->save();
                }
            }

            if ($group_barang_kalibrasi->kategori == 'tribach')
            {
                $kalibrasi_tribach = KalibrasiTribachModel::where('group_barang_kalibrasi_id', $id)->first();
                if ($kalibrasi_tribach == null)
                {
                    $kalibrasi_tribach = new KalibrasiTribachModel();
                    $kalibrasi_tribach->group_barang_kalibrasi_id = $id;
                    $kalibrasi_tribach->save();
                }
            }

            $nomor = GroupBarangKalibrasiModel::orderBy('nomor', 'desc')->first();

            if ($nomor == null)
            {
                $nomor = 1;
            }
            else
            {
                $nomor = $nomor->nomor + 1;
            }

            $group_barang_kalibrasi->tgl_kalibrasi = Date::now();
            $harga = str_replace('.', '', $request->harga);
            $group_barang_kalibrasi->harga = $harga;

            // Nomor
            if ($group_barang_kalibrasi->nomor == null)
            {
                $group_barang_kalibrasi->nomor = $nomor;
                $no_kalibrasi = str_pad($nomor, 3, '0', STR_PAD_LEFT);

                $tahun = Date::now()->format('Y');
                $bulan = Date::now()->format('m');
                if ($bulan == "01") $bulan = 'I';
                if ($bulan == "02") $bulan = 'II';
                if ($bulan == "03") $bulan = 'III';
                if ($bulan == "04") $bulan = 'IV';
                if ($bulan == "05") $bulan = 'V';
                if ($bulan == "06") $bulan = 'VI';
                if ($bulan == "07") $bulan = 'VII';
                if ($bulan == "08") $bulan = 'VIII';
                if ($bulan == "09") $bulan = 'IX';
                if ($bulan == "10") $bulan = 'X';
                if ($bulan == "11") $bulan = 'XI';
                if ($bulan == "12") $bulan = 'XII';

                $group_barang_kalibrasi->no_kalibrasi = $no_kalibrasi . '/SK/JSI/' . $bulan . '/' . $tahun;
            }

            $group_barang_kalibrasi->serial_number = $request->serial_number;
            $group_barang_kalibrasi->tipe = $request->tipe;
            $group_barang_kalibrasi->brand = $request->brand;
            $group_barang_kalibrasi->save();

            $subtotal = GroupBarangKalibrasiModel::where('service_kalibrasi_id', $group_barang_kalibrasi->service_kalibrasi_id)->sum('harga');

            $service_kalibrasi = ServiceKalibrasiModel::find($group_barang_kalibrasi->service_kalibrasi_id);
            $service_kalibrasi->subtotal = $subtotal;
            $service_kalibrasi->save();

            // Cek Status PKP
            if ($service_kalibrasi->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            }

            else {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Barang Kalibrasi: '.$group_barang_kalibrasi->id . ' ID Service Kalibrasi: ' . $group_barang_kalibrasi->service_kalibrasi_id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Barang Kalibrasi: '.$group_barang_kalibrasi->id . ' ID Service Kalibrasi: ' . $group_barang_kalibrasi->service_kalibrasi_id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan',
                'redirect' => route('service-kalibrasi.barang-kalibrasi.index', $status_pkp_text)
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Barang Kalibrasi: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Barang Kalibrasi Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
