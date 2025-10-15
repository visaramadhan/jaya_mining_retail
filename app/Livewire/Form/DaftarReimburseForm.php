<?php

namespace App\Livewire\Form;

use App\Models\KodeRfpReimburseModel;
use App\Models\NomorInvoicesModel;
use App\Models\NomorProformaModel;
use App\Models\PurchasingOrderModel;
use App\Models\ReimburseModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\WithFileUploads;

class DaftarReimburseForm extends Component
{
    use WithFileUploads;
    public $id;
    public $nama, $perusahaan, $deskripsi;
    public $status_pkp = 0;
    public $no_invoice, $no_proforma, $nomor_invoice_id, $nomor_proforma_id;
    public $alert_invoice = [
        'status' => '',
        'text' => '',
    ];

    public $payment_type = '', $total_nominal, $nomor_va, $nomor_rekening, $bank;
    public $no_reimburse;
    public $status_approval, $alasan_reject;
    public $bukti;

    // purchasing_order
    public $status_purchasing_order = 0, $no_po, $purchasing_order_id;
    public $alert_purchasing_order = [
        'status' => '',
        'text' => '',
    ];

    // marketing
    public $program;

    // transport
    public $reimburse_transport = 0;
    public $dari, $ke, $jarak_g_maps;
    public $pengisian_e_toll, $pengisian_bensin;
    public $penggunaan_e_toll, $penggunaan_bensin;

    public function mount($id)
    {
        $daftar_reimburse = ReimburseModel::find($this->id);

        $this->reimburse_transport = $daftar_reimburse->reimburse_transport;

        if (!$this->reimburse_transport) {
            if ($daftar_reimburse->status_pkp == 1) {
                $daftar_reimburse->kode_rfp_reimburse = $daftar_reimburse->kodeRfpReimburse->kode_rfp_pkp;
            } else {
                $daftar_reimburse->kode_rfp_reimburse = $daftar_reimburse->kodeRfpReimburse->kode_rfp_non_pkp;
            }

            $tgl_reimburse = Carbon::parse($daftar_reimburse->tgl_reimburse)->format('Ymd');
            $nomor_reimburse = str_pad($daftar_reimburse->nomor, 4, '0', STR_PAD_LEFT);
            $this->no_reimburse = $daftar_reimburse->kode_rfp_reimburse . '-' . $nomor_reimburse . $tgl_reimburse;

        }

        // $this->no_reimburse = ;
        $this->nama = $daftar_reimburse->nama;
        $this->perusahaan = $daftar_reimburse->perusahaan;
        $this->deskripsi = $daftar_reimburse->deskripsi;
        $this->payment_type = $daftar_reimburse->payment_type;
        $this->total_nominal = $daftar_reimburse->total_nominal;

        $this->total_nominal = str_replace('.', ',', $this->total_nominal);

        $this->status_pkp = $daftar_reimburse->status_pkp;

        $this->nomor_invoice_id = $daftar_reimburse->nomor_invoice_id;
        if ($this->nomor_invoice_id) {
            $this->no_invoice = NomorInvoicesModel::where('id', $this->nomor_invoice_id)->first()->no_invoice;
        }

        $this->nomor_proforma_id = $daftar_reimburse->nomor_proforma_id;
        if ($this->nomor_proforma_id) {
            $this->no_proforma = NomorProformaModel::where('id', $this->nomor_proforma_id)->first()->no_proforma;
        }

        $this->purchasing_order_id = $daftar_reimburse->purchasing_order_id;
        if ($this->purchasing_order_id) {
            $this->status_purchasing_order = 1;
            $this->no_po = PurchasingOrderModel::where('id', $this->purchasing_order_id)->first()->no_po;
        }

        if ($this->reimburse_transport == 1) {
            $this->dari = $daftar_reimburse->dari;
            $this->ke = $daftar_reimburse->ke;
            $this->jarak_g_maps = $daftar_reimburse->jarak_g_maps;

            $this->pengisian_e_toll = $daftar_reimburse->pengisian_e_toll;
            $this->pengisian_bensin = $daftar_reimburse->pengisian_bensin;

            $this->penggunaan_e_toll = $daftar_reimburse->penggunaan_e_toll;
            $this->penggunaan_bensin = $daftar_reimburse->penggunaan_bensin;

            $this->pengisian_e_toll = str_replace('.', ',', $this->pengisian_e_toll);
            $this->pengisian_bensin = str_replace('.', ',', $this->pengisian_bensin);
            $this->penggunaan_e_toll = str_replace('.', ',', $this->penggunaan_e_toll);
            $this->penggunaan_bensin = str_replace('.', ',', $this->penggunaan_bensin);

            $this->no_reimburse = 'Reimburse Transport';
        }

        // marketing
        $this->program = $daftar_reimburse->program;

        $this->nomor_va = $daftar_reimburse->nomor_va;
        $this->nomor_rekening = $daftar_reimburse->nomor_rekening;
        $this->bank = $daftar_reimburse->bank;
        $this->status_approval = $daftar_reimburse->status_approval;
        $this->alasan_reject = $daftar_reimburse->alasan_reject;
        $this->bukti = $daftar_reimburse->bukti;
    }

    public function submit()
    {
        // $this->validate([
        //     'nama' => 'required|string|max:255',
        //     'perusahaan' => 'required|string|max:255',
        //     'deskripsi' => 'nullable|string|max:500',
        //     'payment_type' => 'required|string|max:50',
        //     'total_nominal' => 'required',
        //     'status_pkp' => 'required',
        // ]);

        // dd($this->bukti);

        DB::beginTransaction();

        try {
            $daftar_reimburse = ReimburseModel::find($this->id);
            $daftar_reimburse->status_approval = $this->status_approval;
            $daftar_reimburse->alasan_reject = $this->alasan_reject;

            if ($this->bukti instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                // Delete file lama
                if ($daftar_reimburse->bukti != null) {
                    Storage::disk('bukti_reimburse')->delete($daftar_reimburse->bukti);
                }
                $file_bukti_reimburse_name = Carbon::now()->format('YmdHis') . '.' . $this->bukti->getClientOriginalExtension();
                $this->bukti->storeAs('bukti_reimburse', $file_bukti_reimburse_name, 'public');
                $daftar_reimburse->bukti = $file_bukti_reimburse_name;
            }

            $daftar_reimburse->save();

            DB::commit();

            LivewireAlert::title('Sukses')
                ->text('Daftar Reimburse Berhasil Disimpan')
                ->success()
                ->withConfirmButton()
                ->onConfirm('successSubmit')
                ->show();

        }
        catch (\Throwable $e) {
            DB::rollBack();
            dd($e);
        }
    }

    public function successSubmit()
    {
        return redirect()->route('daftar-reimburse.index');
    }

    public function render()
    {
        return view('livewire.form.daftar-reimburse-form');
    }
}
