<?php

namespace App\Livewire\Form;

use App\Models\AksesorisModel;
use App\Models\AlatProdukModel;
use App\Models\BrandProdukModel;
use App\Models\GroupItemPurchasingOrderModel;
use App\Models\ProdukModel;
use App\Models\PurchasingOrderModel;
use App\Models\TipeProdukModel;
use App\Models\VendorsModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class PurchasingOrderForm extends Component
{
    use WithFileUploads;

    public $id;
    public $tgl_po;
    public $tgl_pengiriman;
    public $vendor_id = '';
    public $tgl_jatuh_tempo;
    public $tgl_pembayaran;
    public $jenis_pembayaran = '';
    // public $jumlah_dibayar;
    public $no_invoice;
    public $no_seri_faktur;
    public $referensi;
    public $status_po = '';
    public $catatan;

    public $group_item_purchasing_order = [];

    public $data_alat_produk = [];
    public $data_brand_produk = [];

    public $vendors = [];
    public $kode_vendor;

    public function mount($id)
    {
        if ($id != null) {
            $this->id = $id;
            $purchasing_order = PurchasingOrderModel::find($id);
            $this->tgl_po = $purchasing_order->tgl_po;
            $this->status_po = $purchasing_order->status_po;
            $this->tgl_pengiriman = $purchasing_order->tgl_pengiriman;
            $this->vendor_id = $purchasing_order->vendor_id;
            $this->tgl_jatuh_tempo = Carbon::parse($purchasing_order->tgl_po)->diffInDays($purchasing_order->tgl_jatuh_tempo);
            $this->tgl_pembayaran = $purchasing_order->tgl_pembayaran;
            $this->jenis_pembayaran = $purchasing_order->jenis_pembayaran;
            // $this->jumlah_dibayar = $purchasing_order->jumlah_dibayar;
            $this->no_invoice = $purchasing_order->no_invoice;
            $this->no_seri_faktur = $purchasing_order->no_seri_faktur;
            $this->referensi = $purchasing_order->referensi;
            $this->catatan = $purchasing_order->catatan;
            $this->kode_vendor = $purchasing_order->vendor->kode;

            $group_item_purchasing_order = GroupItemPurchasingOrderModel::where('purchasing_order_id', $id)->get();
            foreach ($group_item_purchasing_order as $index => $item) {
                $this->group_item_purchasing_order[$index]['id'] = $item->id;
                $this->group_item_purchasing_order[$index]['status_produk_aksesoris'] = $item->produk_id != null ? 'produk' : 'aksesoris';
                $this->group_item_purchasing_order[$index]['qty'] = $item->qty;
                $this->group_item_purchasing_order[$index]['harga_satuan'] = $item->harga_satuan;
                $this->group_item_purchasing_order[$index]['total'] = $item->total;
                $this->group_item_purchasing_order[$index]['rebate'] = $item->rebate;
                $this->group_item_purchasing_order[$index]['ongkir'] = $item->ongkir;
                if ($item->jumlah_dibayar != null) {
                    $this->group_item_purchasing_order[$index]['jumlah_dibayar'] = $item->jumlah_dibayar;
                } else {
                    $this->group_item_purchasing_order[$index]['jumlah_dibayar'] = 0;
                }
                $this->group_item_purchasing_order[$index]['status_pengiriman'] = $item->status_pengiriman;
                $this->group_item_purchasing_order[$index]['link_dokumen'] = $item->link_dokumen;
                $this->group_item_purchasing_order[$index]['produk_id'] = $item->produk_id;
                $this->group_item_purchasing_order[$index]['aksesoris_id'] = $item->aksesoris_id;
                $this->group_item_purchasing_order[$index]['dokumen_purchase_order'] = $item->dokumen_purchase_order;
                $this->group_item_purchasing_order[$index]['dokumen_invoice'] = $item->dokumen_invoice;
                $this->group_item_purchasing_order[$index]['dokumen_faktur'] = $item->dokumen_faktur;
                $this->group_item_purchasing_order[$index]['dokumen_delivery_note'] = $item->dokumen_delivery_note;
                $this->group_item_purchasing_order[$index]['dokumen_kwitansi'] = $item->dokumen_kwitansi;

                if ($item->produk_id != null) {
                    $produk = ProdukModel::find($item->produk_id);
                    $this->group_item_purchasing_order[$index]['produk'] = [
                        'status_barang' => $produk->status_barang,
                        'alat_produk_id' => $produk->alat_produk_id,
                        'brand_produk_id' => $produk->brand_produk_id,
                        'tipe_produk_id' => $produk->tipe_produk_id,
                        'serial_number' => $produk->serial_number,
                        'sku' => $produk->sku,
                        'pemilik_barang' => $produk->pemilik_barang,
                        'kondisi_barang' => $produk->kondisi_barang,
                        'data_tipe_produk' => TipeProdukModel::where('alat_produk_id', $produk->alat_produk_id)
                            ->where('brand_produk_id', $produk->brand_produk_id)
                            ->get(),

                    ];
                } else {
                    $aksesoris = AksesorisModel::find($item->aksesoris_id);
                    $this->group_item_purchasing_order[$index]['aksesoris'] = [
                        'sku' => $aksesoris->sku,
                        'nama_aksesoris' => $aksesoris->nama_aksesoris,
                        'keterangan' => $aksesoris->keterangan,
                        // ambil stok dari table group item purchasing order, jangan dari table aksesoris!
                        'jumlah_stok_sewa' => $item->jumlah_stok_sewa,
                        'jumlah_stok_jual' => $item->jumlah_stok_jual,
                    ];
                }
            }
        }

        $this->vendors = VendorsModel::get();

        $this->data_alat_produk = AlatProdukModel::get();
        $this->data_brand_produk = BrandProdukModel::get();
    }

    public function changeVendor()
    {
        $vendor = VendorsModel::find($this->vendor_id);

        // $this->fill([
        //     'kode_vendor' => $vendor->kode
        // ]);

        $this->kode_vendor = $vendor->kode;
        $this->dispatch('$refresh');
        // dd($this->kode_vendor);
    }

    public function addItemPurchasingOrder()
    {
        $this->group_item_purchasing_order[] = [
            'id' => null,
            'status_produk_aksesoris' => '',
            'qty' => 0,
            'harga_satuan' => 0,
            'total' => 0,
            'rebate' => 0,
            'ongkir' => 0,
            'jumlah_dibayar' => 0,
            'status_pengiriman' => 'menunggu pengiriman',
            'link_dokumen' => '',
            'produk_id' => null,
            'aksesoris_id' => null,
            'dokumen_purchase_order' => null,
            'dokumen_invoice' => null,
            'dokumen_faktur' => null,
            'dokumen_delivery_note' => null,
            'dokumen_kwitansi' => null,
        ];
    }

    public function changeStatusItem($index)
    {
        if ($this->group_item_purchasing_order[$index]['status_produk_aksesoris'] == 'produk') {
            $this->group_item_purchasing_order[$index]['produk'] =  [
                'status_barang' => '',
                'data_tipe_produk' => AlatProdukModel::get(),
                'alat_produk_id' => '',
                'brand_produk_id' => '',
                'tipe_produk_id' => '',
                'sku' => '',
                'serial_number' => '',
                'kondisi_barang' => '',
            ];
        } else {
            $this->group_item_purchasing_order[$index]['aksesoris'] = [
                'sku' => null,
                'nama_aksesoris' => null,
                'keterangan' => null,
                'jumlah_stok_sewa' => 0,
                'jumlah_stok_jual' => 0,
            ];
        }
    }

    public function getTipeProduk($index)
    {
        $alat_produk_id = $this->group_item_purchasing_order[$index]['produk']['alat_produk_id'];
        $brand_produk_id = $this->group_item_purchasing_order[$index]['produk']['brand_produk_id'];
        $this->group_item_purchasing_order[$index]['produk']['data_tipe_produk'] = TipeProdukModel::where('alat_produk_id', $alat_produk_id)
            ->where('brand_produk_id', $brand_produk_id)
            ->get();
    }

    public function removeItemPurchasingOrder($index)
    {
        if ($this->group_item_purchasing_order[$index]['id'] != null) {
            $group_item_purchasing_order = GroupItemPurchasingOrderModel::find($this->group_item_purchasing_order[$index]['id']);
            $group_item_purchasing_order->delete();
        }
        unset($this->group_item_purchasing_order[$index]);
        $this->group_item_purchasing_order = array_values($this->group_item_purchasing_order);
    }

    public function cekSku($index)
    {
        $aksesoris = AksesorisModel::where('sku', $this->group_item_purchasing_order[$index]['aksesoris']['sku'])->first();

        if ($aksesoris) {
            $this->group_item_purchasing_order[$index]['aksesoris']['nama_aksesoris'] = $aksesoris->nama_aksesoris;
            $this->group_item_purchasing_order[$index]['aksesoris']['keterangan'] = $aksesoris->keterangan;
            $this->group_item_purchasing_order[$index]['aksesoris_id'] = $aksesoris->id;
        } else {
            LivewireAlert::title('Tidak Ditemukan')
                ->text('Data Aksesoris dengan SKU ' . $this->group_item_purchasing_order[$index]['aksesoris']['sku'] . ' tidak ditemukan. Silahkan lanjutkan pengisian data.')
                ->info()
                ->withConfirmButton()
                ->show();
        }
    }

    public function submit()
    {
        // $this->validate([
        //     'tgl_po' => 'required|date',
        //     'tgl_pengiriman' => 'nullable|date',
        //     'vendor_id' => 'required|exists:vendors,id',
        //     'tgl_jatuh_tempo' => 'required|date',
        //     'jenis_pembayaran' => 'required|string|max:255',
        //     'no_invoice' => 'nullable|string|max:255',
        //     'no_seri_faktur' => 'nullable|string|max:255',
        //     'status_po' => 'required|string|max:255',
        // ]);
        DB::beginTransaction();

        // dd($this->group_item_purchasing_order);

        try {
            if ($this->id != null) {
                $purchasing_order = PurchasingOrderModel::find($this->id);
            } else {
                $purchasing_order = new PurchasingOrderModel();
                $purchasing_order->created_by = Auth::user()->id;
                $purchasing_order->updated_by = Auth::user()->id;
            }

            $purchasing_order->vendor_id = $this->vendor_id;
            $purchasing_order->tgl_po = $this->tgl_po;
            $purchasing_order->tgl_pengiriman = $this->tgl_pengiriman;
            $purchasing_order->tgl_jatuh_tempo = Carbon::parse($this->tgl_po)->addDays($this->tgl_jatuh_tempo);
            $purchasing_order->tgl_pembayaran = $this->tgl_pembayaran;
            $purchasing_order->jenis_pembayaran = $this->jenis_pembayaran;
            $purchasing_order->no_invoice = $this->no_invoice;
            $purchasing_order->no_seri_faktur = $this->no_seri_faktur;
            $purchasing_order->status_po = $this->status_po;
            $purchasing_order->catatan = $this->catatan;
            $purchasing_order->referensi = $this->referensi; // cash atau top
            // $purchasing_order->jenis_pembayaran = 'cash';

            // if ($this->jumlah_dibayar != null || $this->jumlah_dibayar != '') {
            //     $jumlah_dibayar = str_replace('.', '', $this->jumlah_dibayar);
            //     $purchasing_order->jumlah_dibayar = $jumlah_dibayar;
            // }
            // else {
            //     $purchasing_order->jumlah_dibayar = 0;
            // }

            $purchasing_order->total = 0;
            $purchasing_order->save();

            foreach ($this->group_item_purchasing_order as $index => $item) {
                $update_stok = true;

                if ($item['id'] != null) {
                    $group_item_purchasing_order = GroupItemPurchasingOrderModel::find($item['id']);

                    // cek status pengiriman
                    if ($group_item_purchasing_order->status_pengiriman == 'received') {
                        $update_stok = false;
                    }
                } else {
                    $group_item_purchasing_order = new GroupItemPurchasingOrderModel();
                }

                $item['harga_satuan'] = str_replace('.', '', $item['harga_satuan']);
                $item['ongkir'] = str_replace('.', '', $item['ongkir']);
                $item['rebate'] = str_replace('.', '', $item['rebate']);
                $item['jumlah_dibayar'] = str_replace('.', '', $item['jumlah_dibayar']);

                // Cek produk atau aksesoris
                if ($item['status_produk_aksesoris'] == 'produk') {
                    if ($item['produk_id'] != null) {
                        $produk = ProdukModel::find($item['produk_id']);
                    } else {
                        $produk = new ProdukModel();
                    }
                    $produk->status_barang = $item['produk']['status_barang'];
                    $produk->alat_produk_id = $item['produk']['alat_produk_id'];
                    $produk->brand_produk_id = $item['produk']['brand_produk_id'];
                    $produk->tipe_produk_id = $item['produk']['tipe_produk_id'];
                    $produk->sku = $item['produk']['sku'];
                    $produk->serial_number = $item['produk']['serial_number'];
                    $produk->pemilik_barang = $item['produk']['pemilik_barang'];
                    $produk->kondisi_barang = $item['produk']['kondisi_barang'];
                    $produk->harga_pembelian = $item['harga_satuan'];
                    $produk->total = $item['total'];
                    $produk->ongkir = $item['ongkir'];
                    $produk->status_stok = 0;
                    $produk->status_aktif = 1;
                    $produk->save();
                    $group_item_purchasing_order->produk_id = $produk->id;
                    $group_item_purchasing_order->qty = 1;
                } else {
                    if ($item['aksesoris_id'] != null) {
                        $aksesoris = AksesorisModel::find($item['aksesoris_id']);
                    } else {
                        $aksesoris = new AksesorisModel();
                    }
                    $aksesoris->sku = $item['aksesoris']['sku'];
                    $aksesoris->nama_aksesoris = $item['aksesoris']['nama_aksesoris'];
                    $aksesoris->keterangan = $item['aksesoris']['keterangan'];
                    $aksesoris->save();

                    $group_item_purchasing_order->aksesoris_id = $aksesoris->id;
                    $group_item_purchasing_order->jumlah_stok_sewa = $item['aksesoris']['jumlah_stok_sewa'];
                    $group_item_purchasing_order->jumlah_stok_jual = $item['aksesoris']['jumlah_stok_jual'];
                    $group_item_purchasing_order->qty = $group_item_purchasing_order->jumlah_stok_sewa + $group_item_purchasing_order->jumlah_stok_jual;
                }

                $group_item_purchasing_order->purchasing_order_id = $purchasing_order->id;
                $harga_satuan = str_replace('.', '', $item['harga_satuan']);
                $harga_satuan = str_replace(',', '.', $harga_satuan);
                $group_item_purchasing_order->harga_satuan = $harga_satuan;
                $group_item_purchasing_order->rebate = $item['rebate'];
                $group_item_purchasing_order->ongkir = $item['ongkir'];
                $group_item_purchasing_order->total = ($group_item_purchasing_order->harga_satuan * $group_item_purchasing_order->qty);
                if ($item['jumlah_dibayar'] != '')
                    $group_item_purchasing_order->jumlah_dibayar = $item['jumlah_dibayar'];

                if ($purchasing_order->vendor->status_ppn == 1) {
                    $group_item_purchasing_order->ppn = $group_item_purchasing_order->total * 11 / 100;
                } else {
                    $group_item_purchasing_order->ppn = 0;
                }

                $group_item_purchasing_order->status_pengiriman = $item['status_pengiriman'];
                $group_item_purchasing_order->link_dokumen = $item['link_dokumen'];

                // Save file dokumen
                if ($item['dokumen_purchase_order'] != null) {
                    // Cek dokumen in storage first
                    if (
                        $group_item_purchasing_order->dokumen_purchase_order != null
                        && $item['dokumen_purchase_order'] != $group_item_purchasing_order->dokumen_purchase_order
                    ) {
                        // Delete old file
                        if (Storage::disk('dokumen_purchasing_order')->exists($group_item_purchasing_order->dokumen_purchase_order)) {
                            Storage::disk('dokumen_purchasing_order')->delete($group_item_purchasing_order->dokumen_purchase_order);
                        }
                    }

                    if (!is_string($item['dokumen_purchase_order'])) {
                        // Save new file
                        $file = $item['dokumen_purchase_order'];
                        $fileName = time() . '_purchase_order.' . $file->getClientOriginalExtension();
                        // $filePath = $file->storeAs('', $fileName, 'dokumen_purchasing_order');
                        $filePath = $file->storeAs('dokumen_purchasing_order', $fileName, 'public');
                        // $filePath = Storage::put('public/penawaran/' . $fileName, $file);

                        // Update model with new file path
                        $group_item_purchasing_order->dokumen_purchase_order = $filePath;
                    }
                }

                if ($item['dokumen_invoice'] != null) {
                    // Cek dokumen in storage first
                    if (
                        $group_item_purchasing_order->dokumen_invoice != null
                        && $item['dokumen_invoice'] != $group_item_purchasing_order->dokumen_invoice
                    ) {
                        // Delete old file
                        if (Storage::disk('dokumen_purchasing_order')->exists($group_item_purchasing_order->dokumen_invoice)) {
                            Storage::disk('dokumen_purchasing_order')->delete($group_item_purchasing_order->dokumen_invoice);
                        }
                    }

                    if (!is_string($item['dokumen_invoice'])) {
                        // Save new file
                        $file = $item['dokumen_invoice'];
                        $fileName = time() . '_purchase_order.' . $file->getClientOriginalExtension();
                        // $filePath = $file->storeAs('', $fileName, 'dokumen_purchasing_order');
                        $filePath = $file->storeAs('dokumen_purchasing_order', $fileName, 'public');
                        // $filePath = Storage::put('public/penawaran/' . $fileName, $file);

                        // Update model with new file path
                        $group_item_purchasing_order->dokumen_invoice = $filePath;
                    }
                }

                $group_item_purchasing_order->save();

                if ($item['status_pengiriman'] == 'received' && $update_stok == true) {
                    if ($group_item_purchasing_order->produk_id != null) {
                        $produk->status_aktif = 1;
                        $produk->status_stok = 1;
                        $produk->save();
                    }
                    if ($group_item_purchasing_order->aksesoris_id != null) {
                        $aksesoris->jumlah_stok_jual += $group_item_purchasing_order->jumlah_stok_jual;
                        $aksesoris->jumlah_stok_sewa += $group_item_purchasing_order->jumlah_stok_sewa;
                        $aksesoris->save();
                    }
                }
            }

            $purchasing_order->total = GroupItemPurchasingOrderModel::where('purchasing_order_id', $purchasing_order->id)->sum('total');

            $purchasing_order->save();

            DB::commit();
            LivewireAlert::title('Berhasil')
                ->text('Data Purchasing Order berhasil disimpan.')
                ->success()
                ->withConfirmButton()
                ->onConfirm('successSubmit')
                ->show();
        } catch (\Throwable $e) {
            DB::rollBack();
            dd($e);
        }
    }

    public function successSubmit()
    {
        return redirect()->route('purchasing-order.index');
    }

    public function render()
    {
        return view('livewire.form.purchasing-order-form');
    }
}
