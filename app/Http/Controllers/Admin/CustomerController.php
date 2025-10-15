<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CustomerExport;
use App\Http\Controllers\Controller;
use App\Models\CustomerModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Customer';
        return view('admin.customer.index', compact('title')); //
    }

    public function data()
    {
        $customer = CustomerModel::where('status_aktif', 1)
            ->get();

        return DataTables::of($customer)
        ->addIndexColumn()
        // ->addColumn('nama_customer', function($customer) {
        //     return '<a href="'. route('detail-customer.show', $customer->id) .'"> '. $customer->nama_customer .' </a>';
        // })
        ->addColumn('nama_customer', function($customer) {
            return '
                <a href="'. route('customer.show', $customer->id) .'">
                    <span class="text-truncate"> '. $customer->nama_customer .' </span>
                </a>
            ';
        })
        ->addColumn('Aksi', function ($customer){
            return '
                <a href="' . route('customer.edit', $customer->id) . '"
                    class="btn btn-sm btn-primary my-2" data-id="' . $customer->id . '"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                </a>
                <button class="btn btn-sm btn-danger btn-delete my-2" data-id="' . $customer->id . '"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                    <i class="link-icon" height="19" width="19" data-feather="trash"></i>
                </button>
            ';
        })
        // ->rawColumns(['Aksi', 'nama_customer'])
        ->rawColumns(['Aksi', 'nama_customer'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = 'Tambah Customer';
        return view('admin.customer.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'nullable',
            'tgl_lahir' => 'required',
            'alamat_customer' => 'nullable',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'nullable|numeric',
            'nama_perusahaan' => 'nullable',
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

        if ($request->tipe_identitas != null && $request->no_identitas != null)
        {
            // Cek Customer
            $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

            if ($cek_customer != null)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tipe dan No Identitas yang sama sudah terdaftar!',
                ]);
            }
        }

        $customer = new CustomerModel();
        $customer->tipe_identitas = $request->tipe_identitas;
        $customer->no_identitas = $request->no_identitas;
        $customer->nama_customer = $request->nama_customer;
        $customer->tgl_lahir = $request->tgl_lahir;
        $customer->alamat_customer = $request->alamat_customer;
        $customer->email_customer = $request->email_customer;
        $customer->no_hp_customer = $request->no_hp_customer;
        $customer->nama_perusahaan = $request->nama_perusahaan;
        $customer->grade_customer = $request->grade_customer;
        $customer->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data Customer Berhasil Ditambahkan!',
        ]);
    }

    /**
     * Display the specified resource.
     */

    public function export()
    {
        $customer = CustomerModel::where('status_aktif', 1)
            ->get();

        return Excel::download(new CustomerExport($customer), 'Data Customer.xlsx');
    }

    public function show(string $id)
    {
        //
        $customer = CustomerModel::find($id);
        $title = 'Detail Customer';
        return view('admin.customer.show', compact('title', 'customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $customer = CustomerModel::find($id);
        $title = 'Edit Customer';
        return view('admin.customer.edit', compact('title', 'customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'required',
            'tgl_lahir' => 'required',
            'alamat_customer' => 'required',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'required|numeric',
            'nama_perusahaan' => 'nullable',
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
            $customer = CustomerModel::find($id);

            if ($request->no_identitas != null || $request->no_identitas != '')
            {
                if ($customer->no_identitas != $request->no_identitas)
                {
                    $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

                    if ($cek_customer != null)
                    {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Tipe dan No Identitas yang sama sudah terdaftar!',
                        ]);
                    }
                }
            }

            $customer->tipe_identitas = $request->tipe_identitas;
            $customer->no_identitas = $request->no_identitas;
            $customer->nama_customer = $request->nama_customer;
            $customer->tgl_lahir = $request->tgl_lahir;
            $customer->alamat_customer = $request->alamat_customer;
            $customer->email_customer = $request->email_customer;
            $customer->no_hp_customer = $request->no_hp_customer;
            $customer->nama_perusahaan = $request->nama_perusahaan;
            $customer->grade_customer = $request->grade_customer;
            $customer->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Customer: ' . $customer->nama_customer . ' ID: ' . $customer->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Customer ' . $customer->nama_customer  . ' ID: ' . $customer->id);

            return response()->json([
                'status' => 'success',
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Customer: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Customer Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $customer = CustomerModel::find($id);
        $customer->status_aktif = 0;
        $customer->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data Customer Berhasil Dihapus!',
        ]);
    }
}
