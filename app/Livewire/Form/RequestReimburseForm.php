<?php

namespace App\Livewire\Form;

use App\Models\DivisiModel;
use App\Models\KodeRfpReimburseModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\PurchasingOrderModel;
use App\Models\ReimburseModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\WithFileUploads;

class RequestReimburseForm extends Component
{
    use WithFileUploads;
    public $id;
    public $nama, $perusahaan, $deskripsi;
    public $status_pkp = 0;

    // tipe reimburse
    public $divisi_reimburse = [];
    public $tipe_reimburse;
    public $form_procurement = 0;
    public $form_marketing = 0;


    // invoice / proforma
    public $status_invoice = 0, $no_invoice, $nomor_invoice_id, $nomor_proforma_id;
    public $alert_invoice = [
        'status' => '',
        'text' => '',
    ];

    // purchasing_order
    public $status_purchasing_order = 0, $no_po, $purchasing_order_id;
    public $alert_purchasing_order = [
        'status' => '',
        'text' => '',
    ];

    // marketing
    public $program = '';

    // transport
    public $reimburse_transport = 0;
    public $dari, $ke, $jarak_g_maps;
    public $pengisian_e_toll, $pengisian_bensin;
    public $penggunaan_e_toll, $penggunaan_bensin;

    public $payment_type = '', $total_nominal, $nomor_va, $nomor_rekening, $bank;

    public $bukti_request;

    public function mount($id)
    {
        if ($id) {
            $request_reimburse = ReimburseModel::find($this->id);
            $this->nama = $request_reimburse->nama;
            $this->perusahaan = $request_reimburse->perusahaan;
            $this->deskripsi = $request_reimburse->deskripsi;
            $this->payment_type = $request_reimburse->payment_type;
            $this->total_nominal = $request_reimburse->total_nominal;

            $this->total_nominal = str_replace('.', ',', $this->total_nominal);

            $this->status_pkp = $request_reimburse->status_pkp;

            $this->nomor_invoice_id = $request_reimburse->nomor_invoice_id;
            $this->nomor_proforma_id = $request_reimburse->nomor_proforma_id;

            if ($this->nomor_invoice_id || $this->nomor_proforma_id) {
                $this->status_invoice = 1;

                if ($this->nomor_invoice_id) {
                    $this->no_invoice = NomorInvoicesModel::where('id', $this->nomor_invoice_id)->first()->no_invoice;
                } else {
                    $this->no_invoice = NomorProformaModel::where('id', $this->nomor_proforma_id)->first()->no_proforma;
                }
            }

            $this->purchasing_order_id = $request_reimburse->purchasing_order_id;
            if ($this->purchasing_order_id) {
                $this->status_purchasing_order = 1;
                $this->no_po = PurchasingOrderModel::where('id', $this->purchasing_order_id)->first()->no_po;
            }

            $this->nomor_va = $request_reimburse->nomor_va;
            $this->nomor_rekening = $request_reimburse->nomor_rekening;
            $this->bank = $request_reimburse->bank;

            $this->reimburse_transport = $request_reimburse->reimburse_transport;
            if ($this->reimburse_transport == 1) {
                $this->dari = $request_reimburse->dari;
                $this->ke = $request_reimburse->ke;
                $this->jarak_g_maps = $request_reimburse->jarak_g_maps;

                $this->pengisian_e_toll = $request_reimburse->pengisian_e_toll;
                $this->pengisian_bensin = $request_reimburse->pengisian_bensin;

                $this->penggunaan_e_toll = $request_reimburse->penggunaan_e_toll;
                $this->penggunaan_bensin = $request_reimburse->penggunaan_bensin;

                $this->pengisian_e_toll = str_replace('.', ',', $this->pengisian_e_toll);
                $this->pengisian_bensin = str_replace('.', ',', $this->pengisian_bensin);
                $this->penggunaan_e_toll = str_replace('.', ',', $this->penggunaan_e_toll);
                $this->penggunaan_bensin = str_replace('.', ',', $this->penggunaan_bensin);
            }
            $this->bukti_request = $request_reimburse->bukti_request;
        }

        $divisis = DivisiModel::whereIn('nama', ['Operation', 'Surveying Equipment Sales'])->get();

        foreach ($divisis as $divisi) {
            array_push($this->divisi_reimburse, [
                'id' => $divisi->id,
                'nama' => $divisi->nama,
            ]);
        }

        // Divisi buat user
        $user = Auth::user();
        $divisi = $user->roleUser->role->divisi;

        if ($divisi->kode_rfp_reimburse) {
            if (!in_array($divisi->nama, ['Operation', 'Surveying Equipment Sales'])) {
                $this->divisi_reimburse[] = [
                    'id' => $divisi->id,
                    'nama' => $divisi->nama,
                ];

                if ($divisi->nama === 'Supply Chain Management') {
                    $this->form_procurement = 1;
                }
                if ($divisi->nama === 'Marketing') {
                    $this->form_marketing = 1;
                }
            }

            if (!$this->id) {
                $this->tipe_reimburse = $user->roleUser->role->divisi->id;
            }
        } else {
            $this->tipe_reimburse = $this->divisi_reimburse[0]['id'] ?? null;
        }
    }

