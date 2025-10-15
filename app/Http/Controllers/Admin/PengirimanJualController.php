<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PengirimanExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengirimanJualModel;
use Illuminate\Validation\Rules\Exists;
use Maatwebsite\Excel\Facades\Excel;

class PengirimanJualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
    {
        $query = PengirimanJualModel::with('jual')->latest();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        $title = "Pengiriman Jual";
        return view('admin.pengiriman.jual.index', compact('pengiriman','title'));
    }

    public function export(Request $request)
    {
        $query = PengirimanJualModel::query();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        return Excel::download(new PengirimanExport($pengiriman), 'Pengiriman Jual.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengiriman.jual.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jual_id' => 'required|exists:jual,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'required|string|unique:pengiriman_jual,nomor_resi'

        ]);

        PengirimanJualModel::create($request->all());
        return redirect()->route('admin.pengiriman.jual.index')->with('success', 'Data pengiriman jual berhasil ditambahkan.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengirimanJual = PengirimanJualModel::findOrFail($id);
        return view('admin.pengiriman.jual.show', compact('pengirimanJual'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengirimanJual = PengirimanJualModel::findOrFail($id);
        $title = 'Edit Pengiriman';
        return view('admin.pengiriman.jual.edit', compact('pengirimanJual','title'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jual_id' => 'required|exists:jual,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'required|string|unique:pengiriman_jual,nomor_resi,' . $id,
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

        $pengirimanJual = PengirimanJualModel::findOrFail($id);
        $pengirimanJual->nama_kurir = $request->nama_kurir;
        $pengirimanJual->nomor_resi = $request->nomor_resi;
        $pengirimanJual->status_pengiriman = $request->status_pengiriman;
        $pengirimanJual->tanggal_pengiriman = $request->tanggal_pengiriman;
        $pengirimanJual->berat = $request->berat;
        $pengirimanJual->jumlah_koli = $request->jumlah_koli;
        $pengirimanJual->estimasi_perkiraan = $request->estimasi_perkiraan;
        $pengirimanJual->harga = $request->harga;
        $pengirimanJual->jumlah_hari = $request->jumlah_hari;
        $pengirimanJual->lokasi_tujuan = $request->lokasi_tujuan;
        $pengirimanJual->provinsi_tujuan = $request->provinsi_tujuan;
        $pengirimanJual->keterangan = $request->keterangan;
        $pengirimanJual->save();

        return redirect()->route('pengiriman.jual.index')->with('success', 'Data pengiriman jual berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengirimanJual = PengirimanJualModel::findOrFail($id);
        $pengirimanJual->delete();
        return redirect()->route('admin.pengiriman.jual.index')->with('success', 'Data pengiriman jual berhasil dihapus.');
    }
}
