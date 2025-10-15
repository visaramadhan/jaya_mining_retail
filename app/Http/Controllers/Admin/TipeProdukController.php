<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeProdukModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Spatie\PdfToImage\Pdf as PdfImage;
use Yajra\DataTables\DataTables;

class TipeProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Tipe Produk';
        return view('admin.pembelian_aset.tipe_produk.index', compact('title'));
    }

    public function data()
    {
        $tipe_produk = TipeProdukModel::leftJoin('alat_produk', 'tipe_produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'tipe_produk.brand_produk_id', '=', 'brand_produk.id')
            ->select('tipe_produk.*', 'alat_produk.alat as alat', 'brand_produk.brand as brand')
            ->get();

        return DataTables::of($tipe_produk)
            ->addIndexColumn()
            ->addColumn('aksi', function ($tipe_produk){
                $html = '
                    <button type="button" class="btn btn-sm btn-primary btn-edit"
                        data-id="'.$tipe_produk->id.'"  data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </button>
                ';

                if ($tipe_produk->brosur != null)
                {
                    $html .= '
                    <a href="'.route('tipe-produk.show', $tipe_produk->id).'" target="_blank" class="btn btn-sm btn-danger"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Brosur">
                        <i class="link-icon" height="19" width="19" data-feather="clipboard"></i>
                    </a>
                    ';
                }
                else
                {
                    $html .= '
                    <button type="button" class="btn btn-sm btn-danger"
                        data-bs-toggle="tooltip" data-bs-placement="top" disabled title="Brosur">
                        <i class="link-icon" height="19" width="19" data-feather="clipboard"></i>
                    </button>
                    ';
                }

                return $html;
            })
            ->rawColumns(['aksi'])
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

        $validator = Validator::make($request->all(), [
            'alat_produk_id' => 'required',
            'brand_produk_id' => 'required',
            'tipe' => 'required',
            'brosur' => 'file|mimes:pdf|nullable'
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        DB::beginTransaction();

        try {

            // Cek Tipe Produk
            $cek_tipe_produk = TipeProdukModel::where('alat_produk_id', $request->alat_produk_id)
                ->where('brand_produk_id', $request->brand_produk_id)
                ->where('tipe', $request->tipe)
                ->first();

            if ($cek_tipe_produk) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tipe Produk Sudah Ada'
                ]);
            }

            $tipe_produk = new TipeProdukModel();
            $tipe_produk->alat_produk_id = $request->alat_produk_id;
            $tipe_produk->brand_produk_id = $request->brand_produk_id;
            $tipe_produk->tipe = $request->tipe;

            if ($request->brosur != null)
            {
                // dd($request->brosur->getClientOriginalExtension());
                $file = $request->file('brosur');
                $file_name = 'brosur_' . time() . '_' . $tipe_produk->alat_produk_id . '_' . $tipe_produk->brand_produk_id . '_' . $tipe_produk->tipe . '.' . $file->getClientOriginalExtension();
                Storage::disk('brosur_produk')->put($file_name, file_get_contents($file));
                $tipe_produk->brosur = $file_name;
                // Convert pdf ke gambar, lalu convert lagi menjadi pdf
                $pdf = new PdfImage(Storage::disk('brosur_produk')->path($file_name));
                $page_count = $pdf->getNumberOfPages();
                // $pdf->setCompressionQuality(100);
                $pdf->setPage($page_count);

                for ($i = 1; $i <= $page_count; $i++)
                {
                    $pdf->setPage($i);
                    $pdf->saveImage(Storage::disk('brosur_produk')->path('brosur_' . $i . '.jpg'));
                }

                // Create PDF
                $images = [];
                for ($i = 1; $i <= $page_count; $i++)
                {
                    $images[] = 'brosur_' . $i . '.jpg';
                }
                // dd(count($images));
                $create_pdf = PDF::loadView('admin.pembelian_aset.tipe_produk.brosur', compact('images'));
                $create_pdf->save(Storage::disk('brosur_produk')->path($file_name));

                // Delete Images
                for ($i = 1; $i <= $page_count; $i++)
                {
                    Storage::disk('brosur_produk')->delete('brosur_' . $i . '.jpg');
                }
            }

            $tipe_produk->created_by = Auth::user()->id;
            $tipe_produk->updated_by = Auth::user()->id;
            $tipe_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Tipe Produk ID:'.$tipe_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Tipe Produk ID:'.$tipe_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Tipe Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Tipe Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // Cetak Brosur
        $tipe_produk = TipeProdukModel::find($id);
        return response()->file(Storage::disk('brosur_produk')->path($tipe_produk->brosur));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $tipe_produk = TipeProdukModel::leftJoin('alat_produk', 'tipe_produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'tipe_produk.brand_produk_id', '=', 'brand_produk.id')
            ->select('tipe_produk.*', 'alat_produk.alat as alat', 'brand_produk.brand as brand')
            ->where('tipe_produk.id', $id)
            ->first();

        return response()->json([
            'status' => 'success',
            'data' => $tipe_produk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'alat_produk_id' => 'required',
            'brand_produk_id' => 'required',
            'tipe' => 'required',
            'brosur' => 'file|mimes:pdf|nullable'
        ]);

        if ($validator->fails()) {
            $message = implode(', ', $validator->errors()->all());
            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        }

        DB::beginTransaction();

        try {

            // Cek Tipe Produk
            $cek_tipe_produk = TipeProdukModel::where('alat_produk_id', $request->alat_produk_id)
                ->where('brand_produk_id', $request->brand_produk_id)
                ->where('tipe', $request->tipe)
                ->where('id', '!=', $id)
                ->first();

            if ($cek_tipe_produk) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tipe Produk Sudah Ada'
                ]);
            }

            $tipe_produk = TipeProdukModel::find($id);
            $tipe_produk->alat_produk_id = $request->alat_produk_id;
            $tipe_produk->brand_produk_id = $request->brand_produk_id;
            $tipe_produk->tipe = $request->tipe;

            if ($request->brosur != null)
            {
                if ($tipe_produk->brosur != null)
                {
                    Storage::disk('brosur_produk')->delete($tipe_produk->brosur);
                }

                $file = $request->file('brosur');
                $file_name = 'brosur_' . time() . '_' . $tipe_produk->alat_produk_id . '_' . $tipe_produk->brand_produk_id . '_' . $tipe_produk->tipe . '.' . $file->getClientOriginalExtension();
                Storage::disk('brosur_produk')->put($file_name, file_get_contents($file));
                $tipe_produk->brosur = $file_name;
                // Convert pdf ke gambar, lalu convert lagi menjadi pdf
                $pdf = new PdfImage(Storage::disk('brosur_produk')->path($file_name));
                $page_count = $pdf->getNumberOfPages();
                // $pdf->setCompressionQuality(100);
                $pdf->setPage($page_count);

                for ($i = 1; $i <= $page_count; $i++)
                {
                    $pdf->setPage($i);
                    $pdf->saveImage(Storage::disk('brosur_produk')->path('brosur_' . $i . '.jpg'));
                }

                // Create PDF
                $images = [];
                for ($i = 1; $i <= $page_count; $i++)
                {
                    $images[] = 'brosur_' . $i . '.jpg';
                }
                // dd(count($images));
                $create_pdf = PDF::loadView('admin.pembelian_aset.tipe_produk.brosur', compact('images'));
                $create_pdf->save(Storage::disk('brosur_produk')->path($file_name));

                // Delete Images
                for ($i = 1; $i <= $page_count; $i++)
                {
                    Storage::disk('brosur_produk')->delete('brosur_' . $i . '.jpg');
                }

            }

            $tipe_produk->updated_by = Auth::user()->id;
            $tipe_produk->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Tipe Produk ID:'.$tipe_produk->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Tipe Produk ID:'.$tipe_produk->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil ditambahkan'
            ]);
        }

        catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Tipe Produk: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Tipe Produk Gagal Disimpan, Harap Hubungi Tim Kami.',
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
