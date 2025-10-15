<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportJualExport;
use App\Http\Controllers\Controller;
use App\Models\AksesorisModel;
use App\Models\CustomerModel;
use App\Models\GroupCatatanJualModel;
use App\Models\GroupFotoJualModel;
use App\Models\GroupItemJualModel;
use App\Models\GroupItemTerminJualModel;
use App\Models\GroupPembelianAksesorisModel;
use App\Models\GroupTerminJualModel;
use App\Models\ItemPengirimanJualModel;
use App\Models\JualModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\PengirimanJualModel;
use App\Models\ProdukModel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use Maatwebsite\Excel\Facades\Excel;
use \NumberFormatter;
use Yajra\DataTables\DataTables;

class JualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        $title = 'Transaksi Jual';
        return view('admin.layanan.jual.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        //
        $jual = JualModel::orderBy('jual.id', 'desc')
            ->leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('users as users_created_by', 'jual.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'jual.updated_by', 'users_updated_by.id')
            ->leftJoin('users as users_sales', 'jual.sales', 'users_sales.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.nama_perusahaan',
                'users_created_by.name as created_by',
                'users_updated_by.name as updated_by',
                'users_sales.name as sales'
            )
            ->where(function ($query) {
                if (request()->customer_id != null) {
                    for ($i = 0; $i < count(request()->customer_id); $i++) {
                        $query->orWhere('jual.customer_id', '=', request()->customer_id[$i]);
                    }
                }
                if (request()->nama_perusahaan != null) {
                    for ($i = 0; $i < count(request()->nama_perusahaan); $i++) {
                        $query->orWhere('customer.nama_perusahaan', '=', request()->nama_perusahaan[$i]);
                    }
                }
                if (request()->tgl_pembelian != null) {
                    $query->whereRaw('DATE_FORMAT(tgl_pembelian, "%Y-%m") = ?', [request()->tgl_pembelian]);
                }
                if (request()->status_transaksi != null) {
                    $query->where('jual.status_transaksi', '=', request()->status_transaksi);
                }
                if (request()->tgl_awal != null) {
                    $query->where('jual.tgl_pembelian', '>=', request()->tgl_awal);
                }

                if (request()->tgl_akhir != null) {
                    $query->where('jual.tgl_pembelian', '<=', request()->tgl_akhir);
                }
                // if (request()->tipe_identitas == 'Mitra Jaya Survey Indonesia') {
                //     $query->where('customer.tipe_identitas', '=', 'Mitra Jaya Survey Indonesia');
                // }
                if (request()->status_mitra == 1) {
                    $query->where('customer.grade_customer', '=', 'Mitra');
                } else {
                    $query->where('jual.status_pkp', request()->status_pkp);
                }
            })
            ->get();

        Date::setLocale('id');
        foreach ($jual as $j) {
            $j->tgl_pembelian = Date::parse($j->tgl_pembelian)->format('d F Y');

            if ($j->status_pkp == 1) {
                $j->ppn = ($j->subtotal - $j->diskon) * 11 / 100;
            }

            $j->total_pembayaran = $j->subtotal + $j->biaya_pengiriman - $j->diskon - $j->pph_23 + $j->ppn;
            $j->total_pembayaran = 'Rp. ' . number_format($j->total_pembayaran, 0, ',', '.');

            $jumlah_item = GroupItemJualModel::where('jual_id', $j->id)
                ->where('produk_id', '!=', null)
                ->count();

            $j->jumlah_item = $jumlah_item;

            if ($j->status_pkp == 0) {
                $j->status_pkp_text = 'toko';
            }
            if ($j->status_pkp == 1) {
                $j->status_pkp_text = 'perusahaan';
            }
        }

        return DataTables::of($jual)
            ->addIndexColumn()
            ->addColumn('Aksi', function ($jual) {
                // Change from button text to data feather icon
                $html = '
                    <a href="' . route('jual.edit', ['id' => $jual->id, 'status_pkp' => $jual->status_pkp_text]) . '"
                        class="my-2 btn btn-sm btn-primary" data-id="' . $jual->id . '"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                        <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                    </a>
                    <button class="my-2 btn btn-danger dropdown-toggle btn-sm" type="button"
                        id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                        <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                    </button>
                    <div class="dropdown-menu" style="width: 20%;" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="' . route('jual.cetak_delivery_note', $jual->id) . '" target="_blank">Cetak Delivery Note</a>
                        <a class="dropdown-item" href="' . route('jual.cetak_penarikan_unit', $jual->id) . '" target="_blank">Cetak Penarikan Unit</a>
                        <div class="dropdown-divider"> </div>';

                if ($jual->nomor_proforma_id != null && $jual->status_termin != 1) {
                    if ($jual->status_pkp == 1) {
                        $html .= '<a class="dropdown-item" href="' . route('jual.cetak_proforma', ['id' => $jual->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma</a>';
                    }
                    if ($jual->status_pkp == 0) {
                        $html .= '<a class="dropdown-item" href="' . route('jual.cetak_proforma', ['id' => $jual->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma</a>';
                    }
                }

                if ($jual->nomor_invoices_id != null && $jual->status_termin != 1) {
                    if ($jual->status_pkp == 1) {
                        $html .= '
                        <a class="dropdown-item" href="' . route('jual.cetak_invoice', ['id' => $jual->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices</a>
                        <a class="dropdown-item" href="' . route('jual.cetak_kwitansi', ['id' => $jual->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi</a>
                    ';
                    }
                    if ($jual->status_pkp == 0) {
                        $html .= '
                        <a class="dropdown-item" href="' . route('jual.cetak_invoice', ['id' => $jual->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices</a>
                        <a class="dropdown-item" href="' . route('jual.cetak_kwitansi', ['id' => $jual->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi</a>
                    ';
                    }
                } else if ($jual->nomor_invoices_id == null && $jual->status_termin != 1) {
                    $html .= '<button class="dropdown-item disabled">Cetak Invoices</button>';
                    $html .= '<button class="dropdown-item disabled">Cetak Kwitansi</button>';
                }

                if ($jual->status_termin == 1) {
                    $termin_proforma = GroupTerminJualModel::where('jual_id', $jual->id)->where('status_aktif', 1)
                        ->get();

                    if (count($termin_proforma) > 0) {
                        foreach ($termin_proforma as $t) {
                            if ($t->nomor_proforma_id != null) {
                                if ($jual->status_pkp == 1) {
                                    $html .= '<a class="dropdown-item" href="' . route('jual.cetak_proforma_termin', ['id' => $t->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma Termin Ke-' . $t->nomor . '</a>';
                                }
                                if ($jual->status_pkp == 0) {
                                    $html .= '<a class="dropdown-item" href="' . route('jual.cetak_proforma_termin', ['id' => $t->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma Termin Ke-' . $t->nomor . '</a>';
                                }
                            }
                        }
                    } else {
                        $html .= '<button class="dropdown-item disabled">Termin Proforma belum Aktif!</button>';
                    }

                    $termin_invoice = GroupTerminJualModel::where('jual_id', $jual->id)->where('status_aktif', 2)
                        ->get();

                    if (count($termin_invoice) > 0) {
                        foreach ($termin_invoice as $t) {
                            if ($jual->status_pkp == 1) {
                                $html .= '<a class="dropdown-item" href="' . route('jual.cetak_invoice_termin', ['id' => $t->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<a class="dropdown-item" href="' . route('jual.cetak_kwitansi_termin', ['id' => $t->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<div class="dropdown-divider"></div>';
                            }

                            if ($jual->status_pkp == 0) {
                                $html .= '<a class="dropdown-item" href="' . route('jual.cetak_invoice_termin', ['id' => $t->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<a class="dropdown-item" href="' . route('jual.cetak_kwitansi_termin', ['id' => $t->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<div class="dropdown-divider"></div>';
                            }
                        }
                    } else {
                        $html .= '<button class="dropdown-item disabled">Termin Invoice belum Aktif!</button>';
                    }
                }
                $html .= '
                <div class="dropdown-divider"></div>
                    ';

                if ($jual->jumlah_item > 0) {
                    $html .= '<a class="dropdown-item" href="' . route('jual.cetak_garansi', $jual->id) . '" target="_blank">Cetak Garansi</a>';
                }

                $html .= '
                    <a class="dropdown-item" href="' . route('jual.cetak_penarikan_unit', $jual->id) . '" target="_blank">Cetak Penarikan Unit</a>
                </div>
                <br>';
                return $html;
            })
            ->addColumn('no_transaksi', function ($jual) {
                $html = '<button type="button" class="btn btn-link btn-detail" data-id="' . $jual->id . '">' . $jual->no_transaksi . '</button>';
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
        $title = 'Tambah Transaksi Jual';
        return view('admin.layanan.jual.create', compact('title', 'status_pkp'));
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
            'perihal' => 'string|required',
            'nama_barang.*' => 'string|nullable',
            'nama_aksesoris.*' => 'string|nullable',
            'tgl_pembelian' => 'required|date',
            'biaya_pengiriman' => 'required',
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
                    if ($aksesoris->jumlah_stok_jual < $request->qty_produk_aksesoris[$i]) {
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
            //
            if ($request->status_termin == 0) {
                if ($request->status_invoice_proforma == 1) {
                    // Create Proforma
                    $nomor_proforma = new NomorProformaModel();
                    $nomor_proforma->status_pkp = $request->status_pkp;

                    if ($request->status_pkp == 1) {
                        $nomor_proforma->kode = '2001';
                    } else if ($request->status_pkp == 0) {
                        $nomor_proforma->kode = '2101';
                    }

                    $nomor_proforma->save();
                } else if ($request->status_invoice_proforma == 2) {
                    // Create Invoices
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $request->status_pkp;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1301';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1401';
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

            $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }

            $jual = new JualModel();
            $jual->status_pkp = $request->status_pkp;
            $jual->sales = $request->sales;
            $jual->customer_id = $customer_id;
            $jual->status_termin = $request->status_termin;
            if ($request->status_termin == 0) {
                if ($request->status_invoice_proforma == 1) {
                    $jual->nomor_proforma_id = $nomor_proforma->id;
                } else if ($request->status_invoice_proforma == 2) {
                    $jual->nomor_invoices_id = $nomor_invoices->id;
                }
            }

            $jual->mekanisme_payment = $request->mekanisme_payment;
            $jual->pihak_pengirim = $request->pihak_pengirim;
            $jual->mekanisme_pengirim = $request->mekanisme_pengirim;
            $jual->tgl_pembelian = $request->tgl_pembelian;
            $jual->subtotal = 0;
            $jual->biaya_pengiriman = $biaya_pengiriman;
            $jual->diskon = $diskon;
            $jual->perihal = $request->perihal;
            $jual->purchasing_order = $request->purchasing_order;
            $jual->garansi = $request->garansi;
            $jual->free_kalibrasi = $request->free_kalibrasi;
            $jual->created_by = auth()->user()->id;
            $jual->updated_by = auth()->user()->id;
            $jual->save();

            if ($request->catatan != null) {
                foreach ($request->catatan as $key => $catatanValue) {
                    if (!empty($catatanValue)) {
                        $catatan_jual = new GroupCatatanJualModel();
                        $catatan_jual->jual_id = $jual->id;
                        $catatan_jual->urutan = $key + 1;
                        $catatan_jual->catatan = $catatanValue;
                        $catatan_jual->save();
                    }
                }
            }

            $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
            // dd($harga_produk_aksesoris);
            if ($request->nama_produk_aksesoris != null) {
                for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                    $group_item_jual = new GroupItemJualModel();
                    $group_item_jual->jual_id = $jual->id;
                    $group_item_jual->harga = $harga_produk_aksesoris[$i];

                    // Cek ID Apakah Produk atau Aksesoris
                    if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                        // Produk
                        $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);
                        $group_item_jual->urutan = $i + 1;
                        $group_item_jual->produk_id = $produk_id;
                        $group_item_jual->total = $harga_produk_aksesoris[$i];
                        $group_item_jual->save();

                        $produk = ProdukModel::findOrFail($produk_id);
                        $produk->status_stok = 0;
                        $produk->save();

                        if ($request->file('photos_' . $produk_id . '_produk') != null) {
                            foreach ($request->file('photos_' . $produk_id . '_produk') as $file) {
                                $nomor =  GroupFotoJualModel::orderBy('nomor', 'desc')->first();
                                if ($nomor == null) {
                                    $nomor = 1;
                                } else {
                                    $nomor = $nomor->nomor + 1;
                                }

                                $group_foto_jual = new GroupFotoJualModel();
                                $nama_file = $group_item_jual->jual_id . '_' . $group_item_jual->id . '_' . $nomor . '.' . $file->getClientOriginalExtension();
                                $group_foto_jual->jual_id = $group_item_jual->jual_id;
                                $group_foto_jual->group_item_jual_id = $group_item_jual->id;
                                $group_foto_jual->nomor = $nomor;
                                $group_foto_jual->foto = $nama_file;
                                $group_foto_jual->save();

                                Storage::disk('foto_jual')->put($nama_file, file_get_contents($file));
                            }
                        }
                    }

                    if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                        // Aksesoris
                        $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                        $group_item_jual->urutan = $i + 1;
                        $group_item_jual->aksesoris_id = $aksesoris_id;
                        $group_item_jual->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                        $group_item_jual->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                        $group_item_jual->save();

                        $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                        $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual - $request->qty_produk_aksesoris[$i];
                        $aksesoris->save();

                        if ($request->file('photos_' . $aksesoris_id . '_aksesoris') != null) {
                            foreach ($request->file('photos_' . $aksesoris_id . '_aksesoris') as $file) {
                                $nomor =  GroupFotoJualModel::orderBy('nomor', 'desc')->first();
                                if ($nomor == null) {
                                    $nomor = 1;
                                } else {
                                    $nomor = $nomor->nomor + 1;
                                }

                                $group_foto_jual = new GroupFotoJualModel();
                                $nama_file = $group_item_jual->no_transaksi . '_' . $group_item_jual->id . '_' . $nomor . '.' . $file->getClientOriginalExtension();
                                $group_foto_jual->jual_id = $group_item_jual->jual_id;
                                $group_foto_jual->group_item_jual_id = $group_item_jual->id;
                                $group_foto_jual->nomor = $nomor;
                                $group_foto_jual->foto = $nama_file;
                                $group_foto_jual->save();

                                Storage::disk('foto_jual')->put($nama_file, file_get_contents($file));
                            }
                        }
                    }
                }
            }

            // Hitung Subtotal
            $subtotal = GroupItemJualModel::where('jual_id', $jual->id)->sum('total');

            //Masukin Subtotal ke jual
            $jual = JualModel::findOrFail($jual->id);
            $jual->subtotal = $subtotal;

            if ($request->status_pph_23 == 1) {
                $jual->pph_23 = ($subtotal - $jual->diskon) * 2 / 100;
            }

            $jual->save();

            if ($request->status_termin == 1) {
                for ($i = 0; $i < count($request->nomor); $i++) {
                    $termin = new GroupTerminJualModel();
                    $termin->jual_id = $jual->id;
                    $termin->nomor = $request->nomor[$i];
                    $termin->status_aktif = $request->status_aktif[$i];
                    $termin->persentase = $request->persentase[$i];

                    if ($request->status_aktif[$i] == 1) {
                        $nomor_proforma = new NomorProformaModel();
                        $nomor_proforma->status_pkp = $request->status_pkp;

                        if ($request->status_pkp == 1) {
                            $nomor_proforma->kode = '2001';
                        } else if ($request->status_pkp == 0) {
                            $nomor_proforma->kode = '2101';
                        }

                        $nomor_proforma->save();
                        $termin->nomor_proforma_id = $nomor_proforma->id;
                    }

                    if ($request->status_aktif[$i] == 2) {
                        $nomor_invoices = new NomorInvoicesModel();
                        $nomor_invoices->status_pkp = $request->status_pkp;
                        $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                        if ($nomor_invoices->status_pkp == 0) {
                            $nomor_invoices->kode = '1301';
                        }

                        if ($nomor_invoices->status_pkp == 1) {
                            $nomor_invoices->kode = '1401';
                        }

                        $nomor_invoices->tgl_dibuat = Date::now();
                        $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                        $nomor_invoices->save();
                        $termin->nomor_invoices_id = $nomor_invoices->id;
                    }

                    $termin->save();

                    $group_item_jual = GroupItemJualModel::where('jual_id', $jual->id)->get();
                    foreach ($group_item_jual as $item) {
                        // Cek item ada di termin atau tidak
                        $group_item_termin_jual = GroupItemTerminJualModel::where('group_termin_jual_id', $termin->id)->where('group_item_jual_id', $item->id)->first();

                        if ($group_item_termin_jual == null) {
                            $group_item_termin_jual = new GroupItemTerminJualModel();
                            $group_item_termin_jual->group_termin_jual_id = $termin->id;
                            $group_item_termin_jual->group_item_jual_id = $item->id;
                        }

                        $group_item_termin_jual->subtotal = $item->total * $termin->persentase / 100;
                        $group_item_termin_jual->biaya_pengiriman = $item->biaya_pengiriman * $termin->persentase / 100;
                        $group_item_termin_jual->diskon = $item->diskon * $termin->persentase / 100;
                        $group_item_termin_jual->save();
                    }
                }
            }

            // Deklarasi Status PKP
            if ($jual->status_pkp == 0) {
                $status_pkp_text = 'toko';
            } else if ($jual->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Jual ID: ' . $jual->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Jual ID: ' . $jual->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Jual Berhasil Ditambah',
                'redirect' => route('jual.index', $status_pkp_text)
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Jual: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Jual Gagal Ditambah, Harap Hubungi Tim Kami.',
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
        $jual = JualModel::findOrFail($id);
        // dd($id);
        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'produk.serial_number',
                'produk.sku as sku_produk',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan',
                'aksesoris.sku as sku_aksesoris',
                'group_item_jual.*'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        // dd($group_item_jual);

        foreach ($group_item_jual as $item) {
            if ($item->sku_aksesoris == null) {
                $item->sku_aksesoris = '';
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $group_item_jual,
            'no_transaksi' => $jual->no_transaksi,
        ]);
    }

    public function report_jual(Request $request, string $status_pkp, $id)
    {
        //
        if ($status_pkp == 'perusahaan') {
            $status_pkp = 1;
        } else if ($status_pkp == 'toko') {
            $status_pkp = 0;
        }

        if ($id == 'full') {
            //
            $report_jual = NomorInvoicesModel::leftJoin('jual', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->leftJoin('group_termin_jual', 'group_termin_jual.jual_id', '=', 'jual.id')
                ->leftJoin('nomor_invoices as nomor_invoices_termin', 'group_termin_jual.nomor_invoices_id', '=', 'nomor_invoices_termin.id')
                ->leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
                ->leftJoin('group_item_jual', 'group_item_jual.jual_id', '=', 'jual.id')
                ->leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
                ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
                ->where('jual.status_pkp', $status_pkp)
                ->where('jual.nomor_invoices_id', '!=', null)
                ->where(function ($query) use ($request) {
                    if ($request->tgl_awal != null) {
                        $query->where('jual.tgl_pembelian', '>=', $request->tgl_awal);
                    }
                    if ($request->tgl_akhir != null) {
                        $query->where('jual.tgl_pembelian', '<=', $request->tgl_akhir);
                    }
                })
                ->select(
                    'nomor_invoices.tgl_dibuat as tgl_invoices',
                    'nomor_invoices.id as nomor_invoices_id',
                    'nomor_invoices.no_invoice as nomor_invoices',
                    'nomor_invoices_termin.id as nomor_invoices_termin_id',
                    'nomor_invoices_termin.nomor as nomor_invoices_termin',
                    'nomor_invoices_termin.tgl_dibuat as tgl_invoices_termin',
                    'customer.nama_customer',
                    'customer.nama_perusahaan',
                    'group_item_jual.*',
                    'alat_produk.alat',
                    'brand_produk.brand',
                    'tipe_produk.tipe',
                    'produk.serial_number',
                    'produk.pemilik_barang',
                    'produk.harga_pembelian as harga_pembelian',
                    'produk.ppn as harga_pembelian_ppn',
                    'produk.total as total_produk',
                    'produk.sku as sku_produk',
                    'aksesoris.nama_aksesoris',
                    'aksesoris.sku as sku_aksesoris',
                    'jual.tgl_pembelian',
                    'jual.status_transaksi',
                    'jual.garansi',
                    'jual.free_kalibrasi',
                    'jual.status_termin',
                    'jual.status_pkp',
                    'jual.biaya_pengiriman',
                    'jual.purchasing_order',
                    'jual.pph_23',
                    'nomor_invoices.id as nomor_invoices_id',
                    'group_termin_jual.persentase',
                )
                ->get();

            // dd($report_jual);
        } else {
            $report_jual = NomorInvoicesModel::leftJoin('jual', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
                ->where('jual.id', $id)
                ->leftJoin('group_termin_jual', 'group_termin_jual.jual_id', '=', 'jual.id')
                ->leftJoin('nomor_invoices as nomor_invoices_termin', 'group_termin_jual.nomor_invoices_id', '=', 'nomor_invoices_termin.id')
                ->leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
                ->leftJoin('group_item_jual', 'group_item_jual.jual_id', '=', 'jual.id')
                ->leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
                ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
                ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
                ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
                ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
                ->where('jual.nomor_invoices_id', '!=', null)
                ->where('jual.status_pkp', $status_pkp)
                ->select(
                    'nomor_invoices.tgl_dibuat as tgl_invoices',
                    'nomor_invoices.no_invoice as nomor_invoices',
                    'nomor_invoices_termin.nomor as nomor_invoices_termin',
                    'nomor_invoices_termin.tgl_dibuat as tgl_invoices_termin',
                    'customer.nama_customer',
                    'customer.nama_perusahaan',
                    'group_item_jual.*',
                    'alat_produk.alat',
                    'brand_produk.brand',
                    'tipe_produk.tipe',
                    'produk.serial_number',
                    'produk.pemilik_barang',
                    'produk.harga_pembelian as harga_pembelian',
                    'produk.ppn as harga_pembelian_ppn',
                    'produk.total as total_produk',
                    'produk.sku as sku_produk',
                    'aksesoris.nama_aksesoris',
                    'aksesoris.sku as sku_aksesoris',
                    'jual.tgl_pembelian',
                    'jual.status_transaksi',
                    'jual.garansi',
                    'jual.free_kalibrasi',
                    'jual.status_termin',
                    'jual.status_pkp',
                    'jual.biaya_pengiriman',
                    'jual.purchasing_order',
                    'jual.pph_23',
                    'nomor_invoices.id as nomor_invoices_id',
                )
                ->get();
        }

        $jual_id = null;
        foreach ($report_jual as $item) {

            if ($item->pph_23 != null) {
                $item->pph_23 = $item->total * 2 / 100;
            }

            if ($item->aksesoris_id != null) {
                $group_pembelian_aksesoris = GroupPembelianAksesorisModel::where('aksesoris_id', $item->aksesoris_id)
                    ->orderBy('id', 'asc')
                    ->first();

                $item->harga_pembelian_ppn = 0;
                if ($group_pembelian_aksesoris) {

                    $item->harga_pembelian = $group_pembelian_aksesoris->harga_satuan;
                    if ($group_pembelian_aksesoris->ppn != null || $group_pembelian_aksesoris->ppn != 0) {
                        $item->harga_pembelian_ppn = $item->harga_pembelian * 11 / 100;
                    }
                } else {
                    $item->harga_pembelian = 0;
                }
            }

            if ($item->status_termin == 1) {
                // $termin_jual = GroupTerminJualModel::where('nomor_invoices_id', $item->nomor_invoices_id)
                //     ->first();

                // $group_item_termin_jual = GroupItemTerminJualModel::where('group_item_jual_id', $item->id)
                //     ->first();

                $item->harga = $item->harga * $item->persentase / 100;
                $item->total = $item->total * $item->persentase / 100;
                $item->ppn = ($item->harga * 11 / 100) * $item->persentase / 100;
                if ($item->pph_23 != null) {
                    $item->pph_23 = ($item->pph_23 * 2 / 100) * $item->persentase / 100;
                }
                // $item->pph_23 = ($item->harga * 2/100) * $item->persentase / 100;
                // if ($termin_jual != null)
                // {
                // }

                // if ($group_item_termin_jual != null)
                // {
                //     $item->jumlah_dibayar = $group_item_termin_jual->jumlah_dibayar;
                //     $item->selisih = $group_item_termin_jual->selisih;
                // }

                $item->nomor_invoices = $item->nomor_invoices_termin;
                $item->nomor_invoices_id = $item->nomor_invoices_termin_id;
                $item->tgl_invoices = $item->tgl_invoices_termin;
            }

            // Menentukan item
            if ($jual_id != null) {
                if ($item->jual_id == $jual_id) {
                    $item->biaya_pengiriman = 0;
                    $item->cashback = 0;
                    $item->pph_23 = 0;
                    $item->selisih = 0;
                }
            }

            // Format penanggalan
            $item->tgl_invoices = Date::parse($item->tgl_invoices)->format('d/m/Y');
            $item->tgl_pembelian = Date::parse($item->tgl_pembelian)->format('d/m/Y');
            // $item->tgl_pembayaran = Date::parse($item->tgl_pembayaran)->format('d/m/Y');

            $jual_id = $item->jual_id;
        }

        if ($status_pkp == 1) {
            $status_pkp_text = 'Perusahaan';
        } else if ($status_pkp == 0) {
            $status_pkp_text = 'Toko';
        }

        $filename = 'Report Jual ' . $status_pkp_text . '.xlsx';

        return Excel::download(new ReportJualExport($report_jual, $status_pkp), $filename, \Maatwebsite\Excel\Excel::XLSX, [
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // Cetak Garansi
    public function cetak_garansi($id)
    {
        $jual = JualModel::where('jual.id', $id)
            ->leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->select('jual.*', 'customer.nama_perusahaan')
            ->first();

        Date::setLocale('id');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d F Y');
        $tgl_sekarang = Date::now()->format('d F Y');

        $group_item_jual = GroupItemJualModel::where('jual_id', $id)
            ->leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('produk_id', '!=', null)
            ->get();

        $title = 'Cetak Garansi - ' . $jual->no_transaksi;

        $pdf = PDF::loadView('admin.layanan.jual.cetak_garansi', compact('title', 'jual', 'group_item_jual', 'tgl_sekarang'));
        return $pdf->stream('Garansi - ' .  $jual->no_transaksi . '.pdf');
    }
    /**
     * Cetak Proforma, Invoices dan Kwitansi
     */
    public function cetak_proforma(string $id, $tipe_proforma)
    {
        // dd($id, $tipe_invoice);
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_proforma', 'jual.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at',
            )
            ->where('jual.id', $id)
            ->first();


        $jual->tipe_proforma = $tipe_proforma;

        $title = $jual->no_proforma . ' - ' . $jual->nama_customer;

        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        // $catatan_jual = GroupCatatanJualModel::where('jual_id', $id)->get();

        // $group_item_jual = $jual->group_item_jual;
        $catatan_jual = $jual->group_catatan_jual;

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        // $subtotal_item = $group_item_jual->sum('total');
        $jumlah = $group_item_jual->sum('jumlah');

        if ($jual->status_pkp == 1) {
            $jual->ppn = ($jual->subtotal - $jual->diskon) * 11 / 100;
        }

        $jual->total_pembayaran = $jual->subtotal + $jual->biaya_pengiriman - $jual->diskon - $jual->pph_23 + $jual->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jual->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($jual->total_pembayaran));

        Date::setLocale('id');
        $jual->tgl_dibuat = Date::parse($jual->created_at)->format('d F Y');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.jual.cetak_proforma', compact('jual', 'title', 'group_item_jual', 'jumlah', 'catatan_jual'));
        return $pdf->stream($jual->no_proforma . ' - ' . $jual->nama_customer . '.pdf');
    }

    public function cetak_proforma_termin(string $id, $tipe_proforma)
    {
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_jual', 'jual.id', '=', 'group_termin_jual.jual_id')
            ->leftJoin('nomor_proforma', 'group_termin_jual.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at',
                'group_termin_jual.nomor as nomor_termin',
                'group_termin_jual.persentase as persentase_termin'
            )
            ->where('group_termin_jual.id', $id)
            ->first();
        $jual->tipe_proforma = $tipe_proforma;
        // dd($jual->tipe_proforma);
        $title = $jual->no_proforma . ' - ' . $jual->nama_customer;

        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $jual->id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        // $group_item_jual = $jual->group_item_jual;
        $catatan_jual = $jual->group_catatan_jual;

        // $catatan_jual = GroupCatatanJualModel::where('jual_id', $jual->id)->get();

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        if ($jual->status_pkp == 1) {
            $jual->ppn = ($jual->subtotal - $jual->diskon) * 11 / 100;
        }

        $jual->total_pembayaran = $jual->subtotal + $jual->biaya_pengiriman - $jual->diskon - $jual->pph_23 + $jual->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jual->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($jual->total_pembayaran * $jual->persentase_termin / 100)));

        $jumlah = $group_item_jual->sum('jumlah');

        Date::setLocale('id');
        $jual->tgl_dibuat = Date::parse($jual->created_at)->format('d F Y');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.jual.cetak_proforma_termin', compact('jual', 'title', 'group_item_jual', 'jumlah', 'catatan_jual'));
        return $pdf->stream($jual->no_proforma . ' - ' . $jual->nama_customer . '.pdf');
    }

    public function cetak_invoice(string $id, $tipe_invoice)
    {
        // dd($id, $tipe_invoice);
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.tgl_cetak_invoice',
                'nomor_invoices.tgl_jatuh_tempo',
            )
            ->where('jual.id', $id)
            ->first();

        $jual->tipe_invoice = $tipe_invoice;

        $title = $jual->no_invoice . ' - ' . $jual->nama_customer;

        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        // $catatan_jual = GroupCatatanJualModel::where('jual_id', $id)->get();

        // $group_item_jual = $jual->group_item_jual;
        $catatan_jual = $jual->group_catatan_jual;

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        // $subtotal_item = $group_item_jual->sum('total');
        $jumlah = $group_item_jual->sum('jumlah');

        if ($jual->status_pkp == 1) {
            $jual->ppn = ($jual->subtotal - $jual->diskon) * 11 / 100;
        }

        $jual->total_pembayaran = $jual->subtotal + $jual->biaya_pengiriman - $jual->diskon - $jual->pph_23 + $jual->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jual->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($jual->total_pembayaran));

        Date::setLocale('id');

        if ($jual->tgl_cetak_invoice != null) {
            $jual->tgl_dibuat = $jual->tgl_cetak_invoice;
        }

        $jual->tgl_dibuat = Date::parse($jual->tgl_dibuat)->format('d F Y');
        $jual->tgl_jatuh_tempo = Date::parse($jual->tgl_jatuh_tempo)->format('d F Y');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.jual.cetak_invoice', compact('jual', 'title', 'group_item_jual', 'jumlah', 'catatan_jual'));
        return $pdf->stream($jual->no_invoice . ' - ' . $jual->nama_customer . '.pdf');
    }

    public function cetak_invoice_termin(string $id, $tipe_invoice)
    {
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_jual', 'jual.id', '=', 'group_termin_jual.jual_id')
            ->leftJoin('nomor_invoices', 'group_termin_jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.tgl_cetak_invoice',
                'nomor_invoices.tgl_jatuh_tempo',
                'group_termin_jual.nomor as nomor_termin',
                'group_termin_jual.persentase as persentase_termin'
            )
            ->where('group_termin_jual.id', $id)
            ->first();

        $jual->tipe_invoice = $tipe_invoice;

        $title = $jual->no_invoice . ' - ' . $jual->nama_customer;

        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $jual->id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        // $group_item_jual = $jual->group_item_jual;
        $catatan_jual = $jual->group_catatan_jual;

        // $catatan_jual = GroupCatatanJualModel::where('jual_id', $jual->id)->get();

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        if ($jual->status_pkp == 1) {
            $jual->ppn = ($jual->subtotal - $jual->diskon) * 11 / 100;
        }

        $jual->total_pembayaran = $jual->subtotal + $jual->biaya_pengiriman - $jual->diskon - $jual->pph_23 + $jual->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jual->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($jual->total_pembayaran * $jual->persentase_termin / 100)));

        $jumlah = $group_item_jual->sum('jumlah');

        Date::setLocale('id');

        if ($jual->tgl_cetak_invoice != null) {
            $jual->tgl_dibuat = $jual->tgl_cetak_invoice;
        }

        $jual->tgl_dibuat = Date::parse($jual->tgl_dibuat)->format('d F Y');
        $jual->tgl_jatuh_tempo = Date::parse($jual->tgl_jatuh_tempo)->format('d F Y');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d M y');

        $pdf = PDF::loadView('admin.layanan.jual.cetak_invoice_termin', compact('jual', 'title', 'group_item_jual', 'jumlah', 'catatan_jual'));
        return $pdf->stream($jual->no_invoice . ' - ' . $jual->nama_customer . '.pdf');
    }

    public function cetak_kwitansi(string $id, $tipe_kwitansi)
    {
        //
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.nomor',
                'nomor_invoices.tgl_cetak_invoice'
            )
            ->where('jual.id', $id)
            ->first();

        $jual->tipe_kwitansi = $tipe_kwitansi;

        $tahun = Date::parse($jual->tgl_dibuat)->format('Y');
        // $jual->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$jual->nomor;
        $jual->no_kwitansi = $jual->no_invoice;
        $title = $jual->no_invoice;

        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        $jumlah = $group_item_jual->sum('jumlah');

        Date::setLocale('id');
        $jual->tgl_dibuat = Date::parse($jual->tgl_dibuat)->format('d F Y');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d F Y');

        if ($jual->status_pkp == 1) {
            $jual->ppn = ($jual->subtotal - $jual->diskon) * 11 / 100;
        }

        $jual->total_pembayaran = $jual->subtotal + $jual->biaya_pengiriman - $jual->diskon - $jual->pph_23 + $jual->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jual->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($jual->total_pembayaran));

        $pdf = PDF::loadView('admin.layanan.jual.cetak_kwitansi', compact('jual', 'title', 'group_item_jual', 'jumlah'))->setPaper('a4', 'landscape');
        return $pdf->stream($jual->no_kwitansi . ' - ' . $jual->nama_customer .  '.pdf');
    }

    public function cetak_kwitansi_termin(string $id, $tipe_kwitansi)
    {
        //
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_jual', 'jual.id', '=', 'group_termin_jual.jual_id')
            ->leftJoin('nomor_invoices', 'group_termin_jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.nomor',
                'nomor_invoices.tgl_cetak_invoice',
                'group_termin_jual.nomor as nomor_termin',
                'group_termin_jual.persentase as persentase_termin'
            )
            ->where('group_termin_jual.id', $id)
            ->first();

        $jual->tipe_kwitansi = $tipe_kwitansi;

        $tahun = Date::parse($jual->tgl_dibuat)->format('Y');
        // $jual->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$jual->nomor;
        $jual->no_kwitansi = $jual->no_invoice;
        $title = $jual->no_invoice;

        $group_item_jual = GroupItemJualModel::leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->where('group_item_jual.jual_id', $jual->id)
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        $jumlah = $group_item_jual->sum('jumlah');

        Date::setLocale('id');
        $jual->tgl_dibuat = Date::parse($jual->tgl_dibuat)->format('d F Y');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d F Y');

        // Hitung Total Pembayaran Termin
        if ($jual->status_pkp == 1) {
            $jual->ppn = ($jual->subtotal - $jual->diskon) * 11 / 100;
        }

        $jual->total_pembayaran = $jual->subtotal + $jual->biaya_pengiriman - $jual->diskon - $jual->pph_23 + $jual->ppn;

        $jual->total_pembayaran = $jual->total_pembayaran * $jual->persentase_termin / 100;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jual->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($jual->total_pembayaran));

        $pdf = PDF::loadView('admin.layanan.jual.cetak_kwitansi_termin', compact('jual', 'title', 'group_item_jual', 'jumlah'))->setPaper('a4', 'landscape');
        return $pdf->stream($jual->no_kwitansi . ' - ' . $jual->nama_customer .  '.pdf');
    }

    // Cetak Penarikan Unit
    public function cetak_penarikan_unit(string $id)
    {
        $user = User::where('id', Auth::user()->id)
            ->select('name as nama', 'jabatan')
            ->first();

        $jual = JualModel::where('jual.id', $id)
            ->leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->select('jual.*', 'customer.nama_customer', 'customer.nama_perusahaan')
            ->first();

        Date::setLocale('id');
        $jual->tgl_sekarang = Date::now()->format('d F Y');

        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('F Y');

        $group_item_jual = GroupItemJualModel::where('jual_id', $id)
            ->leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*'
            )
            ->get();

        $title = 'Jual - Penarikan Unit - ' . $jual->no_transaksi . ' - ' . $jual->nama_customer;

        $pdf = PDF::loadView('admin.layanan.jual.cetak_penarikan_unit', compact('title', 'group_item_jual', 'jual', 'user'));
        return $pdf->stream($title . '.pdf');
    }

    // Cetak Delivery Note
    public function cetak_delivery_note(string $id)
    //
    {
        $jual = JualModel::where('jual.id', $id)
            ->leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('jual.*', 'customer.nama_customer', 'customer.no_hp_customer', 'customer.alamat_customer', 'customer.nama_perusahaan', 'nomor_invoices.nomor')
            ->first();

        $title = 'DN - ' . $jual->no_transaksi . ' - ' . $jual->nama_customer;

        $group_item_jual = GroupItemJualModel::where('jual_id', $id)
            ->leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->select(
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'produk.sku as sku_produk',
                'aksesoris.sku as sku_aksesoris',
                'aksesoris.keterangan as keterangan_aksesoris',
                'group_item_jual.*'
            )
            ->orderBy('group_item_jual.total', 'desc')
            ->get();

        foreach ($group_item_jual as $item) {
            if ($item->aksesoris_id != null) {
                $item->jumlah = $item->qty_aksesoris;
            }

            if ($item->produk_id != null) {
                $item->jumlah = 1;
            }
        }

        $jumlah = $group_item_jual->sum('jumlah');

        Date::setLocale('id');
        $jual->tgl_pembelian = Date::parse($jual->tgl_pembelian)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.jual.cetak_delivery_note', compact('jual', 'title', 'group_item_jual', 'jumlah'));
        return $pdf->stream('DN - ' . $jual->no_transaksi . ' - ' . $jual->nama_customer . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $title = "Edit Data Jual";
        $jual = JualModel::leftJoin('customer', 'jual.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->leftJoin('users', 'jual.sales', '=', 'users.id')
            ->select(
                'jual.*',
                'customer.nama_customer',
                'customer.tipe_identitas',
                'customer.tgl_lahir',
                'customer.no_identitas',
                'customer.no_hp_customer',
                'customer.alamat_customer',
                'customer.email_customer',
                'customer.nama_perusahaan',
                'customer.grade_customer',
                'nomor_invoices.tgl_cetak_invoice',
                'nomor_invoices.tgl_jatuh_tempo',
                'users.name as nama_sales'
            )
            ->where('jual.id', $id)
            ->first();

        $group_item_jual = GroupItemJualModel::where('group_item_jual.jual_id', $id)
            ->leftJoin('produk', 'group_item_jual.produk_id', '=', 'produk.id')
            ->leftJoin('alat_produk', 'produk.alat_produk_id', '=', 'alat_produk.id')
            ->leftJoin('brand_produk', 'produk.brand_produk_id', '=', 'brand_produk.id')
            ->leftJoin('tipe_produk', 'produk.tipe_produk_id', '=', 'tipe_produk.id')
            ->leftJoin('aksesoris', 'group_item_jual.aksesoris_id', '=', 'aksesoris.id')
            ->select(
                'group_item_jual.*',
                'alat_produk.alat',
                'brand_produk.brand',
                'tipe_produk.tipe',
                'aksesoris.nama_aksesoris',
                'aksesoris.keterangan'
            )
            ->orderBy('group_item_jual.urutan', 'asc')
            ->get();

        foreach ($group_item_jual as $item) {
            $item->group_foto_jual = GroupFotoJualModel::where('group_item_jual_id', $item->id)->get();
            // dd($group_item_jual->group_foto_jual);
        }

        // dd($group_item_jual);

        $group_termin_jual = GroupTerminJualModel::where('jual_id', $id)
            ->leftJoin('nomor_invoices', 'group_termin_jual.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('group_termin_jual.*', 'nomor_invoices.tgl_jatuh_tempo', 'nomor_invoices.tgl_cetak_invoice')
            ->get();

        $catatan_jual = GroupCatatanJualModel::where('jual_id', $id)->get();

        $pengiriman_jual = PengirimanJualModel::where('jual_id', $id)->first();

        $item_pengiriman_jual = null;

        if ($pengiriman_jual) {
            $item_pengiriman_jual = ItemPengirimanJualModel::where('pengiriman_jual_id', $pengiriman_jual->id)->get();
        }

        return view(
            'admin.layanan.jual.edit',
            compact(
                'jual',
                'title',
                'status_pkp',
                'group_item_jual',
                'catatan_jual',
                'group_termin_jual',
                'pengiriman_jual',
                'item_pengiriman_jual'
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
                'nama_perusahaan' => 'nullable',
                'perihal' => 'string|required',
                'nama_barang.*' => 'string|nullable',
                'nama_aksesoris.*' => 'string|nullable',
                'tgl_pembelian' => 'required|date',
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
                'perihal' => 'string|required',
                'nama_barang.*' => 'string|nullable',
                'nama_aksesoris.*' => 'string|nullable',
                'tgl_pembelian' => 'required|date',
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
            //
            $jual = JualModel::findOrFail($id);

            if ($request->ubah_customer == 0) {
                $customer = CustomerModel::findOrFail($jual->customer_id);

                if ($request->tipe_identitas != null && $request->no_identitas != null) {
                    if ($customer->no_identitas != $request->no_identitas) {
                        $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->where('id', '!=', $jual->customer_id)->first();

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

                    $jual->customer_id = $customer->id;
                }

                if ($request->customer_baru_lama == 2) {
                    // Old Customer
                    $jual->customer_id = $request->customer_id;
                }
            }

            // Untuk Tanggal Jatuh Tempo dan Tanggal Cetak Invoice, Cek Termin Terlebih dahulu
            if ($request->status_termin == null) {
                $request->status_termin == 0;
            } else {
                $jual->status_termin = $request->status_termin;
            }
            if ($jual->status_termin == 0) {
                // Set Tanggal Jatuh Tempo Invoices
                if ($jual->nomor_invoices_id != null) {
                    $nomor_invoices = NomorInvoicesModel::where('id', $jual->nomor_invoices_id)->first();
                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                    if ($request->tgl_cetak_invoice != null) {
                        $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice)->format('dmY');
                        $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                        $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                    }
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                    $nomor_invoices->save();
                } else if ($jual->nomor_invoices_id == null && $request->status_invoice == 1) {
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $jual->status_pkp;
                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1301';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1401';
                    }

                    $nomor_invoices->tgl_dibuat = Date::now();
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                    $nomor_invoices->save();
                    $jual->nomor_invoices_id = $nomor_invoices->id;
                }
            }

            $biaya_pengiriman = str_replace('.', '', $request->biaya_pengiriman);
            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }
            if ($jual->status_termin != 1) {
                $jual->status_termin = $request->status_termin;
            }

            $jual->mekanisme_payment = $request->mekanisme_payment;
            $jual->pihak_pengirim = $request->pihak_pengirim;
            $jual->mekanisme_pengirim = $request->mekanisme_pengirim;
            $jual->sales = $request->sales;
            $jual->tgl_pembelian = $request->tgl_pembelian;
            $jual->biaya_pengiriman = $biaya_pengiriman;
            $jual->diskon = $diskon;
            $jual->perihal = $request->perihal;
            $jual->purchasing_order = $request->purchasing_order;
            $jual->garansi = $request->garansi;
            $jual->free_kalibrasi = $request->free_kalibrasi;
            $jual->updated_by = auth()->user()->id;
            $jual->save();

            if ($request->catatan != null) {
                for ($i = 0; $i < count($request->catatan); $i++) {
                    $catatan = $request->catatan[$i];
                    $catatanId = $request->catatan_id[$i];

                    if (!empty($catatan)) {

                        if ($catatanId) {
                            $catatan_jual = GroupCatatanJualModel::findOrFail($catatanId);
                        } else {
                            $catatan_jual = new GroupCatatanJualModel();
                            $catatan_jual->jual_id = $jual->id;
                        }

                        $catatan_jual->catatan = $catatan;
                        $catatan_jual->urutan = $i + 1;
                        $catatan_jual->save();
                    } elseif ($catatanId) {
                        GroupCatatanJualModel::findOrFail($catatanId)->delete();
                    }
                }
            }

            $harga_produk_aksesoris = str_replace('.', '', $request->harga_produk_aksesoris);
            // dd($harga_produk_aksesoris);
            if ($request->nama_produk_aksesoris != null) {
                // dd($request->group_item_jual_id);
                for ($i = 0; $i < count($request->nama_produk_aksesoris); $i++) {
                    if ($request->group_item_jual_id[$i] != null) {
                        $group_item_jual = GroupItemJualModel::findOrFail($request->group_item_jual_id[$i]);
                        $group_item_jual->harga = $harga_produk_aksesoris[$i];
                        $group_item_jual->urutan = $i + 1;

                        if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                            $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);
                            $group_item_jual->produk_id = $produk_id;
                            $group_item_jual->total = $harga_produk_aksesoris[$i];
                        } else if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                            $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                            $group_item_jual->aksesoris_id = $aksesoris_id;

                            if ($request->qty_produk_aksesoris[$i] > $group_item_jual->qty_aksesoris) {
                                $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                                $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual - ($request->qty_produk_aksesoris[$i] - $group_item_jual->qty_aksesoris);
                                if ($aksesoris->jumlah_stok_jual < 0) {
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Stok Aksesoris ' . $aksesoris->nama_aksesoris . ' tidak mencukupi'
                                    ]);
                                }
                                $aksesoris->save();
                            }

                            if ($request->qty_produk_aksesoris[$i] < $group_item_jual->qty_aksesoris) {
                                $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                                $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual + ($group_item_jual->qty_aksesoris - $request->qty_produk_aksesoris[$i]);
                                $aksesoris->save();
                            }

                            $group_item_jual->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                            $group_item_jual->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                        }
                        $group_item_jual->save();
                    } else {
                        $group_item_jual = new GroupItemJualModel();
                        $group_item_jual->jual_id = $jual->id;
                        $group_item_jual->harga = $harga_produk_aksesoris[$i];
                        $group_item_jual->urutan = $i + 1;
                        // Cek ID Apakah Produk atau Aksesoris
                        if (str_contains($request->produk_aksesoris_id[$i], '_produk')) {
                            // Produk
                            $produk_id = str_replace('_produk', '', $request->produk_aksesoris_id[$i]);

                            $group_item_jual->produk_id = $produk_id;
                            $group_item_jual->total = $harga_produk_aksesoris[$i];
                            $group_item_jual->save();

                            $produk = ProdukModel::findOrFail($produk_id);
                            $produk->status_stok = 0;
                            $produk->save();
                        }

                        if (str_contains($request->produk_aksesoris_id[$i], '_aksesoris')) {
                            // Aksesoris
                            $aksesoris_id = str_replace('_aksesoris', '', $request->produk_aksesoris_id[$i]);
                            $group_item_jual->aksesoris_id = $aksesoris_id;
                            $group_item_jual->qty_aksesoris = $request->qty_produk_aksesoris[$i];
                            $group_item_jual->total = $harga_produk_aksesoris[$i] * $request->qty_produk_aksesoris[$i];
                            $group_item_jual->save();

                            $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
                            $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual - $request->qty_produk_aksesoris[$i];
                            $aksesoris->save();
                        }
                    }
                }
            }

            //Delete Foto
            $group_foto_jual = GroupFotoJualModel::where('jual_id', $id)->get()->pluck('id');
            $preloaded_foto = collect($request->preloaded);
            $delete_foto = $group_foto_jual->diff($preloaded_foto);

            if ($delete_foto->count() > 0) {
                foreach ($delete_foto as $foto) {
                    $foto = GroupFotoJualModel::findOrFail($foto);
                    Storage::disk('foto_jual')->delete($foto->foto);
                    $foto->delete();
                }
            }

            if ($request->nama_kurir != null) {
                $pengiriman_jual = PengirimanJualModel::where('jual_id', $jual->id)->first();

                if ($pengiriman_jual == null) {
                    $pengiriman_jual = new PengirimanJualModel();
                    $pengiriman_jual->jual_id = $jual->id;
                }

                $pengiriman_jual->nama_kurir = $request->nama_kurir;
                $pengiriman_jual->nomor_resi = $request->nomor_resi;
                $pengiriman_jual->save();

                // Compare item pengiriman jual
                $item_pengiriman_jual_old = ItemPengirimanJualModel::where('pengiriman_jual_id', $pengiriman_jual->id)->get()->pluck('id');
                $item_pengiriman_jual = collect($request->item_pengiriman_jual_id);
                $delete_item = $item_pengiriman_jual_old->diff($item_pengiriman_jual);

                if ($delete_item->count() > 0) {
                    ItemPengirimanJualModel::whereIn('id', $delete_item)->delete();
                }

                if ($request->nama_barang != null) {
                    for ($i = 0; $i < count($request->nama_barang); $i++) {
                        $item_pengiriman_jual = ItemPengirimanJualModel::where('id', $request->item_pengiriman_jual_id[$i])->first();

                        if ($item_pengiriman_jual == null) {
                            $item_pengiriman_jual = new ItemPengirimanJualModel();
                            $item_pengiriman_jual->pengiriman_jual_id = $pengiriman_jual->id;
                        }

                        $item_pengiriman_jual->nama_barang = $request->nama_barang[$i];
                        $item_pengiriman_jual->save();
                    }
                }
            }

            // Hitung Subtotal
            $subtotal = GroupItemJualModel::where('jual_id', $jual->id)->sum('total');
            //Masukin Subtotal ke jual
            $jual = JualModel::findOrFail($jual->id);
            $jual->subtotal = $subtotal;

            if ($request->status_pph_23 == 1) {
                $jual->pph_23 = ($subtotal - $jual->diskon) * 2 / 100;
                // dd($jual->pph_23);
            } else {
                $jual->pph_23 = 0;
            }

            $jual->save();

            if ($jual->status_termin == 1) {
                for ($i = 0; $i < count($request->nomor); $i++) {
                    if ($request->termin_id[$i] == null) {
                        $termin = new GroupTerminJualModel();
                        $termin->jual_id = $jual->id;
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];
                        $termin->status_aktif = $request->status_aktif[$i];

                        if ($request->status_aktif[$i] == 1) {
                            if ($termin->nomor == 1) {
                                if ($jual->nomor_proforma_id != null) {
                                    $termin->nomor_proforma_id = $jual->nomor_proforma_id;
                                } else {
                                    $nomor_proforma = new NomorProformaModel();
                                    $nomor_proforma->status_pkp = $jual->status_pkp;

                                    if ($jual->status_pkp == 1) {
                                        $nomor_proforma->kode = '2001';
                                    } else if ($jual->status_pkp == 0) {
                                        $nomor_proforma->kode = '2101';
                                    }

                                    $nomor_proforma->save();
                                    $termin->nomor_proforma_id = $nomor_proforma->id;
                                }
                            } else {
                                $nomor_proforma = new NomorProformaModel();
                                $nomor_proforma->status_pkp = $jual->status_pkp;

                                if ($jual->status_pkp == 1) {
                                    $nomor_proforma->kode = '2001';
                                } else if ($jual->status_pkp == 0) {
                                    $nomor_proforma->kode = '2101';
                                }

                                $nomor_proforma->save();
                                $termin->nomor_proforma_id = $nomor_proforma->id;
                            }
                        }

                        if ($request->status_aktif[$i] == 2) {
                            if ($termin->nomor == 1) {
                                if ($jual->nomor_invoices_id != null) {
                                    $termin->nomor_invoices_id = $jual->nomor_invoices_id;
                                    $nomor_invoices = NomorInvoicesModel::findOrFail($jual->nomor_invoices_id);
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
                                    $nomor_invoices->status_pkp = $jual->status_pkp;
                                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                    if ($nomor_invoices->status_pkp == 0) {
                                        $nomor_invoices->kode = '1301';
                                    }

                                    if ($nomor_invoices->status_pkp == 1) {
                                        $nomor_invoices->kode = '1401';
                                    }

                                    $nomor_invoices->tgl_dibuat = Date::now();
                                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                    $nomor_invoices->save();
                                    $termin->nomor_invoices_id = $nomor_invoices->id;
                                }
                            } else {
                                $nomor_invoices = new NomorInvoicesModel();
                                $nomor_invoices->status_pkp = $jual->status_pkp;
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                if ($nomor_invoices->status_pkp == 0) {
                                    $nomor_invoices->kode = '1301';
                                }

                                if ($nomor_invoices->status_pkp == 1) {
                                    $nomor_invoices->kode = '1401';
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
                        $termin = GroupTerminJualModel::findOrFail($request->termin_id[$i]);
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];

                        if ($request->status_aktif[$i] == 1 && $termin->nomor_proforma_id == null) {
                            $nomor_proforma = new NomorProformaModel();
                            $nomor_proforma->status_pkp = $jual->status_pkp;

                            if ($jual->status_pkp == 1) {
                                $nomor_proforma->kode = '2001';
                            } else if ($jual->status_pkp == 0) {
                                $nomor_proforma->kode = '2101';
                            }

                            $nomor_proforma->save();
                            $termin->nomor_proforma_id = $nomor_proforma->id;
                        }

                        if ($request->status_aktif[$i] == 2 && $termin->nomor_invoices_id == null) {
                            if ($termin->nomor == 1 && $jual->nomor_invoices_id != null) {
                                $termin->nomor_invoices_id = $jual->nomor_invoices_id;
                                $nomor_invoices = NomorInvoicesModel::findOrFail($jual->nomor_invoices_id);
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
                                // dd($jual->status_pkp);
                                $nomor_invoices->status_pkp = $jual->status_pkp;
                                if ($nomor_invoices->status_pkp == 0) {
                                    $nomor_invoices->kode = '1301';
                                }

                                if ($nomor_invoices->status_pkp == 1) {
                                    $nomor_invoices->kode = '1401';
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

                    $group_item_jual = GroupItemJualModel::where('jual_id', $jual->id)->get();
                    foreach ($group_item_jual as $item) {
                        // Cek item ada di termin atau tidak
                        $group_item_termin_jual = GroupItemTerminJualModel::where('group_termin_jual_id', $termin->id)->where('group_item_jual_id', $item->id)->first();

                        if ($group_item_termin_jual == null) {
                            $group_item_termin_jual = new GroupItemTerminJualModel();
                            $group_item_termin_jual->group_termin_jual_id = $termin->id;
                            $group_item_termin_jual->group_item_jual_id = $item->id;
                        }

                        $group_item_termin_jual->subtotal = $item->total * $termin->persentase / 100;
                        $group_item_termin_jual->biaya_pengiriman = $item->biaya_pengiriman * $termin->persentase / 100;
                        $group_item_termin_jual->diskon = $item->diskon * $termin->persentase / 100;
                        $group_item_termin_jual->save();
                    }
                }
            }

            if ($jual->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Jual ID: ' . $jual->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Jual ID: ' . $jual->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data jual Berhasil Diubah',
                'redirect' => route('jual.index', ['status_pkp' => $status_pkp_text]),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Jual: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Jual Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    public function update_status(Request $request, string $id)
    {
        //
        if ($request->status_transaksi != 3) {
            $validator = Validator::make($request->all(), [
                'status_transaksi' => 'required',
            ]);
        }

        if ($request->status_transaksi == 3) {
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
            $jual = JualModel::findOrFail($id);
            $jual->status_transaksi = $request->status_transaksi;

            if ($jual->nomor_invoices_id != null) {
                if ($request->status_transaksi == 3) {
                    $jual->catatan = $request->catatan;
                    // Update Invoices jadi gagal
                    $nomor_invoices = NomorInvoicesModel::where('id', $jual->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 2;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 2) {
                    // Update Invoices jadi sukses
                    $nomor_invoices = NomorInvoicesModel::where('id', $jual->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 1;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 1) {
                    // Update Invoices jadi proses
                    $nomor_invoices = NomorInvoicesModel::where('id', $jual->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 0;
                    $nomor_invoices->save();
                }
            }

            $jual->updated_by = auth()->user()->id;
            $jual->save();

            DB::commit();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Status Jual ID:' . $jual->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Jual ID:' . $jual->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data jual Berhasil Diubah'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Status Jual: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Jual Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy_item(string $id)
    {
        //
        $group_item_jual = GroupItemJualModel::findOrFail($id);

        $produk_id = $group_item_jual->produk_id;
        $aksesoris_id = $group_item_jual->aksesoris_id;
        $stok_aksesoris = $group_item_jual->qty_aksesoris;
        $jual_id = $group_item_jual->jual_id;

        $group_item_jual->delete();

        $subtotal = GroupItemJualModel::where('jual_id', $jual_id)->sum('total');

        $jual = JualModel::findOrFail($jual_id);
        $jual->subtotal = $subtotal;
        $jual->save();

        if ($produk_id != null) {
            $produk = ProdukModel::findOrFail($produk_id);
            $produk->status_stok = 1;
            $produk->save();
        }

        if ($aksesoris_id != null) {
            $aksesoris = AksesorisModel::findOrFail($aksesoris_id);
            $aksesoris->jumlah_stok_jual = $aksesoris->jumlah_stok_jual + $stok_aksesoris;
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
        $termin = GroupTerminJualModel::findOrFail($id);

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
        $catatan = GroupCatatanJualModel::findOrFail($id);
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
