<div>
    {{-- Stop trying to control. --}}
    <div class="row">
        <form wire:submit.prevent="submit" method="post">
            @csrf
            <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Form Detail Reimburse</h5>
                        <div class="col-12" id="form-detail-reimburse">
                            {{-- Buat Milih Tipe Reimburse --}}
                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title my-2">Tipe Reimburse</h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="tipe_reimburse" class="form-label">
                                                    Pilih Tipe Reimburse?
                                                </label>
                                                <select wire:model="tipe_reimburse" wire:change="cek_divisi" id="tipe_reimburse" class="form-select">
                                                    @foreach ($divisi_reimburse as $divisi)
                                                        <option value="{{$divisi['id']}}"> {{$divisi['nama']}} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Buat hubungin ke invoice --}}
                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title my-2">Invoice</h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="status_invoice" class="form-label">
                                                    Hubungkan dengan Invoice / Proforma?
                                                </label>
                                                <select wire:model.live="status_invoice" id="status_invoice" class="form-select">
                                                    <option value="0">Tidak</option>
                                                    <option value="1">Ya</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="no_invoice" class="form-label">
                                                    Masukkan Nomor Invoice / Nomor Proforma
                                                </label>
                                                <input type="text" wire:model="no_invoice" class="form-control" id="no_invoice" wire:change="cek_invoice" {{$status_invoice == 0 ? 'disabled' : '' }}>
                                                @if($alert_invoice['status'] == 'success')
                                                    <span class="text-success"> {{$alert_invoice['text']}} </span>
                                                @elseif ($alert_invoice['status'] == 'error')
                                                    <span class="text-danger"> {{$alert_invoice['text']}} </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($form_procurement == 1)
                                <div class="card my-2">
                                    <div class="card-body">
                                        <h4 class="card-title my-2">Purchasing Order</h4>
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="status_purchasing_order" class="form-label">
                                                        Hubungkan dengan Purchasing Order?
                                                    </label>
                                                    <select wire:model.live="status_purchasing_order" id="status_purchasing_order" class="form-select">
                                                        <option value="0">Tidak</option>
                                                        <option value="1">Ya</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="no_po" class="form-label">
                                                        Masukkan Nomor Purchasing Order
                                                    </label>
                                                    <input type="text" wire:model="no_po" class="form-control" id="no_po" wire:change="cek_purchasing_order" {{$status_purchasing_order == 0 ? 'disabled' : '' }}>
                                                    @if($alert_purchasing_order['status'] == 'success')
                                                        <span class="text-success"> {{$alert_purchasing_order['text']}} </span>
                                                    @elseif ($alert_purchasing_order['status'] == 'error')
                                                        <span class="text-danger"> {{$alert_purchasing_order['text']}} </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($form_marketing == 1)
                                <div class="card my-2">
                                    <div class="card-body">
                                        <h4 class="card-title my-2">Program</h4>
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="program" class="form-label">
                                                        Pilih Program
                                                    </label>
                                                    <select wire:model.live="program" id="program" class="form-select">
                                                        <option value="" disabled>Pilih Program</option>
                                                        <option value="JSI">JSI</option>
                                                        <option value="Geomate">Geomate</option>
                                                        <option value="CHCNAV">CHCNAV</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title">Transport</h4>
                                    <div class="row">
                                        <div class="col-lg-12 my-2">
                                            <div class="form-group">
                                                <label for="reimburse_transport" class="form-label">
                                                    Apakah Reimburse Transport?
                                                </label>
                                                <select wire:model.live="reimburse_transport" id="reimburse_transport" class="form-select">
                                                    <option value="0">Tidak</option>
                                                    <option value="1">Ya</option>
                                                </select>
                                            </div>
                                        </div>
                                        @if($reimburse_transport == 1)
                                            <div class="col-lg-4 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="dari" class="form-label">
                                                        Dari
                                                    </label>
                                                    <input type="text" wire:model="dari" id="dari" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="ke" class="form-label">
                                                        Ke
                                                    </label>
                                                    <input type="text" wire:model="ke" id="ke" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="jarak_g_maps" class="form-label">
                                                        Jarak G Maps
                                                    </label>
                                                    <input type="number" wire:model="jarak_g_maps" id="jarak_g_maps" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="pengisian_e_toll" class="form-label">
                                                        Pengisian E-Toll
                                                    </label>
                                                    <input type="text" wire:model="pengisian_e_toll" id="pengisian_e_toll" class="form-control" x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="pengisian_bensin" class="form-label">
                                                        Pengisian Bensin
                                                    </label>
                                                    <input type="text" wire:model="pengisian_bensin" id="pengisian_bensin" class="form-control" x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="penggunaan_e_toll" class="form-label">
                                                        Penggunaan E-Toll
                                                    </label>
                                                    <input type="text" wire:model="penggunaan_e_toll" id="penggunaan_e_toll" class="form-control" x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="penggunaan_bensin" class="form-label">
                                                        Penggunaan Bensin
                                                    </label>
                                                    <input type="text" wire:model="penggunaan_bensin" id="penggunaan_bensin" class="form-control" x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title">Detail Reimburse</h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="nama" class="form-label">
                                                    Nama
                                                </label>
                                                <input type="text" class="form-control" wire:model="nama" id="nama">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="perusahaan" class="form-label">
                                                    Perusahaan
                                                </label>
                                                <input type="text" class="form-control" wire:model="perusahaan" id="perusahaan">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="deskripsi" class="form-label">
                                                    Deskripsi
                                                </label>
                                                <input type="text" class="form-control" wire:model="deskripsi" id="deskripsi">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title">Pembayaran</h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="status_pkp" class="form-label">
                                                    Status PKP
                                                </label>
                                                <select wire:model="status_pkp" id="status_pkp" class="form-select">
                                                    <option value="1">Ya</option>
                                                    <option value="0">Tidak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="payment_type" class="form-label">
                                                    Payment Type
                                                </label>
                                                <select wire:model="payment_type" id="payment_type" class="form-select">
                                                    <option value="" disabled>Pilih Payment</option>
                                                    <option value="cash">Cash</option>
                                                    <option value="transfer">Transfer</option>
                                                    <option value="qris">Qris</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="total_nominal" class="form-label">
                                                    Total Nominal
                                                </label>
                                                <input type="text" wire:model="total_nominal" id="total_nominal" class="form-control" x-mask:dynamic="$money($input, ',')">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="nomor_va" class="form-label">
                                                    Nomor VA
                                                </label>
                                                <input type="text" wire:model="nomor_va" id="nomor_va" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="nomor_rekening" class="form-label">
                                                    Nomor Rekening
                                                </label>
                                                <input type="text" wire:model="nomor_rekening" id="nomor_rekening" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="bank" class="form-label">
                                                    Bank
                                                </label>
                                                <input type="text" wire:model="bank" id="bank" class="form-control">
                                            </div>
                                        </div>
                                <div class="col-lg-9 my-2">
                                    <div class="form-group">
                                        <label for="bukti_request" class="form-label">
                                            Upload Bukti Request
                                        </label>
                                        <input type="file" class="form-control" wire:model.live="bukti_request" id="bukti_request" accept="image/*,application/pdf">
                                    </div>
                                </div>
                                <div class="col-lg-3 my-2 d-flex align-items-end">
                                    <div class="form-group">
                                        @php
                                            $isTemp = $bukti_request instanceof Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
                                            $isPdf = $isTemp && $bukti_request->getClientOriginalExtension() === 'pdf';
                                            $href = '#';

                                            if ($bukti_request) {
                                                if ($isTemp && !$isPdf) {
                                                    $href = $bukti_request->temporaryUrl();
                                                } elseif (!$isTemp) {
                                                    $href = asset('storage/bukti_reimburse/' . $bukti_request);
                                                }
                                            }
                                        @endphp

                                        <a
                                            class="btn btn-outline-primary w-100"
                                            target="_blank"
                                            wire:loading.attr="disabled"
                                            wire:target="bukti_request"
                                            href="{{ $href }}"
                                            @if(!$bukti_request) disabled @endif
                                        >
                                            <span wire:loading.remove wire:target="bukti_request">
                                                {{ $isPdf ? 'Bukti tidak dapat dilihat!' : 'Preview' }}
                                            </span>
                                            <span wire:loading wire:target="bukti_request">
                                                <i class="fas fa-spinner fa-spin"></i> Uploading...
                                            </span>
                                        </a>
                                    </div>
                                </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 text-right">
                <button type="submit" wire:loading.attr="disabled" wire:target="bukti_request" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
