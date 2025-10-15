<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SewaModel;
use DateTime;
use Illuminate\Http\Request;
use Jenssegers\Date\Date;
use Yajra\DataTables\DataTables;

class ReminderPengembalianSewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        //
        $title = 'Reminder Pengembalian Sewa';
        return view('admin.layanan.sewa.reminder_pengembalian.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        // dd($request->status_pkp);
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('users', 'sewa.sales', '=', 'users.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.nama_perusahaan', 'users.name as nama_sales')
            ->where(function ($query){
                if (request()->customer_id != null)
                {
                    for ($i = 0; $i < count(request()->customer_id); $i++)
                    {
                        $query->orWhere('customer.id', '=', request()->customer_id[$i]);
                    }
                }
                if (request()->nama_perusahaan != null)
                {
                    for ($i = 0; $i < count(request()->nama_perusahaan); $i++)
                    {
                        $query->orWhere('customer.nama_perusahaan', '=', request()->nama_perusahaan[$i]);
                    }
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa != null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa])
                        ->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa == null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa]);
                }
                if (request()->tgl_mulai_sewa == null && request()->tgl_selesai_sewa != null)
                {
                    $query->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->status_pkp != null)
                {
                    $query->where('sewa.status_pkp', '=', request()->status_pkp);
                }
            })
            ->where('sewa.status_transaksi', 1)
            ->orderBy('sewa.id', 'desc')
            ->get();

        foreach ($sewa as $s)
        {
            Date::setLocale('id');
            $tgl_selesai_sewa = new DateTime($s->tgl_selesai_sewa);
            $tgl_sekarang = new DateTime();
            $interval = $tgl_sekarang->diff($tgl_selesai_sewa);
            $s->sisa_hari = $interval->format('%r%a');

            $s->tgl_mulai_sewa = Date::parse($s->tgl_mulai_sewa)->format('d F Y');
            $s->tgl_selesai_sewa = Date::parse($s->tgl_selesai_sewa)->format('d F Y');

            if ($s->status_pkp == 1)
            {
                $s->ppn = $s->subtotal * 11 / 100;
                $s->status_pkp_text = 'Perusahaan';
            }
            else
            {
                $s->ppn = 0;
                $s->status_pkp_text = 'Toko';
            }

            $s->total_pembayaran = $s->subtotal + $s->biaya_pengiriman + $s->ppn - $s->diskon - $s->pph_23;

            $s->total_pembayaran = 'Rp. ' . number_format($s->total_pembayaran);
        }

        return DataTables::of($sewa)
        ->addIndexColumn()
        ->addColumn('no_transaksi', function ($sewa) {
            $html = '<button type="button" class="btn btn-link btn-detail" data-id="' . $sewa->id . '">' . $sewa->no_transaksi . '</button>';
            return $html;
        })
        ->rawColumns(['no_transaksi'])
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
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
