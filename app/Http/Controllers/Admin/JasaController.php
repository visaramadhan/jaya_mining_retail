<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerModel;
use App\Models\GroupCatatanJasaModel;
use App\Models\GroupDescJasaModel;
use App\Models\GroupTerminJasaModel;
use App\Models\ItemPengirimanJasaModel;
use App\Models\JasaModel;
use App\Models\KategoriDescJasaModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\PengirimanJasaModel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Date\Date;
use NumberFormatter;
use Yajra\DataTables\DataTables;

class JasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($status_pkp)
    {
        $title = 'Transaksi Jasa';
        return view('admin.layanan.jasa.index', compact('title', 'status_pkp'));
    }

    public function data(Request $request)
    {
        $jasa = JasaModel::orderBy('jasa.id', 'desc')
            ->leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('users as users_created_by', 'jasa.created_by', 'users_created_by.id')
            ->leftJoin('users as users_updated_by', 'jasa.updated_by', 'users_updated_by.id')
            ->leftJoin('users as users_sales', 'jasa.sales', 'users_sales.id')
            ->select(
                'jasa.*',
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
                if (request()->status_transaksi != null) {
                    $query->where('jasa.status_transaksi', '=', request()->status_transaksi);
                }
                if (request()->tahun_transaksi != null) {
                    $query->whereYear('jasa.created_at', '=', request()->tahun_transaksi);
                }
                // if (request()->tipe_identitas == 'Mitra Jaya Survey Indonesia') {
                //     $query->where('customer.tipe_identitas', '=', 'Mitra Jaya Survey Indonesia');
                // }
                if (request()->tahun != null) {
                    $query->whereRaw('YEAR(jasa.created_at) = ?', [request()->tahun]);
                }
                if (request()->status_mitra == 1) {
                    $query->where('customer.grade_customer', '=', 'Mitra');
                } else {
                    $query->where('jasa.status_pkp', request()->status_pkp);
                }
            })
            // ->where('status_pkp', $request->status_pkp)
            ->get();

        Date::setLocale('id');

        foreach ($jasa as $j) {
            $j->tgl_pembelian = Date::parse($j->tgl_pembelian)->format('d F Y');

            if ($j->status_pkp == 1) {
                $j->ppn = ($j->subtotal - $j->diskon) * 11 / 100;
                $j->status_pkp_text = 'perusahaan';
            } else if ($j->status_pkp == 0) {
                $j->ppn = 0;
                $j->status_pkp_text = 'toko';
            }

            $j->total_pembayaran = $j->subtotal - $j->diskon - $j->pph_23 + $j->ppn;
            $j->total_pembayaran = 'Rp. ' . number_format($j->total_pembayaran, 0, ',', '.');
        }

        return DataTables::of($jasa)
            ->addIndexColumn()
            ->addColumn('Aksi', function ($jasa) {
                // Change from button text to data feather icon
                $html = '
                <a href="' . route('jasa.edit', ['id' => $jasa->id, 'status_pkp' => $jasa->status_pkp_text]) . '"
                    class="my-2 btn btn-sm btn-primary" data-id="' . $jasa->id . '"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="link-icon" height="19" width="19" data-feather="edit"></i>
                </a>
                <button class="my-2 btn btn-danger dropdown-toggle btn-sm" type="button"
                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak">
                    <i class="link-icon" height="19" width="19" data-feather="printer"></i>
                </button>
                <div class="dropdown-menu" style="width: 20%;" aria-labelledby="dropdownMenuButton">';

                if ($jasa->nomor_proforma_id != null && $jasa->status_termin != 1) {
                    if ($jasa->status_pkp == 1) {
                        $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_proforma', ['id' => $jasa->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma</a>';
                    }
                    if ($jasa->status_pkp == 0) {
                        $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_proforma', ['id' => $jasa->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma</a>';
                    }
                }

                if ($jasa->nomor_invoices_id != null && $jasa->status_termin != 1) {
                    if ($jasa->status_pkp == 1) {
                        $html .= '
                        <a class="dropdown-item" href="' . route('jasa.cetak_invoice', ['id' => $jasa->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices</a>
                        <a class="dropdown-item" href="' . route('jasa.cetak_kwitansi', ['id' => $jasa->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi</a>
                    ';
                    }
                    if ($jasa->status_pkp == 0) {
                        $html .= '
                        <a class="dropdown-item" href="' . route('jasa.cetak_invoice', ['id' => $jasa->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices</a>
                        <a class="dropdown-item" href="' . route('jasa.cetak_kwitansi', ['id' => $jasa->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi</a>
                    ';
                    }
                } else if ($jasa->nomor_invoices_id == null && $jasa->status_termin != 1) {
                    $html .= '<button class="dropdown-item disabled">Cetak Invoices</button>';
                    $html .= '<button class="dropdown-item disabled">Cetak Kwitansi</button>';
                }

                if ($jasa->status_termin == 1) {
                    $termin_proforma = GroupTerminJasaModel::where('jasa_id', $jasa->id)->where('status_aktif', 1)
                        ->get();

                    if (count($termin_proforma) > 0) {
                        foreach ($termin_proforma as $t) {
                            if ($t->nomor_proforma_id != null) {

                                if ($jasa->status_pkp == 1) {
                                    $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_proforma_termin', ['id' => $t->id, 'tipe_proforma' => 1]) . '" target="_blank">Cetak Proforma Termin Ke-' . $t->nomor . '</a>';
                                }
                                if ($jasa->status_pkp == 0) {
                                    $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_proforma_termin', ['id' => $t->id, 'tipe_proforma' => 2]) . '" target="_blank">Cetak Proforma Termin Ke-' . $t->nomor . '</a>';
                                }
                            }
                        }
                    } else {
                        $html .= '<button class="dropdown-item disabled">Termin Proforma belum Aktif!</button>';
                    }

                    $termin_invoice = GroupTerminJasaModel::where('jasa_id', $jasa->id)->where('status_aktif', 2)
                        ->get();

                    if (count($termin_invoice) > 0) {
                        foreach ($termin_invoice as $t) {
                            if ($jasa->status_pkp == 1) {
                                $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_invoice_termin', ['id' => $t->id, 'tipe_invoice' => 1]) . '" target="_blank">Cetak Invoices Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_kwitansi_termin', ['id' => $t->id, 'tipe_kwitansi' => 1]) . '" target="_blank">Cetak Kwitansi Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<div class="dropdown-divider"></div>';
                            }

                            if ($jasa->status_pkp == 0) {
                                $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_invoice_termin', ['id' => $t->id, 'tipe_invoice' => 2]) . '" target="_blank">Cetak Invoices Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<a class="dropdown-item" href="' . route('jasa.cetak_kwitansi_termin', ['id' => $t->id, 'tipe_kwitansi' => 2]) . '" target="_blank">Cetak Kwitansi Termin Ke-' . $t->nomor . '</a>';
                                $html .= '<div class="dropdown-divider"></div>';
                            }
                        }
                    } else {
                        $html .= '<button class="dropdown-item disabled">Termin Invoice belum Aktif!</button>';
                    }
                }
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
        $title = 'Tambah Transaksi Jasa';
        return view('admin.layanan.jasa.create', compact('title', 'status_pkp'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        if ($request->deskripsi == null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Deskripsi tidak boleh kosong'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'nullable',
            'tgl_lahir' => 'nullable|date',
            'alamat_customer' => 'nullable',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'nullable|numeric',
            'nama_perusahaan' => 'nullable',
            'perihal' => 'string|required',
            'nomor_kontrak' => 'string|nullable',
            'deskripsi.*' => 'string|required',
            'jumlah.*' => 'numeric|required',
            'jumlah_satuan.*' => 'string|required',
            'waktu.*' => 'numeric|required',
            'waktu_satuan.*' => 'string|required',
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
            // $kode = 'JS';
            if ($request->status_termin == 0) {
                if ($request->status_invoice_proforma == 1) {
                    // Create Proforma
                    $nomor_proforma = new NomorProformaModel();
                    $nomor_proforma->status_pkp = $request->status_pkp;
                    if ($request->status_pkp == 1) {
                        $nomor_proforma->kode = '2004';
                    } else if ($request->status_pkp == 0) {
                        $nomor_proforma->kode = '2104';
                    }

                    $nomor_proforma->save();
                } else if ($request->status_invoice_proforma == 2) {
                    // Create Invoices
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $request->status_pkp;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1304';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1404';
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
                $customer->tgl_lahir = $request->tgl_lahir;
                $customer->alamat_customer = $request->alamat_customer;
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

            $jasa = new JasaModel();
            $jasa->mekanisme_payment = $request->mekanisme_payment;
            $jasa->pihak_pengirim = $request->pihak_pengirim;
            $jasa->mekanisme_pengirim = $request->mekanisme_pengirim;
            $jasa->status_pkp = $request->status_pkp;
            $jasa->sales = $request->sales;
            $jasa->customer_id = $customer_id;
            $jasa->tipe_jasa = 1;
            $jasa->perihal = $request->perihal;
            $jasa->nomor_kontrak = $request->nomor_kontrak;
            $jasa->status_termin = $request->status_termin;
            if ($request->status_termin == 0) {
                if ($request->status_invoice_proforma == 1) {
                    $jasa->nomor_proforma_id = $nomor_proforma->id;
                } else if ($request->status_invoice_proforma == 2) {
                    $jasa->nomor_invoices_id = $nomor_invoices->id;
                }
            }
            $jasa->subtotal = 0;
            $jasa->diskon = $diskon;
            $jasa->created_by = auth()->user()->id;
            $jasa->updated_by = auth()->user()->id;
            $jasa->save();

            if ($request->catatan != null) {
                foreach ($request->catatan as $key => $catatanValue) {
                    if (!empty($catatanValue)) {
                        $catatan_jasa = new GroupCatatanJasaModel();
                        $catatan_jasa->jasa_id = $jasa->id;
                        $catatan_jasa->urutan = $key + 1;
                        $catatan_jasa->catatan = $catatanValue;
                        $catatan_jasa->save();
                    }
                }
            }

            $harga_satuan = str_replace('.', '', $request->harga_satuan);
            for ($i = 0; $i < count($request->deskripsi); $i++) {
                $group_desc_jasa = new GroupDescJasaModel();
                $group_desc_jasa->jasa_id = $jasa->id;
                $group_desc_jasa->urutan = $i + 1;
                $group_desc_jasa->kategori_desc_jasa_id = $request->kategori_desc_jasa_id[$i];
                $group_desc_jasa->deskripsi = $request->deskripsi[$i];
                $group_desc_jasa->jumlah = $request->jumlah[$i];
                $group_desc_jasa->jumlah_satuan = $request->jumlah_satuan[$i];
                $group_desc_jasa->waktu = $request->waktu[$i];
                $group_desc_jasa->waktu_satuan = $request->waktu_satuan[$i];
                $group_desc_jasa->harga_satuan = $harga_satuan[$i];

                if ($request->waktu[$i] == 0 || $request->waktu[$i] == null || $request->waktu[$i] == '') {
                    $request->waktu[$i] = 1;
                }

                $group_desc_jasa->total_harga = $request->jumlah[$i] * $request->waktu[$i] * $harga_satuan[$i];
                $group_desc_jasa->save();
            }

            $subtotal = GroupDescJasaModel::where('jasa_id', $jasa->id)->sum('total_harga');
            $jasa = JasaModel::find($jasa->id);
            $jasa->subtotal = $subtotal;

            if ($request->status_pph_23 == 1) {
                $jasa->pph_23 = ($subtotal - $jasa->diskon) * 2 / 100;
            } else {
                $jasa->pph_23 = 0;
            }

            $jasa->save();

            if ($request->status_termin == 1) {
                for ($i = 0; $i < count($request->nomor); $i++) {
                    $termin = new GroupTerminJasaModel();
                    $termin->jasa_id = $jasa->id;
                    $termin->nomor = $request->nomor[$i];
                    $termin->status_aktif = $request->status_aktif[$i];
                    $termin->persentase = $request->persentase[$i];
                    $termin->subtotal = $subtotal * $request->persentase[$i] / 100;
                    $termin->diskon = $jasa->diskon * $request->persentase[$i] / 100;

                    if ($request->status_aktif[$i] == 1) {
                        $nomor_proforma = new NomorProformaModel();
                        $nomor_proforma->status_pkp = $request->status_pkp;

                        if ($request->status_pkp == 1) {
                            $nomor_proforma->kode = '2004';
                        } else if ($request->status_pkp == 0) {
                            $nomor_proforma->kode = '2104';
                        }

                        $nomor_proforma->save();
                        $termin->nomor_proforma_id = $nomor_proforma->id;
                    }

                    if ($request->status_aktif[$i] == 2) {
                        $nomor_invoices = new NomorInvoicesModel();
                        $nomor_invoices->status_pkp = $request->status_pkp;
                        $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                        if ($nomor_invoices->status_pkp == 0) {
                            $nomor_invoices->kode = '1304';
                        }

                        if ($nomor_invoices->status_pkp == 1) {
                            $nomor_invoices->kode = '1404';
                        }

                        $nomor_invoices->tgl_dibuat = Date::now();
                        $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                        $nomor_invoices->save();
                        $termin->nomor_invoices_id = $nomor_invoices->id;
                    }

                    $termin->save();
                }
            }

            if ($jasa->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Store Jasa ID: ' . $jasa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Store Jasa ID: ' . $jasa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan!',
                'redirect' => route('jasa.index', $status_pkp_text)
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Store Jasa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Jasa Gagal Ditambah, Harap Hubungi Tim Kami.',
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

    // Cetak Proforma
    public function cetak_proforma(string $id, $tipe_proforma)
    {
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_proforma', 'jasa.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at'
            )
            ->where('jasa.id', $id)
            ->first();

        $jasa->tipe_invoice = $tipe_proforma;

        if ($jasa->status_pkp == 1) {
            $jasa->ppn = ($jasa->subtotal - $jasa->diskon) * 11 / 100;
        }

        $jasa->total_pembayaran = $jasa->subtotal - $jasa->diskon - $jasa->pph_23 + $jasa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jasa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($jasa->total_pembayaran)));

        $title = $jasa->no_proforma . ' - ' . $jasa->nama_customer;

        $kategori_desc_jasa = GroupDescJasaModel::where('jasa_id', $id)
            ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
            ->select(DB::raw('count(kategori_desc_jasa_id) as jumlah_kategori'), 'kategori_desc_jasa_id')
            ->groupBy('kategori_desc_jasa_id')
            ->get();

        $catatan_jasa = GroupCatatanJasaModel::where('jasa_id', $id)->get();

        foreach ($kategori_desc_jasa as $k) {
            $kategori = KategoriDescJasaModel::where('id', $k->kategori_desc_jasa_id)->first();
            $k->kategori = $kategori->kategori;

            $group_desc_jasa = GroupDescJasaModel::where('jasa_id', $id)
                ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
                ->where('kategori_desc_jasa_id', $k->kategori_desc_jasa_id)
                ->select('group_desc_jasa.*', 'kategori_desc_jasa.kategori')
                ->orderBy('group_desc_jasa.urutan', 'asc')
                ->get();

            $k->group_desc_jasa = $group_desc_jasa;
        }

        Date::setLocale('id');
        $jasa->tgl_dibuat = Date::parse($jasa->created_at)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.jasa.cetak_proforma', compact('jasa', 'title', 'kategori_desc_jasa', 'group_desc_jasa', 'catatan_jasa'));
        return $pdf->stream($jasa->no_proforma . ' - ' . $jasa->nama_customer . '.pdf');
    }

    public function cetak_proforma_termin(string $id, $tipe_proforma)
    {
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_jasa', 'jasa.id', '=', 'group_termin_jasa.jasa_id')
            ->leftJoin('nomor_proforma', 'group_termin_jasa.nomor_proforma_id', '=', 'nomor_proforma.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_proforma.no_proforma',
                'nomor_proforma.created_at',
                'group_termin_jasa.nomor as nomor_termin',
                'group_termin_jasa.persentase as persentase_termin'
            )
            ->where('group_termin_jasa.id', $id)
            ->first();

        $jasa->tipe_invoice = $tipe_proforma;

        if ($jasa->status_pkp == 1) {
            $jasa->ppn = ($jasa->subtotal - $jasa->diskon) * 11 / 100;
        }

        $jasa->total_pembayaran = $jasa->subtotal - $jasa->diskon - $jasa->pph_23 + $jasa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jasa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($jasa->total_pembayaran * $jasa->persentase_termin / 100)));

        $title = $jasa->no_proforma . ' - ' . $jasa->nama_customer;

        $kategori_desc_jasa = GroupDescJasaModel::where('jasa_id', $jasa->id)
            ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
            ->select(DB::raw('count(kategori_desc_jasa_id) as jumlah_kategori'), 'kategori_desc_jasa_id')
            ->groupBy('kategori_desc_jasa_id')
            ->get();

        $catatan_jasa = GroupCatatanJasaModel::where('jasa_id', $jasa->id)->get();

        foreach ($kategori_desc_jasa as $k) {
            $kategori = KategoriDescJasaModel::where('id', $k->kategori_desc_jasa_id)->first();
            $k->kategori = $kategori->kategori;

            $group_desc_jasa = GroupDescJasaModel::where('jasa_id', $jasa->id)
                ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
                ->where('kategori_desc_jasa_id', $k->kategori_desc_jasa_id)
                ->select('group_desc_jasa.*', 'kategori_desc_jasa.kategori')
                ->orderBy('group_desc_jasa.urutan', 'asc')
                ->get();

            $k->group_desc_jasa = $group_desc_jasa;
        }

        Date::setLocale('id');
        $jasa->tgl_dibuat = Date::parse($jasa->created_at)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.jasa.cetak_proforma_termin', compact('jasa', 'title', 'kategori_desc_jasa', 'group_desc_jasa', 'catatan_jasa'));
        return $pdf->stream($jasa->no_proforma . ' - ' . $jasa->nama_customer . '.pdf');
    }

    // Cetak Invoice
    public function cetak_invoice(string $id, $tipe_invoice)
    {
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.tgl_cetak_invoice',
                'nomor_invoices.tgl_jatuh_tempo'
            )
            ->where('jasa.id', $id)
            ->first();

        $jasa->tipe_invoice = $tipe_invoice;

        if ($jasa->status_pkp == 1) {
            $jasa->ppn = ($jasa->subtotal - $jasa->diskon) * 11 / 100;
        }

        $jasa->total_pembayaran = $jasa->subtotal - $jasa->diskon - $jasa->pph_23 + $jasa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jasa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($jasa->total_pembayaran)));

        $title = $jasa->no_invoice . ' - ' . $jasa->nama_customer;

        $kategori_desc_jasa = GroupDescJasaModel::where('jasa_id', $id)
            ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
            ->select(DB::raw('count(kategori_desc_jasa_id) as jumlah_kategori'), 'kategori_desc_jasa_id')
            ->groupBy('kategori_desc_jasa_id')
            ->get();

        $catatan_jasa = GroupCatatanJasaModel::where('jasa_id', $id)->get();

        foreach ($kategori_desc_jasa as $k) {
            $kategori = KategoriDescJasaModel::where('id', $k->kategori_desc_jasa_id)->first();
            $k->kategori = $kategori->kategori;

            $group_desc_jasa = GroupDescJasaModel::where('jasa_id', $id)
                ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
                ->where('kategori_desc_jasa_id', $k->kategori_desc_jasa_id)
                ->select('group_desc_jasa.*', 'kategori_desc_jasa.kategori')
                ->orderBy('group_desc_jasa.urutan', 'asc')
                ->get();

            $k->group_desc_jasa = $group_desc_jasa;
        }

        Date::setLocale('id');
        if ($jasa->tgl_cetak_invoice != null) {
            $jasa->tgl_dibuat = $jasa->tgl_cetak_invoice;
        }

        $jasa->tgl_dibuat = Date::parse($jasa->tgl_dibuat)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.jasa.cetak_invoice', compact('jasa', 'title', 'kategori_desc_jasa', 'group_desc_jasa', 'catatan_jasa'));
        return $pdf->stream($jasa->no_invoice . ' - ' . $jasa->nama_customer . '.pdf');
    }

    public function cetak_invoice_termin(string $id, $tipe_invoice)
    {
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_jasa', 'jasa.id', '=', 'group_termin_jasa.jasa_id')
            ->leftJoin('nomor_invoices', 'group_termin_jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'customer.nama_perusahaan',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.tgl_cetak_invoice',
                'nomor_invoices.tgl_jatuh_tempo',
                'group_termin_jasa.nomor as nomor_termin',
                'group_termin_jasa.persentase as persentase_termin'
            )
            ->where('group_termin_jasa.id', $id)
            ->first();

        $jasa->tipe_invoice = $tipe_invoice;

        if ($jasa->status_pkp == 1) {
            $jasa->ppn = ($jasa->subtotal - $jasa->diskon) * 11 / 100;
        }

        $jasa->total_pembayaran = $jasa->subtotal - $jasa->diskon - $jasa->pph_23 + $jasa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jasa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format(round($jasa->total_pembayaran * $jasa->persentase_termin / 100)));

        $title = $jasa->no_invoice . ' - ' . $jasa->nama_customer;

        $kategori_desc_jasa = GroupDescJasaModel::where('jasa_id', $jasa->id)
            ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
            ->select(DB::raw('count(kategori_desc_jasa_id) as jumlah_kategori'), 'kategori_desc_jasa_id')
            ->groupBy('kategori_desc_jasa_id')
            ->get();

        $catatan_jasa = GroupCatatanJasaModel::where('jasa_id', $jasa->id)->get();

        foreach ($kategori_desc_jasa as $k) {
            $kategori = KategoriDescJasaModel::where('id', $k->kategori_desc_jasa_id)->first();
            $k->kategori = $kategori->kategori;

            $group_desc_jasa = GroupDescJasaModel::where('jasa_id', $jasa->id)
                ->leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
                ->where('kategori_desc_jasa_id', $k->kategori_desc_jasa_id)
                ->select('group_desc_jasa.*', 'kategori_desc_jasa.kategori')
                ->orderBy('group_desc_jasa.urutan', 'asc')
                ->get();

            $k->group_desc_jasa = $group_desc_jasa;
        }

        Date::setLocale('id');

        if ($jasa->tgl_cetak_invoice != null) {
            $jasa->tgl_dibuat = $jasa->tgl_cetak_invoice;
        }

        $jasa->tgl_dibuat = Date::parse($jasa->tgl_dibuat)->format('d F Y');

        $pdf = PDF::loadView('admin.layanan.jasa.cetak_invoice_termin', compact('jasa', 'title', 'kategori_desc_jasa', 'group_desc_jasa', 'catatan_jasa'));
        return $pdf->stream($jasa->no_invoice . ' - ' . $jasa->nama_customer . '.pdf');
    }

    // Cetak Kwitansi
    public function cetak_kwitansi(string $id, $tipe_kwitansi)
    {
        //
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.nomor',
                'nomor_invoices.tgl_cetak_invoice'
            )
            ->where('jasa.id', $id)
            ->first();

        $jasa->tipe_kwitansi = $tipe_kwitansi;

        $tahun = Date::parse($jasa->tgl_dibuat)->format('Y');
        // $jasa->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$jasa->nomor;
        $jasa->no_kwitansi = $jasa->no_invoice;
        $title = $jasa->no_invoice;

        if ($jasa->status_pkp == 1) {
            $jasa->ppn = ($jasa->subtotal - $jasa->diskon) * 11 / 100;
        }
        $jasa->total_pembayaran = $jasa->subtotal - $jasa->diskon - $jasa->pph_23 + $jasa->ppn;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jasa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($jasa->total_pembayaran));

        Date::setLocale('id');
        $jasa->tgl_dibuat = Date::parse($jasa->tgl_dibuat)->format('d F Y');
        if ($jasa->tgl_cetak_invoice != null) {
            $jasa->tgl_cetak_invoice = Date::parse($jasa->tgl_cetak_invoice)->format('d F Y');
        }

        $pdf = PDF::loadView('admin.layanan.jasa.cetak_kwitansi', compact('jasa', 'title'))->setPaper('a4', 'landscape');
        return $pdf->stream($jasa->no_kwitansi . ' - ' . $jasa->nama_customer .  '.pdf');
    }

    public function cetak_kwitansi_termin(string $id, $tipe_kwitansi)
    {
        //
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('group_termin_jasa', 'jasa.id', '=', 'group_termin_jasa.jasa_id')
            ->leftJoin('nomor_invoices', 'group_termin_jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.alamat_customer',
                'customer.no_hp_customer',
                'nomor_invoices.no_invoice',
                'nomor_invoices.tgl_dibuat',
                'nomor_invoices.nomor',
                'nomor_invoices.tgl_cetak_invoice',
                'group_termin_jasa.nomor as nomor_termin',
                'group_termin_jasa.persentase as persentase_termin'
            )
            ->where('group_termin_jasa.id', $id)
            ->first();

        $jasa->tipe_kwitansi = $tipe_kwitansi;

        $tahun = Date::parse($jasa->tgl_dibuat)->format('Y');
        // $jasa->no_kwitansi = 'JSI/'.$tahun.'/INV/'.$jasa->nomor;
        $jasa->no_kwitansi = $jasa->no_invoice;
        $title = $jasa->no_invoice;

        // Hitung Total Pembayaran yang sudah dikalikan dengan termin
        if ($jasa->status_pkp == 1) {
            $jasa->ppn = ($jasa->subtotal - $jasa->diskon) * 11 / 100;
        }

        $jasa->total_pembayaran = $jasa->subtotal - $jasa->diskon - $jasa->pph_23 + $jasa->ppn;
        $jasa->total_pembayaran = $jasa->total_pembayaran * $jasa->persentase_termin / 100;

        $total_pembayaran_huruf = new NumberFormatter("id", NumberFormatter::SPELLOUT);
        $jasa->total_pembayaran_huruf = ucwords($total_pembayaran_huruf->format($jasa->total_pembayaran));

        Date::setLocale('id');
        $jasa->tgl_dibuat = Date::parse($jasa->tgl_dibuat)->format('d F Y');
        if ($jasa->tgl_cetak_invoice != null) {
            $jasa->tgl_cetak_invoice = Date::parse($jasa->tgl_cetak_invoice)->format('d F Y');
        }

        $pdf = PDF::loadView('admin.layanan.jasa.cetak_kwitansi_termin', compact('jasa', 'title'))->setPaper('a4', 'landscape');
        return $pdf->stream($jasa->no_kwitansi . ' - ' . $jasa->nama_customer .  '.pdf');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $status_pkp, $id)
    {
        //
        $title = 'Edit Transaksi Jasa';
        $jasa = JasaModel::leftJoin('customer', 'jasa.customer_id', '=', 'customer.id')
            ->leftJoin('nomor_invoices', 'jasa.nomor_invoices_id', 'nomor_invoices.id')
            ->leftJoin('users', 'jasa.sales', 'users.id')
            ->select(
                'jasa.*',
                'customer.nama_customer',
                'customer.tipe_identitas',
                'customer.no_identitas',
                'customer.no_hp_customer',
                'customer.grade_customer',
                'customer.alamat_customer',
                'customer.email_customer',
                'customer.tgl_lahir',
                'customer.nama_perusahaan',
                'nomor_invoices.tgl_jatuh_tempo',
                'nomor_invoices.tgl_cetak_invoice',
                'users.name as nama_sales'
            )
            ->where('jasa.id', $id)
            ->first();

        $group_desc_jasa = GroupDescJasaModel::leftJoin('kategori_desc_jasa', 'group_desc_jasa.kategori_desc_jasa_id', '=', 'kategori_desc_jasa.id')
            ->select('group_desc_jasa.*', 'kategori_desc_jasa.kategori')
            ->where('group_desc_jasa.jasa_id', $id)
            ->get();

        $group_termin_jasa = GroupTerminJasaModel::where('jasa_id', $id)
            ->leftJoin('nomor_invoices', 'group_termin_jasa.nomor_invoices_id', '=', 'nomor_invoices.id')
            ->select('group_termin_jasa.*', 'nomor_invoices.tgl_jatuh_tempo', 'nomor_invoices.tgl_cetak_invoice')
            ->get();

        $catatan_jasa = GroupCatatanJasaModel::where('jasa_id', $id)->get();

        $pengiriman_jasa = PengirimanJasaModel::where('jasa_id', $id)->first();

        $item_pengiriman_jasa = null;

        if ($pengiriman_jasa) {
            $item_pengiriman_jasa = ItemPengirimanJasaModel::where('pengiriman_jasa_id', $pengiriman_jasa->id)->get();
        }

        return view('admin.layanan.jasa.edit', compact(
            'jasa',
            'group_desc_jasa',
            'group_termin_jasa',
            'catatan_jasa',
            'pengiriman_jasa',
            'item_pengiriman_jasa',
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
        // dd($request->all());
        if ($request->deskripsi == null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Deskripsi tidak boleh kosong'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'tipe_identitas' => 'nullable',
            'no_identitas' => 'nullable',
            'nama_customer' => 'required',
            'tgl_lahir' => 'nullable|date',
            'alamat_customer' => 'required',
            'email_customer' => 'nullable|email',
            'no_hp_customer' => 'required|numeric',
            'nama_perusahaan' => 'nullable',
            'perihal' => 'string|required',
            'nomor_kontrak' => 'string|nullable',
            'deskripsi.*' => 'string|required',
            'jumlah.*' => 'numeric|required',
            'jumlah_satuan.*' => 'string|required',
            'waktu.*' => 'numeric|required',
            'waktu_satuan.*' => 'string|required',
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
            $jasa = JasaModel::findOrfail($id);

            if ($request->ubah_customer == 0) {
                $customer = CustomerModel::findOrFail($jasa->customer_id);

                if ($request->tipe_identitas != null && $request->no_identitas != null) {
                    if ($customer->no_identitas != $request->no_identitas) {
                        $cek_customer = CustomerModel::where('tipe_identitas', $request->tipe_identitas)->where('no_identitas', $request->no_identitas)->where('id', '!=', $jasa->customer_id)->first();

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

            // Untuk Tanggal Jatuh Tempo dan Tanggal Cetak Invoice, Cek Termin Terlebih dahulu
            if ($request->status_termin == null) {
                $request->status_termin == 0;
            } else {
                $jasa->status_termin = $request->status_termin;
            }
            if ($jasa->status_termin == 0) {
                // Set Tanggal Jatuh Tempo Invoices
                if ($jasa->nomor_invoices_id != null) {
                    $nomor_invoices = NomorInvoicesModel::where('id', $jasa->nomor_invoices_id)->first();
                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;
                    if ($request->tgl_cetak_invoice != null) {
                        $tgl_cetak_invoice = Date::parse($request->tgl_cetak_invoice)->format('dmY');
                        $nomor = str_pad($nomor_invoices->nomor, 4, '0', STR_PAD_LEFT);
                        $nomor_invoices->no_invoice = $nomor . $tgl_cetak_invoice . '-' . $nomor_invoices->kode;
                    }
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                    $nomor_invoices->save();
                } else if ($jasa->nomor_invoices_id == null && $request->status_invoice == 1) {
                    $nomor_invoices = new NomorInvoicesModel();
                    $nomor_invoices->status_pkp = $jasa->status_pkp;
                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice;

                    if ($nomor_invoices->status_pkp == 0) {
                        $nomor_invoices->kode = '1304';
                    }

                    if ($nomor_invoices->status_pkp == 1) {
                        $nomor_invoices->kode = '1404';
                    }

                    $nomor_invoices->tgl_dibuat = Date::now();
                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo;
                    $nomor_invoices->save();
                    $jasa->nomor_invoices_id = $nomor_invoices->id;
                }
            }

            $jasa->sales = $request->sales;
            $jasa->perihal = $request->perihal;
            $jasa->mekanisme_payment = $request->mekanisme_payment;
            $jasa->pihak_pengirim = $request->pihak_pengirim;
            $jasa->mekanisme_pengirim = $request->mekanisme_pengirim;

            if ($jasa->status_termin != 1) {
                $jasa->status_termin = $request->status_termin;
            }

            $jasa->nomor_kontrak = $request->nomor_kontrak;
            $jasa->updated_by = auth()->user()->id;

            $harga_satuan = str_replace('.', '', $request->harga_satuan);
            for ($i = 0; $i < count($request->deskripsi); $i++) {
                if ($request->group_desc_jasa_id[$i] == null) {
                    $group_desc_jasa = new GroupDescJasaModel();
                    $group_desc_jasa->jasa_id = $jasa->id;
                    $group_desc_jasa->urutan = $i + 1;
                    $group_desc_jasa->kategori_desc_jasa_id = $request->kategori_desc_jasa_id[$i];
                    $group_desc_jasa->deskripsi = $request->deskripsi[$i];
                    $group_desc_jasa->jumlah = $request->jumlah[$i];
                    $group_desc_jasa->jumlah_satuan = $request->jumlah_satuan[$i];
                    $group_desc_jasa->waktu = $request->waktu[$i];
                    $group_desc_jasa->waktu_satuan = $request->waktu_satuan[$i];
                    $group_desc_jasa->harga_satuan = $harga_satuan[$i];

                    if ($request->waktu == 0) {
                        $request->waktu == 1;
                    }

                    $group_desc_jasa->total_harga = $request->jumlah[$i] * $request->waktu[$i] * $harga_satuan[$i];
                    $group_desc_jasa->save();
                }

                if ($request->group_desc_jasa_id[$i] != null) {
                    $group_desc_jasa = GroupDescJasaModel::findOrFail($request->group_desc_jasa_id[$i]);
                    $group_desc_jasa->urutan = $i + 1;
                    $group_desc_jasa->kategori_desc_jasa_id = $request->kategori_desc_jasa_id[$i];
                    $group_desc_jasa->deskripsi = $request->deskripsi[$i];
                    $group_desc_jasa->jumlah = $request->jumlah[$i];
                    $group_desc_jasa->jumlah_satuan = $request->jumlah_satuan[$i];
                    $group_desc_jasa->waktu = $request->waktu[$i];
                    $group_desc_jasa->waktu_satuan = $request->waktu_satuan[$i];
                    $group_desc_jasa->harga_satuan = $harga_satuan[$i];

                    if ($request->waktu[$i] == 0 || $request->waktu[$i] == null || $request->waktu[$i] == '') {
                        $request->waktu[$i] = 1;
                    }

                    $group_desc_jasa->total_harga = $request->jumlah[$i] * $request->waktu[$i] * $harga_satuan[$i];
                    $group_desc_jasa->save();
                }
            }

            if ($request->diskon != null) {
                $diskon = str_replace('.', '', $request->diskon);
            } else {
                $diskon = 0;
            }

            $subtotal = GroupDescJasaModel::where('jasa_id', $jasa->id)->sum('total_harga');
            $jasa->subtotal = $subtotal;

            $jasa->diskon = $diskon;

            if ($request->status_pph_23 == 1) {
                $jasa->pph_23 = ($subtotal - $jasa->diskon) * 2 / 100;
            } else {
                $jasa->pph_23 = 0;
            }

            $jasa->save();

            if ($request->nama_kurir != null) {
                $pengiriman_jasa = PengirimanJasaModel::where('jasa_id', $jasa->id)->first();

                if ($pengiriman_jasa == null) {
                    $pengiriman_jasa = new PengirimanJasaModel();
                    $pengiriman_jasa->jasa_id = $jasa->id;
                }

                $pengiriman_jasa->nama_kurir = $request->nama_kurir;
                $pengiriman_jasa->nomor_resi = $request->nomor_resi;
                $pengiriman_jasa->save();

                // Compare item pengiriman jasa
                $item_pengiriman_jasa_old = ItemPengirimanJasaModel::where('pengiriman_jasa_id', $pengiriman_jasa->id)->get()->pluck('id');
                $item_pengiriman_jasa = collect($request->item_pengiriman_jasa_id);
                $delete_item = $item_pengiriman_jasa_old->diff($item_pengiriman_jasa);

                if ($delete_item->count() > 0) {
                    ItemPengirimanJasaModel::whereIn('id', $delete_item)->delete();
                }

                if ($request->nama_barang != null) {
                    for ($i = 0; $i < count($request->nama_barang); $i++) {
                        $item_pengiriman_jasa = ItemPengirimanJasaModel::where('id', $request->item_pengiriman_jasa_id[$i])->first();

                        if ($item_pengiriman_jasa == null) {
                            $item_pengiriman_jasa = new ItemPengirimanJasaModel();
                            $item_pengiriman_jasa->pengiriman_jasa_id = $pengiriman_jasa->id;
                        }

                        $item_pengiriman_jasa->nama_barang = $request->nama_barang[$i];
                        $item_pengiriman_jasa->save();
                    }
                }
            }

            if ($request->catatan != null) {
                for ($i = 0; $i < count($request->catatan); $i++) {
                    $catatan = $request->catatan[$i];
                    $catatanId = $request->catatan_id[$i];

                    if (!empty($catatan)) {

                        if ($catatanId) {
                            $catatan_jasa = GroupCatatanJasaModel::findOrFail($catatanId);
                        } else {
                            $catatan_jasa = new GroupCatatanJasaModel();
                            $catatan_jasa->jasa_id = $jasa->id;
                        }
                        $catatan_jasa->urutan = $i + 1;
                        $catatan_jasa->catatan = $catatan;
                        $catatan_jasa->save();
                    } elseif ($catatanId) {
                        GroupCatatanJasaModel::findOrFail($catatanId)->delete();
                    }
                }
            }

            if ($jasa->status_termin == 1) {
                for ($i = 0; $i < count($request->nomor); $i++) {
                    if ($request->termin_id[$i] == null) {
                        $termin = new GroupTerminJasaModel();
                        $termin->jasa_id = $jasa->id;
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];
                        $termin->status_aktif = $request->status_aktif[$i];

                        if ($request->status_aktif[$i] == 1) {
                            if ($termin->nomor == 1) {
                                if ($jasa->nomor_proforma_id != null) {
                                    $termin->nomor_proforma_id = $jasa->nomor_proforma_id;
                                } else {
                                    $nomor_proforma = new NomorProformaModel();
                                    $nomor_proforma->status_pkp = $request->status_pkp;

                                    if ($request->status_pkp == 1) {
                                        $nomor_proforma->kode = '2004';
                                    } else if ($request->status_pkp == 0) {
                                        $nomor_proforma->kode = '2104';
                                    }

                                    $nomor_proforma->save();
                                    $termin->nomor_proforma_id = $nomor_proforma->id;
                                }
                            } else {
                                $nomor_proforma = new NomorProformaModel();
                                $nomor_proforma->status_pkp = $request->status_pkp;

                                if ($request->status_pkp == 1) {
                                    $nomor_proforma->kode = '2004';
                                } else if ($request->status_pkp == 0) {
                                    $nomor_proforma->kode = '2104';
                                }

                                $nomor_proforma->save();
                                $termin->nomor_proforma_id = $nomor_proforma->id;
                            }
                        }

                        if ($request->status_aktif[$i] == 2) {
                            if ($termin->nomor == 1) {
                                if ($jasa->nomor_invoices_id != null) {
                                    $termin->nomor_invoices_id = $jasa->nomor_invoices_id;
                                    $nomor_invoices = NomorInvoicesModel::findOrFail($jasa->nomor_invoices_id);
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
                                    $nomor_invoices->status_pkp = $jasa->status_pkp;
                                    $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                    if ($nomor_invoices->status_pkp == 0) {
                                        $nomor_invoices->kode = '1304';
                                    }

                                    if ($nomor_invoices->status_pkp == 1) {
                                        $nomor_invoices->kode = '1404';
                                    }

                                    $nomor_invoices->tgl_dibuat = Date::now();
                                    $nomor_invoices->tgl_jatuh_tempo = $request->tgl_jatuh_tempo[$i];
                                    $nomor_invoices->save();
                                    $termin->nomor_invoices_id = $nomor_invoices->id;
                                }
                            } else {
                                $nomor_invoices = new NomorInvoicesModel();
                                $nomor_invoices->status_pkp = $jasa->status_pkp;
                                $nomor_invoices->tgl_cetak_invoice = $request->tgl_cetak_invoice[$i];
                                if ($nomor_invoices->status_pkp == 0) {
                                    $nomor_invoices->kode = '1304';
                                }

                                if ($nomor_invoices->status_pkp == 1) {
                                    $nomor_invoices->kode = '1404';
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
                        $termin = GroupTerminJasaModel::findOrFail($request->termin_id[$i]);
                        $termin->nomor = $request->nomor[$i];
                        $termin->persentase = $request->persentase[$i];
                        $termin->subtotal = $subtotal * $request->persentase[$i] / 100;
                        $termin->diskon = $jasa->diskon * $request->persentase[$i] / 100;

                        if ($request->status_aktif[$i] == 1 && $termin->nomor_proforma_id == null) {
                            $nomor_proforma = new NomorProformaModel();
                            $nomor_proforma->status_pkp = $request->status_pkp;

                            if ($request->status_pkp == 1) {
                                $nomor_proforma->kode = '2004';
                            } else if ($request->status_pkp == 0) {
                                $nomor_proforma->kode = '2104';
                            }

                            $nomor_proforma->save();
                            $termin->nomor_proforma_id = $nomor_proforma->id;
                        }

                        if ($request->status_aktif[$i] == 2 && $termin->nomor_invoices_id == null) {
                            if ($termin->nomor == 1 && $jasa->nomor_invoices_id != null) {
                                $termin->nomor_invoices_id = $jasa->nomor_invoices_id;
                                $nomor_invoices = NomorInvoicesModel::findOrFail($jasa->nomor_invoices_id);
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
                                // dd($jasa->status_pkp);
                                $nomor_invoices->status_pkp = $jasa->status_pkp;
                                if ($nomor_invoices->status_pkp == 0) {
                                    $nomor_invoices->kode = '1304';
                                }

                                if ($nomor_invoices->status_pkp == 1) {
                                    $nomor_invoices->kode = '1404';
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
                }
            }
            if ($jasa->status_pkp == 1) {
                $status_pkp_text = 'perusahaan';
            } else {
                $status_pkp_text = 'toko';
            }

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Jasa ID: ' . $jasa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            DB::commit();

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Jasa ID: ' . $jasa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diubah',
                'redirect' => route('jasa.index', $status_pkp_text)
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Jasa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Jasa Gagal Diubah, Harap Hubungi Tim Kami.',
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
            $jasa = JasaModel::findOrFail($id);
            $jasa->status_transaksi = $request->status_transaksi;

            if ($jasa->nomor_invoices_id != null) {
                if ($request->status_transaksi == 3) {
                    $jasa->catatan = $request->catatan;
                    // Update Invoices jadi gagal
                    $nomor_invoices = NomorInvoicesModel::where('id', $jasa->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 2;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 2) {
                    // Update Invoices jadi sukses
                    $nomor_invoices = NomorInvoicesModel::where('id', $jasa->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 1;
                    $nomor_invoices->save();
                }

                if ($request->status_transaksi == 1) {
                    // Update Invoices jadi proses
                    $nomor_invoices = NomorInvoicesModel::where('id', $jasa->nomor_invoices_id)->first();
                    $nomor_invoices->status_invoice = 0;
                    $nomor_invoices->save();
                }
            }

            $jasa->updated_by = auth()->user()->id;
            $jasa->save();

            DB::commit();

            $log_data = [
                'channel' => 'database',
                'message' => 'User ' . Auth::user()->name . ' Update Status Jasa ID:' . $jasa->id,
                'level' => 'INFO',
            ];

            DB::table('logs')->insert($log_data);

            Log::channel('daily')->info('User ' . Auth::user()->name . ' Update Status Jasa ID:' . $jasa->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Jasa Berhasil Diubah'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            app('sentry')->captureException($e);

            // Create text log file
            Log::channel('daily')->error('Error Update Status Jasa: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Data Jasa Gagal Diubah, Harap Hubungi Tim Kami.',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy_desc(string $id)
    {
        //
        $group_desc_jasa = GroupDescJasaModel::where('id', $id)->first();
        $jasa_id = $group_desc_jasa->jasa_id;
        $group_desc_jasa->delete();

        $jasa = JasaModel::where('id', $jasa_id)->first();
        $subtotal = GroupDescJasaModel::where('jasa_id', $jasa_id)->sum('total_harga');
        $jasa->subtotal = $subtotal;

        if ($jasa->status_termin == 1) {
            $termin_jasa = GroupTerminJasaModel::where('jasa_id', $jasa_id)->get();
            foreach ($termin_jasa as $termin) {
                $termin->subtotal = $subtotal * $termin->persentase / 100;
                $termin->save();
            }
        }

        $jasa->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Item berhasil dihapus',
        ]);
    }

    public function destroy_termin(string $id)
    {
        //
        $termin = GroupTerminJasaModel::where('id', $id)->first();
        $termin->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Termin berhasil dihapus',
        ]);
    }

    public function destroy_catatan(string $id)
    {
        //
        $catatan = GroupCatatanJasaModel::findOrFail($id);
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
