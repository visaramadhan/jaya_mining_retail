<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PengirimanExport;
use App\Models\SewaModel;
use Illuminate\Http\Request;
use App\Models\PengirimanSewaModel;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class PengirimanSewaController extends Controller
{
    public function index(Request $request)
    {

        $query = PengirimanSewaModel::with('sewa')->latest();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        $title = 'Pengiriman Sewa';

        return view('admin.pengiriman.sewa.index', compact('pengiriman', 'title'));
    }

    public function export(Request $request)
    {
        $query = PengirimanSewaModel::query();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        return Excel::download(new PengirimanExport($pengiriman), 'Pengiriman Sewa.xlsx');
    }

    public function create()
    {
        $sewa = SewaModel::all();
        return view('admin.pengiriman.sewa.index', compact('sewa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sewa_id' => 'required|exists:sewa,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'nullable|string|max:255',
            'status_pengiriman' => 'required',
            'created_at' => 'required',
            'update_at' => 'required'
        ]);

        PengirimanSewaModel::create($request->all());

        return redirect()->route('admin.pengiriman-sewa.index')
            ->with('success', 'Pengiriman sewa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pengiriman = PengirimanSewaModel::with(['sewa', 'item_pengiriman_sewa'])->findOrFail($id);
        return view('admin.pengiriman.sewa.show', compact('pengiriman'));
    }

    public function edit($id)
    {
        $pengiriman = PengirimanSewaModel::findOrFail($id);
        $sewa = SewaModel::all();
        $title = 'Edit Pengiriman Sewa';
        return view('admin.pengiriman.sewa.edit', compact('pengiriman', 'sewa', 'title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'sewa_id' => 'required|exists:sewa,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'required|string|unique:pengiriman_sewa,nomor_resi,' . $id,
            'status_pengiriman' => 'required|in:0,1,2,3,4,5,6,7',
            'tanggal_pengiriman' => 'required|date',
            'berat' => 'required|numeric',
            'jumlah_koli' => 'required|integer',
            'estimasi_perkiraan' => 'required|integer',
            'harga' => 'required|numeric',
            'jumlah_hari' => 'required|integer',
            'lokasi_tujuan' => 'required|string|max:255',
            'provinsi_tujuan' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $pengirimanSewa = PengirimanSewaModel::findOrFail($id);
        $pengirimanSewa->nama_kurir = $request->nama_kurir;
        $pengirimanSewa->nomor_resi = $request->nomor_resi;
        $pengirimanSewa->status_pengiriman = $request->status_pengiriman;
        $pengirimanSewa->tanggal_pengiriman = $request->tanggal_pengiriman;
        $pengirimanSewa->berat = $request->berat;
        $pengirimanSewa->jumlah_koli = $request->jumlah_koli;
        $pengirimanSewa->estimasi_perkiraan = $request->estimasi_perkiraan;
        $pengirimanSewa->harga = $request->harga;
        $pengirimanSewa->jumlah_hari = $request->jumlah_hari;
        $pengirimanSewa->lokasi_tujuan = $request->lokasi_tujuan;
        $pengirimanSewa->provinsi_tujuan = $request->provinsi_tujuan;
        $pengirimanSewa->keterangan = $request->keterangan;
        $pengirimanSewa->save();

        return redirect()->route('pengiriman.sewa.index')
            ->with('success', 'Pengiriman sewa berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $pengiriman = PengirimanSewaModel::findOrFail($id);
        $pengiriman->delete();

        return redirect()->route('admin.pengiriman-sewa.index')
            ->with('success', 'Pengiriman sewa berhasil dihapus.');
    }
}
