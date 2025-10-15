<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupCatatanSewaModel;
use App\Models\GroupItemSewaModel;
use App\Models\SewaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Jenssegers\Date\Date;

class InvoicesController extends Controller
{
    //
    public function cetak_sewa($id, $tipe_invoice)
    {
        // dd($id, $tipe_invoice);
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.alamat_customer', 'customer.no_hp_customer', 'customer.nama_perusahaan',
                'nomor_invoices.no_invoice', 'nomor_invoices.tgl_dibuat')
            ->where('sewa.id', $id)
            ->first();

        $sewa->tipe_invoice = $tipe_invoice;

        $title = $sewa->no_invoice . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=' , 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=' , 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $id)
            ->select('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'aksesoris.nama_aksesoris', 'group_item_sewa.*')
            ->orderBy('group_item_sewa.total', 'desc')
            ->get();

        $catatan_sewa = GroupCatatanSewaModel::where('sewa_id', $id)->get();

        foreach($group_item_sewa as $item)
        {
            if ($item->aksesoris_id != null)
            {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null)
            {
                $item->jumlah = 1;
            }
        }

        // $subtotal_item = $group_item_sewa->sum('total');
        $jumlah = $group_item_sewa->sum('jumlah');

        if ($sewa->status_pkp == 1)
        {
            $sewa->ppn = $sewa->subtotal * 11/100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        Date::setLocale('id');
        $sewa->tgl_dibuat = Date::parse($sewa->tgl_dibuat)->format('d F Y');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d M y');
        $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d M y');

        $pdf = PDF::loadView('admin.invoices.cetak_sewa_pdf', compact('sewa', 'title', 'group_item_sewa', 'jumlah', 'catatan_sewa'));
        return $pdf->stream($sewa->no_invoice . ' - ' . $sewa->nama_customer . '.pdf');
    }

    public function cetak_sewa_termin($id, $tipe_invoice)
    {
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_sewa', 'sewa.id', '=', 'group_termin_sewa.sewa_id')
            ->leftJoin('nomor_invoices', 'group_termin_sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.alamat_customer', 'customer.no_hp_customer', 'customer.nama_perusahaan',
            'nomor_invoices.no_invoice', 'nomor_invoices.tgl_dibuat',
            'group_termin_sewa.nomor as nomor_termin', 'group_termin_sewa.persentase as persentase_termin')
            ->where('group_termin_sewa.id', $id)
            ->first();

        $sewa->tipe_invoice = $tipe_invoice;

        $title = $sewa->no_invoice . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=' , 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=' , 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $sewa->id)
            ->select('alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'aksesoris.nama_aksesoris', 'group_item_sewa.*')
            ->orderBy('group_item_sewa.total', 'desc')
            ->get();

        $catatan_sewa = GroupCatatanSewaModel::where('sewa_id', $sewa->id)->get();

        foreach($group_item_sewa as $item)
        {
            if ($item->aksesoris_id != null)
            {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null)
            {
                $item->jumlah = 1;
            }
        }

        if ($sewa->status_pkp == 1)
        {
            $sewa->ppn = $sewa->subtotal * 11/100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        // $sewa->total_pembayaran = $sewa->total_pembayaran * $sewa->persentase_termin / 100;

        $jumlah = $group_item_sewa->sum('jumlah');

        Date::setLocale('id');
        $sewa->tgl_dibuat = Date::parse($sewa->tgl_dibuat)->format('d F Y');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d M y');
        $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d M y');

        $pdf = PDF::loadView('admin.invoices.cetak_sewa_termin_pdf', compact('sewa', 'title', 'group_item_sewa', 'jumlah', 'catatan_sewa'));
        return $pdf->stream($sewa->no_invoice . ' - ' . $sewa->nama_customer . '.pdf');
    }
}
