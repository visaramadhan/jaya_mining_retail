<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Reimburse\ExportAll;
use App\Http\Controllers\Controller;
use App\Models\ReimburseModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DaftarReimburseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Daftar Reimburse';

        $reimburses = ReimburseModel::get();

        foreach ($reimburses as $reimburse) {
            if ($reimburse->reimburse_transport == 0) {
                if ($reimburse->status_pkp == 1) {
                    $reimburse->kode_rfp_reimburse = $reimburse->kodeRfpReimburse->kode_rfp_pkp;
                } else {
                    $reimburse->kode_rfp_reimburse = $reimburse->kodeRfpReimburse->kode_rfp_non_pkp;
                }
                $tgl_reimburse = Carbon::parse($reimburse->tgl_reimburse)->format('Ymd');
                $nomor_reimburse = str_pad($reimburse->nomor, 4, '0', STR_PAD_LEFT);
                $reimburse->no_reimburse = $reimburse->kode_rfp_reimburse . '-' . $nomor_reimburse . $tgl_reimburse;
            }
            else {
                $reimburse->no_reimburse = 'Reimburse Transport';
            }

        }


        return view('admin.reimburse.daftar_reimburse.index', compact('title', 'reimburses'));
    }

    public function export()
    {
        return Excel::download(new ExportAll, 'Daftar Reimburse.xlsx');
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
        $title = 'Edit Reimburse';
        return view('admin.reimburse.daftar_reimburse.edit', compact('title', 'id'));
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
