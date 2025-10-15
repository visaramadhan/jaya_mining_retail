<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DivisiModel;
use App\Models\KodeRfpReimburseModel;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index()
    {
        //
        $title = 'Divisi';
        $divisis = DivisiModel::get();

        // foreach ($divisis as $divisi) {
        //     $kode_rfp_reimburse = KodeRfpReimburseModel::find($divisi->id);
        //     dd($divisi->kode_rfp_reimburse);
        // }

        return view('admin.kelola_divisi.index', [
            'title' => $title,
            'divisis' => $divisis,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = 'Divisi';

        return view('admin.kelola_divisi.create', [
            'title' => $title,
        ]);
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
        $title = 'Edit Divisi';

        return view('admin.kelola_divisi.edit', [
            'title' => $title,
            'id' => $id,
        ]);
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
