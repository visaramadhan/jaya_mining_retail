<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportServiceKalibrasi;
use App\Http\Controllers\Controller;
use App\Models\CustomerModel;
use App\Models\GroupBarangKalibrasiModel;
use App\Models\GroupBarangServiceModel;
use App\Models\GroupCatatanServiceKalibrasiModel;
use App\Models\ItemPengirimanSKModel;
use App\Models\KalibrasiAutolevelModel;
use App\Models\KalibrasiTheodoliteModel;
use App\Models\KalibrasiTotalStationModel;
use App\Models\KalibrasiTribachModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\PengirimanSKModel;
use App\Models\ServiceKalibrasiModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Maatwebsite\Excel\Facades\Excel;
use NumberFormatter;
use Yajra\DataTables\DataTables;

class ServiceKalibrasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        $title = 'Transaksi Service dan Kalibrasi';
        return view('admin.layanan.service_kalibrasi.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        //
        $service_kalibrasi = ServiceKalibrasiModel::orderBy('service_kalibrasi.id', 'desc')
            ->leftJoin('users as users_created_by', 'service_kalibrasi.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'service_kalibrasi.updated_by', 'users_updated_by.id')
            ->leftJoin('users as users_sales', 'service_kalibrasi.sales', 'users_sales.id')
            ->leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->select(
                'service_kalibrasi.*',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'users_created_by.name as created_by',
                'users_updated_by.name as updated_by',
                'users_sales.name as sales'
            )
            ->where(function ($query) {
                if (request()->customer_id != null) {
                    for ($i = 0; $i < count(request()->customer_id); $i++) {
                        $query->orWhere('customer.id', '=', request()->customer_id[$i]);
                    }
                }
                if (request()->nama_perusahaan != null) {
                    for ($i = 0; $i < count(request()->nama_perusahaan); $i++) {
                        $query->orWhere('customer.nama_perusahaan', '=', request()->nama_perusahaan[$i]);
                    }
                }
                if (request()->status != null) {
                    $query->where('service_kalibrasi.status', '=', request()->status);
                }
                if (request()->tgl_masuk != null && request()->tgl_selesai != null) {
                    $query->whereRaw('DATE_FORMAT(tgl_masuk, "%Y-%m") = ?', [request()->tgl_masuk])
                        ->whereRaw('DATE_FORMAT(tgl_selesai, "%Y-%m") = ?', [request()->tgl_selesai]);
                }
                if (request()->tgl_masuk != null && request()->tgl_selesai == null) {
                    $query->whereRaw('DATE_FORMAT(tgl_masuk, "%Y-%m") = ?', [request()->tgl_masuk]);
                }
                if (request()->tgl_masuk == null && request()->tgl_selesai != null) {
                    $query->whereRaw('DATE_FORMAT(tgl_selesai, "%Y-%m") = ?', [request()->tgl_selesai]);
                }
                if (request()->status_pengerjaan != null) {
                    $query->where('service_kalibrasi.status_pengerjaan', '=', request()->status_pengerjaan);
                }
                if (request()->tahun_transaksi != null) {
                    $query->whereYear('service_kalibrasi.tgl_masuk', '=', request()->tahun_transaksi);
                }
                // if (request()->tipe_identitas == 'Mitra Jaya Survey Indonesia') {
                //     $query->where('customer.tipe_identitas', '=', 'Mitra Jaya Survey Indonesia');
                // }
                // if (request()->tahun != null) {
                //     $query->whereRaw('YEAR(service_kalibrasi.created_at) = ?', [request()->tahun]);
                // }
                if (request()->tgl_awal != null) {
                    $query->where('service_kalibrasi.tgl_masuk', '>=', request()->tgl_awal);
                }
                if (request()->tgl_akhir != null) {
                    $query->where('service_kalibrasi.tgl_masuk', '<=', request()->tgl_akhir);
                }
                if (request()->status_mitra == 1) {
                    $query->where('customer.grade_customer', '=', 'Mitra');
                } else {
                    $query->where('service_kalibrasi.status_pkp', request()->status_pkp);
                }
            })
            // ->where('service_kalibrasi.status_pkp', $request->status_pkp)

            ->get();

        foreach ($service_kalibrasi as $s) {
            Date::setLocale('id');

            $s->tgl_masuk = Date::parse($s->tgl_masuk)->format('d F Y');

            if ($s->tgl_selesai != null) {
                $s->tgl_selesai = Date::parse($s->tgl_selesai)->format('d F Y');
            }

            if ($s->status_pkp == 1) {
                $s->ppn = $s->subtotal * 11 / 100;
                $s->status_pkp_text = 'perusahaan';
            } else if ($s->status_pkp == 0) {
                $s->ppn = 0;
                $s->status_pkp_text = 'toko';
            }

            $s->total_pembayaran = $s->subtotal - $s->diskon - $s->pph_23 + $s->ppn + $s->biaya_pengiriman;

            $s->total_pembayaran =  'Rp. ' . number_format($s->total_pembayaran, 0, ',', '.');
        }

        return DataTables::of($service_kalibrasi)
            ->addColumn('Aksi', function ($service_kalibrasi) {
                // Change from button text to data feather icon
                // $html = '
                //     <a href="'.route('service-kalibrasi.edit', ['id' => $service_kalibrasi->id, 'status_pkp' => $service_kalibrasi->status_pkp_text]).'"
                //         class="my-2 btn btn-sm btn-primary" id="modal-update" data-id="' . $service_kalibrasi->id . '"
                //         data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                //         <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                //     </a>
                //     <a href="' . route('service-kalibrasi.upload-foto.show', $service_kalibrasi->id) . '"
                //         target="_blank" class="my-2 btn btn-sm btn-success"
                //         data-bs-toggle="tooltip" data-bs-placement="top" title="Upload Foto">
                //         <i class="link-icon" height="19" width="19" data-feather="camera"></i>
                //     </a>
                //     <button class="my-2 btn btn-danger dropdown-toggle btn-sm" type="button"
                //         id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                //         data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                //         <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                //     </button>
                //     <div class="dropdown-menu" style="width: 20%;" aria-labelledby="dropdownMenuButton">
                //         <div class="dropdown-divider"></div>
                // ';
                $html = '
                <a href="' . route('service-kalibrasi.edit', ['id' => $service_kalibrasi->id, 'status_pkp' => $service_kalibrasi->status_pkp_text]) . '"
                    class="my-2 btn btn-sm btn-primary" id="modal-update" data-id="' . $service_kalibrasi->id . '"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                </a>
                <button class="my-2 btn btn-danger dropdown-toggle btn-sm" type="button"
                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                    <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                </button>
                <div class="dropdown-menu" style="width: 20%;" aria-labelledby="dropdownMenuButton">
                    <div class="dropdown-divider"></div>
            ';
                $html .= '<a class="dropdown-item" href="' . route('service-kalibrasi.cetak_delivery_note', $service_kalibrasi->id) . '" target="_blank">Cetak Delivery Note</a>';

                if ($service_kalibrasi->nomor_proforma_id != null) {
                    if ($service_kalibrasi->status_pkp == 1) {
                        $html .= '<a class="dropdown-item" href="' . route('service-kalibrasi.cetak_proforma', ['id' => $service_kalibrasi->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma</a>';
                    }
                    if ($service_kalibrasi->status_pkp == 0) {
                        $html .= '<a class="dropdown-item" href="' . route('service-kalibrasi.cetak_proforma', ['id' => $service_kalibrasi->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma</a>';
                    }
                }

                if ($service_kalibrasi->nomor_invoices_id != null) {
                    if ($service_kalibrasi->status_pkp == 1) {
                        $html .= '
                    <a class="dropdown-item" href="' . route('service-kalibrasi.cetak_invoice', ['id' => $service_kalibrasi->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices</a>
                    <a class="dropdown-item" href="' . route('service-kalibrasi.cetak_kwitansi', ['id' => $service_kalibrasi->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi</a>
                ';
                    }
                    if ($service_kalibrasi->status_pkp == 0) {
                        $html .= '
                    <a class="dropdown-item" href="' . route('service-kalibrasi.cetak_invoice', ['id' => $service_kalibrasi->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices</a>
                    <a class="dropdown-item" href="' . route('service-kalibrasi.cetak_kwitansi', ['id' => $service_kalibrasi->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi</a>
                ';
                    }
                } else {
                    $html .= '<button class="dropdown-item disabled">Cetak Invoices</button>';
                    $html .= '<button class="dropdown-item disabled">Cetak Kwitansi</button>';
                }

                $html .= '
            </div>
        ';
                return $html;
            })
            ->rawColumns(['Aksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($status_pkp)
    {
        $title = 'Tambah Transaksi Service dan Kalibrasi';
        return view('admin.layanan.service_kalibrasi.create', compact('title', 'status_pkp'));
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
            'alamat_customer' => 'nullable',
            'tgl_lahir' => 'nullable|date',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'nullable|numeric',
            'nama_perusahaan' => 'nullable',
            'perihal' => 'string|required',
            'status' => 'required',
            'kategori.*' => 'required',
            'serial_number.*' => 'required',
            'tipe.*' => 'required',
            'brand.*' => 'required',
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
            // Customer Lama
            if ($request->customer_baru_lama == 2) {
                $customer_id = $request->customer_id;
            }

            // Customer Baru
            if ($request->customer_baru_lama == 1) {
                if ($request->tipe_identitas != null && $request->no_identitas != null) {
                    // Cek Customer
                    $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

                    if ($cek_customer != null) {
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
                $customer->alamat_customer = $request->alamat_customer;
                $customer->tgl_lahir = $request->tgl_lahir;
                $customer->email_customer = $request->email_customer;
                $customer->no_hp_customer = $request->no_hp_customer;
                $customer->nama_perusahaan = $request->nama_perusahaan;
                $customer->grade_customer = $request->grade_customer;
                $customer->save();
                $customer_id = $customer->id;
            }

            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }
            // Buat Transaksi Service Kalibrasi
            $service_kalibrasi = new ServiceKalibrasiModel();
            $service_kalibrasi->status_pkp = $request->status_pkp;
            $service_kalibrasi->mekanisme_payment = $request->mekanisme_payment;
            $service_kalibrasi->pihak_pengirim = $request->pihak_pengirim;
            $service_kalibrasi->mekanisme_pengirim = $request->mekanisme_pengirim;
            $service_kalibrasi->sales = $request->sales;
            $service_kalibrasi->customer_id = $customer_id;
            $service_kalibrasi->perihal = $request->perihal;
            $service_kalibrasi->purchasing_order = $request->purchasing_order;
            $service_kalibrasi->status = $request->status;
            $service_kalibrasi->tgl_masuk = Date::now();
            $service_kalibrasi->created_by = auth()->user()->id;
            $service_kalibrasi->updated_by = auth()->user()->id;
            $service_kalibrasi->diskon = $diskon;
            $service_kalibrasi->save();

            // Catatan
            if ($request->catatan != null) {
                for ($i = 0; $i < count($request->catatan); $i++) {
                    foreach ($request->catatan as $catatanValue) {
                        if (!empty($catatanValue)) {
                            $catatan_service_kalibrasi = new GroupCatatanServiceKalibrasiModel();
                            $catatan_service_kalibrasi->urutan = $i + 1;
                            $catatan_service_kalibrasi->service_kalibrasi_id = $service_kalibrasi->id;
                            $catatan_service_kalibrasi->catatan = $catatanValue;
                            $catatan_service_kalibrasi->save();
                        }
                    }
                }
            }

            // Insert Barang ke Group Barang Kalibrasi Table
            // Kalibrasi
            if ($request->status == 2) {
                for ($i = 0; $i < count($request->kategori_text); $i++) {
                    $group_barang_kalibrasi = new GroupBarangKalibrasiModel();
                    $group_barang_kalibrasi->urutan = $i + 1;
                    $group_barang_kalibrasi->kategori = $request->kategori[$i];
                    $group_barang_kalibrasi->service_kalibrasi_id = $service_kalibrasi->id;
                    $group_barang_kalibrasi->serial_number = $request->serial_number[$i];
                    $group_barang_kalibrasi->tipe = $request->tipe[$i];
                    $group_barang_kalibrasi->brand = $request->brand[$i];
                    $group_barang_kalibrasi->harga = 0;
                    $group_barang_kalibrasi->save();
                }
            }

            // Service
            if ($request->status == 1) {
                for ($i = 0; $i < count($request->kategori_text); $i++) {
                    $group_barang_service = new GroupBarangServiceModel();
                    $group_barang_service->urutan = $i + 1;
                    $group_barang_service->kategori = $request->kategori[$i];
                    $group_barang_service->service_kalibrasi_id = $service_kalibrasi->id;
                    $group_barang_service->detail_service = '';
                    $group_barang_service->serial_number = $request->serial_number[$i];
                    $group_barang_service->tipe = $request->tipe[$i];
                    $group_barang_service->brand = $request->brand[$i];
                    $group_barang_service->harga = 0;
                    $group_barang_service->save();
                }
            }

            if ($service_kalibrasi->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else if ($service_kalibrasi->status_pkp == 0) {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Service Kalibrasi ID:' . $service_kalibrasi->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Service Kalibrasi ID:' . $service_kalibrasi->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Service Kalibrasi Berhasil Ditambah',
                'redirect' => route('service-kalibrasi.index', $status_pkp_text),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Service Kalibrasi: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Service Kalibrasi Gagal Disimpan, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function report_service_kalibrasi(Request $request, string $status_pkp, $id)
    {
        //
        if ($status_pkp == 'perusahaan') {
            $status_pkp = 1;
        } else if ($status_pkp == 'toko') {
            $status_pkp = 0;
        }

        if ($id == 'full') {
            //
            $report_service_kalibrasi = ServiceKalibrasiModel::leftJoin('group_barang_kalibrasi', 'service_kalibrasi.id', '=', 'group_barang_kalibrasi.service_kalibrasi_id')
                ->leftJoin('group_barang_service', 'service_kalibrasi.id', '=', 'group_barang_service.service_kalibrasi_id')
                ->leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
                ->leftJoin('nomor_invoices', 'service_kalibrasi.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->select(
                    'service_kalibrasi.*',
                    'nomor_invoices.tgl_dibuat',
                    'nomor_invoices.tgl_cetak_invoice',
                    'nomor_invoices.no_invoice',
                    'customer.nama_customer',
                    'customer.nama_perusahaan',
                    'group_barang_kalibrasi.kategori as kategori_kalibrasi',
                    'group_barang_kalibrasi.serial_number as serial_number_kalibrasi',
                    'group_barang_kalibrasi.tipe as tipe_kalibrasi',
                    'group_barang_kalibrasi.brand as brand_kalibrasi',
                    'group_barang_kalibrasi.harga as harga_kalibrasi',
                    'group_barang_service.kategori as kategori_service',
                    'group_barang_service.serial_number as serial_number_service',
                    'group_barang_service.tipe as tipe_service',
                    'group_barang_service.brand as brand_service',
                    'group_barang_service.harga as harga_service'
                )
                ->where('service_kalibrasi.status_pkp', $status_pkp)
                ->where(function ($query) use ($request) {
                    if ($request->tgl_awal != null) {
                        $query->where('service_kalibrasi.tgl_masuk', '>=', $request->tgl_awal);
                    }
                    if ($request->tgl_akhir != null) {
                        $query->where('service_kalibrasi.tgl_masuk', '<=', $request->tgl_akhir);
                    }
                })
                ->get();
        }
        $service_kalibrasi_id = null;
        foreach ($report_service_kalibrasi as $r) {
            //Hitung PPH
            if ($r->pph_23 != null) {
                // service
                if ($r->status == 1) {
                    $r->pph_23 = $r->harga_service * 2 / 100;
                }
                // kalibrasi
                if ($r->status == 2) {
                    $r->pph_23 = $r->harga_kalibrasi * 2 / 100;
                }
            }

            // Hitung PPN
            if ($r->status_pkp == 1) {
                // service
                if ($r->status == 1) {
                    $r->ppn = $r->harga_service * 11 / 100;
                }
                // kalibrasi
                if ($r->status == 2) {
                    $r->ppn = $r->harga_kalibrasi * 11 / 100;
                }
            }

            // replace string kategori
            if ($r->status == 1) {
                $r->kategori_service = ucwords(str_replace('_', ' ', $r->kategori_service));
            }
            if ($r->status == 2) {
                $r->kategori_kalibrasi = ucwords(str_replace('_', ' ', $r->kategori_kalibrasi));
            }

            if ($service_kalibrasi_id != null) {
                if ($r->id == $service_kalibrasi_id) {
                    $r->biaya_pengiriman = 0;
                }
            }

            $r->tgl_cetak_invoice = Date::parse($r->tgl_cetak_invoice)->format('d/m/Y');
            $r->tgl_masuk = Date::parse($r->tgl_masuk)->format('d/m/Y');
            $r->tgl_keluar = Date::parse($r->tgl_keluar)->format('d/m/Y');
        }

        if ($status_pkp == 1) {
            $status_pkp_text = 'Perusahaan';
        } else if ($status_pkp == 0) {
            $status_pkp_text = 'Toko';
        }

        $filename = 'Report Service Kalibrasi ' . $status_pkp_text . '.xlsx';

        return Excel::download(new ReportServiceKalibrasi($report_service_kalibrasi, $status_pkp), $filename, \Maatwebsite\Excel\Excel::XLSX, [
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function cetak_delivery_note(string $id)
    {
        //
        $service_kalibrasi = ServiceKalibrasiModel::where('service_kalibrasi.id', $id)
            ->leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->select('service_kalibrasi.*', 'customer.nama_customer', 'customer.alamat_customer', 'customer.no_hp_customer', 'customer.nama_perusahaan')
            ->first();

        Date::setLocale('id');
        $service_kalibrasi->tgl_pengiriman = Date::parse($service_kalibrasi->tgl_pengiriman)->format('d F Y');

        $title = $service_kalibrasi->no_transaksi . ' - ' . $service_kalibrasi->nama_customer;

        $group_barang_service = GroupBarangServiceModel::select('group_barang_service.*')
            ->where('service_kalibrasi_id', $id)
            ->get();

        foreach ($group_barang_service as $item) {
            $item->kategori = ucwords((str_replace('_', ' ', $item->kategori)));
        }

        $group_barang_kalibrasi = GroupBarangKalibrasiModel::select('group_barang_kalibrasi.*')
            ->where('service_kalibrasi_id', $id)
            ->get();

        foreach ($group_barang_kalibrasi as $item) {
            $item->kategori = ucwords((str_replace('_', ' ', $item->kategori)));
        }

        $pdf = PDF::loadView('admin.layanan.service_kalibrasi.cetak_delivery_note', compact('service_kalibrasi', 'group_barang_kalibrasi', 'group_barang_service', 'title'));
        return $pdf->stream($title . '.pdf');
    }

    public function cetak_proforma(string $id, $tipe_proforma)
    {
        $service_kalibrasi = ServiceKalibrasiModel::leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_proforma', 'service_kalibrasi.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'service_kalibrasi.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at'
            )
            ->where('service_kalibrasi.id', $id)
            ->first();

        $service_kalibrasi->tipe_proforma = $tipe_proforma;

        $title = $service_kalibrasi->no_proforma . ' - ' . $service_kalibrasi->nama_customer;

        $group_barang_kalibrasi = GroupBarangKalibrasiModel::select('group_barang_kalibrasi.*')
            ->where('service_kalibrasi_id', $id)
            ->orderBy('group_barang_kalibrasi.harga', 'desc')
            ->get();

        $group_barang_service = GroupBarangServiceModel::select('group_barang_service.*')
            ->where('service_kalibrasi_id', $id)
            ->orderBy('group_barang_service.harga', 'desc')
            ->get();

        $catatan_service_kalibrasi = GroupCatatanServiceKalibrasiModel::where('service_kalibrasi_id', $id)->get();

        foreach ($group_barang_kalibrasi as $item) {
            $item->jumlah = 1;
        }

        foreach ($group_barang_service as $item) {
            $item->jumlah = 1;
        }

        // dd($group_barang_kalibrasi);

        $jumlah_kalibrasi = count($group_barang_kalibrasi);
        $jumlah_service = count($group_barang_service);

        Date::setLocale('id');
        $service_kalibrasi->tgl_dibuat = Date::parse($service_kalibrasi->created_at)->format('d F Y');

        if ($service_kalibrasi->status_pkp == 1) {
            $service_kalibrasi->ppn = $service_kalibrasi->subtotal * 11 / 100;
        }

        // Hitung Total Pembayaran
        $service_kalibrasi->total_pembayaran = $service_kalibrasi->subtotal - $service_kalibrasi->diskon - $service_kalibrasi->pph_23 + $service_kalibrasi->ppn + $service_kalibrasi->biaya_pengiriman;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $service_kalibrasi->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($service_kalibrasi->total_pembayaran));

        $pdf = PDF::loadView('admin.layanan.service_kalibrasi.cetak_proforma', compact('service_kalibrasi', 'group_barang_kalibrasi', 'group_barang_service', 'jumlah_kalibrasi', 'jumlah_service', 'title', 'catatan_service_kalibrasi'));
        return $pdf->stream($service_kalibrasi->no_proforma . ' - ' . $service_kalibrasi->nama_customer . '.pdf');
    }

    public function cetak_invoice(string $id, $tipe_invoice)
    {
        $service_kalibrasi = ServiceKalibrasiModel::leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'service_kalibrasi.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'service_kalibrasi.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat'
            )
            ->where('service_kalibrasi.id', $id)
            ->first();

        $service_kalibrasi->tipe_invoice = $tipe_invoice;

        $title = $service_kalibrasi->no_invoice . ' - ' . $service_kalibrasi->nama_customer;

        $group_barang_kalibrasi = GroupBarangKalibrasiModel::select('group_barang_kalibrasi.*')
            ->where('service_kalibrasi_id', $id)
            ->orderBy('group_barang_kalibrasi.harga', 'desc')
            ->get();

        $group_barang_service = GroupBarangServiceModel::select('group_barang_service.*')
            ->where('service_kalibrasi_id', $id)
            ->orderBy('group_barang_service.harga', 'desc')
            ->get();

        $catatan_service_kalibrasi = GroupCatatanServiceKalibrasiModel::where('service_kalibrasi_id', $id)->get();

        foreach ($group_barang_kalibrasi as $item) {
            $item->jumlah = 1;
        }

        foreach ($group_barang_service as $item) {
            $item->jumlah = 1;
        }

        // dd($group_barang_kalibrasi);

        $jumlah_kalibrasi = count($group_barang_kalibrasi);
        $jumlah_service = count($group_barang_service);

        Date::setLocale('id');
        if ($service_kalibrasi->tgl_cetak_invoice != null) {
            $service_kalibrasi->tgl_dibuat = $service_kalibrasi->tgl_cetak_invoice;
        }

        $service_kalibrasi->tgl_dibuat = Date::parse($service_kalibrasi->tgl_dibuat)->format('d F Y');

        if ($service_kalibrasi->status_pkp == 1) {
            $service_kalibrasi->ppn = $service_kalibrasi->subtotal * 11 / 100;
        }

        // Hitung Total Pembayaran
        $service_kalibrasi->total_pembayaran = $service_kalibrasi->subtotal - $service_kalibrasi->diskon - $service_kalibrasi->pph_23 + $service_kalibrasi->ppn + $service_kalibrasi->biaya_pengiriman;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $service_kalibrasi->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($service_kalibrasi->total_pembayaran));

        $pdf = PDF::loadView('admin.layanan.service_kalibrasi.cetak_invoice', compact('service_kalibrasi', 'group_barang_kalibrasi', 'group_barang_service', 'jumlah_kalibrasi', 'jumlah_service', 'title', 'catatan_service_kalibrasi'));
        return $pdf->stream($service_kalibrasi->no_invoice . ' - ' . $service_kalibrasi->nama_customer . '.pdf');
    }

    public function cetak_kwitansi(string $id, $tipe_kwitansi)
    {
        $service_kalibrasi = ServiceKalibrasiModel::leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'service_kalibrasi.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('service_kalibrasi.*', 'customer.nama_customer', 'customer.alamat_customer', 'customer.no_hp_customer', 'nomor_invoices.no_invoice', 'nomor_invoices.tgl_dibuat', 'nomor_invoices.nomor')
            ->where('service_kalibrasi.id', $id)
            ->first();

        $service_kalibrasi->tipe_kwitansi = $tipe_kwitansi;

        $group_barang_kalibrasi = GroupBarangKalibrasiModel::select('group_barang_kalibrasi.*')
            ->where('service_kalibrasi_id', $id)
            ->get();

        $group_barang_service = GroupBarangServiceModel::select('group_barang_service.*')
            ->where('service_kalibrasi_id', $id)
            ->get();

        $tahun = Date::parse($service_kalibrasi->tgl_dibuat)->format('Y');
        // $service_kalibrasi->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$service_kalibrasi->nomor;
        $service_kalibrasi->no_kwitansi = $service_kalibrasi->no_invoice;
        $title = $service_kalibrasi->no_invoice;

        // Hitung total pembayaran
        if ($service_kalibrasi->status_pkp == 1) {
            $service_kalibrasi->ppn = $service_kalibrasi->subtotal * 11 / 100;
        }

        $service_kalibrasi->total_pembayaran = $service_kalibrasi->subtotal - $service_kalibrasi->diskon - $service_kalibrasi->pph_23 + $service_kalibrasi->ppn + $service_kalibrasi->biaya_pengiriman;
        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $service_kalibrasi->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($service_kalibrasi->total_pembayaran));

        Date::setLocale('id');
        $service_kalibrasi->tgl_dibuat = Date::parse($service_kalibrasi->tgl_dibuat)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.service_kalibrasi.cetak_kwitansi', compact('service_kalibrasi', 'title', 'group_barang_kalibrasi', 'group_barang_service'))->setPaper('a4', 'landscape');
        return $pdf->stream($service_kalibrasi->no_kwitansi . ' - ' . $service_kalibrasi->nama_customer .  '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $title = 'Edit Transaksi Service dan Kalibrasi';
        $service_kalibrasi = ServiceKalibrasiModel::leftJoin('customer', 'service_kalibrasi.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'nomor_invoices.id', '=', 'service_kalibrasi.nomor_invoices_id')
            ->leftJoin('users', 'service_kalibrasi.sales', '=', 'users.id')
            // ->select('service_kalibrasi.*', 'customer.nama_customer')
            ->select(
                'service_kalibrasi.*',
                'customer.nama_customer',
                'customer.tipe_identitas',
                'customer.no_identitas',
                'customer.tgl_lahir',
                'customer.alamat_customer',
                'customer.grade_customer',
                'customer.email_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.tgl_cetak_invoice',
                'users.name as nama_sales'
            )
            ->where('service_kalibrasi.id', $id)
            ->first();

        $group_barang_kalibrasi = GroupBarangKalibrasiModel::select('group_barang_kalibrasi.*')
            ->where('service_kalibrasi_id', $id)
            ->get();

        foreach ($group_barang_kalibrasi as $g) {
            $g->kategori_text = ucwords((str_replace('_', ' ', $g->kategori)));
        }

        $group_barang_service = GroupBarangServiceModel::select('group_barang_service.*')
            ->where('service_kalibrasi_id', $id)
            ->get();

        // dd($group_barang_service);

        foreach ($group_barang_service as $g) {
            $g->kategori_text = ucwords((str_replace('_', ' ', $g->kategori)));
        }

        $catatan_service_kalibrasi = GroupCatatanServiceKalibrasiModel::where('service_kalibrasi_id', $id)->get();

        $pengiriman_sk = PengirimanSKModel::where('service_kalibrasi_id', $id)->first();

        $item_pengiriman_sk = null;

        if ($pengiriman_sk) {
            $item_pengiriman_sk = ItemPengirimanSKModel::where('pengiriman_sk_id', $pengiriman_sk->id)->get();
        }

        return view('admin.layanan.service_kalibrasi.edit', compact(
            'service_kalibrasi',
            'group_barang_kalibrasi',
            'group_barang_service',
            'catatan_service_kalibrasi',
            'pengiriman_sk',
            'item_pengiriman_sk',
            'status_pkp',
            'title'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        if ($request->ubah_customer == 0 || $request->customer_baru_lama == 1) {
            $validator = Validator::make($request->all(), [
                'tipe_identitas' => 'nullable',
                'no_identitas' => 'nullable',
                'nama_customer' => 'required',
                'alamat_customer' => 'required',
                'tgl_lahir' => 'nullable|date',
                'email_customer' => 'nullable|email',
                'no_hp_customer' => 'required|numeric',
                'nama_perusahaan' => 'nullable',
                'perihal' => 'string|required',
                'tgl_pengiriman' => 'date|nullable',
                'kategori.*' => 'required',
                'serial_number.*' => 'required',
                'tipe.*' => 'required',
                'brand.*' => 'required',
            ]);
        }

        if ($request->customer_baru_lama == 2) {
            $validator = Validator::make($request->all(), [
                'tipe_identitas' => 'nullable',
                'no_identitas' => 'nullable',
                'nama_customer' => 'nullable',
                'alamat_customer' => 'nullable',
                'tgl_lahir' => 'nullable|date',
                'email_customer' => 'nullable|email',
                'no_hp_customer' => 'nullable|numeric',
                'nama_perusahaan' => 'nullable',
                'perihal' => 'string|required',
                'tgl_pengiriman' => 'date|nullable',
                'kategori.*' => 'required',
                'serial_number.*' => 'required',
                'tipe.*' => 'required',
                'brand.*' => 'required',
            ]);
        }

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
            $service_kalibrasi = ServiceKalibrasiModel::find($id);
            $service_kalibrasi->perihal = $request->perihal;
            $service_kalibrasi->purchasing_order = $request->purchasing_order;
            $service_kalibrasi->tgl_pengiriman = $request->tgl_pengiriman;
            $service_kalibrasi->tgl_masuk = Date::now();

            if ($request->ubah_customer == 0) {
                $customer = CustomerModel::findOrFail($service_kalibrasi->customer_id);

                if ($request->tipe_identitas != null && $request->no_identitas != null) {
                    if ($customer->no_identitas != $request->no_identitas) {
                        $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->where('id', '!=', $service_kalibrasi->customer_id)->first();

                        if ($cek_customer != null) {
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
                $customer->alamat_customer = $request->alamat_customer;
                $customer->tgl_lahir = $request->tgl_lahir;
                $customer->email_customer = $request->email_customer;
                $customer->no_hp_customer = $request->no_hp_customer;
                $customer->nama_perusahaan = $request->nama_perusahaan;
                $customer->grade_customer = $request->grade_customer;
                $customer->save();
            }

            if ($request->ubah_customer == 1) {
                if ($request->customer_baru_lama == 1) {
                    // New Customer
                    if ($request->tipe_identitas != null && $request->no_identitas != null) {
                        if ($customer->no_identitas != $request->no_identitas) {
                            $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->first();

                            if ($cek_customer != null) {
                                return response()->json([
                                    'status' => 'error',
                                    'message' => 'Tipe dan No Identitas yang sama sudah terdaftar!',
                                ]);
                            }
                        }
                    }

                    $customer = new CustomerModel;
                    $customer->tipe_identitas = $request->tipe_identitas;
                    $customer->no_identitas = $request->no_identitas;
                    $customer->nama_customer = $request->nama_customer;
                    $customer->alamat_customer = $request->alamat_customer;
                    $customer->tgl_lahir = $request->tgl_lahir;
                    $customer->email_customer = $request->email_customer;
                    $customer->no_hp_customer = $request->no_hp_customer;
                    $customer->nama_perusahaan = $request->nama_perusahaan;
                    $customer->grade_customer = $request->grade_customer;
                    $customer->save();

                    $service_kalibrasi->customer_id = $customer->id;
                }

                if ($request->customer_baru_lama == 2) {
                    // Old Customer
                    $service_kalibrasi->customer_id = $request->customer_id;
                }
            }

            if ($service_kalibrasi->nomor_invoices_id != null) {
                $nomor_invoices = NomorInvoicesModel::findOrFail($service_kalibrasi->nomor_invoices_id);
                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                if ($nomor_invoices->tgl_cetak_invoice != null) {
                    $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice)->format('dmY');
                    $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                    $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                }
                $nomor_invoices->save();
            }

            $service_kalibrasi->mekanisme_payment = $request->mekanisme_payment;
            $service_kalibrasi->pihak_pengirim = $request->pihak_pengirim;
            $service_kalibrasi->mekanisme_pengirim = $request->mekanisme_pengirim;
            $service_kalibrasi->sales = $request->sales;
            $service_kalibrasi->updated_by = auth()->user()->id;

            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }
            $service_kalibrasi->diskon = $diskon;

            if (($service_kalibrasi->subtotal != 0 || $service_kalibrasi->subtotal != null) && $request->status_pph_23 == 1) {
                $service_kalibrasi->pph_23 = ($service_kalibrasi->subtotal - $service_kalibrasi->diskon) * 2 / 100;
            }

            if ($service_kalibrasi->status_pkp == 0) {
                $service_kalibrasi->biaya_pengiriman = $request->biaya_pengiriman;
            }

            if ($request->status_invoice == 1) {
                // Create Invoice
                $nomor_invoices = new NomorInvoicesModel();
                $nomor_invoices->tgl_dibuat = Date::now();
                $nomor_invoices->status_pkp = $service_kalibrasi->status_pkp;
                if ($service_kalibrasi->status_pkp == 1) {
                    $nomor_invoices->kode = '1403';
                } else if ($service_kalibrasi->status_pkp == 0) {
                    $nomor_invoices->kode = '1303';
                }
                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                $nomor_invoices->status_invoice = 0;
                $nomor_invoices->save();

                $service_kalibrasi->nomor_invoices_id = $nomor_invoices->id;
            }

            $service_kalibrasi->save();

            // Untuk Catatan
            if ($request->catatan != null) {
                for ($i = 0; $i < count($request->catatan); $i++) {
                    $catatan = $request->catatan[$i];
                    $catatanId = $request->catatan_id[$i];

                    if (!empty($catatan)) {

                        if ($catatanId) {
                            $catatan_service_kalibrasi = GroupCatatanServiceKalibrasiModel::findOrFail($catatanId);
                        } else {
                            $catatan_service_kalibrasi = new GroupCatatanServiceKalibrasiModel();
                            $catatan_service_kalibrasi->service_kalibrasi_id = $service_kalibrasi->id;
                        }

                        $catatan_service_kalibrasi->catatan = $catatan;
                        $catatan_service_kalibrasi->save();
                    } elseif ($catatanId) {
                        GroupCatatanServiceKalibrasiModel::findOrFail($catatanId)->delete();
                    }
                }
            }
            // Untuk Barang Kalibrasi
            if ($request->status == 2) {
                // dd($request->all());
                for ($i = 0; $i < count($request->kategori_text); $i++) {
                    $group_barang_kalibrasi = GroupBarangKalibrasiModel::where('id', $request->group_barang_kalibrasi_id[$i])->first();

                    if ($group_barang_kalibrasi != null) {
                        $group_barang_kalibrasi->urutan = $i + 1;
                        $group_barang_kalibrasi->kategori = $request->kategori[$i];
                        $group_barang_kalibrasi->serial_number = $request->serial_number[$i];
                        $group_barang_kalibrasi->tipe = $request->tipe[$i];
                        $group_barang_kalibrasi->brand = $request->brand[$i];
                        $group_barang_kalibrasi->save();
                    }

                    if ($group_barang_kalibrasi == null) {
                        $group_barang_kalibrasi = new GroupBarangKalibrasiModel();
                        $group_barang_kalibrasi->urutan = $i + 1;
                        $group_barang_kalibrasi->service_kalibrasi_id = $service_kalibrasi->id;
                        $group_barang_kalibrasi->kategori = $request->kategori[$i];
                        $group_barang_kalibrasi->serial_number = $request->serial_number[$i];
                        $group_barang_kalibrasi->tipe = $request->tipe[$i];
                        $group_barang_kalibrasi->brand = $request->brand[$i];
                        $group_barang_kalibrasi->harga = 0;
                        $group_barang_kalibrasi->save();
                    }
                }
            }

            // Untuk Barang Service
            if ($request->status == 1) {
                for ($i = 0; $i < count($request->kategori_text); $i++) {
                    $group_barang_service = GroupBarangServiceModel::where('id', $request->group_barang_service_id[$i])->first();
                    if ($group_barang_service != null) {
                        $group_barang_service->urutan = $i + 1;
                        $group_barang_service->serial_number = $request->serial_number[$i];
                        $group_barang_service->tipe = $request->tipe[$i];
                        $group_barang_service->brand = $request->brand[$i];
                        $group_barang_service->save();
                    }

                    if ($group_barang_service == null) {
                        $group_barang_service = new GroupBarangServiceModel();
                        $group_barang_service->service_kalibrasi_id = $service_kalibrasi->id;
                        $group_barang_service->detail_service = '';
                        $group_barang_service->kategori = $request->kategori[$i];
                        $group_barang_service->serial_number = $request->serial_number[$i];
                        $group_barang_service->tipe = $request->tipe[$i];
                        $group_barang_service->brand = $request->brand[$i];
                        $group_barang_service->harga = 0;
                        $group_barang_service->save();
                    }
                }
            }

            if ($request->nama_kurir != null) {
                $pengiriman_sk = PengirimanSKModel::where('service_kalibrasi_id', $service_kalibrasi->id)->first();

                if ($pengiriman_sk == null) {
                    $pengiriman_sk = new PengirimanSKModel();
                    $pengiriman_sk->service_kalibrasi_id = $service_kalibrasi->id;
                }

                $pengiriman_sk->nama_kurir = $request->nama_kurir;
                $pengiriman_sk->nomor_resi = $request->nomor_resi;
                $pengiriman_sk->save();

                // Compare item pengiriman sk
                $item_pengiriman_sk_old = ItemPengirimanSKModel::where('pengiriman_sk_id', $pengiriman_sk->id)->get()->pluck('id');
                $item_pengiriman_sk = collect($request->item_pengiriman_sk_id);
                $delete_item = $item_pengiriman_sk_old->diff($item_pengiriman_sk);

                if ($delete_item->count() > 0) {
                    ItemPengirimanSKModel::whereIn('id', $delete_item)->delete();
                }

                if ($request->nama_barang != null) {
                    for ($i = 0; $i < count($request->nama_barang); $i++) {
                        $item_pengiriman_sk = ItemPengirimanSKModel::where('id', $request->item_pengiriman_sk_id[$i])->first();

                        if ($item_pengiriman_sk == null) {
                            $item_pengiriman_sk = new ItemPengirimanSKModel();
                            $item_pengiriman_sk->pengiriman_sk_id = $pengiriman_sk->id;
                        }

                        $item_pengiriman_sk->nama_barang = $request->nama_barang[$i];
                        $item_pengiriman_sk->save();
                    }
                }
            }

            if ($service_kalibrasi->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else if ($service_kalibrasi->status_pkp == 0) {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Service Kalibrasi ID:' . $service_kalibrasi->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Service Kalibrasi ID:' . $service_kalibrasi->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diubah',
                'redirect' => route('service-kalibrasi.index', $status_pkp_text),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Service Kalibrasi: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Service Kalibrasi Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_status(Request $request, string $id)
    {
        //
        if ($request->status_pengerjaan == 0) {
            $validator = Validator::make($request->all(), [
                'status_pengerjaan' => 'required',
            ]);
        }

        if ($request->status_pengerjaan == 1 && $request->status_proforma_invoice == 2) {
            $validator = Validator::make($request->all(), [
                'status_pengerjaan' => 'required',
                'tgl_jatuh_tempo' => 'required',
                'status_proforma_invoice' => 'required',
            ]);
        }

        if ($request->status_pengerjaan == 2) {
            $validator = Validator::make($request->all(), [
                'status_pengerjaan' => 'required',
                'catatan' => 'required',
            ]);
        }

        if ($request->status_proforma_invoice == 1) {
            $validator = Validator::make($request->all(), [
                'status_pengerjaan' => 'required',
                'status_proforma_invoice' => 'required',
            ]);
        }

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ]);
        }

        DB::beginTransaction();

        try {
            $service_kalibrasi = ServiceKalibrasiModel::findOrFail($id);
            $service_kalibrasi->status_pengerjaan = $request->status_pengerjaan;

            if ($request->status_pengerjaan == 2) {
                $service_kalibrasi->catatan = $request->catatan;
                // Update Invoices jadi gagal
                $nomor_invoices = NomorInvoicesModel::where('id', $service_kalibrasi->nomor_invoices_id)->first();
                if ($nomor_invoices != null) {
                    $nomor_invoices->status_invoice = 2;
                    $nomor_invoices->save();
                }
            }

            if ($request->status_pengerjaan == 1) {
                // Update Invoices jadi sukses
                if ($request->status_proforma_invoice == 2) {
                    $nomor_invoices = NomorInvoicesModel::where('id', $service_kalibrasi->nomor_invoices_id)->first();

                    if ($nomor_invoices == null) {
                        $service_kalibrasi->tgl_selesai = Date::now();
                        $service_kalibrasi->tgl_pengiriman = Date::now();
                        $nomor_invoices = new NomorInvoicesModel();
                        $nomor_invoices->status_pkp = $service_kalibrasi->status_pkp;

                        if ($nomor_invoices->status_pkp == 0) {
                            $nomor_invoices->kode = '1303';
                        }

                        if ($nomor_invoices->status_pkp == 1) {
                            $nomor_invoices->kode = '1403';
                        }

                        $nomor_invoices->tgl_dibuat = Date::now();
                        $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                        $nomor_invoices->save();
                        $service_kalibrasi->nomor_invoices_id = $nomor_invoices->id;
                    }

                    if ($nomor_invoices != null) {
                        $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                        $nomor_invoices->status_invoice = 0;
                        $nomor_invoices->save();
                    }
                } else if ($request->status_proforma_invoice == 1) {
                    $nomor_proforma = NomorProformaModel::where('id', $service_kalibrasi->nomor_proforma_id)->first();
                    if ($nomor_proforma == null) {
                        $service_kalibrasi->tgl_selesai = Date::now();
                        $service_kalibrasi->tgl_pengiriman = Date::now();
                        $nomor_proforma = new NomorProformaModel();
                        $nomor_proforma->status_pkp = $request->status_pkp;

                        if ($request->status_pkp == 1) {
                            $nomor_proforma->kode = '2003';
                        } else if ($request->status_pkp == 0) {
                            $nomor_proforma->kode = '2103';
                        }

                        $nomor_proforma->save();
                        $service_kalibrasi->nomor_proforma_id = $nomor_proforma->id;
                    }
                }
            }

            if ($request->status_pengerjaan == 0) {
                // Update Invoices jadi proses
                $nomor_invoices = NomorInvoicesModel::where('id', $service_kalibrasi->nomor_invoices_id)->first();
                if ($nomor_invoices != null) {
                    $nomor_invoices->status_invoice = 0;
                    $nomor_invoices->save();
                }
            }

            $service_kalibrasi->updated_by = auth()->user()->id;
            $service_kalibrasi->save();

            DB::commit();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Status Service Kalibrasi ID:' . $service_kalibrasi->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Service Kalibrasi ID:' . $service_kalibrasi->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Service Kalibrasi Berhasil Diubah'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Status Service Kalibrasi: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Service Kalibrasi Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_item_service(string $id)
    {
        $group_barang_service = GroupBarangServiceModel::find($id);
        if ($group_barang_service != null) {
            $group_barang_service->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function destroy_item_kalibrasi(string $id)
    {
        $group_barang_kalibrasi = GroupBarangKalibrasiModel::find($id);

        if ($group_barang_kalibrasi != null) {
            // Cek Kalibrasi Autolevel
            $kalibrasi_autolevel = KalibrasiAutolevelModel::where('group_barang_kalibrasi_id', $id)->first();
            if ($kalibrasi_autolevel != null) {
                $kalibrasi_autolevel->delete();
            }

            // Cek Kalibrasi Theodolite
            $kalibrasi_theodolite = KalibrasiTheodoliteModel::where('group_barang_kalibrasi_id', $id)->first();
            if ($kalibrasi_theodolite != null) {
                $kalibrasi_theodolite->delete();
            }

            // Cek Kalibrasi Total Station
            $kalibrasi_total_station = KalibrasiTotalStationModel::where('group_barang_kalibrasi_id', $id)->first();
            if ($kalibrasi_total_station != null) {
                $kalibrasi_total_station->delete();
            }

            // Cek Kalibrasi Tribach
            $kalibrasi_tribach = KalibrasiTribachModel::where('group_barang_kalibrasi_id', $id)->first();
            if ($kalibrasi_tribach != null) {
                $kalibrasi_tribach->delete();
            }

            $group_barang_kalibrasi->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function destroy_catatan(string $id)
    {
        //
        $catatan = GroupCatatanServiceKalibrasiModel::findOrFail($id);
        $catatan->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan Berhasil Dihapus',
        ]);
    }

    public function destroy(string $id)
    {
        //
    }
}
