<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupItemReimburseModel;
use App\Models\ReimburseModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class RequestReimburseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Request Reimburse';
        $reimburses = ReimburseModel::where('user_id', Auth::user()->id)->get();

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


        return view('admin.reimburse.request_reimburse.index', compact('title', 'reimburses'));
    }

    // public function data()
    // {
    //     $users_id = Auth::user()->id;
    //     $reimburse = ReimburseModel::where('users_id', $users_id)->get();

    //     foreach ($reimburse as $r)
    //     {
    //         $r->total_nominal = 'Rp. ' . number_format($r->total_nominal, 0, ',', '.');
    //     }

    //     return DataTables::of($reimburse)
    //     ->addIndexColumn()
    //     ->addColumn('Aksi', function ($reimburse){
    //         return '
    //         <button type="button" class="btn btn-sm btn-primary" id="modal-update" data-id="'.$reimburse->id.'"> Edit </button>
    //         <a href="'. route('request-reimburse.show', $reimburse->id) .'" class="btn btn-sm btn-success" target="_blank"> Edit Keterangan </a>';
    //         // <button type="button" class="btn btn-sm btn-danger" id="modal-hapus" data-id="'.$reimburse->id.'"> Hapus </button>
    //     })
    //     ->rawColumns(['Aksi'])
    //     ->make(true);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = 'Request Reimburse Baru';
        return view('admin.reimburse.request_reimburse.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'perihal' => 'required',
            'users_id' => 'required',
            'nominal.*' => 'required',
            'keterangan.*' => 'required',
            'tgl_kegiatan.*' => 'required',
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
            $reimburse = new ReimburseModel();
            $reimburse->users_id = Auth::user()->id;
            $reimburse->perihal = $request->perihal;
            $reimburse->save();

            if ($request->keterangan != null)
            {
                for ($i = 0; $i < count($request->keterangan); $i++)
                {
                    $group_item_reimburse = new GroupItemReimburseModel();
                    $group_item_reimburse->reimburse_id = $reimburse->id;
                    $group_item_reimburse->nominal = $request->nominal[$i];
                    $group_item_reimburse->keterangan = $request->keterangan[$i];
                    $group_item_reimburse->tgl_kegiatan = $request->tgl_kegiatan[$i];
                    $group_item_reimburse->save();

                    // Foto ON HOLD
                    // $foto = $reimburse->id . '_' . $request->keterangan[$i] . '.' . $request->foto_reimburse[$i]->getClientOriginalExtension();
                    // Storage::disk('foto_reimburse')->put($foto, file_get_contents((request()->file('foto_reimburse_'.))));

                    // $group_item_reimburse->foto = $foto;
                    $group_item_reimburse->save();
                }
            }
        }

        catch (\Throwable $e) {

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
            // $request_reimburse = ReimburseModel::findOrFail($id);

            // return redirect(Storage::url($request_reimburse->bukti));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $title = 'Edit Request Reimburse';
        return view('admin.reimburse.request_reimburse.edit', compact('title', 'id'));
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
