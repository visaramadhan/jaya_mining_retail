<?php

namespace App\Livewire\Form;

use App\Models\VendorBrandsModel;
use App\Models\VendorsModel;
use App\Models\VendorTipeAlatsModel;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;

class VendorForm extends Component
{
    public $id;

    public $kode, $vcd, $nama_vendor, $status_ppn, $nama, $no_telp, $bank, $no_rekening, $nama_rekening;
    public $vendor_brands = [];
    public $vendor_tipe_alats = [];

    public function mount($id)
    {
        $this->id = $id;

        if ($this->id != null) {
            $vendor = VendorsModel::find($this->id);

            $this->kode = $vendor->kode;
            $this->vcd = $vendor->vcd;
            $this->nama_vendor = $vendor->nama_vendor;
            $this->status_ppn = $vendor->status_ppn;
            $this->nama = $vendor->nama;
            $this->no_telp = $vendor->no_telp;
            $this->bank = $vendor->bank;
            $this->no_rekening = $vendor->no_rekening;
            $this->nama_rekening = $vendor->nama_rekening;

            if (count($vendor->vendor_brands) > 0) {
                foreach ($vendor->vendor_brands as $brand) {
                    $this->vendor_brands[] = [
                        'id' => $brand->id,
                        'nama_brand' => $brand->nama_brand,
                    ];
                }
            }
            else {
                $this->tambahBrand();
            }

            if (count($vendor->vendor_tipe_alats) > 0) {
                foreach ($vendor->vendor_tipe_alats as $tipe_alat) {
                    $this->vendor_tipe_alats[] = [
                        'id' => $tipe_alat->id,
                        'nama_tipe_alat' => $tipe_alat->nama_tipe_alat,
                    ];
                }
            }
            else {
                $this->tambahTipeAlat();
            }

        }

        else {
            $this->vendor_brands[] = [
                'id' => null,
                'nama_brand' => null,
            ];

            $this->vendor_tipe_alats[] = [
                'id' => null,
                'nama_tipe_alat' => null,
            ];
        }
    }

    public function tambahBrand()
    {
        $this->vendor_brands[] = [
            'id' => null,
            'nama_brand' => null,
        ];


    }

    public function hapusBrand($index)
    {
        if ($this->vendor_brands[$index]['id'] != null) {
            $vendor_brand = VendorBrandsModel::find($this->vendor_brands[$index]['id']);
            $vendor_brand->delete();
        }

        unset($this->vendor_brands[$index]);

        if (count($this->vendor_brands) == 0) {
            $this->tambahBrand();
        }
        $this->vendor_brands = array_values($this->vendor_brands);

    }

    public function tambahTipeAlat()
    {
        $this->vendor_tipe_alats[] = [
            'id' => null,
            'nama_tipe_alat' => null,
        ];


    }

    public function hapusTipeAlat($index)
    {
        if ($this->vendor_tipe_alats[$index]['id'] != null) {
            $vendor_tipe_alat = VendorTipeAlatsModel::find($this->vendor_tipe_alats[$index]['id']);
            $vendor_tipe_alat->delete();
        }

        unset($this->vendor_tipe_alats[$index]);

        if (count($this->vendor_tipe_alats) == 0) {
            $this->tambahTipeAlat();
        }
        
        $this->vendor_tipe_alats = array_values($this->vendor_tipe_alats);

    }

    public function submit()
    {
        $this->validate([
            'kode' => 'required',
            'vcd' => 'required',
            'nama_vendor' => 'required',
            'status_ppn' => 'required',
            'nama' => 'required',
            'no_telp' => 'required',
            'bank' => 'required',
            'no_rekening' => 'required',
            'nama_rekening' => 'required',
            'vendor_brands.*.nama_brand' => 'required',
            'vendor_tipe_alats.*.nama_tipe_alat' => 'required',
        ], [
            'kode.required' => 'Kode Vendor tidak boleh kosong',
            'vcd.required' => 'VCD tidak boleh kosong',
            'nama_vendor.required' => 'Nama Vendor tidak boleh kosong',
            'status_ppn.required' => 'Status PPN tidak boleh kosong',
            'nama.required' => 'Nama tidak boleh kosong',
            'no_telp.required' => 'No Telepon tidak boleh kosong',
            'bank.required' => 'Bank tidak boleh kosong',
            'no_rekening.required' => 'No Rekening tidak boleh kosong',
            'nama_rekening.required' => 'Nama Rekening tidak boleh kosong',
        ]);

        DB::beginTransaction();

        try {
            if ($this->id == null) {
                $vendor = new VendorsModel();
            }
            else {
                $vendor = VendorsModel::find($this->id);
            }

            $vendor->kode = $this->kode;
            $vendor->vcd = $this->vcd;
            $vendor->nama_vendor = $this->nama_vendor;
            $vendor->status_ppn = $this->status_ppn;
            $vendor->nama = $this->nama;
            $vendor->no_telp = $this->no_telp;
            $vendor->bank = $this->bank;
            $vendor->no_rekening = $this->no_rekening;
            $vendor->nama_rekening = $this->nama_rekening;
            $vendor->save();

            foreach ($this->vendor_brands as $vendor_brand) {
                if ($vendor_brand['id'] != null) {
                    $vendor_brand_model = VendorBrandsModel::find($vendor_brand['id']);
                } else {
                    $vendor_brand_model = new VendorBrandsModel();
                }

                $vendor_brand_model->vendor_id = $vendor->id;
                $vendor_brand_model->nama_brand = $vendor_brand['nama_brand'];
                $vendor_brand_model->save();
            }

            foreach ($this->vendor_tipe_alats as $vendor_tipe_alat) {
                if ($vendor_tipe_alat['id'] != null) {
                    $vendor_tipe_alat_model = VendorTipeAlatsModel::find($vendor_tipe_alat['id']);
                } else {
                    $vendor_tipe_alat_model = new VendorTipeAlatsModel();
                }

                $vendor_tipe_alat_model->vendor_id = $vendor->id;
                $vendor_tipe_alat_model->nama_tipe_alat = $vendor_tipe_alat['nama_tipe_alat'];
                $vendor_tipe_alat_model->save();
            }

            DB::commit();
            LivewireAlert::title('Sukses')
                ->text('Data Vendor Berhasil Disimpan')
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
        return redirect()->route('vendor.index');
    }

    public function render()
    {
        return view('livewire.form.vendor-form');
    }
}
