<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PengirimanExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengirimanJasaModel;
use Maatwebsite\Excel\Facades\Excel;

class PengirimanJasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PengirimanJasaModel::with('jasa')->latest();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        $title = "Pengiriman Jasa";
        return view('admin.pengiriman.jasa.index', compact('pengiriman','title'));
    }

    public function export(Request $request)
    {
        $query = PengirimanJasaModel::query();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        return Excel::download(new PengirimanExport($pengiriman), 'Pengiriman Jasa.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengiriman.jasa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jasa_id' => 'required|exists:jasa,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'required|string|unique:pengiriman_jasa,nomor_resi',
        ]);

        PengirimanJasaModel::create($request->all());

        return redirect()->route('admin.pengiriman.jasa.index')->with('success', 'Data pengiriman jasa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengirimanJasa = PengirimanJasaModel::findOrFail($id);
        return view('admin.pengiriman.jasa.show', compact('pengirimanJasa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengirimanJasa = PengirimanJasaModel::findOrFail($id);
        return view('admin.pengiriman.jasa.edit', compact('pengirimanJasa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jasa_id' => 'required|exists:jasa,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'required|string|unique:pengiriman_jasa,nomor_resi,' . $id,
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

        $pengirimanJasa = PengirimanJasaModel::findOrFail($id);
        $pengirimanJasa->nama_kurir = $request->nama_kurir;
        $pengirimanJasa->nomor_resi = $request->nomor_resi;
        $pengirimanJasa->status_pengiriman = $request->status_pengiriman;
        $pengirimanJasa->tanggal_pengiriman = $request->tanggal_pengiriman;
        $pengirimanJasa->berat = $request->berat;
        $pengirimanJasa->jumlah_koli = $request->jumlah_koli;
        $pengirimanJasa->estimasi_perkiraan = $request->estimasi_perkiraan;
        $pengirimanJasa->harga = $request->harga;
        $pengirimanJasa->jumlah_hari = $request->jumlah_hari;
        $pengirimanJasa->lokasi_tujuan = $request->lokasi_tujuan;
        $pengirimanJasa->provinsi_tujuan = $request->provinsi_tujuan;
        $pengirimanJasa->keterangan = $request->keterangan;
        $pengirimanJasa->save();

        return redirect()->route('pengiriman.jasa.index')->with('success', 'Data pengiriman jasa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengirimanJasa = PengirimanJasaModel::findOrFail($id);
        $pengirimanJasa->delete();

        return redirect()->route('admin.pengiriman.jasa.index')->with('success', 'Data pengiriman jasa berhasil dihapus.');
    }
}