    // cek divisi based on tipe_reimburse
    public function cek_divisi()
    {
        $divisi = DivisiModel::find($this->tipe_reimburse);

        if ($divisi->nama == 'Procurement') {
            $this->form_procurement = 1;
        } else if ($divisi->nama == 'Marketing') {
            $this->form_procurement = 0;
            $this->form_marketing = 1;
        } else {
            $this->form_procurement = 0;
            $this->form_marketing = 0;
        }
    }

    public function cek_invoice()
    {
        $cek_invoice = NomorInvoicesModel::where('no_invoice', $this->no_invoice)->first();

        if ($cek_invoice) {
            $this->nomor_invoice_id = $cek_invoice->id;
            $this->alert_invoice =  [
                'status' => 'success',
                'text' => 'Invoice ditemukan!'
            ];
        } else {

            // cek proforma terlebih dahulu
            $cek_proforma = NomorProformaModel::where('no_proforma', $this->no_invoice)->first();
            if ($cek_proforma) {
                $this->nomor_proforma_id = $cek_proforma->id;
                $this->alert_invoice =  [
                    'status' => 'success',
                    'text' => 'Proforma ditemukan!'
                ];
            } else {
                $this->alert_invoice =  [
                    'status' => 'error',
                    'text' => 'Invoice / Proforma tidak ditemukan!'
                ];
            }
        }
    }

    public function cek_purchasing_order()
    {
        $cek_purchasing_order = PurchasingOrderModel::where('no_po', $this->no_po)->first();

        if ($cek_purchasing_order) {
            $this->purchasing_order_id = $cek_purchasing_order->id;
            $this->alert_purchasing_order =  [
                'status' => 'success',
                'text' => 'Purchasing Order ditemukan!'
            ];
        } else {
            $this->alert_purchasing_order =  [
                'status' => 'error',
                'text' => 'Purchasing Order tidak ditemukan!'
            ];
        }
    }

