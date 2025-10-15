<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportPembayaranExport;
use App\Http\Controllers\Controller;
use App\Models\GroupBarangKalibrasiModel;
use App\Models\GroupBarangServiceModel;
use App\Models\GroupItemJualModel;
use App\Models\GroupItemSewaModel;
use App\Models\GroupItemTerminJualModel;
use App\Models\GroupItemTerminSewaModel;
use App\Models\GroupTerminJasaModel;
use App\Models\GroupTerminJualModel;
use App\Models\GroupTerminSewaModel;
use App\Models\JasaModel;
use App\Models\JualModel;
use App\Models\NomorInvoicesModel;
use App\Models\ServiceKalibrasiModel;
use App\Models\SewaModel;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($status_pkp)
    {
        //
        $title = 'Pembayaran';
        return view('admin.pembayaran.index', compact('status_pkp', 'title'));
    }

    public function data(Request $request)
    {
        $invoices = NomorInvoicesModel::leftJoin('sewa', 'sewa.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('customer as customer_sewa', 'sewa.customer_id', 'customer_sewa.id')

            ->leftJoin('jual', 'jual.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('customer as customer_jual', 'jual.customer_id', 'customer_jual.id')

            ->leftJoin('jasa', 'jasa.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('customer as customer_jasa', 'jasa.customer_id', 'customer_jasa.id')

            ->leftJoin('service_kalibrasi', 'service_kalibrasi.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('customer as customer_service_kalibrasi', 'service_kalibrasi.customer_id', 'customer_service_kalibrasi.id')

            ->leftJoin('group_termin_sewa', 'group_termin_sewa.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('sewa as termin_sewa', 'group_termin_sewa.sewa_id', 'termin_sewa.id')
            ->leftJoin('customer as customer_termin_sewa', 'termin_sewa.customer_id', 'customer_termin_sewa.id')

            ->leftJoin('group_termin_jual', 'group_termin_jual.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('jual as termin_jual', 'group_termin_jual.jual_id', 'termin_jual.id')
            ->leftJoin('customer as customer_termin_jual', 'termin_jual.customer_id', 'customer_termin_jual.id')

            ->leftJoin('group_termin_jasa', 'group_termin_jasa.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('jasa as termin_jasa', 'group_termin_jasa.jasa_id', 'termin_jasa.id')
            ->leftJoin('customer as customer_termin_jasa', 'termin_jasa.customer_id', 'customer_termin_jasa.id')

            // Query Where
            ->where(function ($query) use ($request) {
                if ($request->customer_id != null) {
                    for ($i = 0; $i < count($request->customer_id); $i++) {
                        $query->orWhere('customer_sewa.id', $request->customer_id[$i]);
                        $query->orWhere('customer_jual.id', $request->customer_id[$i]);
                        $query->orWhere('customer_jasa.id', $request->customer_id[$i]);
                        $query->orWhere('customer_service_kalibrasi.id', $request->customer_id[$i]);
                        $query->orWhere('customer_termin_sewa.id', $request->customer_id[$i]);
                        $query->orWhere('customer_termin_jual.id', $request->customer_id[$i]);
                        $query->orWhere('customer_termin_jasa.id', $request->customer_id[$i]);
                    }
                }
                if ($request->nama_perusahaan != null) {
                    for ($i = 0; $i < count($request->nama_perusahaan); $i++) {
                        $query->orWhere('customer_sewa.nama_perusahaan', $request->nama_perusahaan[$i]);
                        $query->orWhere('customer_jual.nama_perusahaan', $request->nama_perusahaan[$i]);
                        $query->orWhere('customer_jasa.nama_perusahaan', $request->nama_perusahaan[$i]);
                        $query->orWhere('customer_service_kalibrasi.nama_perusahaan', $request->nama_perusahaan[$i]);
                        $query->orWhere('customer_termin_sewa.nama_perusahaan', $request->nama_perusahaan[$i]);
                        $query->orWhere('customer_termin_jual.nama_perusahaan', $request->nama_perusahaan[$i]);
                        $query->orWhere('customer_termin_jasa.nama_perusahaan', $request->nama_perusahaan[$i]);
                    }
                }
                if ($request->tgl_pembayaran != null) {
                    $query->whereRaw('DATE_FORMAT(nomor_invoices.tgl_pembayaran, "%Y-%m") = ?', [$request->tgl_pembayaran]);
                }
                if ($request->tgl_jatuh_tempo != null) {
                    $query->whereRaw('DATE_FORMAT(nomor_invoices.tgl_jatuh_tempo, "%Y-%m") = ?', [$request->tgl_jatuh_tempo]);
                }
                if ($request->status_pembayaran != null) {
                    $query->where('nomor_invoices.status_pembayaran', $request->status_pembayaran);
                }
                if ($request->status_invoice != null) {
                    $query->where('nomor_invoices.status_invoice', $request->status_invoice);
                }
                if ($request->tahun != null) {
                    $query->whereRaw('YEAR(nomor_invoices.created_at) = ?', [$request->tahun]);
                }
            })
            // Remove empty data
            ->where(function ($query) {
                $query->where('customer_sewa.id', '!=', null)
                    ->orWhere('customer_jual.id', '!=', null)
                    ->orWhere('customer_jasa.id', '!=', null)
                    ->orWhere('customer_service_kalibrasi.id', '!=', null)
                    ->orWhere('customer_termin_sewa.id', '!=', null)
                    ->orWhere('customer_termin_jual.id', '!=', null)
                    ->orWhere('customer_termin_jasa.id', '!=', null);
            })
            ->where('nomor_invoices.status_pkp', $request->status_pkp)
            ->select('nomor_invoices.*',
            'sewa.id as sewa_id',
            'sewa.subtotal as subtotal_sewa',
            'sewa.biaya_pengiriman as biaya_pengiriman_sewa',
            'sewa.diskon as diskon_sewa',
            'sewa.perihal as perihal_sewa',
            'sewa.pph_23 as pph_23_sewa',
            'customer_sewa.nama_customer as nama_customer_sewa',
            'customer_sewa.nama_perusahaan as nama_perusahaan_sewa',

            'jual.id as jual_id',
            'jual.subtotal as subtotal_jual',
            'jual.biaya_pengiriman as biaya_pengiriman_jual',
            'jual.diskon as diskon_jual',
            'jual.perihal as perihal_jual',
            'jual.pph_23 as pph_23_jual',
            'customer_jual.nama_customer as nama_customer_jual',
            'customer_jual.nama_perusahaan as nama_perusahaan_jual',

            'jasa.id as jasa_id',
            'jasa.subtotal as subtotal_jasa',
            'jasa.diskon as diskon_jasa',
            'jasa.perihal as perihal_jasa',
            'jasa.pph_23 as pph_23_jasa',
            'customer_jasa.nama_customer as nama_customer_jasa',
            'customer_jasa.nama_perusahaan as nama_perusahaan_jasa',

            'service_kalibrasi.id as service_kalibrasi_id',
            'service_kalibrasi.subtotal as subtotal_service_kalibrasi',
            'service_kalibrasi.diskon as diskon_service_kalibrasi',
            'service_kalibrasi.perihal as perihal_service_kalibrasi',
            'service_kalibrasi.pph_23 as pph_23_service_kalibrasi',
            'customer_service_kalibrasi.nama_customer as nama_customer_service_kalibrasi',
            'customer_service_kalibrasi.nama_perusahaan as nama_perusahaan_service_kalibrasi',

            'group_termin_sewa.id as group_termin_sewa_id',
            'group_termin_sewa.persentase as persentase_termin_sewa',
            'group_termin_sewa.nomor as nomor_termin_sewa',
            'termin_sewa.subtotal as subtotal_termin_sewa',
            'termin_sewa.biaya_pengiriman as biaya_pengiriman_termin_sewa',
            'termin_sewa.diskon as diskon_termin_sewa',
            'termin_sewa.perihal as perihal_termin_sewa',
            'termin_sewa.pph_23 as pph_23_termin_sewa',
            'customer_termin_sewa.nama_customer as nama_customer_termin_sewa',
            'customer_termin_sewa.nama_perusahaan as nama_perusahaan_termin_sewa',

            'group_termin_jual.id as group_termin_jual_id',
            'group_termin_jual.persentase as persentase_termin_jual',
            'group_termin_jual.nomor as nomor_termin_jual',
            'termin_jual.subtotal as subtotal_termin_jual',
            'termin_jual.biaya_pengiriman as biaya_pengiriman_termin_jual',
            'termin_jual.diskon as diskon_termin_jual',
            'termin_jual.perihal as perihal_termin_jual',
            'termin_jual.pph_23 as pph_23_termin_jual',
            'customer_termin_jual.nama_customer as nama_customer_termin_jual',
            'customer_termin_jual.nama_perusahaan as nama_perusahaan_termin_jual',

            'group_termin_jasa.id as group_termin_jasa_id',
            'group_termin_jasa.persentase as persentase_termin_jasa',
            'group_termin_jasa.nomor as nomor_termin_jasa',
            'termin_jasa.subtotal as subtotal_termin_jasa',
            'termin_jasa.diskon as diskon_termin_jasa',
            'termin_jasa.perihal as perihal_termin_jasa',
            'termin_jasa.pph_23 as pph_23_termin_jasa',
            'customer_termin_jasa.nama_customer as nama_customer_termin_jasa',
            'customer_termin_jasa.nama_perusahaan as nama_perusahaan_termin_jasa')
            ->orderBy('nomor_invoices.created_at', 'desc')
            ->get();

        Date::setLocale('id');

        foreach ($invoices as $i)
        {
            // Hitung Termin
            if ($i->persentase_termin_sewa !== null)
            {
                if ($i->status_pkp == 1)
                {
                    $i->ppn = $i->subtotal_termin_sewa * 11/100;
                }
                $i->subtotal = $i->subtotal_termin_sewa + $i->ppn - $i->pph_23_termin_sewa + $i->biaya_pengiriman_termin_sewa - $i->diskon_termin_sewa;
                $i->total_pembayaran = $i->subtotal * $i->persentase_termin_sewa / 100;
                // $i->total_pembayaran = $i->subtotal * $i->persentase_termin_sewa / 100;
                $i->nama_customer = $i->nama_customer_termin_sewa;
                $i->nama_perusahaan = $i->nama_perusahaan_termin_sewa;
                $i->perihal = 'Termin ke-' . $i->nomor_termin_sewa . ' ' .  $i->perihal_termin_sewa;
                $i->status = 'termin_sewa';
            }

            if ($i->persentase_termin_jual !== null)
            {
                if ($i->status_pkp == 1)
                {
                    $i->ppn = $i->subtotal_termin_jual * 11/100;
                }
                $i->subtotal = $i->subtotal_termin_jual + $i->ppn - $i->pph_23_termin_jual + $i->biaya_pengiriman_termin_jual - $i->diskon_termin_jual;
                $i->total_pembayaran = $i->subtotal * $i->persentase_termin_jual / 100;
                $i->nama_customer = $i->nama_customer_termin_jual;
                $i->nama_perusahaan = $i->nama_perusahaan_termin_jual;
                $i->perihal = 'Termin ke-' . $i->nomor_termin_jual . ' ' . $i->perihal_termin_jual;
                $i->status = 'termin_jual';
            }

            if ($i->persentase_termin_jasa !== null)
            {
                if ($i->status_pkp == 1)
                {
                    $i->ppn = $i->subtotal_termin_jasa * 11/100;
                }
                $i->subtotal = $i->subtotal_termin_jasa + $i->ppn - $i->pph_23_termin_jasa - $i->diskon_termin_jasa;
                $i->total_pembayaran = $i->subtotal * $i->persentase_termin_jasa / 100;
                $i->nama_customer = $i->nama_customer_termin_jasa;
                $i->nama_perusahaan = $i->nama_perusahaan_termin_jasa;
                $i->perihal = 'Termin ke-' . $i->nomor_termin_jasa . ' ' . $i->perihal_termin_jasa;
                $i->status = 'termin_jasa';
            }

            if ($i->sewa_id != null)
            {
                if ($i->persentase_termin_sewa == null)
                {
                    $i->subtotal = $i->subtotal_sewa;
                    if ($i->status_pkp == 1)
                    {
                        $i->ppn = $i->subtotal * 11/100;
                    }
                    $i->total_pembayaran = $i->subtotal + $i->ppn - $i->pph_23_sewa + $i->biaya_pengiriman_sewa - $i->diskon_sewa;
                    $i->perihal = $i->perihal_sewa;
                    $i->nama_customer = $i->nama_customer_sewa;
                    $i->nama_perusahaan = $i->nama_perusahaan_sewa;
                    $i->status = 'sewa';
                }
            }

            if ($i->jual_id != null)
            {
                if ($i->persentase_termin_jual == null)
                {
                    $i->subtotal = $i->subtotal_jual;
                    if ($i->status_pkp == 1)
                    {
                        $i->ppn = $i->subtotal * 11/100;
                    }
                    $i->total_pembayaran = $i->subtotal + $i->ppn - $i->pph_23_jual + $i->biaya_pengiriman_jual - $i->diskon_jual;
                    $i->perihal = $i->perihal_jual;
                    $i->nama_customer = $i->nama_customer_jual;
                    $i->nama_perusahaan = $i->nama_perusahaan_jual;
                    $i->status = 'jual';
                }
            }

            if ($i->jasa_id != null)
            {
                if ($i->persentase_termin_jasa == null)
                {
                    $i->subtotal = $i->subtotal_jasa;
                    if ($i->status_pkp == 1)
                    {
                        $i->ppn = $i->subtotal * 11/100;
                    }
                    $i->total_pembayaran = $i->subtotal + $i->ppn - $i->pph_23_jasa - $i->diskon_jasa;
                    $i->perihal = $i->perihal_jasa;
                    $i->nama_customer = $i->nama_customer_jasa;
                    $i->nama_perusahaan = $i->nama_perusahaan_jasa;
                    $i->status = 'jasa';
                }
            }

            if ($i->service_kalibrasi_id != null)
            {
                $i->subtotal = $i->subtotal_service_kalibrasi;
                if ($i->status_pkp == 1)
                {
                    $i->ppn = $i->subtotal * 11/100;
                }
                $i->total_pembayaran = $i->subtotal + $i->ppn - $i->pph_23_service_kalibrasi - $i->diskon_service_kalibrasi;
                $i->perihal = $i->perihal_service_kalibrasi;
                $i->nama_customer = $i->nama_customer_service_kalibrasi;
                $i->nama_perusahaan = $i->nama_perusahaan_service_kalibrasi;
                $i->status = 'service_kalibrasi';
            }

            $i->total_pembayaran = 'Rp. ' . number_format($i->total_pembayaran, 0, ',', '.');

            $tgl_jatuh_tempo = new DateTime($i->tgl_jatuh_tempo);
            $tgl_sekarang = new DateTime();
            $interval = $tgl_sekarang->diff($tgl_jatuh_tempo);
            $i->sisa_hari = $interval->format('%r%a');

            $i->tgl_jatuh_tempo = Date::parse($i->tgl_jatuh_tempo)->format('d F Y');

            if ($i->tgl_pembayaran != null)
            {
                $i->tgl_pembayaran = Date::parse($i->tgl_pembayaran)->format('d F Y');
            }

            if ($i->tgl_pembayaran == null)
            {
                $i->tgl_pembayaran = '-';
            }

            if ($i->status_pkp == 1)
            {
                $i->status_pkp_text = 'perusahaan';
            }
            else if ($i->status_pkp == 0)
            {
                $i->status_pkp_text = 'toko';
            }
        }


        return DataTables::of($invoices)
        ->addIndexColumn()
        ->addColumn('Aksi', function($invoices){
            // dd($invoices->status);
            return '
            <a href="'.route('pembayaran.edit', ['id' => $invoices->id, 'status_pkp' => $invoices->status_pkp_text, 'status' => $invoices->status]).'"
                    class="btn btn-sm btn-primary my-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
            </a>';
        })
        ->rawColumns(['Aksi'])
        ->make(true);
    }

    public function report_pembayaran(Request $request, $status_pkp)
    {
        $status_pkp_text = $status_pkp;

        if ($status_pkp == 'perusahaan')
        {
            $status_pkp = 1;
        }
        else if ($status_pkp == 'toko')
        {
            $status_pkp = 0;
        }

        $group_item_sewa = GroupItemSewaModel::leftJoin('sewa', 'sewa.id', 'group_item_sewa.sewa_id')
            ->leftJoin('customer', 'customer.id', 'sewa.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'sewa.nomor_invoices_id')
            ->leftJoin('produk', 'produk.id', 'group_item_sewa.produk_id')
            ->leftJoin('alat_produk', 'alat_produk.id', 'produk.alat_produk_id')
            ->leftJoin('brand_produk', 'brand_produk.id', 'produk.brand_produk_id')
            ->leftJoin('tipe_produk', 'tipe_produk.id', 'produk.tipe_produk_id')
            ->leftJoin('aksesoris', 'aksesoris.id', 'group_item_sewa.aksesoris_id')
            ->select('group_item_sewa.*',
                'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe',
                'aksesoris.nama_aksesoris', 'aksesoris.keterangan',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'sewa.biaya_pengiriman as biaya_pengiriman_sewa',
                'sewa.diskon as diskon_sewa',
                'sewa.pph_23 as pph_23',
                'sewa.mekanisme_payment as mekanisme_payment',
                )
            ->where('group_item_sewa.harga', '!=', 0)
            ->where('group_item_sewa.harga', '!=', null)
            ->where('sewa.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        // add status sewa to this collection
        foreach ($group_item_sewa as $item)
        {
            $item->status = 'sewa';
            $item->no_coa = '4-3000';
            $item->transaksi = 'SEWA ALAT';
        }

        $group_item_jual = GroupItemJualModel::leftJoin('jual', 'jual.id', 'group_item_jual.jual_id')
            ->leftJoin('customer', 'customer.id', 'jual.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'jual.nomor_invoices_id')
            ->leftJoin('produk', 'produk.id', 'group_item_jual.produk_id')
            ->leftJoin('alat_produk', 'alat_produk.id', 'produk.alat_produk_id')
            ->leftJoin('brand_produk', 'brand_produk.id', 'produk.brand_produk_id')
            ->leftJoin('tipe_produk', 'tipe_produk.id', 'produk.tipe_produk_id')
            ->leftJoin('aksesoris', 'aksesoris.id', 'group_item_jual.aksesoris_id')
            ->select('group_item_jual.*',
                'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe',
                'aksesoris.nama_aksesoris', 'aksesoris.keterangan',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'jual.biaya_pengiriman as biaya_pengiriman_jual',
                'jual.diskon as diskon_jual',
                'jual.pph_23 as pph_23',
                'jual.mekanisme_payment as mekanisme_payment',
                )
            ->where('group_item_jual.harga', '!=', 0)
            ->where('group_item_jual.harga', '!=', null)
            ->where('jual.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        // add status jual to this collection
        foreach ($group_item_jual as $item)
        {
            $item->status = 'jual';
            $item->no_coa = '4-1000';
            $item->transaksi = 'PENJUALAN ALAT';
        }

        $group_item_termin_sewa = GroupItemTerminSewaModel::leftJoin('group_termin_sewa', 'group_termin_sewa.id', 'group_item_termin_sewa.group_termin_sewa_id')
            ->leftJoin('group_item_sewa', 'group_item_sewa.id', 'group_item_termin_sewa.group_item_sewa_id')
            ->leftJoin('sewa', 'sewa.id', 'group_termin_sewa.sewa_id')
            ->leftJoin('customer', 'customer.id', 'sewa.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'group_termin_sewa.nomor_invoices_id')
            ->leftJoin('produk', 'produk.id', 'group_item_sewa.produk_id')
            ->leftJoin('alat_produk', 'alat_produk.id', 'produk.alat_produk_id')
            ->leftJoin('brand_produk', 'brand_produk.id', 'produk.brand_produk_id')
            ->leftJoin('tipe_produk', 'tipe_produk.id', 'produk.tipe_produk_id')
            ->leftJoin('aksesoris', 'aksesoris.id', 'group_item_sewa.aksesoris_id')
            ->select('group_item_termin_sewa.*',
                'group_item_sewa.harga',
                'group_item_sewa.biaya_pengiriman as biaya_pengiriman_item_sewa',
                'group_item_sewa.diskon as diskon_item_sewa',
                'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe',
                'aksesoris.nama_aksesoris', 'aksesoris.keterangan',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'group_termin_sewa.persentase',
                'sewa.biaya_pengiriman as biaya_pengiriman_sewa',
                'sewa.diskon as diskon_sewa',
                'sewa.pph_23 as pph_23',
                'sewa.mekanisme_payment as mekanisme_payment',
                )
            ->where('group_item_sewa.harga', '!=', 0)
            ->where('group_item_sewa.harga', '!=', null)
            ->where('sewa.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        // add status termin sewa to this collection
        foreach ($group_item_termin_sewa as $item)
        {
            $item->status = 'termin_sewa';
            $item->no_coa = '4-3000';
            $item->transaksi = 'SEWA ALAT';
        }

        $group_item_termin_jual = GroupItemTerminJualModel::leftJoin('group_termin_jual', 'group_termin_jual.id', 'group_item_termin_jual.group_termin_jual_id')
            ->leftJoin('group_item_jual', 'group_item_jual.id', 'group_item_termin_jual.group_item_jual_id')
            ->leftJoin('jual', 'jual.id', 'group_termin_jual.jual_id')
            ->leftJoin('customer', 'customer.id', 'jual.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'group_termin_jual.nomor_invoices_id')
            ->leftJoin('produk', 'produk.id', 'group_item_jual.produk_id')
            ->leftJoin('alat_produk', 'alat_produk.id', 'produk.alat_produk_id')
            ->leftJoin('brand_produk', 'brand_produk.id', 'produk.brand_produk_id')
            ->leftJoin('tipe_produk', 'tipe_produk.id', 'produk.tipe_produk_id')
            ->leftJoin('aksesoris', 'aksesoris.id', 'group_item_jual.aksesoris_id')
            ->select('group_item_termin_jual.*',
                'group_item_jual.harga',
                'group_item_jual.biaya_pengiriman as biaya_pengiriman_item_jual',
                'group_item_jual.diskon as diskon_item_jual',
                'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe',
                'aksesoris.nama_aksesoris', 'aksesoris.keterangan',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.tgl_cetak_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'group_termin_jual.persentase',
                'jual.biaya_pengiriman as biaya_pengiriman_jual',
                'jual.diskon as diskon_jual',
                'jual.pph_23 as pph_23',
                'jual.mekanisme_payment as mekanisme_payment',
                )
            ->where('group_item_jual.harga', '!=', 0)
            ->where('group_item_jual.harga', '!=', null)
            ->where('jual.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        // add status termin jual to this collection
        foreach ($group_item_termin_jual as $item)
        {
            $item->status = 'termin_jual';
            $item->no_coa = '4-1000';
            $item->transaksi = 'PENJUALAN ALAT';
        }

        $group_barang_kalibrasi = GroupBarangKalibrasiModel::leftJoin('service_kalibrasi', 'group_barang_kalibrasi.service_kalibrasi_id', 'service_kalibrasi.id')
            ->leftJoin('customer', 'customer.id', 'service_kalibrasi.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'service_kalibrasi.nomor_invoices_id')
            ->select('group_barang_kalibrasi.*',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'service_kalibrasi.biaya_pengiriman as biaya_pengiriman_service_kalibrasi',
                'service_kalibrasi.diskon as diskon_service_kalibrasi',
                'service_kalibrasi.pph_23 as pph_23',
                'service_kalibrasi.mekanisme_payment as mekanisme_payment',
                )
            ->where('service_kalibrasi.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        foreach ($group_barang_kalibrasi as $item)
        {
            $item->status = 'kalibrasi';
            $item->no_coa = '4-4000';
            $item->transaksi = 'KALIBRASI';
        }

        $group_barang_service = GroupBarangServiceModel::leftJoin('service_kalibrasi', 'group_barang_service.service_kalibrasi_id', 'service_kalibrasi.id')
            ->leftJoin('customer', 'customer.id', 'service_kalibrasi.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'service_kalibrasi.nomor_invoices_id')
            ->select('group_barang_service.*',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'service_kalibrasi.biaya_pengiriman as biaya_pengiriman_service_kalibrasi',
                'service_kalibrasi.diskon as diskon_service_kalibrasi',
                'service_kalibrasi.pph_23 as pph_23',
                'service_kalibrasi.mekanisme_payment as mekanisme_payment',
                )
            ->where('service_kalibrasi.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        foreach ($group_barang_service as $item)
        {
            $item->status = 'service';
            $item->no_coa = '4-4000';
            $item->transaksi = 'SERVICE';
        }

        $jasa = JasaModel::leftJoin('customer', 'customer.id', 'jasa.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'jasa.nomor_invoices_id')
            ->select('jasa.*',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'jasa.diskon as diskon_jasa',
                'jasa.pph_23 as pph_23_jasa',
                'jasa.mekanisme_payment as mekanisme_payment',
                )
            ->where('jasa.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        foreach ($jasa as $item)
        {
            $item->status = 'jasa';
            $item->no_coa = '4-2000';
            $item->transaksi = 'JASA';
        }

        $termin_jasa = GroupTerminJasaModel::leftJoin('jasa', 'group_termin_jasa.jasa_id', 'jasa.id')
            ->leftJoin('customer', 'customer.id', 'jasa.customer_id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', 'group_termin_jasa.nomor_invoices_id')
            ->select(
                'group_termin_jasa.persentase',
                'group_termin_jasa.diskon as diskon',
                'group_termin_jasa.jumlah_dibayar as jumlah_dibayar',
                'group_termin_jasa.subtotal as subtotal',
                'group_termin_jasa.selisih as selisih',
                // 'jasa.*',
                'jasa.status_pkp',
                'jasa.pph_23',
                'nomor_invoices.no_invoice',
                // 'nomor_invoices.status_cash_top',
                'nomor_invoices.no_faktur',
                'nomor_invoices.tgl_faktur',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.no_bupot',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'jasa.diskon as diskon_jasa',
                'jasa.pph_23 as pph_23_jasa',
                'jasa.mekanisme_payment as mekanisme_payment',
                )
            ->where('jasa.status_pkp', $status_pkp)
            ->where(function ($query) use ($request) {
                if ($request->tgl_awal != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '>=', $request->tgl_awal);
                }

                if ($request->tgl_akhir != null)
                {
                    $query->where('nomor_invoices.tgl_dibuat', '<=', $request->tgl_akhir);
                }
            })
            ->orderBy('nomor_invoices.created_at', 'asc')
            ->get();

        foreach ($termin_jasa as $item)
        {
            $item->status = 'termin_jasa';
        }

        // merge all collections
        $report_pembayaran = $group_item_sewa->merge($group_item_jual)
            ->merge($group_item_termin_sewa)
            ->merge($group_item_termin_jual)
            ->merge($group_barang_kalibrasi)
            ->merge($group_barang_service)
            ->merge($jasa)
            ->merge($termin_jasa);

        foreach ($report_pembayaran as $item)
        {
            if ($item->status == 'sewa' || $item->status == 'termin_sewa'
                || $item->status == 'jual' || $item->status == 'termin_jual')
            {
                if ($item->nama_aksesoris != null)
                {
                    $item->produk = $item->nama_aksesoris;
                }
                else
                {
                    $item->produk = $item->alat . ' ' . $item->brand . ' ' . $item->tipe;
                }

                if ($item->status == 'termin_sewa' || $item->status == 'termin_jual')
                {
                    if ($item->diskon == null || $item->diskon == 0)
                    {
                        if ($item->status == 'termin_sewa')
                        {
                            if ($item->diskon != null || $item->diskon != 0)
                            {
                                $item->diskon = $item->diskon_item_sewa;
                            }

                            if ($item->biaya_pengiriman != null || $item->biaya_pengiriman != 0)
                            {
                                $item->biaya_pengiriman = $item->biaya_pengiriman_item_sewa;
                            }
                        }
                        else if ($item->status == 'termin_jual')
                        {
                            if ($item->diskon != null || $item->diskon != 0)
                            {
                                $item->diskon = $item->diskon_item_jual;
                            }

                            if ($item->biaya_pengiriman != null || $item->biaya_pengiriman != 0)
                            {
                                $item->biaya_pengiriman = $item->biaya_pengiriman_item_jual;
                            }
                        }
                        $item->dpp = $item->harga - $item->diskon;
                    }

                    if ($status_pkp == 1)
                    {
                        $item->ppn = ($item->dpp * 11/100) * $item->persentase / 100;
                    }
                    else
                    {
                        $item->ppn = 0;
                    }
                    // $item->subtotal = $item->harga + $item->ppn - $item->diskon + $item->biaya_pengiriman - $item->pph_23;`
                    $item->total = ($item->dpp + $item->ppn + $item->biaya_pengiriman) * $item->persentase / 100;
                }
                else
                {
                    $item->dpp = $item->harga - $item->diskon;

                    if ($status_pkp == 1)
                    {
                        $item->ppn = $item->dpp * 11/100;
                    }
                    else
                    {
                        $item->ppn = 0;
                    }

                    $item->total = $item->dpp + $item->ppn + $item->biaya_pengiriman - $item->pph_23;
                }
                $item->selisih = $item->total - $item->jumlah_dibayar;
            }

            if ($item->status == 'service' || $item->status == 'kalibrasi')
            {
                $item->produk = ucwords(str_replace('_', ' ', $item->kategori)) . ' ' . $item->tipe;

                if ($status_pkp == 1)
                {
                    $item->ppn = $item->harga * 11/100;
                    $item->dpp = $item->harga + $item->ppn;
                }

                $item->total = $item->harga + $item->ppn + $item->biaya_pengiriman - $item->pph_23;
                $item->selisih = $item->total - $item->jumlah_dibayar;
            }

            if ($item->status == 'jasa' || $item->status == 'termin_jasa')
            {
                $item->produk = $item->perihal;
                $item->dpp = $item->subtotal - $item->diskon;

                if ($item->status == 'termin_jasa')
                {
                    $item->dpp = $item->dpp * $item->persentase / 100;
                }

                if ($status_pkp == 1)
                {
                    $item->ppn = $item->dpp * 11/100;
                }
                else
                {
                    $item->ppn = 0;
                }

                $item->total = $item->dpp + $item->ppn - $item->pph_23;
                $item->selisih = $item->total - $item->jumlah_dibayar;
            }
        }

        $filename = 'Report Pembayaran ' . $status_pkp_text . '.xlsx';

        return Excel::download(new ReportPembayaranExport($report_pembayaran, $status_pkp), $filename, \Maatwebsite\Excel\Excel::XLSX, [
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(string $status_pkp, $id, $status)
    {
        $title = 'Edit Pembayaran';

        if ($status == 'sewa')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('sewa', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*', 'sewa.subtotal', 'sewa.pph_23', 'sewa.biaya_pengiriman', 'sewa.diskon', 'sewa.id as sewa_id', 'sewa.mekanisme_payment')
                ->first();

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal - $nomor_invoices->pph_23 + $nomor_invoices->biaya_pengiriman - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            $group_item_sewa = GroupItemSewaModel::where('sewa_id', $nomor_invoices->sewa_id)
                ->leftJoin('produk', 'produk.id', '=', 'group_item_sewa.produk_id')
                ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
                ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
                ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
                ->leftJoin('aksesoris', 'aksesoris.id', '=', 'group_item_sewa.aksesoris_id')
                ->select('group_item_sewa.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'produk.serial_number', 'aksesoris.nama_aksesoris', 'aksesoris.keterangan')
                ->where('group_item_sewa.harga', '!=', null)
                ->where('group_item_sewa.harga', '!=', 0)
                ->get();

            // Hitung biaya pengiriman per item
            $biaya_pengiriman_per_item = $nomor_invoices->biaya_pengiriman / count($group_item_sewa);
            $diskon_per_item = $nomor_invoices->diskon / count($group_item_sewa);

            foreach($group_item_sewa as $item)
            {
                if ($nomor_invoices->status_pkp == 1)
                {
                    $item->ppn = ($item->harga - $diskon_per_item) * 11/100;
                }

                $item->diskon = $diskon_per_item;

                if ($item->biaya_pengiriman == null)
                {
                    $item->biaya_pengiriman = $biaya_pengiriman_per_item;
                }
            }

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'group_item_sewa', 'status', 'status_pkp'));
        }

        if ($status == 'jual')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('jual', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*', 'jual.subtotal', 'jual.pph_23', 'jual.biaya_pengiriman', 'jual.diskon', 'jual.id as jual_id', 'jual.mekanisme_payment')
                ->first();

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal - $nomor_invoices->pph_23 + $nomor_invoices->biaya_pengiriman - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            $group_item_jual = GroupItemJualModel::where('jual_id', $nomor_invoices->jual_id)
                ->leftJoin('produk', 'produk.id', '=', 'group_item_jual.produk_id')
                ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
                ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
                ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
                ->leftJoin('aksesoris', 'aksesoris.id', '=', 'group_item_jual.aksesoris_id')
                ->select('group_item_jual.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'produk.serial_number', 'aksesoris.nama_aksesoris', 'aksesoris.keterangan')
                ->where('group_item_jual.harga', '!=', null)
                ->where('group_item_jual.harga', '!=', 0)
                ->get();

            // Hitung biaya pengiriman per item
            $biaya_pengiriman_per_item = $nomor_invoices->biaya_pengiriman / count($group_item_jual);
            $diskon_per_item = $nomor_invoices->diskon / count($group_item_jual);

            foreach ($group_item_jual as $item)
            {
                if ($nomor_invoices->status_pkp == 1)
                {
                    $item->ppn = $item->harga * 11/100;
                }

                $item->diskon = $diskon_per_item;

                if ($item->biaya_pengiriman == null)
                {
                    $item->biaya_pengiriman = $biaya_pengiriman_per_item;
                }
            }

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'group_item_jual', 'status', 'status_pkp'));
        }

        if ($status == 'jasa')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('jasa', 'jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*', 'jasa.subtotal', 'jasa.pph_23', 'jasa.diskon', 'jasa.mekanisme_payment')
                ->first();

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal - $nomor_invoices->pph_23 - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'status', 'status_pkp'));
        }

        if ($status == 'service_kalibrasi')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('service_kalibrasi', 'service_kalibrasi.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*',
                    'service_kalibrasi.subtotal',
                    'service_kalibrasi.pph_23',
                    'service_kalibrasi.diskon',
                    'service_kalibrasi.id as service_kalibrasi_id',
                    'service_kalibrasi.status as status_service_kalibrasi',
                    'service_kalibrasi.biaya_pengiriman',
                    'service_kalibrasi.mekanisme_payment')
                ->first();

            if ($nomor_invoices->status_service_kalibrasi == 1)
            {
                // group barang service
                $group_barang_service_kalibrasi = GroupBarangServiceModel::where('service_kalibrasi_id', $nomor_invoices->service_kalibrasi_id)
                    ->select('group_barang_service.*')
                    ->get();
            }

            if ($nomor_invoices->status_service_kalibrasi == 2)
            {
                // group barang kalibrasi
                $group_barang_service_kalibrasi = GroupBarangKalibrasiModel::where('service_kalibrasi_id', $nomor_invoices->service_kalibrasi_id)
                    ->select('group_barang_kalibrasi.*')
                    ->get();
            }

            // Hitung biaya pengiriman per item
            $biaya_pengiriman_per_item = $nomor_invoices->biaya_pengiriman / count($group_barang_service_kalibrasi);
            $diskon_per_item = $nomor_invoices->diskon / count($group_barang_service_kalibrasi);

            foreach($group_barang_service_kalibrasi as $item)
            {
                $item->kategori = ucwords(str_replace('_', ' ', $item->kategori));

                if ($nomor_invoices->status_pkp == 1)
                {
                    $item->ppn = $item->harga * 11/100;
                }

                $item->diskon = $diskon_per_item;

                if ($item->biaya_pengiriman == null)
                {
                    $item->biaya_pengiriman = $biaya_pengiriman_per_item;
                }
            }

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal + $nomor_invoices->biaya_pengiriman - $nomor_invoices->pph_23 - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'status', 'status_pkp', 'group_barang_service_kalibrasi'));
        }

        if ($status == 'termin_sewa')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('group_termin_sewa', 'group_termin_sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->leftJoin('sewa', 'sewa.id', '=', 'group_termin_sewa.sewa_id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*', 'group_termin_sewa.persentase', 'group_termin_sewa.sewa_id',
                'sewa.subtotal', 'sewa.pph_23', 'sewa.biaya_pengiriman', 'sewa.diskon', 'sewa.mekanisme_payment')
                ->first();

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->subtotal = $nomor_invoices->subtotal * $nomor_invoices->persentase / 100;
            $nomor_invoices->ppn = $nomor_invoices->ppn * $nomor_invoices->persentase / 100;
            $nomor_invoices->pph_23 = $nomor_invoices->pph_23 * $nomor_invoices->persentase / 100;
            $nomor_invoices->biaya_pengiriman = $nomor_invoices->biaya_pengiriman * $nomor_invoices->persentase / 100;
            $nomor_invoices->diskon = $nomor_invoices->diskon * $nomor_invoices->persentase / 100;

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal + $nomor_invoices->biaya_pengiriman - $nomor_invoices->pph_23 - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            $group_item_sewa = GroupItemSewaModel::where('sewa_id', $nomor_invoices->sewa_id)
                ->leftJoin('produk', 'produk.id', '=', 'group_item_sewa.produk_id')
                ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
                ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
                ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
                ->leftJoin('aksesoris', 'aksesoris.id', '=', 'group_item_sewa.aksesoris_id')
                ->select('group_item_sewa.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'produk.serial_number', 'aksesoris.nama_aksesoris', 'aksesoris.keterangan')
                ->where('group_item_sewa.harga', '!=', null)
                ->where('group_item_sewa.harga', '!=', 0)
                ->get();

            $biaya_pengiriman_per_item = $nomor_invoices->biaya_pengiriman / count($group_item_sewa);
            $diskon_per_item = $nomor_invoices->diskon / count($group_item_sewa);

            foreach ($group_item_sewa as $item)
            {
                $group_item_termin_sewa = GroupItemTerminSewaModel::where('group_item_sewa_id', $item->id)
                    ->first();

                $item->harga = $item->harga * $nomor_invoices->persentase / 100;

                if ($nomor_invoices->status_pkp == 1)
                {
                    $item->ppn = ($item->harga * 11/100) * $nomor_invoices->persentase / 100;
                }

                $item->diskon = $diskon_per_item;

                if ($item->biaya_pengiriman == null)
                {
                    $item->biaya_pengiriman = $biaya_pengiriman_per_item * $nomor_invoices->persentase / 100;
                }

                $item->group_item_termin_sewa = $group_item_termin_sewa;
            }

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'group_item_sewa', 'status', 'status_pkp'));
        }

        if ($status == 'termin_jual')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('group_termin_jual', 'group_termin_jual.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->leftJoin('jual', 'jual.id', '=', 'group_termin_jual.jual_id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*', 'group_termin_jual.persentase', 'group_termin_jual.jual_id',
                'jual.subtotal', 'jual.pph_23', 'jual.biaya_pengiriman', 'jual.diskon', 'jual.mekanisme_payment')
                ->first();

            $group_item_jual = GroupItemJualModel::where('jual_id', $nomor_invoices->jual_id)
                ->leftJoin('produk', 'produk.id', '=', 'group_item_jual.produk_id')
                ->leftJoin('alat_produk', 'alat_produk.id', '=', 'produk.alat_produk_id')
                ->leftJoin('brand_produk', 'brand_produk.id', '=', 'produk.brand_produk_id')
                ->leftJoin('tipe_produk', 'tipe_produk.id', '=', 'produk.tipe_produk_id')
                ->leftJoin('aksesoris', 'aksesoris.id', '=', 'group_item_jual.aksesoris_id')
                ->select('group_item_jual.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'produk.serial_number', 'aksesoris.nama_aksesoris', 'aksesoris.keterangan')
                ->where('group_item_jual.harga', '!=', null)
                ->where('group_item_jual.harga', '!=', 0)
                ->get();

            $biaya_pengiriman_per_item = $nomor_invoices->biaya_pengiriman / count($group_item_jual);
            $diskon_per_item = $nomor_invoices->diskon / count($group_item_jual);

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->subtotal = $nomor_invoices->subtotal * $nomor_invoices->persentase / 100;
            $nomor_invoices->ppn = $nomor_invoices->ppn * $nomor_invoices->persentase / 100;
            $nomor_invoices->pph_23 = $nomor_invoices->pph_23 * $nomor_invoices->persentase / 100;
            $nomor_invoices->biaya_pengiriman = $nomor_invoices->biaya_pengiriman * $nomor_invoices->persentase / 100;
            $nomor_invoices->diskon = $nomor_invoices->diskon * $nomor_invoices->persentase / 100;

            foreach ($group_item_jual as $item)
            {
                $group_item_termin_jual = GroupItemTerminJualModel::where('group_item_jual_id', $item->id)
                    ->first();
                $item->group_item_termin_jual = $group_item_termin_jual;

                if ($nomor_invoices->status_pkp == 1)
                {
                    $item->ppn = ($item->harga * 11/100) * $nomor_invoices->persentase / 100;
                }

                $item->diskon = $diskon_per_item;

                if ($item->biaya_pengiriman == null)
                {
                    $item->biaya_pengiriman = $biaya_pengiriman_per_item * $nomor_invoices->persentase / 100;
                }
            }

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal + $nomor_invoices->biaya_pengiriman - $nomor_invoices->pph_23 - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'group_item_jual', 'status', 'status_pkp'));
        }

        if ($status == 'termin_jasa')
        {
            $nomor_invoices = NomorInvoicesModel::leftJoin('group_termin_jasa', 'group_termin_jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->leftJoin('jasa', 'jasa.id', '=', 'group_termin_jasa.jasa_id')
                ->where('nomor_invoices.id', $id)
                ->select('nomor_invoices.*', 'group_termin_jasa.persentase', 'group_termin_jasa.jasa_id',
                'jasa.subtotal', 'jasa.pph_23', 'jasa.diskon', 'jasa.mekanisme_payment')
                ->first();

            if ($nomor_invoices->status_pkp == 1)
            {
                $nomor_invoices->ppn = ($nomor_invoices->subtotal - $nomor_invoices->diskon) * 11/100;
            }

            $nomor_invoices->subtotal = $nomor_invoices->subtotal * $nomor_invoices->persentase / 100;
            $nomor_invoices->ppn = $nomor_invoices->ppn * $nomor_invoices->persentase / 100;
            $nomor_invoices->pph_23 = $nomor_invoices->pph_23 * $nomor_invoices->persentase / 100;
            $nomor_invoices->biaya_pengiriman = $nomor_invoices->biaya_pengiriman * $nomor_invoices->persentase / 100;
            $nomor_invoices->diskon = $nomor_invoices->diskon * $nomor_invoices->persentase / 100;

            $nomor_invoices->total_pembayaran = ($nomor_invoices->subtotal + $nomor_invoices->biaya_pengiriman - $nomor_invoices->pph_23 - $nomor_invoices->diskon) + $nomor_invoices->ppn;

            return view('admin.pembayaran.edit', compact('title', 'nomor_invoices', 'status', 'status_pkp'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator::make($request->all(), [
            'tgl_pembayaran' => 'nullable|date',
            'tgl_jatuh_tempo' => 'date',
            'status_pembayaran' => 'nullable|numeric',
            'status_invoice' => 'nullable|numeric',
            'pph_23' => 'nullable',
            'cashback' => 'nullable',
            'biaya_pengiriman' => 'nullable',
            'mekanisme_payment' => 'nullable',
            'jumlah_dibayar' => 'nullable',
        ]);

        if  ($validator->fails()) {
            $html = '';
            foreach ($validator->errors()->all() as $key => $failure)
            {
                if ($key == array_key_last($validator->errors()->all()))
                {
                    $html .= $failure;
                }
                else
                {
                    $html .= $failure . ', ';
                }
            }
            return response()->json([
                'status' => 'error',
                'message' => $html
            ]);
        }

        DB::beginTransaction();

        try {
            $nomor_invoices = NomorInvoicesModel::find($id);

            // Sewa
            if ($request->tipe_transaksi == 'sewa')
            {
                $sewa = SewaModel::where('nomor_invoices_id', $id)
                    ->leftJoin('nomor_invoices', 'nomor_invoices.id', '=', 'sewa.nomor_invoices_id')
                    ->select('sewa.*', 'nomor_invoices.cashback')
                    ->first();

                $sewa->mekanisme_payment = $request->mekanisme_payment;
                $sewa->save();

                if ($sewa->status_pkp == 1)
                {
                    $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11/100;
                }

                $total_pembayaran = ($sewa->subtotal - $sewa->pph_23 + $sewa->biaya_pengiriman - $sewa->diskon) + $sewa->ppn;

                if ($request->nama_produk_aksesoris != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                    $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
                    $diskon = str_replace('.', '', $request->diskon);

                    // dd($jumlah_dibayar);

                    for ($i = 0; $i<count($request->nama_produk_aksesoris); $i++)
                    {
                        $group_item_sewa = GroupItemSewaModel::where('id', $request->group_item_sewa_id[$i])->first();
                        // Convert to integer
                        $group_item_sewa->biaya_pengiriman = (int)$biaya_pengiriman[$i];
                        $group_item_sewa->diskon = (int)$diskon[$i];
                        $group_item_sewa->jumlah_dibayar = (int)$jumlah_dibayar[$i];

                        if ($sewa->status_pkp == 1)
                        {
                            $ppn = ($group_item_sewa->total - $group_item_sewa->diskon) * 11/100;
                        }
                        else
                        {
                            $ppn = 0;
                        }

                        $group_item_sewa->selisih = ($group_item_sewa->total + $ppn + $group_item_sewa->biaya_pengiriman - $group_item_sewa->diskon - $group_item_sewa->jumlah_dibayar);
                        $group_item_sewa->save();
                    }
                }

                $jumlah_dibayar = GroupItemSewaModel::where('sewa_id', $sewa->id)->sum('jumlah_dibayar');
                $selisih = $total_pembayaran - $jumlah_dibayar;
            }

            // Termin Sewa
            if ($request->tipe_transaksi == 'termin_sewa')
            {
                $termin_sewa = GroupTerminSewaModel::where('group_termin_sewa.nomor_invoices_id', $id)
                    ->leftJoin('nomor_invoices', 'nomor_invoices.id', '=', 'group_termin_sewa.nomor_invoices_id')
                    ->leftJoin('sewa', 'sewa.id', '=', 'group_termin_sewa.sewa_id')
                    ->select('sewa.*', 'nomor_invoices.cashback', 'group_termin_sewa.persentase', 'group_termin_sewa.id as group_termin_sewa_id')
                    ->first();

                $sewa = SewaModel::where('id', $termin_sewa->sewa_id)->first();
                $sewa->mekanisme_payment = $request->mekanisme_payment;
                $sewa->save();

                if ($termin_sewa->status_pkp == 1)
                {
                    $termin_sewa->ppn = ($termin_sewa->subtotal - $termin_sewa->diskon) * 11/100;
                }

                $total_pembayaran = ($termin_sewa->subtotal + $termin_sewa->ppn - $termin_sewa->pph_23 + $termin_sewa->biaya_pengiriman - $termin_sewa->diskon) * $termin_sewa->persentase / 100;

                if ($request->nama_produk_aksesoris != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                    $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
                    $diskon = str_replace('.', '', $request->diskon);

                    for ($i = 0; $i<count($request->nama_produk_aksesoris); $i++)
                    {
                        $group_item_sewa = GroupItemSewaModel::where('id', $request->group_item_sewa_id[$i])->first();
                        // Add where group_termin_sewa_id
                        $group_item_termin_sewa = GroupItemTerminSewaModel::where('id', $request->group_item_sewa_id[$i])
                            ->where('group_termin_sewa_id', $termin_sewa->group_termin_sewa_id)
                            ->first();

                        // $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);


                        if ($group_item_termin_sewa == null)
                        {
                            $group_item_termin_sewa = new GroupItemTerminSewaModel();
                            $group_item_termin_sewa->group_item_sewa_id = $group_item_sewa->id;
                            $group_item_termin_sewa->group_termin_sewa_id = $termin_sewa->group_termin_sewa_id;
                        }

                        $group_item_termin_sewa->jumlah_dibayar = $jumlah_dibayar[$i];
                        $group_item_termin_sewa->biaya_pengiriman = $biaya_pengiriman[$i];
                        $group_item_termin_sewa->diskon = $diskon[$i];

                        // Hitung Total (Exclude ppn)
                        $subtotal = ($group_item_sewa->total * $termin_sewa->persentase / 100) + $group_item_termin_sewa->biaya_pengiriman - $group_item_termin_sewa->diskon;

                        // Hitung Selisih
                        if ($termin_sewa->status_pkp == 1)
                        {
                            $ppn = ($group_item_sewa->total - $group_item_termin_sewa->diskon) * 11 / 100;
                        }
                        else
                        {
                            $ppn = 0;
                        }

                        $total = $subtotal + $ppn;

                        $group_item_termin_sewa->selisih = $total - $group_item_termin_sewa->jumlah_dibayar;
                        $group_item_termin_sewa->save();
                    }
                }

                $jumlah_dibayar = GroupItemTerminSewaModel::where('group_termin_sewa_id', $termin_sewa->group_termin_sewa_id)->sum('jumlah_dibayar');
                $selisih = $total_pembayaran - $jumlah_dibayar;
            }

            // Jual
            if ($request->tipe_transaksi == 'jual')
            {
                $jual = JualModel::where('nomor_invoices_id', $id)
                    ->leftJoin('nomor_invoices', 'nomor_invoices.id', '=', 'jual.nomor_invoices_id')
                    ->select('jual.*', 'nomor_invoices.cashback')
                    ->first();

                $jual->mekanisme_payment = $request->mekanisme_payment;
                $jual->save();

                if ($jual->status_pkp == 1)
                {
                    $jual->ppn = ($jual->subtotal - $jual->diskon) * 11/100;
                }

                $total_pembayaran = ($jual->subtotal - $jual->diskon - $jual->pph_23 + $jual->biaya_pengiriman) + $jual->ppn;

                if ($request->nama_produk_aksesoris != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                    $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
                    $diskon = str_replace('.', '', $request->diskon);

                    for ($i = 0; $i<count($request->nama_produk_aksesoris); $i++)
                    {
                        $group_item_jual = GroupItemJualModel::where('id', $request->group_item_jual_id[$i])->first();
                        $group_item_jual->jumlah_dibayar = $jumlah_dibayar[$i];
                        $group_item_jual->biaya_pengiriman = $biaya_pengiriman[$i];
                        $group_item_jual->diskon = $diskon[$i];
                        if ($jual->status_pkp == 1)
                        {
                            $ppn = ($group_item_jual->total - $group_item_jual->diskon) * 11/100;
                        }
                        else
                        {
                            $ppn = 0;
                        }

                        $group_item_jual->selisih = ($group_item_jual->total + $ppn + $group_item_jual->biaya_pengiriman - $group_item_jual->diskon - $group_item_jual->jumlah_dibayar);
                        $group_item_jual->save();
                    }
                }

                $jumlah_dibayar = GroupItemJualModel::where('jual_id', $jual->id)->sum('jumlah_dibayar');
                $selisih = $total_pembayaran - $jumlah_dibayar;
            }

            // Termin Jual
            if ($request->tipe_transaksi == 'termin_jual')
            {
                $termin_jual = GroupTerminJualModel::where('group_termin_jual.nomor_invoices_id', $id)
                    ->leftJoin('nomor_invoices', 'nomor_invoices.id', '=', 'group_termin_jual.nomor_invoices_id')
                    ->leftJoin('jual', 'jual.id', '=', 'group_termin_jual.jual_id')
                    ->select('jual.*', 'nomor_invoices.cashback', 'group_termin_jual.persentase', 'group_termin_jual.id as group_termin_jual_id')
                    ->first();

                $jual = JualModel::where('id', $termin_jual->jual_id)->first();
                $jual->mekanisme_payment = $request->mekanisme_payment;
                $jual->save();

                if ($termin_jual->status_pkp == 1)
                {
                    $termin_jual->ppn = ($termin_jual->subtotal - $termin_jual->diskon) * 11/100;
                }

                $total_pembayaran = ($termin_jual->subtotal + $termin_jual->ppn - $termin_jual->pph_23 + $termin_jual->biaya_pengiriman - $termin_jual->diskon) * $termin_jual->persentase / 100;

                if ($request->nama_produk_aksesoris != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                    $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
                    $diskon = str_replace('.', '', $request->diskon);

                    for ($i = 0; $i<count($request->nama_produk_aksesoris); $i++)
                    {
                        $group_item_jual = GroupItemJualModel::where('id', $request->group_item_jual_id_produk[$i])->first();
                        $group_item_termin_jual = GroupItemTerminJualModel::where('id', $group_item_jual->id)
                            ->where('group_termin_jual_id', $termin_jual->group_termin_jual_id)
                            ->first();

                        if ($group_item_termin_jual == null)
                        {
                            $group_item_termin_jual = new GroupItemTerminJualModel();
                            $group_item_termin_jual->group_item_jual_id = $request->group_item_jual_id_produk[$i];
                            $group_item_termin_jual->group_termin_jual_id = $termin_jual->group_termin_jual_id;

                        }

                        $group_item_termin_jual->jumlah_dibayar = $jumlah_dibayar[$i];
                        $group_item_termin_jual->biaya_pengiriman = $biaya_pengiriman[$i];
                        $group_item_termin_jual->diskon = $diskon[$i];

                        // Hitung Total (Exclude ppn)
                        $subtotal = ($group_item_jual->total * $termin_jual->persentase / 100) + $group_item_termin_jual->biaya_pengiriman - $group_item_termin_jual->diskon;

                        // Hitung Selisih
                        if ($termin_jual->status_pkp == 1)
                        {
                            $ppn = ($group_item_jual->total - $group_item_termin_jual->diskon) * 11 / 100;
                        }
                        else
                        {
                            $ppn = 0;
                        }

                        $total = $subtotal + $ppn;

                        $group_item_termin_jual->selisih = $total - $group_item_termin_jual->jumlah_dibayar;
                    }
                }

                $jumlah_dibayar = GroupItemTerminJualModel::where('group_termin_jual_id', $termin_jual->group_termin_jual_id)->sum('jumlah_dibayar');
                $selisih = $total_pembayaran - $jumlah_dibayar;

            }

            if ($request->tipe_transaksi == 'jasa')
            {

                if ($request->jumlah_dibayar != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                }
                $jasa = JasaModel::where('nomor_invoices_id', $id)->first();
                $jasa->mekanisme_payment = $request->mekanisme_payment;
                $jasa->save();

                if ($jasa->status_pkp == 1)
                {
                    $ppn = ($jasa->subtotal - $jasa->diskon) * 11/100;
                }
                else
                {
                    $ppn = 0;
                }

                $total_pembayaran = $jasa->subtotal + $ppn - $jasa->pph_23 - $jasa->diskon;
                $selisih = $total_pembayaran - $jumlah_dibayar;
            }

            if ($request->tipe_transaksi == 'termin_jasa')
            {
                $termin_jasa = GroupTerminJasaModel::where('group_termin_jasa.nomor_invoices_id', $id)
                    ->leftJoin('nomor_invoices', 'nomor_invoices.id', '=', 'group_termin_jasa.nomor_invoices_id')
                    ->leftJoin('jasa', 'jasa.id', '=', 'group_termin_jasa.jasa_id')
                    ->select('jasa.pph_23', 'group_termin_jasa.*', 'nomor_invoices.cashback', 'group_termin_jasa.id as group_termin_jasa_id')
                    ->first();

                $jasa = JasaModel::where('id', $termin_jasa->jasa_id)->first();
                $jasa->mekanisme_payment = $request->mekanisme_payment;
                $jasa->save();

                if ($termin_jasa->status_pkp == 1)
                {
                    $ppn = ($termin_jasa->subtotal - $termin_jasa->diskon) * 11/100;
                }
                else
                {
                    $ppn = 0;
                }

                if ($request->jumlah_dibayar != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                }

                $total_pembayaran = $termin_jasa->subtotal + $ppn - ($termin_jasa->pph_23 * $termin_jasa->persentase / 100) - $termin_jasa->diskon;
                // $total_pembayaran = $total_pembayaran * $termin_jasa->persentase / 100;
                $selisih = $total_pembayaran - $jumlah_dibayar;
                $termin_jasa->jumlah_dibayar = $jumlah_dibayar;
                $termin_jasa->selisih = $selisih;
            }

            if ($request->tipe_transaksi == 'service_kalibrasi')
            {
                $service_kalibrasi = ServiceKalibrasiModel::where('nomor_invoices_id', $id)->first();

                $service_kalibrasi->mekanisme_payment = $request->mekanisme_payment;
                $service_kalibrasi->save();

                if ($service_kalibrasi->status_pkp == 1)
                {
                    $service_kalibrasi->ppn = $service_kalibrasi->subtotal * 11/100;
                }

                if ($request->jumlah_dibayar != null)
                {
                    $jumlah_dibayar = str_replace('.', '', $request->jumlah_dibayar);
                    $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);

                    if ($service_kalibrasi->status == 1)
                    {
                        // group barang service
                        for($i = 0; $i < count($request->group_barang_service_kalibrasi_id); $i++)
                        {
                            $group_barang_service_kalibrasi = GroupBarangServiceModel::where('id', $request->group_barang_service_kalibrasi_id[$i])->first();
                            $group_barang_service_kalibrasi->jumlah_dibayar = $jumlah_dibayar[$i];
                            $group_barang_service_kalibrasi->biaya_pengiriman = $biaya_pengiriman[$i];

                            if ($service_kalibrasi->status_pkp == 1)
                            {
                                $ppn = ($group_barang_service_kalibrasi->harga * 11/100);
                            }

                            $subtotal = ($group_barang_service_kalibrasi->harga + $group_barang_service_kalibrasi->biaya_pengiriman) + $ppn;
                            $group_barang_service_kalibrasi->selisih = $subtotal - $group_barang_service_kalibrasi->jumlah_dibayar;
                            $group_barang_service_kalibrasi->save();
                            // $group_barang_service_kalibrasi->selisih = $group_barang_service_kalibrasi->harga - $group_barang_service_kalibrasi->jumlah_dibayar;
                        }

                        $jumlah_dibayar = GroupBarangServiceModel::where('service_kalibrasi_id', $service_kalibrasi->id)->sum('jumlah_dibayar');
                    }

                    else if ($service_kalibrasi->status == 2)
                    {
                        // group barang kalibrasi
                        for($i = 0; $i < count($request->group_barang_service_kalibrasi_id); $i++)
                        {
                            $group_barang_service_kalibrasi = GroupBarangKalibrasiModel::where('id', $request->group_barang_service_kalibrasi_id[$i])->first();
                            $group_barang_service_kalibrasi->jumlah_dibayar = $jumlah_dibayar[$i];
                            $group_barang_service_kalibrasi->biaya_pengiriman = $biaya_pengiriman[$i];

                            if ($service_kalibrasi->status_pkp == 1)
                            {
                                $ppn = ($group_barang_service_kalibrasi->harga * 11/100);
                            }
                            else
                            {
                                $ppn = 0;
                            }

                            $subtotal = ($group_barang_service_kalibrasi->harga + $group_barang_service_kalibrasi->biaya_pengiriman) + $ppn;
                            $group_barang_service_kalibrasi->selisih = $subtotal - $jumlah_dibayar[$i];
                            $group_barang_service_kalibrasi->save();
                        }

                        $jumlah_dibayar = GroupBarangKalibrasiModel::where('service_kalibrasi_id', $service_kalibrasi->id)->sum('jumlah_dibayar');
                    }
                }

                $total_pembayaran = $service_kalibrasi->subtotal + $service_kalibrasi->ppn - $service_kalibrasi->pph_23 + $service_kalibrasi->biaya_pengiriman;
                $selisih = $total_pembayaran - $jumlah_dibayar;
            }

            $nomor_invoices->tgl_pembayaran = $request->tgl_pembayaran;
            $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
            $nomor_invoices->no_faktur = $request->no_faktur;
            $nomor_invoices->tgl_faktur = $request->tgl_faktur;
            $nomor_invoices->no_bupot = $request->no_bupot;
            // $nomor_invoices->status_cash_top = $request->status_cash_top;

            if ($request->status_pembayaran != null && $request->status_invoice != null)
            {
                $nomor_invoices->status_pembayaran = $request->status_pembayaran;
                $nomor_invoices->status_invoice = $request->status_invoice;
            }

            // $nomor_invoices->ongkir = str_replace('.', '', $request->ongkir);
            $nomor_invoices->selisih = $selisih;

            if ($request->pph_23 != null)
            {
                $nomor_invoices->pph_23 = str_replace('.', '', $request->pph_23);
            }
            else
            {
                $nomor_invoices->pph_23 = 0;
            }

            if ($request->cashback != null)
            {
                $nomor_invoices->cashback = str_replace('.', '', $request->cashback);
            }
            else
            {
                $nomor_invoices->cashback = 0;
            }

            $nomor_invoices->jumlah_dibayar = $jumlah_dibayar;
            $nomor_invoices->tipe_pembayaran = $request->tipe_pembayaran;
            $nomor_invoices->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Invoice ' . $nomor_invoices->no_invoice,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Invoice ' . $nomor_invoices->no_invoice);

            return response()->json([
                'status' => 'success',
            ]);
        }

        catch (\Throwable $e) {
            dd($e);
            DB::rollback();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Invoice: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Invoice Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        //
    }
}
