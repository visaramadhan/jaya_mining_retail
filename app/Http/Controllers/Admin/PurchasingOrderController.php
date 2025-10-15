<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PurchasingOrderExport;
use App\Http\Controllers\Controller;
use App\Models\GroupCatatanPurchasingModel;
use App\Models\GroupItemPurchasingOrderModel;
use App\Models\GroupKetentuanPurchasingModel;
use App\Models\PurchasingOrderModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class PurchasingOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $title = 'Purchasing Order';
        return view('admin.purchasing_order.index', compact('title'));
    }

    public function data()
    {
        Date::setLocale('id');

        $purchasing_order = PurchasingOrderModel::leftJoin('users as users_created_by', 'users_created_by.id', 'purchasing_order.created_by')
            ->leftJoin('users as users_updated_by', 'users_updated_by.id', 'purchasing_order.updated_by')
            ->select('purchasing_order.*', 'users_created_by.name as created_by', 'users_updated_by.name as updated_by')
            ->get();

        if ($purchasing_order->isNotEmpty()) {
            foreach ($purchasing_order as $po)
            {
                $po->nama_vendor = $po->vendor->nama;
                $po->tgl_po = Date::parse($po->tgl_po)->format('d F Y');
                $po->tgl_pengiriman = Date::parse($po->tgl_pengiriman)->format('d F Y');

                $ongkir = $po->group_item_purchasing_order->sum('ongkir');
                $rebate = $po->group_item_purchasing_order->sum('rebate');
                $ppn = $po->group_item_purchasing_order->sum('ppn');

                $total = $po->total + $ppn + $ongkir - $rebate;
                $sisa = $total - $po->jumlah_dibayar;

                $po->sisa = 'Rp. ' . number_format($sisa, 0, ',', '.');
                $po->jumlah_dibayar = 'Rp. ' . number_format($po->jumlah_dibayar, 0, ',', '.');
                $po->total = 'Rp. ' . number_format($total, 0, ',', '.');
            }
        }

        return DataTables::of($purchasing_order)
        ->addIndexColumn()
        ->addColumn('Aksi', function($purchasing_order) {
            $html = '
                    <a href="'.route('purchasing-order.edit', $purchasing_order->id).'"
                        class="btn btn-sm btn-primary my-2"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </a>
                    <a href="'.route('purchasing-order.show', $purchasing_order->id).'"
                        class="btn btn-sm btn-danger my-2"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                    </a>';

            return $html;
        })
        ->addColumn('status_po', function($purchasing_order) {
            if($purchasing_order->status_po == 'menunggu approval') {
                $html = '
                    <span class="badge bg-warning">Menunggu Approval</span>
                ';
            }
            if($purchasing_order->status_po == 'approved') {
                $html = '
                    <span class="badge bg-success">Approved</span>
                ';
            }
            if($purchasing_order->status_po == 'selesai') {
                $html = '
                    <span class="badge bg-success">Selesai</span>
                ';
            }
            if($purchasing_order->status_po == 'declined') {
                $html = '
                    <span class="badge bg-danger">Declined</span>
                ';
            }
            if($purchasing_order->status_po == 'cancelled') {
                $html = '
                    <span class="badge bg-danger">Cancelled</span>
                ';
            }
            return $html;
        })
        ->rawColumns(['Aksi', 'status_po'])
        ->make(true);
    }

    public function export()
    {
        //
        $purchasing_orders = PurchasingOrderModel::get();
        return Excel::download(new PurchasingOrderExport($purchasing_orders), 'Purchasing Order.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = 'Purchasing Order';
        return view('admin.purchasing_order.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'supplier' => 'required',
            'alamat_supplier' => 'required',
            'tgl_po' => 'required',
            'batas_waktu_pengiriman' => 'required',
            'nama_barang_jasa.*' => 'required',
            'unit.*' => 'required',
            'qty.*' => 'required',
            'harga_satuan.*' => 'required',
        ]);

        if ($validator->fails()) {
            $html = '';
            foreach ($validator->errors()->all() as $key => $failure) {
                if ($key == array_key_last($validator->errors()->all())) {
                    $html .= $failure;
                } else {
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
            // dd($request->all());
            $purchasing_order = new PurchasingOrderModel();
            $purchasing_order->supplier = $request->supplier;
            $purchasing_order->alamat_supplier = $request->alamat_supplier;
            $purchasing_order->tgl_po = $request->tgl_po;
            $purchasing_order->batas_waktu_pengiriman = $request->batas_waktu_pengiriman;
            $purchasing_order->referensi = $request->referensi;
            $purchasing_order->created_by = Auth::user()->id;
            $purchasing_order->total = 0;
            $purchasing_order->save();

            for ($i = 0; $i < count($request->nama_barang_jasa); $i++)
            {
                //
                $harga_satuan = str_replace('.', '', $request->harga_satuan[$i]);
                $group_item_purchasing_order = new GroupItemPurchasingOrderModel();
                $group_item_purchasing_order->purchasing_order_id = $purchasing_order->id;
                $group_item_purchasing_order->urutan = $i + 1;
                $group_item_purchasing_order->nama_barang_jasa = $request->nama_barang_jasa[$i];
                $group_item_purchasing_order->unit = $request->unit[$i];
                $group_item_purchasing_order->qty = $request->qty[$i];
                $group_item_purchasing_order->harga_satuan = $harga_satuan;
                $group_item_purchasing_order->jumlah = $request->qty[$i] * $harga_satuan;
                $group_item_purchasing_order->save();
            }

            if ($request->catatan != null)
            {
                for ($i = 0; $i < count($request->catatan); $i++)
                {
                    //
                    $group_catatan_purchasing = new GroupCatatanPurchasingModel();
                    $group_catatan_purchasing->purchasing_order_id = $purchasing_order->id;
                    $group_catatan_purchasing->urutan = $i + 1;
                    $group_catatan_purchasing->catatan = $request->catatan[$i];
                    $group_catatan_purchasing->save();
                }
            }

            if ($request->ketentuan != null)
            {
                for ($i = 0; $i < count($request->ketentuan); $i++)
                {
                    //
                    $group_ketentuan_purchasing = new GroupKetentuanPurchasingModel();
                    $group_ketentuan_purchasing->purchasing_order_id = $purchasing_order->id;
                    $group_ketentuan_purchasing->urutan = $i + 1;
                    $group_ketentuan_purchasing->ketentuan = $request->ketentuan[$i];
                    $group_ketentuan_purchasing->save();
                }
            }

            // Jumlah
            $total = GroupItemPurchasingOrderModel::where('purchasing_order_id', $purchasing_order->id)->sum('jumlah');
            $purchasing_order->total = $total;
            $purchasing_order->save();

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Purchasing Order ID:' . $purchasing_order->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Purchasing Order Berhasil Ditambah',
                'redirect' => route('purchasing-order.index'),
            ]);
        }

        catch (\Throwable $e)
        {
            //
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Purchasing Order: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Purchasing Order Gagal Ditambah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $purchasing_order = PurchasingOrderModel::where('id', $id)->first();

        if ($purchasing_order) {
            $group_item_purchasing_order = GroupItemPurchasingOrderModel::where('purchasing_order_id', $id)->get();
            $group_catatan_purchasing_order = GroupCatatanPurchasingModel::where('purchasing_order_id', $id)->get();
            $group_ketentuan_purchasing_order = GroupKetentuanPurchasingModel::where('purchasing_order_id', $id)->get();

            Date::setLocale('id');

            $purchasing_order->tgl_po = Date::parse($purchasing_order->tgl_po)->format('d F Y');
            $purchasing_order->batas_waktu_pengiriman = Date::parse($purchasing_order->batas_waktu_pengiriman)->format('d F Y');

            $title = $purchasing_order->no_po . ' - ' . $purchasing_order->vendor->nama_vendor;

            $pdf = PDF::loadView('admin.purchasing_order.cetak_po', compact('id', 'purchasing_order', 'group_item_purchasing_order', 'group_catatan_purchasing_order', 'group_ketentuan_purchasing_order', 'title'));
            return $pdf->stream($title.'.pdf');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $purchasing_order = PurchasingOrderModel::findOrFail($id);
        $group_item_purchasing_order = GroupItemPurchasingOrderModel::where('purchasing_order_id', $id)->get();
        $group_catatan_purchasing_order = GroupCatatanPurchasingModel::where('purchasing_order_id', $id)->get();
        $group_ketentuan_purchasing_order = GroupKetentuanPurchasingModel::where('purchasing_order_id', $id)->get();

        $title = 'Edit Purchasing Order - ' . $purchasing_order->no_po;

        return view('admin.purchasing_order.edit', compact('title', 'id', 'purchasing_order', 'group_item_purchasing_order', 'group_catatan_purchasing_order', 'group_ketentuan_purchasing_order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'supplier' => 'required',
            'alamat_supplier' => 'required',
            'tgl_po' => 'required',
            'batas_waktu_pengiriman' => 'required',
            'nama_barang_jasa.*' => 'required',
            'unit.*' => 'required',
            'qty.*' => 'required',
            'harga_satuan.*' => 'required',
        ]);

        if ($validator->fails()) {
            $html = '';
            foreach ($validator->errors()->all() as $key => $failure) {
                if ($key == array_key_last($validator->errors()->all())) {
                    $html .= $failure;
                } else {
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
            // dd($request->all());
            $purchasing_order = PurchasingOrderModel::findOrFail($id);
            $purchasing_order->supplier = $request->supplier;
            $purchasing_order->alamat_supplier = $request->alamat_supplier;
            $purchasing_order->tgl_po = $request->tgl_po;
            $purchasing_order->batas_waktu_pengiriman = $request->batas_waktu_pengiriman;
            $purchasing_order->referensi = $request->referensi;
            $purchasing_order->created_by = Auth::user()->id;
            $purchasing_order->total = 0;
            $purchasing_order->save();

            // Cek Item Purchasing Order ada yang dihapus atau tidak
            $group_item_purchasing_order_id = GroupItemPurchasingOrderModel::where('purchasing_order_id', $purchasing_order->id)->get()->pluck('id');
            $collect_item_purchasing_order = collect($request->group_item_purchasing_order_id);
            $delete_item = $group_item_purchasing_order_id->diff($collect_item_purchasing_order);

            if ($delete_item->count() > 0)
            {
                foreach ($delete_item as $item)
                {
                    GroupItemPurchasingOrderModel::findOrFail($item)->delete();
                }
            }

            for ($i = 0; $i < count($request->nama_barang_jasa); $i++)
            {
                //
                $harga_satuan = str_replace('.', '', $request->harga_satuan[$i]);

                if ($request->group_item_purchasing_order_id[$i] == null)
                {
                    $group_item_purchasing_order = new GroupItemPurchasingOrderModel();
                }
                else
                {
                    $group_item_purchasing_order = GroupItemPurchasingOrderModel::findOrFail($request->group_item_purchasing_order_id[$i]);
                }

                $group_item_purchasing_order->purchasing_order_id = $purchasing_order->id;
                $group_item_purchasing_order->urutan = $i + 1;
                $group_item_purchasing_order->nama_barang_jasa = $request->nama_barang_jasa[$i];
                $group_item_purchasing_order->unit = $request->unit[$i];
                $group_item_purchasing_order->qty = $request->qty[$i];
                $group_item_purchasing_order->harga_satuan = $harga_satuan;
                $group_item_purchasing_order->jumlah = $request->qty[$i] * $harga_satuan;
                $group_item_purchasing_order->save();
            }

            // Cek Catatan Purchasing Order ada yang dihapus atau tidak
            $group_catatan_purchasing_order_id = GroupCatatanPurchasingModel::where('purchasing_order_id', $purchasing_order->id)->get()->pluck('id');
            $collect_catatan_purchasing_order = collect($request->group_catatan_purchasing_order_id);
            $delete_catatan = $group_catatan_purchasing_order_id->diff($collect_catatan_purchasing_order);

            if ($delete_catatan->count() > 0)
            {
                foreach ($delete_catatan as $catatan)
                {
                    GroupCatatanPurchasingModel::findOrFail($catatan)->delete();
                }
            }

            if ($request->catatan != null)
            {
                for ($i = 0; $i < count($request->catatan); $i++)
                {
                    //
                    if ($request->group_catatan_purchasing_order_id[$i] == null)
                    {
                        $group_catatan_purchasing = new GroupCatatanPurchasingModel();
                    }
                    else
                    {
                        $group_catatan_purchasing = GroupCatatanPurchasingModel::findOrFail($request->group_catatan_purchasing_order_id[$i]);
                    }
                    $group_catatan_purchasing->purchasing_order_id = $purchasing_order->id;
                    $group_catatan_purchasing->urutan = $i + 1;
                    $group_catatan_purchasing->catatan = $request->catatan[$i];
                    $group_catatan_purchasing->save();
                }
            }

            // Cek Ketentuan Purchasing Order ada yang dihapus atau tidak
            $group_ketentuan_purchasing_order_id = GroupKetentuanPurchasingModel::where('purchasing_order_id', $purchasing_order->id)->get()->pluck('id');
            $collect_ketentuan_purchasing_order = collect($request->group_ketentuan_purchasing_order_id);
            $delete_ketentuan = $group_ketentuan_purchasing_order_id->diff($collect_ketentuan_purchasing_order);

            if ($delete_ketentuan->count() > 0)
            {
                foreach ($delete_ketentuan as $ketentuan)
                {
                    GroupKetentuanPurchasingModel::findOrFail($ketentuan)->delete();
                }
            }

            if ($request->ketentuan != null)
            {
                for ($i = 0; $i < count($request->ketentuan); $i++)
                {
                    //
                    if ($request->group_ketentuan_purchasing_order_id[$i] == null)
                    {
                        $group_ketentuan_purchasing = new GroupKetentuanPurchasingModel();
                    }
                    else
                    {
                        $group_ketentuan_purchasing = GroupKetentuanPurchasingModel::findOrFail($request->group_ketentuan_purchasing_order_id[$i]);
                    }
                    $group_ketentuan_purchasing->purchasing_order_id = $purchasing_order->id;
                    $group_ketentuan_purchasing->urutan = $i + 1;
                    $group_ketentuan_purchasing->ketentuan = $request->ketentuan[$i];
                    $group_ketentuan_purchasing->save();
                }
            }

            // Jumlah
            $total = GroupItemPurchasingOrderModel::where('purchasing_order_id', $purchasing_order->id)->sum('jumlah');
            $purchasing_order->total = $total;
            $purchasing_order->save();

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Purchasing Order ID:' . $purchasing_order->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Purchasing Order Berhasil Diubah',
                'redirect' => route('purchasing-order.index'),
            ]);
        }

        catch (\Throwable $e)
        {
            //
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Purchasing Order (ID: '. $id . ') : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Purchasing Order Gagal Diupdate, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
