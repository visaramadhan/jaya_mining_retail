<?php

namespace App\Livewire\Form;

use App\Models\DivisiModel;
use App\Models\KodeRfpReimburseModel;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;

class DivisiForm extends Component
{
    public $nama, $id;

    public $kode_rfp_pkp, $kode_rfp_non_pkp;

    public function mount($id)
    {
        if ($id != null) {
            $this->id = $id;
            $divisi = DivisiModel::find($id);
            $this->nama = $divisi->nama;

            $kode_rfp_reimburse = KodeRfpReimburseModel::find($this->id);

            if ($kode_rfp_reimburse) {
                $this->kode_rfp_non_pkp = $kode_rfp_reimburse->kode_rfp_non_pkp;
                $this->kode_rfp_pkp = $kode_rfp_reimburse->kode_rfp_pkp;
            }

        }
    }

    public function submit()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
        ]);

        if ($this->id) {
            $divisi = DivisiModel::find($this->id);
        }
        else {
            $divisi = new DivisiModel();
        }
        $divisi->nama = $this->nama;
        $divisi->save();

        // Create kode rfp reimburses kalo ada
        if ($this->kode_rfp_pkp != null && $this->kode_rfp_non_pkp != null)
        {
            $kode_rfp_reimburse = KodeRfpReimburseModel::where('divisi_id', $divisi->id)->first();
            if (!$kode_rfp_reimburse) {
                $kode_rfp_reimburse = new KodeRfpReimburseModel();
                $kode_rfp_reimburse->divisi_id = $divisi->id;
            }
            $kode_rfp_reimburse->kode_rfp_pkp = $this->kode_rfp_pkp;
            $kode_rfp_reimburse->kode_rfp_non_pkp = $this->kode_rfp_non_pkp;
            $kode_rfp_reimburse->save();
        }

        LivewireAlert::title('Sukses')
            ->text('Data Divisi Berhasil Disimpan')
            ->success()
            ->withConfirmButton()
            ->onConfirm('successSubmit')
            ->show();
    }

    public function successSubmit()
    {
        return redirect()->route('kelola-divisi.index');
    }

    public function render()
    {
        return view('livewire.form.divisi-form');
    }
}
