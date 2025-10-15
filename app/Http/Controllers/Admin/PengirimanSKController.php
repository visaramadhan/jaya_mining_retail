<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PengirimanExport;
use Illuminate\Http\Request;
use App\Models\PengirimanSKModel;
use App\Http\Controllers\Controller;
use App\Models\ServiceKalibrasiModel;
use Maatwebsite\Excel\Facades\Excel;

class PengirimanSKController extends Controller
{
    public function index(Request $request)
    {
        $query = PengirimanSKModel::with('service_kalibrasi')->latest();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        $title = "Pengiriman Jasa";
        return view('admin.pengiriman.service_kalibrasi.index', compact('pengiriman','title'));
    }

    public function export(Request $request)
    {
        $query = PengirimanSKModel::query();

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pengiriman', [$request->from, $request->to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('tanggal_pengiriman', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('tanggal_pengiriman', '<=', $request->to);
        }

        $pengiriman = $query->get();

        return Excel::download(new PengirimanExport($pengiriman), 'Pengiriman Service Kalibrasi.xlsx');
    }

    public function create()
    {
        $serviceKalibrasi = ServiceKalibrasiModel::all();
        return view('pengirimansk.create', compact('serviceKalibrasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_kalibrasi_id' => 'required|exists:service_kalibrasi,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'nullable|string|max:255',
        ]);

        PengirimanSKModel::create($request->all());

        return redirect()->route('pengirimansk.index')->with('success', 'Data pengiriman berhasil disimpan.');
    }

    public function show($id)
    {
        $pengirimansk = PengirimanSKModel::with(['service_kalibrasi', 'item_pengiriman_sk'])->findOrFail($id);
        return view('pengirimansk.show', compact('pengiriman'));
    }

    public function edit($id)
    {
        $title = 'Edit Pengiriman Service Kalibrasi';
        $pengirimansk = PengirimanSKModel::findOrFail($id);
        $serviceKalibrasi = ServiceKalibrasiModel::all();
        return view('admin.pengiriman.service_kalibrasi.edit', compact('pengirimansk', 'serviceKalibrasi', 'title'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'service_kalibrasi_id' => 'required|exists:service_kalibrasi,id',
            'nama_kurir' => 'required|string|max:255',
            'nomor_resi' => 'required|string|unique:pengiriman_service_kalibrasi,nomor_resi,' . $id,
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

        $pengirimanSK = PengirimanSKModel::findOrFail($id);
        $pengirimanSK->nama_kurir = $request->nama_kurir;
        $pengirimanSK->nomor_resi = $request->nomor_resi;
        $pengirimanSK->status_pengiriman = $request->status_pengiriman;
        $pengirimanSK->tanggal_pengiriman = $request->tanggal_pengiriman;
        $pengirimanSK->berat = $request->berat;
        $pengirimanSK->jumlah_koli = $request->jumlah_koli;
        $pengirimanSK->estimasi_perkiraan = $request->estimasi_perkiraan;
        $pengirimanSK->harga = $request->harga;
        $pengirimanSK->jumlah_hari = $request->jumlah_hari;
        $pengirimanSK->lokasi_tujuan = $request->lokasi_tujuan;
        $pengirimanSK->provinsi_tujuan = $request->provinsi_tujuan;
        $pengirimanSK->keterangan = $request->keterangan;
        $pengirimanSK->save();

        return redirect()->route('pengiriman.service-kalibrasi.index')->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengirimansk = PengirimanSKModel::findOrFail($id);
        $pengirimansk->delete();

        return redirect()->route('pengirimansk.index')->with('success', 'Data pengiriman berhasil dihapus.');
    }
}
