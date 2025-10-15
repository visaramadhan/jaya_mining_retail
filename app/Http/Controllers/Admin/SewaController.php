<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportSewaExport;
use App\Models\User;
use App\Models\SewaModel;
use Jenssegers\Date\Date;
use App\Models\ProdukModel;
use Illuminate\Http\Request;
use App\Models\CustomerModel;
use App\Models\AksesorisModel;
use Yajra\DataTables\DataTables;
use App\Models\GroupItemSewaModel;
use App\Models\NomorInvoicesModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\GroupTerminSewaModel;
use Illuminate\Support\Facades\Auth;
use App\Models\GroupCatatanSewaModel;
use App\Models\GroupFotoSewaModel;
use App\Models\GroupItemTerminSewaModel;
use App\Models\ItemPengirimanSewaModel;
use App\Models\NomorProformaModel;
use App\Models\PengirimanSewaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use DateTime;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use NumberFormatter;

class SewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        //
        $title = 'Transaksi Sewa';
        return view('admin.layanan.sewa.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        $sewa = SewaModel::orderBy('sewa.id', 'desc')
            ->leftJoin('users as users_created_by', 'sewa.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'sewa.updated_by', 'users_updated_by.id')
            ->leftJoin('users as users_sales', 'sewa.sales', 'users_sales.id')
            ->leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.tipe_identitas',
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
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa != null) {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa])
                        ->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->tgl_mulai_sewa != null && request()->tgl_selesai_sewa == null) {
                    $query->whereRaw('DATE_FORMAT(tgl_mulai_sewa, "%Y-%m") = ?', [request()->tgl_mulai_sewa]);
                }
                if (request()->tgl_mulai_sewa == null && request()->tgl_selesai_sewa != null) {
                    $query->whereRaw('DATE_FORMAT(tgl_selesai_sewa, "%Y-%m") = ?', [request()->tgl_selesai_sewa]);
                }
                if (request()->status_transaksi != null) {
                    $query->where('sewa.status_transaksi', '=', request()->status_transaksi);
                }
                if (request()->tipe_identitas == 'Mitra Jaya Survey Indonesia') {
                    $query->where('customer.tipe_identitas', '=', 'Mitra Jaya Survey Indonesia');
                }
                // if (request()->tahun != null) {
                //     $query->whereRaw('YEAR(tgl_mulai_sewa) = ?', [request()->tahun]);
                // }
                if (request()->tgl_awal != null) {
                    $query->where('sewa.tgl_mulai_sewa', '>=', request()->tgl_awal);
                }
                if (request()->tgl_akhir != null) {
                    $query->where('sewa.tgl_selesai_sewa', '<=', request()->tgl_akhir);
                }
                if (request()->status_mitra == 1) {
                    $query->where('customer.grade_customer', '=', 'Mitra');
                } else {
                    $query->where('sewa.status_pkp', request()->status_pkp);
                }
            })

            ->get();

        foreach ($sewa as $s) {
            Date::setLocale('id');
            $s->tgl_mulai_sewa = Date::parse($s->tgl_mulai_sewa)->format('d F Y');
            $s->tgl_selesai_sewa = Date::parse($s->tgl_selesai_sewa)->format('d F Y');

            if ($s->status_pkp == 1) {
                $s->ppn = ($s->subtotal - $s->diskon) * 11 / 100;
                $s->status_pkp_text = 'perusahaan';
            } else if ($s->status_pkp == 0) {
                $s->status_pkp_text = 'toko';
            }

            $s->total_pembayaran = $s->subtotal - $s->diskon - $s->pph_23 + $s->biaya_pengiriman + $s->ppn;

            $s->total_pembayaran = 'Rp. ' . number_format($s->total_pembayaran, 0, ',', '.');

            $jumlah_item = GroupItemSewaModel::where('sewa_id', $s->id)
                ->where('produk_id', '!=', null)
                ->count();

            $s->jumlah_item = $jumlah_item;
        }

        return DataTables::of($sewa)
            // Change from button text to data feather icon
            ->addColumn('Aksi', function ($sewa) {
                $html = '
                    <a href="' . route('sewa.edit', ['id' => $sewa->id, 'status_pkp' => $sewa->status_pkp_text]) . '"
                        class="my-2 btn btn-sm btn-primary" id="modal-update" data-id="' . $sewa->id . '"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </a>
                    <button class="my-2 btn btn-danger dropdown-toggle btn-sm" type="button"
                        id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                    </button>
                    <div class="dropdown-menu" style="width: 20%;" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="' . route('sewa.cetak_delivery_note', $sewa->id) . '" target="_blank">Cetak Delivery Note</a>
                        <a class="dropdown-item" href="' . route('sewa.cetak_penarikan_unit', $sewa->id) . '" target="_blank">Cetak Penarikan Unit</a>
                        <div class="dropdown-divider"></div>
                ';

                if ($sewa->nomor_proforma_id != null && $sewa->status_termin != 1) {
                    if ($sewa->status_pkp == 1) {
                        $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_proforma', ['id' => $sewa->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma</a>';
                    }

                    if ($sewa->status_pkp == 0) {
                        $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_proforma', ['id' => $sewa->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma</a>';
                    }
                }

                if ($sewa->nomor_invoices_id != null && $sewa->status_termin != 1) {
                    if ($sewa->status_pkp == 1) {
                        $html .= '
                        <a class="dropdown-item" href="' . route('sewa.cetak_invoice', ['id' => $sewa->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices</a>
                        <a class="dropdown-item" href="' . route('sewa.cetak_kwitansi', ['id' => $sewa->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi</a>
                    ';
                    }
                    if ($sewa->status_pkp == 0) {
                        $html .= '
                        <a class="dropdown-item" href="' . route('sewa.cetak_invoice', ['id' => $sewa->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices</a>
                        <a class="dropdown-item" href="' . route('sewa.cetak_kwitansi', ['id' => $sewa->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi</a>
                    ';
                    }
                } else if ($sewa->nomor_invoices_id == null && $sewa->status_termin != 1) {
                    $html .= '<button class="dropdown-item disabled">Cetak Invoices</button>';
                    $html .= '<button class="dropdown-item disabled">Cetak Kwitansi</button>';
                }

                if ($sewa->status_termin == 1) {

                    $termin_proforma = GroupTerminSewaModel::where('sewa_id', $sewa->id)->where('status_aktif', 1)
                        ->get();

                    if (count($termin_proforma) > 0) {
                        foreach ($termin_proforma as $t) {
                            if ($t->nomor_proforma_id != null) {
                                if ($sewa->status_pkp == 1) {
                                    $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_proforma_termin', ['id' => $t->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma Termin Ke-' . $t->nomor . '</a>';
                                }

                                if ($sewa->status_pkp == 0) {
                                    $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_proforma_termin', ['id' => $t->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma Termin Ke-' . $t->nomor . '</a>';
                                }
                            }
                        }
                    } else {
                        $html .= '<button class="dropdown-item disabled">Termin Proforma belum Aktif!</button>';
                    }

                    $termin_invoice = GroupTerminSewaModel::where('sewa_id', $sewa->id)->where('status_aktif', 2)
                        ->get();

                    if (count($termin_invoice) > 0) {
                        foreach ($termin_invoice as $t) {
                            if ($sewa->status_pkp == 1) {
                                $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_invoice_termin', ['id' => $t->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_kwitansi_termin', ['id' => $t->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<div class="dropdown-divider"></div>';
                            }

                            if ($sewa->status_pkp == 0) {
                                $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_invoice_termin', ['id' => $t->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<a class="dropdown-item" href="' . route('sewa.cetak_kwitansi_termin', ['id' => $t->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<div class="dropdown-divider"></div>';
                            }
                        }
                    } else {
                        $html .= '<button class="dropdown-item disabled">Termin Invoice belum Aktif!</button>';
                    }
                }

                $html .= '
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="' . route('sewa.cetak_perjanjian', $sewa->id) . '" target="_blank">Cetak Perjanjian</a>
                </div>

                <a href="' . route('sewa.report_sewa', ['id' => $sewa->id, 'status_pkp' => $sewa->status_pkp_text]) . '"
                    target="_blank" class="my-2 btn btn-sm btn-success"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Export">
                    <i class="link-icon" height="19" width="19" data-feather="file-text"></i>
                </a>
            ';

                return $html;
            })
            ->addColumn('no_transaksi', function ($sewa) {
                $html = '<button type="button" class="btn btn-link btn-detail" data-id="' . $sewa->id . '">' . $sewa->no_transaksi . '</button>';
                return $html;
            })
            ->rawColumns(['Aksi', 'no_transaksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($status_pkp)
    {
        //
        $title = 'Tambah Transaksi Sewa';
        return view('admin.layanan.sewa.create', compact('title', 'status_pkp'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());
        if ($request->nama_produk_aksesoris == null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk atau Aksesoris tidak boleh kosong'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'nullable',
            'alamat_customer' => 'nullable',
            'tgl_lahir' => 'nullable|date',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'nullable|numeric',
            'nama_perusahaan' => 'nullable',
            'nomor_perjanjian' => 'string|required',
            'perihal' => 'string|required',
            'status_durasi_sewa' => 'required',
            'nama_barang.*' => 'string|nullable',
            'nama_aksesoris.*' => 'string|nullable',
            'tgl_mulai_sewa' => 'required|date',
            'tgl_selesai_sewa' => 'required|date',
            'lokasi_sewa' => 'required|string',
            'biaya_pengiriman' => 'required',
            'status_termin' => 'required',
            'mekanisme_payment' => 'required',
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

        // Cek stok aksesoris
        if ($request->nama_produk_aksesoris != null) {
            for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                if (str_contains($request->nama_produk_aksesoris[$i], '_aksesoris')) {
                    $aksesoris = AksesorisModel::findOrFail($request->nama_produk_aksesoris[$i]);
                    if ($aksesoris->jumlah_stok_sewa < $request->qty_produk_aksesoris[$i]) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Stok Aksesoris ' . $aksesoris->nama_aksesoris . ' tidak mencukupi'
                        ]);
                    }
                }
            }
        }

        DB::beginTransaction();
        try {

            if ($request->status_termin == 0) {
                if ($request->status_invoice_proforma == 1) {
                    // Create Proforma
                    $nomor_proforma = new NomorProformaModel();
                    $nomor_proforma->status_pkp = $request->status_pkp;

                    if ($request->status_pkp == 1) {
                        $nomor_proforma->kode = '2002';
                    } else if ($request->status_pkp == 0) {
                        $nomor_proforma->kode = '2102';
                    }

                    $nomor_proforma->save();
                } else if ($request->status_invoice_proforma == 2) {
                    // Create Invoices
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $request->status_pkp;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1302';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1402';
                    }

                    $nomor_invoices->tgl_dibuat = Date::now();

                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;

                    $nomor_invoices->save();
                }
            }

            // Customer lama
            if ($request->customer_baru_lama == 2) {
                $customer_id = $request->customer_id;
            }

            // Customer Baru
            if ($request->customer_baru_lama == 1) {
                // Cek Customer
                if ($request->tipe_identitas != null && $request->no_identitas != null) {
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

            $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }

            $sewa = new SewaModel();
            $sewa->status_pkp = $request->status_pkp;
            $sewa->sales = $request->sales;
            $sewa->nomor_perjanjian = $request->nomor_perjanjian;
            $sewa->status_termin = $request->status_termin;
            $sewa->mekanisme_payment = $request->mekanisme_payment;
            $sewa->pihak_pengirim = $request->pihak_pengirim;
            $sewa->mekanisme_pengirim = $request->mekanisme_pengirim;

            if ($request->status_termin == 0) {
                if ($request->status_invoice_proforma == 1) {
                    $sewa->nomor_proforma_id = $nomor_proforma->id;
                } else if ($request->status_invoice_proforma == 2) {
                    $sewa->nomor_invoices_id = $nomor_invoices->id;
                }
            }

            $sewa->customer_id = $customer_id;
            $sewa->status_durasi_sewa = $request->status_durasi_sewa;
            $sewa->tgl_mulai_sewa = $request->tgl_mulai_sewa;
            $sewa->tgl_selesai_sewa = $request->tgl_selesai_sewa;
            $sewa->subtotal = 0;

            $sewa->diskon = $diskon;
            $sewa->biaya_pengiriman = $biaya_pengiriman;
            $sewa->lokasi_sewa = $request->lokasi_sewa;
            $sewa->perihal = $request->perihal;
            $sewa->purchasing_order = $request->purchasing_order;
            $sewa->created_by = auth()->user()->id;
            $sewa->updated_by = auth()->user()->id;
            $sewa->save();

            if ($request->catatan != null) {
                // $i = 0;
                foreach ($request->catatan as $key => $catatanValue) {
                    if (!empty($catatanValue)) {
                        // dd($key);
                        $catatan_sewa = new GroupCatatanSewaModel();
                        $catatan_sewa->sewa_id = $sewa->id;
                        $catatan_sewa->catatan = $catatanValue;
                        $catatan_sewa->urutan = $key + 1;
                        $catatan_sewa->save();
                    }
                }
            }

            $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
            // dd($harga_produk_aksesoris);
            if ($request->nama_produk_aksesoris != null) {
                for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                    $group_item_sewa = new GroupItemSewaModel();
                    $group_item_sewa->sewa_id = $sewa->id;
                    $group_item_sewa->harga = $harga_produk_aksesoris[$i];

                    // Cek ID Apakah Produk atau Aksesoris
                    if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                        // Produk
                        $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);
                        $group_item_sewa->urutan = $i + 1;
                        $group_item_sewa->produk_id = $produk_id;
                        $group_item_sewa->total = $harga_produk_aksesoris[$i];
                        $group_item_sewa->save();

                        $produk = ProdukModel::findOrFail($produk_id);
                        $produk->status_stok = 0;
                        $produk->save();
                    }

                    if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                        // Aksesoris
                        $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                        $group_item_sewa->urutan = $i + 1;
                        $group_item_sewa->aksesoris_id = $aksesoris_id;
                        $group_item_sewa->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                        $group_item_sewa->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                        $group_item_sewa->save();

                        $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                        $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa - $request->qty_produk_aksesoris[$i];
                        $aksesoris->save();
                    }
                }
            }

            // Hitung diskon dan biaya pengiriman per item
            $group_item_sewa = GroupItemSewaModel::where('sewa_id', $sewa->id)
                ->where('total', '!=', null)
                ->where('total', '!=', 0)
                ->get();

            if ($diskon != '' || $diskon != null) {

                $diskon_per_item = $diskon / count($group_item_sewa);
            } else {
                $diskon_per_item = 0;
            }

            if ($biaya_pengiriman != '' || $biaya_pengiriman != null) {
                $biaya_pengiriman_per_item = $biaya_pengiriman / count($group_item_sewa);
            } else {
                $biaya_pengiriman_per_item = 0;
            }

            foreach ($group_item_sewa as $item) {
                $item->diskon = $diskon_per_item;
                $item->biaya_pengiriman = $biaya_pengiriman_per_item;
                $item->save();
            }
            // Hitung Subtotal
            $subtotal = GroupItemSewaModel::where('sewa_id', $sewa->id)->sum('total');
            //Masukin Subtotal ke Sewa
            $sewa = SewaModel::findOrFail($sewa->id);
            $sewa->subtotal = $subtotal;
            if ($request->status_pph_23 == 1) {
                $sewa->pph_23 = ($subtotal - $sewa->diskon) * 2 / 100;
            }

            $sewa->save();

            // Termin
            if ($request->status_termin == 1) {
                for ($i = 0; $i < count($request->nomor); $i++) {
                    $termin = new GroupTerminSewaModel();
                    $termin->sewa_id = $sewa->id;
                    $termin->nomor = $request->nomor[$i];
                    $termin->status_aktif = $request->status_aktif[$i];
                    $termin->persentase = $request->persentase[$i];

                    if ($request->status_aktif[$i] == 1) {
                        $nomor_proforma = new NomorProformaModel();
                        $nomor_proforma->status_pkp = $request->status_pkp;

                        if ($request->status_pkp == 1) {
                            $nomor_proforma->kode = '2002';
                        } else if ($request->status_pkp == 0) {
                            $nomor_proforma->kode = '2102';
                        }

                        $nomor_proforma->save();
                        $termin->nomor_proforma_id = $nomor_proforma->id;
                    }

                    if ($request->status_aktif[$i] == 2) {
                        $nomor_invoices = new NomorInvoicesModel();
                        $nomor_invoices->status_pkp = $request->status_pkp;
                        $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                        if ($nomor_invoices->status_pkp == 0) {
                            $nomor_invoices->kode = '1302';
                        }

                        if ($nomor_invoices->status_pkp == 1) {
                            $nomor_invoices->kode = '1402';
                        }

                        $nomor_invoices->tgl_dibuat = Date::now();
                        $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                        $nomor_invoices->save();
                        $termin->nomor_invoices_id = $nomor_invoices->id;
                    }

                    $termin->save();

                    // Create item based on termin
                    $group_item_sewa = GroupItemSewaModel::where('sewa_id', $sewa->id)
                        ->get();

                    foreach ($group_item_sewa as $item) {
                        $group_item_termin_sewa = new GroupItemTerminSewaModel();
                        $group_item_termin_sewa->group_termin_sewa_id = $termin->id;
                        $group_item_termin_sewa->group_item_sewa_id = $item->id;
                        $group_item_termin_sewa->subtotal = $item->total * $termin->persentase / 100;
                        $group_item_termin_sewa->biaya_pengiriman = $item->biaya_pengiriman * $termin->persentase / 100;
                        $group_item_termin_sewa->diskon = $item->diskon * $termin->persentase / 100;
                        $group_item_termin_sewa->save();
                    }
                }
            }

            if ($sewa->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else if ($sewa->status_pkp == 0) {
                $status_pkp_text = 'toko';
            }


            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Sewa ID:' . $sewa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Sewa ID:' . $sewa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Sewa Berhasil Ditambah',
                'redirect' => route('sewa.index', ['status_pkp' => $status_pkp_text]),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Sewa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Sewa Gagal Ditambah, Harap Hubungi Tim Kami.',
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

    public function detail_item(string $id)
    {
        $sewa = SewaModel::findOrFail($id);
        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'produk.serial_number',
                'produk.sku as sku_produk',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan',
                'aksesoris.sku as sku_aksesoris',
                'group_item_sewa.*'
            )
            ->orderBy('group_item_sewa.urutan', 'asc')
            ->get();

        foreach ($group_item_sewa as $item) {
            if ($item->sku_aksesoris == null) {
                $item->sku_aksesoris = '';
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $group_item_sewa,
            'no_transaksi' => $sewa->no_transaksi,
        ]);
    }

    public function report_sewa(Request $request, string $status_pkp, $id)
    {
        // New Code
        // Init Status PKP
        if ($status_pkp == 'perusahaan') {
            $status_pkp = 1;
        } else if ($status_pkp == 'toko') {
            $status_pkp = 0;
        }
        if ($id == 'full') {
            $report_sewa = NomorInvoicesModel::leftJoin('sewa', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->leftJoin('group_termin_sewa', 'group_termin_sewa.sewa_id', '=', 'sewa.id')
                ->leftJoin('nomor_invoices as nomor_invoices_termin', 'nomor_invoices_termin.id', '=', 'group_termin_sewa.nomor_invoices_id')
                ->leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
                ->leftJoin('group_item_sewa', 'group_item_sewa.sewa_id', '=', 'sewa.id')
                ->leftJoin('produk', 'produk.id', '=', 'group_item_sewa.produk_id')
                ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->leftJoin('aksesoris', 'aksesoris.id', '=', 'group_item_sewa.aksesoris_id')
                ->where('sewa.nomor_invoices_id', '!=', null)
                ->where('sewa.status_pkp', $status_pkp)
                ->where(function ($query) use ($request) {
                    if ($request->tgl_awal != null) {
                        $query->where('sewa.tgl_mulai_sewa', '>=', $request->tgl_awal);
                    }
                    if ($request->tgl_akhir != null) {
                        $query->where('sewa.tgl_selesai_sewa', '<=', $request->tgl_akhir);
                    }
                })
                ->select(
                    'nomor_invoices.tgl_dibuat as tgl_invoices',
                    'nomor_invoices.no_invoice as nomor_invoices',
                    'nomor_invoices_termin.nomor as nomor_invoices_termin',
                    'nomor_invoices_termin.tgl_dibuat as tgl_invoices_termin',
                    'customer.nama_customer',
                    'customer.nama_perusahaan',
                    'group_item_sewa.*',
                    'alat_produk.alat',
                    'brand_produk.brand',
                    'tipe_produk.tipe',
                    'produk.serial_number',
                    'produk.pemilik_barang',
                    'aksesoris.nama_aksesoris',
                    'sewa.tgl_mulai_sewa',
                    'sewa.tgl_selesai_sewa',
                    'sewa.status_transaksi',
                    'nomor_invoices.cashback',
                    'sewa.biaya_pengiriman',
                    'nomor_invoices.pph_23',
                    // 'nomor_invoices.tgl_pembayaran',
                    // 'nomor_invoices.tipe_pembayaran',
                    // 'nomor_invoices.selisih',
                    'sewa.status_termin',
                    'sewa.status_pkp',
                    'nomor_invoices.id as nomor_invoices_id',
                )
                ->get();
            // dd($report_sewa);
        } else if ($id != 'full') {
            $report_sewa = NomorInvoicesModel::leftJoin('sewa', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
                ->leftJoin('group_item_sewa', 'group_item_sewa.sewa_id', '=', 'sewa.id')
                ->leftJoin('produk', 'produk.id', '=', 'group_item_sewa.produk_id')
                ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->leftJoin('aksesoris', 'aksesoris.id', '=', 'group_item_sewa.aksesoris_id')
                ->where('sewa.nomor_invoices_id', '!=', null)
                ->where('group_item_sewa.sewa_id', $id)
                ->where('sewa.status_pkp', $status_pkp)
                ->select(
                    'nomor_invoices.tgl_dibuat as tgl_invoices',
                    'nomor_invoices.no_invoice as nomor_invoices',
                    'customer.nama_customer',
                    'customer.nama_perusahaan',
                    'group_item_sewa.*',
                    'alat_produk.alat',
                    'brand_produk.brand',
                    'tipe_produk.tipe',
                    'produk.serial_number',
                    'produk.pemilik_barang',
                    'aksesoris.nama_aksesoris',
                    'sewa.tgl_mulai_sewa',
                    'sewa.tgl_selesai_sewa',
                    'sewa.status_transaksi',
                    'nomor_invoices.cashback',
                    'sewa.biaya_pengiriman',
                    'nomor_invoices.pph_23',
                    // 'nomor_invoices.tgl_pembayaran',
                    // 'nomor_invoices.tipe_pembayaran',
                    // 'nomor_invoices.selisih',
                    'sewa.status_termin',
                    'sewa.status_pkp',
                    'nomor_invoices.id as nomor_invoices_id',
                )
                ->get();
        }

        $sewa_id = null;
        foreach ($report_sewa as $item) {
            if ($item->status_termin == 1) {
                $termin_sewa = GroupTerminSewaModel::where('nomor_invoices_id', $item->nomor_invoices_id)
                    ->first();

                $group_item_termin_sewa = GroupItemTerminSewaModel::where('group_item_sewa_id', $item->id)
                    ->first();

                if ($termin_sewa != null) {
                    $item->total = $item->total * $termin_sewa->persentase / 100;
                }

                if ($group_item_termin_sewa != null) {
                    $item->jumlah_dibayar = $group_item_termin_sewa->jumlah_dibayar;
                    $item->selisih = $group_item_termin_sewa->selisih;
                }

                $item->nomor_invoices = $item->nomor_invoices_termin;
                $item->tgl_invoices = $item->tgl_invoices_termin;
            }
            // Hitung Jumlah Hari
            $tgl_selesai_sewa = new DateTime($item->tgl_selesai_sewa);
            $tgl_mulai_sewa = new DateTime($item->tgl_mulai_sewa);
            $interval = $tgl_mulai_sewa->diff($tgl_selesai_sewa);
            $item->jumlah_hari = $interval->format('%r%a');

            if ($item->jumlah_hari == 0) {
                $item->jumlah_hari = 1;
            }

            // Hitung harga per hari
            $item->harga_per_hari = $item->total / $item->jumlah_hari;

            // Menentukan item
            if ($sewa_id != null) {
                if ($item->sewa_id == $sewa_id) {
                    $item->biaya_pengiriman = 0;
                    $item->cashback = 0;
                    $item->pph_23 = 0;
                    $item->selisih = 0;
                }
            }
            // Hitung total uang masuk ke jaya

            if ($item->status_pkp == 1) {
                $item->ppn = $item->total * 11 / 100;
                // dd($item->ppn);
            }

            $item->total_uang_masuk = $item->total - $item->biaya_pengiriman - $item->cashback - $item->pph_23 - $item->ppn;

            // Format penanggalan
            $item->tgl_invoices = Date::parse($item->tgl_invoices)->format('d/m/Y');
            $item->tgl_mulai_sewa = Date::parse($item->tgl_mulai_sewa)->format('d/m/Y');
            $item->tgl_selesai_sewa = Date::parse($item->tgl_selesai_sewa)->format('d/m/Y');
            $item->tgl_pembayaran = Date::parse($item->tgl_pembayaran)->format('d/m/Y');

            $sewa_id = $item->sewa_id;
        }

        if ($status_pkp == 1) {
            $status_pkp_text = 'Perusahaan';
        } else if ($status_pkp == 0) {
            $status_pkp_text = 'Toko';
        }

        $filename = 'Report Sewa ' . $status_pkp_text . '.xlsx';

        return Excel::download(new ReportSewaExport($report_sewa, $status_pkp), $filename, \Maatwebsite\Excel\Excel::XLSX, [
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Cetak Proforma, Invoices dan Kwitansi
     */
    public function cetak_proforma(string $id, $tipe_proforma)
    {
        // dd($id, $tipe_invoice);
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_proforma', 'sewa.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at'
            )
            ->where('sewa.id', $id)
            ->first();

        $sewa->tipe_proforma = $tipe_proforma;

        $title = $sewa->no_proforma . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_sewa.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->orderBy('group_item_sewa.urutan', 'asc')
            ->get();

        // $catatan_sewa = GroupCatatanSewaModel::where('sewa_id', $id)->get();

        // $group_item_sewa = $sewa->group_item_sewa;
        $catatan_sewa = $sewa->group_catatan_sewa;

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        // $subtotal_item = $group_item_sewa->sum('total');
        $jumlah = $group_item_sewa->sum('jumlah');

        if ($sewa->status_pkp == 1) {
            $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11 / 100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $sewa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($sewa->total_pembayaran));

        Date::setLocale('id');
        $sewa->tgl_dibuat = Date::parse($sewa->created_at)->format('d F Y');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d M y');
        $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_proforma', compact('sewa', 'title', 'group_item_sewa', 'jumlah', 'catatan_sewa'));
        return $pdf->stream($sewa->no_proforma . ' - ' . $sewa->nama_customer . '.pdf');
    }

    public function cetak_proforma_termin(string $id, $tipe_proforma)
    {
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_sewa', 'sewa.id', '=', 'group_termin_sewa.sewa_id')
            ->leftJoin('nomor_proforma', 'group_termin_sewa.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at',
                'group_termin_sewa.nomor as nomor_termin',
                'group_termin_sewa.persentase as persentase_termin'
            )
            ->where('group_termin_sewa.id', $id)
            ->first();

        $sewa->tipe_proforma = $tipe_proforma;

        $title = $sewa->no_invoice . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $sewa->id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_sewa.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->orderBy('group_item_sewa.urutan', 'asc')
            ->get();

        // $group_item_sewa = $sewa->group_item_sewa;
        $catatan_sewa = $sewa->group_catatan_sewa;

        // $catatan_sewa = GroupCatatanSewaModel::where('sewa_id', $sewa->id)->get();

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        if ($sewa->status_pkp == 1) {
            $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11 / 100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $sewa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($sewa->total_pembayaran * $sewa->persentase_termin / 100)));

        $jumlah = $group_item_sewa->sum('jumlah');

        Date::setLocale('id');
        $sewa->tgl_dibuat = Date::parse($sewa->created_at)->format('d F Y');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d M y');
        $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_proforma_termin', compact('sewa', 'title', 'group_item_sewa', 'jumlah', 'catatan_sewa'));
        return $pdf->stream('PR.' . $sewa->no_invoice . ' - ' . $sewa->nama_customer . '.pdf');
    }

    public function cetak_invoice(string $id, $tipe_invoice)
    {
        // dd($id, $tipe_invoice);
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.tgl_cetak_invoice',
            )
            ->where('sewa.id', $id)
            ->first();

        $sewa->tipe_invoice = $tipe_invoice;

        $title = $sewa->no_invoice . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_sewa.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->orderBy('group_item_sewa.urutan', 'asc')
            ->get();

        // $catatan_sewa = GroupCatatanSewaModel::where('sewa_id', $id)->get();

        // $group_item_sewa = $sewa->group_item_sewa;
        $catatan_sewa = $sewa->group_catatan_sewa;

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        // $subtotal_item = $group_item_sewa->sum('total');
        $jumlah = $group_item_sewa->sum('jumlah');

        if ($sewa->status_pkp == 1) {
            $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11 / 100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $sewa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($sewa->total_pembayaran));

        Date::setLocale('id');

        if ($sewa->tgl_cetak_invoice != null) {
            $sewa->tgl_dibuat = $sewa->tgl_cetak_invoice;
        }

        $sewa->tgl_dibuat = Date::parse($sewa->tgl_dibuat)->format('d F Y');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d M y');
        $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_invoice', compact('sewa', 'title', 'group_item_sewa', 'jumlah', 'catatan_sewa'));
        return $pdf->stream($sewa->no_invoice . ' - ' . $sewa->nama_customer . '.pdf');
    }

    public function cetak_invoice_termin(string $id, $tipe_invoice)
    {
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_sewa', 'sewa.id', '=', 'group_termin_sewa.sewa_id')
            ->leftJoin('nomor_invoices', 'group_termin_sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.tgl_cetak_invoice',
                'group_termin_sewa.nomor as nomor_termin',
                'group_termin_sewa.persentase as persentase_termin'
            )
            ->where('group_termin_sewa.id', $id)
            ->first();

        $sewa->tipe_invoice = $tipe_invoice;

        $title = $sewa->no_invoice . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $sewa->id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_sewa.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->orderBy('group_item_sewa.urutan', 'asc')
            ->get();

        // $group_item_sewa = $sewa->group_item_sewa;
        $catatan_sewa = $sewa->group_catatan_sewa;

        // $catatan_sewa = GroupCatatanSewaModel::where('sewa_id', $sewa->id)->get();

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        if ($sewa->status_pkp == 1) {
            $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11 / 100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $sewa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($sewa->total_pembayaran * $sewa->persentase_termin / 100)));

        $jumlah = $group_item_sewa->sum('jumlah');

        Date::setLocale('id');
        if ($sewa->tgl_cetak_invoice != null) {
            $sewa->tgl_dibuat = $sewa->tgl_cetak_invoice;
        }

        $sewa->tgl_dibuat = Date::parse($sewa->tgl_dibuat)->format('d F Y');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d M y');
        $sewa->tgl_selesai_sewa = Date::parse($sewa->tgl_selesai_sewa)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_invoice_termin', compact('sewa', 'title', 'group_item_sewa', 'jumlah', 'catatan_sewa'));
        return $pdf->stream($sewa->no_invoice . ' - ' . $sewa->nama_customer . '.pdf');
    }

    public function cetak_kwitansi(string $id, $tipe_kwitansi)
    {
        //
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.nomor',
                'nomor_invoices.tgl_cetak_invoice'
            )
            ->where('sewa.id', $id)
            ->first();

        $sewa->tipe_kwitansi = $tipe_kwitansi;

        $tahun = Date::parse($sewa->tgl_dibuat)->format('Y');
        // $sewa->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$sewa->nomor;
        $sewa->no_kwitansi = $sewa->no_invoice;
        $title = $sewa->no_invoice;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'produk.serial_number',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_sewa.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->get();

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        $jumlah = $group_item_sewa->sum('jumlah');

        Date::setLocale('id');
        $sewa->tgl_dibuat = Date::parse($sewa->tgl_dibuat)->format('d F Y');
        if ($sewa->tgl_cetak_invoice != null) {
            $sewa->tgl_cetak_invoice = Date::parse($sewa->tgl_cetak_invoice)->format('d F Y');
        }
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d F Y');

        if ($sewa->status_pkp == 1) {
            $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11 / 100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $sewa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($sewa->total_pembayaran));

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_kwitansi', compact('sewa', 'title', 'group_item_sewa', 'jumlah'))->setPaper('a4', 'landscape');
        return $pdf->stream($sewa->no_kwitansi . ' - ' . $sewa->nama_customer .  '.pdf');
    }

    public function cetak_kwitansi_termin(string $id, $tipe_kwitansi)
    {
        //
        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_sewa', 'sewa.id', '=', 'group_termin_sewa.sewa_id')
            ->leftJoin('nomor_invoices', 'group_termin_sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'sewa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.nomor',
                'nomor_invoices.tgl_cetak_invoice',
                'group_termin_sewa.nomor as nomor_termin',
                'group_termin_sewa.persentase as persentase_termin'
            )
            ->where('group_termin_sewa.id', $id)
            ->first();

        $sewa->tipe_kwitansi = $tipe_kwitansi;

        $tahun = Date::parse($sewa->tgl_dibuat)->format('Y');
        // $sewa->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$sewa->nomor;
        $sewa->no_kwitansi = $sewa->no_invoice;
        $title = $sewa->no_invoice;

        $group_item_sewa = GroupItemSewaModel::leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_sewa.sewa_id', $sewa->id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'produk.serial_number',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_sewa.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->get();

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        $jumlah = $group_item_sewa->sum('jumlah');

        Date::setLocale('id');
        $sewa->tgl_dibuat = Date::parse($sewa->tgl_dibuat)->format('d F Y');
        if ($sewa->tgl_cetak_invoice != null) {
            $sewa->tgl_cetak_invoice = Date::parse($sewa->tgl_cetak_invoice)->format('d F Y');
        }
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d F Y');

        // Hitung Total Pembayaran Termin
        if ($sewa->status_pkp == 1) {
            $sewa->ppn = ($sewa->subtotal - $sewa->diskon) * 11 / 100;
        }

        $sewa->total_pembayaran = $sewa->subtotal + $sewa->biaya_pengiriman - $sewa->diskon - $sewa->pph_23 + $sewa->ppn;

        $sewa->total_pembayaran = $sewa->total_pembayaran * $sewa->persentase_termin / 100;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $sewa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($sewa->total_pembayaran));

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_kwitansi_termin', compact('sewa', 'title', 'group_item_sewa', 'jumlah'))->setPaper('a4', 'landscape');
        return $pdf->stream($sewa->no_kwitansi . ' - ' . $sewa->nama_customer .  '.pdf');
    }

    // Cetak Penarikan Unit
    public function cetak_penarikan_unit(string $id)
    {
        $user = User::where('id', Auth::user()->id)
            ->select('name as nama', 'jabatan')
            ->first();

        $sewa = SewaModel::where('sewa.id', $id)
            ->leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.nama_perusahaan')
            ->first();

        Date::setLocale('id');
        $sewa->tgl_sekarang = Date::now()->format('d F Y');

        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('F Y');

        $group_item_sewa = GroupItemSewaModel::where('sewa_id', $id)
            ->leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->select('group_item_sewa.*', 'alat_produk.alat', 'brand_produk.brand', 'tipe_produk.tipe', 'aksesoris.nama_aksesoris', 'aksesoris.keterangan')
            ->get();

        $title = 'Sewa - Penarikan Unit - ' . $sewa->no_transaksi . ' - ' . $sewa->nama_customer;

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_penarikan_unit', compact('title', 'group_item_sewa', 'sewa', 'user'));
        return $pdf->stream($title . '.pdf');
    }

    // Cetak Perjanjian
    public function cetak_perjanjian(string $id)
    {
        Date::setLocale('id');
        $hari = Date::now()->format('l');
        $tanggal = Date::now()->format('d');
        $bulan = Date::now()->format('F');
        $tahun = Date::now()->format('Y');

        $tanggal_huruf = new NumberFormatter('id', NumberFormatter::SPELLOUT);
        $tahun_huruf = new NumberFormatter('id', NumberFormatter::SPELLOUT);

        $tanggal = ucwords($tanggal_huruf->format($tanggal));
        $tahun = ucwords($tahun_huruf->format($tahun));

        $tanggal_full_huruf = $hari . ', Tanggal ' . $tanggal . ' ' . $bulan . ' Tahun ' . $tahun;

        $title = 'Cetak Perjanjian';

        $sewa = SewaModel::leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.nama_perusahaan', 'customer.no_hp_customer')
            ->where('sewa.id', $id)
            ->first();

        $pdf = PDF::loadView('admin.sewa.cetak_perjanjian', compact('title', 'tanggal_full_huruf', 'sewa'));
        return $pdf->stream('Perjanjian.pdf');
    }

    // Cetak Delivery Note
    public function cetak_delivery_note(string $id)
    //
    {
        $sewa = SewaModel::where('sewa.id', $id)
            ->leftJoin('customer', 'sewa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('sewa.*', 'customer.nama_customer', 'customer.no_hp_customer', 'customer.alamat_customer', 'customer.nama_perusahaan', 'nomor_invoices.nomor')
            ->first();

        $title = 'DN - ' . $sewa->no_transaksi . ' - ' . $sewa->nama_customer;

        $group_item_sewa = GroupItemSewaModel::where('sewa_id', $id)
            ->leftJoin('produk', 'group_item_sewa.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_sewa.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'group_item_sewa.*',
                'aksesoris.keterangan as keterangan_aksesoris',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
            )
            ->orderBy('group_item_sewa.total', 'desc')
            ->get();

        foreach ($group_item_sewa as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        $jumlah = $group_item_sewa->sum('jumlah');

        Date::setLocale('id');
        $sewa->tgl_mulai_sewa = Date::parse($sewa->tgl_mulai_sewa)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.sewa.cetak_delivery_note', compact('sewa', 'title', 'group_item_sewa', 'jumlah'));
        return $pdf->stream('DN - ' . $sewa->no_transaksi . ' - ' . $sewa->nama_customer . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $title = 'Edit Transaksi Sewa';
        $sewa = SewaModel::findOrFail($id);
        $customer = $sewa->customer;
        $group_catatan_sewa = $sewa->group_catatan_sewa;
        $invoice = $sewa->invoice;
        $group_item_sewa = $sewa->group_item_sewa;
        $group_termin_sewa = GroupTerminSewaModel::where('sewa_id', $id)
            ->leftJoin('nomor_invoices', 'group_termin_sewa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('group_termin_sewa.*', 'nomor_invoices.tgl_jatuh_tempo', 'nomor_invoices.tgl_cetak_invoice')
            ->get();
        // BARANG sku TIPE, SERIAL NUMBER, ALAT PRODUK, BRAND
        $sales = $sewa->sales_data;

        $pengiriman_sewa = PengirimanSewaModel::where('sewa_id', $id)->first();

        $item_pengiriman_sewa = null;

        if ($pengiriman_sewa) {
            $item_pengiriman_sewa = ItemPengirimanSewaModel::where('pengiriman_sewa_id', $pengiriman_sewa->id)->get();
        }

        return view(
            'admin.layanan.sewa.edit',
            compact(
                'title',
                'sewa',
                'group_item_sewa',
                'group_catatan_sewa',
                'group_termin_sewa',
                'status_pkp',
                'customer',
                'sales',
                'invoice',
                'pengiriman_sewa',
                'item_pengiriman_sewa'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        if ($request->nama_produk_aksesoris == null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk atau Aksesoris tidak boleh kosong'
            ]);
        }

        if ($request->ubah_customer == 0 || $request->customer_baru_lama == 1) {
            $validator = Validator::make($request->all(), [
                'tipe_identitas' => 'nullable',
                'no_identitas' => 'nullable',
                'nama_customer' => 'required',
                'alamat_customer' => 'required',
                'tgl_lahir' => 'nullable|date',
                'email_customer' => 'nullable|email',
                'no_hp_customer' => 'required|numeric',
                'nomor_perjanjian' => 'required',
                'nama_perusahaan' => 'nullable',
                'perihal' => 'string|required',
                'status_durasi_sewa' => 'required',
                'nama_barang.*' => 'string|nullable',
                'nama_aksesoris.*' => 'string|nullable',
                'tgl_mulai_sewa' => 'required|date',
                'tgl_selesai_sewa' => 'required|date',
                'lokasi_sewa' => 'required|string',
                'biaya_pengiriman' => 'required',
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
                'nomor_perjanjian' => 'required',
                'perihal' => 'string|required',
                'nama_barang.*' => 'string|nullable',
                'nama_aksesoris.*' => 'string|nullable',
                'tgl_mulai_sewa' => 'required|date',
                'tgl_selesai_sewa' => 'required|date',
                'lokasi_sewa' => 'required|string',
                'biaya_pengiriman' => 'required',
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
            $sewa = SewaModel::findOrFail($id);

            if ($request->ubah_customer == 0) {
                $customer = CustomerModel::findOrFail($sewa->customer_id);

                if ($request->tipe_identitas != null && $request->no_identitas != null) {
                    if ($customer->no_identitas != $request->no_identitas) {
                        $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->where('id', '!=', $sewa->customer_id)->first();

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

                    $sewa->customer_id = $customer->id;
                }

                if ($request->customer_baru_lama == 2) {
                    // Old Customer
                    $sewa->customer_id = $request->customer_id;
                }
            }

            // Untuk Tanggal Jatuh Tempo dan Tanggal Cetak Invoice, Cek Termin Terlebih dahulu
            if ($request->status_termin == null) {
                $request->status_termin == 0;
            } else {
                $sewa->status_termin = $request->status_termin;
            }
            if ($sewa->status_termin == 0) {
                // Set Tanggal Jatuh Tempo Invoices
                if ($sewa->nomor_invoices_id != null) {
                    $nomor_invoices = NomorInvoicesModel::where('id', $sewa->nomor_invoices_id)->first();
                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                    if ($request->tgl_cetak_invoice != null) {
                        $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice)->format('dmY');
                        $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                        $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                    }
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                    $nomor_invoices->save();
                } else if ($sewa->nomor_invoices_id == null && $request->status_invoice == 1) {
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $sewa->status_pkp;
                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1302';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1402';
                    }

                    $nomor_invoices->tgl_dibuat = Date::now();
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                    $nomor_invoices->save();
                    $sewa->nomor_invoices_id = $nomor_invoices->id;
                }
            }

            $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);

            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }

            $sewa->nomor_perjanjian = $request->nomor_perjanjian;

            if ($sewa->status_termin != 1) {
                $sewa->status_termin = $request->status_termin;
            }
            $sewa->mekanisme_payment = $request->mekanisme_payment;
            $sewa->pihak_pengirim = $request->pihak_pengirim;
            $sewa->mekanisme_pengirim = $request->mekanisme_pengirim;
            $sewa->sales = $request->sales;
            $sewa->status_durasi_sewa = $request->status_durasi_sewa;
            $sewa->perihal = $request->perihal;
            $sewa->purchasing_order = $request->purchasing_order;
            $sewa->tgl_mulai_sewa = $request->tgl_mulai_sewa;
            $sewa->tgl_selesai_sewa = $request->tgl_selesai_sewa;
            $sewa->biaya_pengiriman = $biaya_pengiriman;
            $sewa->diskon = $diskon;
            $sewa->lokasi_sewa = $request->lokasi_sewa;
            $sewa->updated_by = auth()->user()->id;
            $sewa->save();

            if ($request->catatan != null) {
                for ($i = 0; $i < count($request->catatan); $i++) {
                    $catatan = $request->catatan[$i];
                    $catatanId = $request->catatan_id[$i];

                    if (!empty($catatan)) {

                        if ($catatanId) {
                            $catatan_sewa = GroupCatatanSewaModel::findOrFail($catatanId);
                        } else {
                            $catatan_sewa = new GroupCatatanSewaModel();
                            $catatan_sewa->sewa_id = $sewa->id;
                        }

                        $catatan_sewa->catatan = $catatan;
                        $catatan_sewa->urutan = $i + 1;
                        $catatan_sewa->save();
                    } elseif ($catatanId) {
                        GroupCatatanSewaModel::findOrFail($catatanId)->delete();
                    }
                }
            }

            $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
            // dd($harga_produk_aksesoris);
            if ($request->nama_produk_aksesoris != null) {
                for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                    if ($request->group_item_sewa_id[$i] != null) {
                        $group_item_sewa = GroupItemSewaModel::findOrFail($request->group_item_sewa_id[$i]);
                        $group_item_sewa->harga = $harga_produk_aksesoris[$i];
                        $group_item_sewa->urutan = $i + 1;
                        if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                            $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);
                            $group_item_sewa->produk_id = $produk_id;
                            $group_item_sewa->total = $harga_produk_aksesoris[$i];
                        } else if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                            $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                            $group_item_sewa->aksesoris_id = $aksesoris_id;

                            if ($request->qty_produk_aksesoris[$i] > $group_item_sewa->qty_aksesoris) {
                                $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                                $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa - ($request->qty_produk_aksesoris[$i] - $group_item_sewa->qty_aksesoris);
                                if ($aksesoris->jumlah_stok_sewa < 0) {
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Stok Aksesoris ' . $aksesoris->nama_aksesoris . ' tidak mencukupi'
                                    ]);
                                }
                                $aksesoris->save();
                            }

                            if ($request->qty_produk_aksesoris[$i] < $group_item_sewa->qty_aksesoris) {
                                $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                                $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa + ($group_item_sewa->qty_aksesoris - $request->qty_produk_aksesoris[$i]);
                                $aksesoris->save();
                            }

                            $group_item_sewa->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                            $group_item_sewa->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                        }
                        $group_item_sewa->save();
                    } else {
                        $group_item_sewa = new GroupItemSewaModel();
                        $group_item_sewa->sewa_id = $sewa->id;
                        $group_item_sewa->harga = $harga_produk_aksesoris[$i];
                        $group_item_sewa->urutan = $i + 1;
                        // Cek ID Apakah Produk atau Aksesoris
                        if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                            // Produk
                            $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);

                            $group_item_sewa->produk_id = $produk_id;
                            $group_item_sewa->total = $harga_produk_aksesoris[$i];
                            $group_item_sewa->save();

                            $produk = ProdukModel::findOrFail($produk_id);
                            $produk->status_stok = 0;
                            $produk->save();
                        }

                        if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                            // Aksesoris
                            $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                            $group_item_sewa->aksesoris_id = $aksesoris_id;
                            $group_item_sewa->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                            $group_item_sewa->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                            $group_item_sewa->save();

                            $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                            $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa - $request->qty_produk_aksesoris[$i];
                            $aksesoris->save();
                        }
                    }
                }
            }

            // Hitung diskon dan biaya pengiriman per item
            $group_item_sewa = GroupItemSewaModel::where('sewa_id', $sewa->id)
                ->where('total', '!=', null)
                ->where('total', '!=', 0)
                ->get();

            $diskon_per_item = $diskon / count($group_item_sewa);
            $biaya_pengiriman_per_item = $biaya_pengiriman / count($group_item_sewa);

            foreach ($group_item_sewa as $item) {
                $item->diskon = $diskon_per_item;
                $item->biaya_pengiriman = $biaya_pengiriman_per_item;
                $item->save();
            }

            //Delete Foto
            $group_foto_sewa = GroupFotoSewaModel::where('sewa_id', $id)->get()->pluck('id');
            $preloaded_foto = collect($request->preloaded);
            $delete_foto = $group_foto_sewa->diff($preloaded_foto);

            if ($delete_foto->count() > 0) {
                foreach ($delete_foto as $foto) {
                    $foto = GroupFotoSewaModel::findOrFail($foto);
                    Storage::disk('foto_sewa')->delete($foto->foto);
                    $foto->delete();
                }
            }

            if ($request->nama_kurir != null) {
                $pengiriman_sewa = PengirimanSewaModel::where('sewa_id', $sewa->id)->first();

                if ($pengiriman_sewa == null) {
                    $pengiriman_sewa = new PengirimanSewaModel();
                    $pengiriman_sewa->sewa_id = $sewa->id;
                }

                $pengiriman_sewa->nama_kurir = $request->nama_kurir;
                $pengiriman_sewa->nomor_resi = $request->nomor_resi;
                $pengiriman_sewa->save();

                // Compare item pengiriman sewa
                $item_pengiriman_sewa_old = ItemPengirimanSewaModel::where('pengiriman_sewa_id', $pengiriman_sewa->id)->get()->pluck('id');
                $item_pengiriman_sewa = collect($request->item_pengiriman_sewa_id);
                $delete_item = $item_pengiriman_sewa_old->diff($item_pengiriman_sewa);

                if ($delete_item->count() > 0) {
                    ItemPengirimanSewaModel::whereIn('id', $delete_item)->delete();
                }

                if ($request->nama_barang != null) {
                    for ($i = 0; $i < count($request->nama_barang); $i++) {
                        $item_pengiriman_sewa = ItemPengirimanSewaModel::where('id', $request->item_pengiriman_sewa_id[$i])->first();

                        if ($item_pengiriman_sewa == null) {
                            $item_pengiriman_sewa = new ItemPengirimanSewaModel();
                            $item_pengiriman_sewa->pengiriman_sewa_id = $pengiriman_sewa->id;
                        }

                        $item_pengiriman_sewa->nama_barang = $request->nama_barang[$i];
                        $item_pengiriman_sewa->save();
                    }
                }
            }

            // Hitung Total Pembayaran
            $subtotal = GroupItemSewaModel::where('sewa_id', $sewa->id)->sum('total');
            //Masukin Total Pembayaran ke Sewa
            $sewa = SewaModel::findOrFail($sewa->id);
            $sewa->subtotal = $subtotal;

            if ($request->status_pph_23 == 1) {
                $sewa->pph_23 = ($subtotal - $sewa->diskon) * 2 / 100;
            } else {
                $sewa->pph_23 = 0;
            }
            $sewa->save();

            if ($sewa->status_termin == 1) {
                for ($i = 0; $i < count($request->nomor); $i++) {
                    if ($request->termin_id[$i] == null) {
                        $termin = new GroupTerminSewaModel();
                        $termin->sewa_id = $sewa->id;
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];
                        $termin->status_aktif = $request->status_aktif[$i];

                        if ($request->status_aktif[$i] == 1) {
                            if ($termin->nomor == 1) {
                                if ($sewa->nomor_proforma_id != null) {
                                    $termin->nomor_proforma_id = $sewa->nomor_proforma_id;
                                } else {
                                    $nomor_proforma = new NomorProformaModel();
                                    $nomor_proforma->status_pkp = $request->status_pkp;

                                    if ($request->status_pkp == 1) {
                                        $nomor_proforma->kode = '2002';
                                    } else if ($request->status_pkp == 0) {
                                        $nomor_proforma->kode = '2102';
                                    }

                                    $nomor_proforma->save();
                                    $termin->nomor_proforma_id = $nomor_proforma->id;
                                }
                            } else {
                                $nomor_proforma = new NomorProformaModel();
                                $nomor_proforma->status_pkp = $request->status_pkp;

                                if ($request->status_pkp == 1) {
                                    $nomor_proforma->kode = '2002';
                                } else if ($request->status_pkp == 0) {
                                    $nomor_proforma->kode = '2102';
                                }

                                $nomor_proforma->save();
                                $termin->nomor_proforma_id = $nomor_proforma->id;
                            }
                        }

                        if ($request->status_aktif[$i] == 2) {
                            if ($termin->nomor == 1) {
                                if ($sewa->nomor_invoices_id != null) {
                                    $termin->nomor_invoices_id = $sewa->nomor_invoices_id;
                                    $nomor_invoices = NomorInvoicesModel::findOrFail($sewa->nomor_invoices_id);
                                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];

                                    if ($request->tgl_cetak_invoice[$i] != null) {
                                        $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice[$i])->format('dmY');
                                        $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                                        $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                                    }
                                    $nomor_invoices->save();
                                } else {
                                    $nomor_invoices = new NomorInvoicesModel();
                                    $nomor_invoices->status_pkp = $sewa->status_pkp;
                                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                    if ($nomor_invoices->status_pkp == 0) {
                                        $nomor_invoices->kode = '1302';
                                    }

                                    if ($nomor_invoices->status_pkp == 1) {
                                        $nomor_invoices->kode = '1402';
                                    }

                                    $nomor_invoices->tgl_dibuat = Date::now();
                                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                    $nomor_invoices->save();
                                    $termin->nomor_invoices_id = $nomor_invoices->id;
                                }
                            } else {
                                $nomor_invoices = new NomorInvoicesModel();
                                $nomor_invoices->status_pkp = $sewa->status_pkp;
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                if ($nomor_invoices->status_pkp == 0) {
                                    $nomor_invoices->kode = '1302';
                                }

                                if ($nomor_invoices->status_pkp == 1) {
                                    $nomor_invoices->kode = '1402';
                                }

                                $nomor_invoices->tgl_dibuat = Date::now();
                                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                $nomor_invoices->save();
                                $termin->nomor_invoices_id = $nomor_invoices->id;
                            }
                        }

                        $termin->save();
                    }
                    if ($request->termin_id[$i] != null) {
                        $termin = GroupTerminSewaModel::findOrFail($request->termin_id[$i]);
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];

                        if ($request->status_aktif[$i] == 1 && $termin->nomor_proforma_id == null) {
                            $nomor_proforma = new NomorProformaModel();
                            $nomor_proforma->status_pkp = $request->status_pkp;

                            if ($request->status_pkp == 1) {
                                $nomor_proforma->kode = '2002';
                            } else if ($request->status_pkp == 0) {
                                $nomor_proforma->kode = '2102';
                            }

                            $nomor_proforma->save();
                            $termin->nomor_proforma_id = $nomor_proforma->id;
                        }

                        if ($request->status_aktif[$i] == 2 && $termin->nomor_invoices_id == null) {
                            if ($termin->nomor == 1) {
                                $termin->nomor_invoices_id = $sewa->nomor_invoices_id;
                                $nomor_invoices = NomorInvoicesModel::findOrFail($sewa->nomor_invoices_id);
                                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                if ($request->tgl_cetak_invoice[$i] != null) {
                                    $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice[$i])->format('dmY');
                                    $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                                    $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                                }
                                $nomor_invoices->save();
                            } else {
                                $nomor_invoices = new NomorInvoicesModel();
                                // dd($sewa->status_pkp);
                                $nomor_invoices->status_pkp = $sewa->status_pkp;
                                if ($nomor_invoices->status_pkp == 0) {
                                    $nomor_invoices->kode = '1302';
                                }

                                if ($nomor_invoices->status_pkp == 1) {
                                    $nomor_invoices->kode = '1402';
                                }
                                $nomor_invoices->tgl_dibuat = Date::now();
                                $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                $nomor_invoices->save();
                                $termin->nomor_invoices_id = $nomor_invoices->id;
                            }
                        }

                        if ($request->status_aktif[$i] == 2 && $termin->nomor_invoices_id != null) {
                            $nomor_invoices = NomorInvoicesModel::findOrFail($termin->nomor_invoices_id);
                            $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                            $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                            if ($request->tgl_cetak_invoice[$i] != null) {
                                $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice[$i])->format('dmY');
                                $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                                $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                            }
                            $nomor_invoices->save();
                        }

                        $termin->status_aktif = $request->status_aktif[$i];
                        $termin->save();
                    }

                    $group_item_sewa = GroupItemSewaModel::where('sewa_id', $sewa->id)->get();
                    foreach ($group_item_sewa as $item) {
                        // Cek item ada di termin atau tidak
                        $group_item_termin_sewa = GroupItemTerminSewaModel::where('group_termin_sewa_id', $termin->id)->where('group_item_sewa_id', $item->id)->first();

                        if ($group_item_termin_sewa == null) {
                            $group_item_termin_sewa = new GroupItemTerminSewaModel();
                            $group_item_termin_sewa->group_termin_sewa_id = $termin->id;
                            $group_item_termin_sewa->group_item_sewa_id = $item->id;
                        }

                        $group_item_termin_sewa->subtotal = $item->total * $termin->persentase / 100;
                        $group_item_termin_sewa->biaya_pengiriman = $item->biaya_pengiriman * $termin->persentase / 100;
                        $group_item_termin_sewa->diskon = $item->diskon * $termin->persentase / 100;
                        $group_item_termin_sewa->save();
                    }
                }
            }

            if ($sewa->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else if ($sewa->status_pkp == 0) {
                $status_pkp_text = 'toko';
            }


            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Sewa ID:' . $sewa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Sewa ID:' . $sewa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Sewa Berhasil Diubah',
                'redirect' => route('sewa.index', $status_pkp_text)
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Sewa : ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Sewa Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_status(Request $request, string $id)
    {
        //
        // dd($request->all());
        if ($request->status_transaksi != 3) {
            $validator = Validator::make($request->all(), [
                'status_transaksi' => 'required',
            ]);
        }

        if ($request->status_transaksi == 3 || $request->status_transaksi == 5) {
            $validator = Validator::make($request->all(), [
                'status_transaksi' => 'required',
                'catatan' => 'required',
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
            $sewa = SewaModel::findOrFail($id);

            $sewa->status_transaksi = $request->status_transaksi;

            if ($sewa->nomor_invoices_id != null) {
                if ($request->status_transaksi == 3) {
                    $sewa->catatan = $request->catatan;
                    // Update Invoices jadi gagal
                    $nomor_invoices = NomorInvoicesModel::where('id', $sewa->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 2;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 2) {
                    // Update Invoices jadi sukses
                    $nomor_invoices = NomorInvoicesModel::where('id', $sewa->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 1;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 1) {
                    // Update Invoices jadi proses
                    $nomor_invoices = NomorInvoicesModel::where('id', $sewa->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 0;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 5) {
                    $sewa->catatan = $request->catatan;
                }
            }

            $sewa->updated_by = auth()->user()->id;
            $sewa->save();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Status Sewa ID:' . $sewa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Sewa ID:' . $sewa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data sewa Berhasil Diubah'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            // Send error trace to sentry
            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Status Sewa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Sewa Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_item(string $id)
    {
        //
        $group_item_sewa = GroupItemSewaModel::findOrFail($id);

        $produk_id = $group_item_sewa->produk_id;
        $aksesoris_id = $group_item_sewa->aksesoris_id;
        $stok_aksesoris = $group_item_sewa->qty_aksesoris;
        $sewa_id = $group_item_sewa->sewa_id;

        $group_item_sewa->delete();

        $subtotal = GroupItemSewaModel::where('sewa_id', $sewa_id)->sum('total');

        $sewa = SewaModel::findOrFail($sewa_id);
        $sewa->subtotal = $subtotal;
        $sewa->save();

        if ($produk_id != null) {
            $produk = ProdukModel::findOrFail($produk_id);
            $produk->status_stok = 1;
            $produk->save();
        }

        if ($aksesoris_id != null) {
            $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
            $aksesoris->jumlah_stok_sewa = $aksesoris->jumlah_stok_sewa + $stok_aksesoris;
            $aksesoris->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Item Berhasil Dihapus',
        ]);
    }

    public function destroy_termin(string $id)
    {
        //
        $termin = GroupTerminSewaModel::findOrFail($id);

        if ($termin->nomor_invoices_id != null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Termin Sudah Terdapat Invoice, Tidak Bisa Dihapus',
            ]);
        } else {
            $termin->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Termin Berhasil Dihapus',
        ]);
    }

    public function destroy_catatan(string $id)
    {
        //
        $catatan = GroupCatatanSewaModel::findOrFail($id);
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