    public function submit()
    {
        // $user = auth()->user();
        // $divisi = $user->roleUser->role->divisi;
        // $this->validate([
        //     'nama' => 'required|string|max:255',
        //     'perusahaan' => 'required|string|max:255',
        //     'deskripsi' => 'nullable|string|max:500',
        //     'payment_type' => 'required|string|max:50',
        //     'total_nominal' => 'required',
        //     'status_pkp' => 'required',
        // ]);

        DB::beginTransaction();

        try {
            if ($this->id) {
                $request_reimburse = ReimburseModel::find($this->id);
            } else {
                $request_reimburse = new ReimburseModel();
                // Get Kode RFP Reimburse kalo bukan transport

                $request_reimburse->reimburse_transport = $this->reimburse_transport;
                if ($request_reimburse->reimburse_transport == 0) {
                    $kode_rfp_reimburse = KodeRfpReimburseModel::where('divisi_id', $this->tipe_reimburse)->first();
                    $request_reimburse->kode_rfp_reimburse_id = $kode_rfp_reimburse->id;
                }

                // $request_reimburse->divisi_id = $divisi->id;
                $request_reimburse->status_pkp = $this->status_pkp;
                $request_reimburse->tgl_reimburse = now();
                $request_reimburse->user_id = auth()->user()->id;
                // get divisi
                // $divisi = User::find()
            }

            if ($request_reimburse->reimburse_transport == 1) {
                $request_reimburse->dari = $this->dari;
                $request_reimburse->ke = $this->ke;
                $request_reimburse->jarak_g_maps = $this->jarak_g_maps;

                $this->pengisian_e_toll = str_replace('.', '', $this->pengisian_e_toll);
                $this->pengisian_e_toll = str_replace(',', '.', $this->pengisian_e_toll);
                $request_reimburse->pengisian_e_toll = $this->pengisian_e_toll;

                $this->pengisian_bensin = str_replace('.', '', $this->pengisian_bensin);
                $this->pengisian_bensin = str_replace(',', '.', $this->pengisian_bensin);
                $request_reimburse->pengisian_bensin = $this->pengisian_bensin;

                $this->penggunaan_e_toll = str_replace('.', '', $this->penggunaan_e_toll);
                $this->penggunaan_e_toll = str_replace(',', '.', $this->penggunaan_e_toll);
                $request_reimburse->penggunaan_e_toll = $this->penggunaan_e_toll;

                $this->penggunaan_bensin = str_replace('.', '', $this->penggunaan_bensin);
                $this->penggunaan_bensin = str_replace(',', '.', $this->penggunaan_bensin);
                $request_reimburse->penggunaan_bensin = $this->penggunaan_bensin;
            }

            $request_reimburse->purchasing_order_id = $this->purchasing_order_id;
            $request_reimburse->nomor_invoice_id = $this->nomor_invoice_id;
            $request_reimburse->nomor_proforma_id = $this->nomor_proforma_id;
            $request_reimburse->program = $this->program;
            $request_reimburse->nama = $this->nama;
            $request_reimburse->perusahaan = $this->perusahaan;
            $request_reimburse->deskripsi = $this->deskripsi;
            $request_reimburse->payment_type = $this->payment_type;

            $this->total_nominal = str_replace('.', '', $this->total_nominal);
            $this->total_nominal = str_replace(',', '.', $this->total_nominal);

            $request_reimburse->total_nominal = $this->total_nominal;
            $request_reimburse->nomor_va = $this->nomor_va;
            $request_reimburse->nomor_rekening = $this->nomor_rekening;
            $request_reimburse->bank = $this->bank;

            // Save bukti request
            if ($this->bukti_request instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                // Delete file lama
                if ($request_reimburse->bukti_request != null) {
                    Storage::disk('bukti_reimburse')->delete($request_reimburse->bukti_request);
                }
                $file_bukti_reimburse_name = Carbon::now()->format('YmdHis') . '.' . $this->bukti_request->getClientOriginalExtension();
                $this->bukti_request->storeAs('bukti_reimburse', $file_bukti_reimburse_name, 'public');
                $request_reimburse->bukti_request = $file_bukti_reimburse_name;
            }

            $request_reimburse->save();

            DB::commit();

            LivewireAlert::title('Sukses')
                ->text('Request Reimburse Berhasil Disimpan')
                ->success()
                ->withConfirmButton()
                ->onConfirm('successSubmit')
                ->show();
        } catch (\Throwable $e) {
            DB::rollBack();
            LivewireAlert::title('Error')
                ->text('Error: ' . $e->getMessage())
                ->error()
                ->withConfirmButton()
                ->show();
        }
    }

    public function successSubmit()
    {
        return redirect()->route('request-reimburse.index');
    }

    public function render()
    {
        return view('livewire.form.request-reimburse-form');
    }
}
