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
                            @if($reimburse_transport == 1)
                                <div class="card my-2">
                                    <div class="card-body">
                                        <h4 class="card-title">Transport</h4>
                                        <div class="row">
                                            <div class="col-lg-4 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="dari" class="form-label">
                                                        Dari
                                                    </label>
                                                    <input type="text" wire:model="dari" id="dari" class="form-control" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="ke" class="form-label">
                                                        Ke
                                                    </label>
                                                    <input type="text" wire:model="ke" id="ke" class="form-control" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="jarak_g_maps" class="form-label">
                                                        Jarak G Maps
                                                    </label>
                                                    <input type="number" wire:model="jarak_g_maps" id="jarak_g_maps" class="form-control" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="pengisian_e_toll" class="form-label">
                                                        Pengisian E-Toll
                                                    </label>
                                                    <input type="text" wire:model="pengisian_e_toll" id="pengisian_e_toll" class="form-control" readonly x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="pengisian_bensin" class="form-label">
                                                        Pengisian Bensin
                                                    </label>
                                                    <input type="text" wire:model="pengisian_bensin" id="pengisian_bensin" class="form-control" readonly x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="penggunaan_e_toll" class="form-label">
                                                        Penggunaan E-Toll
                                                    </label>
                                                    <input type="text" wire:model="penggunaan_e_toll" id="penggunaan_e_toll" class="form-control" readonly x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="penggunaan_bensin" class="form-label">
                                                        Penggunaan Bensin
                                                    </label>
                                                    <input type="text" wire:model="penggunaan_bensin" id="penggunaan_bensin" class="form-control" readonly x-mask:dynamic="$money($input, ',')">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title">Detail</h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="no_reimburse" class="form-label">
                                                    Nomor Reimburse
                                                </label>
                                                <input type="text" wire:model="no_reimburse" class="form-control" id="no_reimburse" wire:change="cek_invoice" readonly>
                                            </div>
                                        </div>
                                        @if($nomor_invoice_id)
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="no_invoice" class="form-label">
                                                        Nomor Invoice
                                                    </label>
                                                    <input type="text" wire:model="no_invoice" class="form-control" id="no_invoice" wire:change="cek_invoice" readonly>
                                                </div>
                                            </div>
                                        @endif
                                        @if($nomor_proforma_id)
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="no_proforma" class="form-label">
                                                        Nomor Proforma
                                                    </label>
                                                    <input type="text" wire:model="no_proforma" class="form-control" id="no_proforma" wire:change="cek_invoice" readonly>
                                                </div>
                                            </div>
                                        @endif
                                        @if($purchasing_order_id)
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="no_po" class="form-label">
                                                        Nomor PO
                                                    </label>
                                                    <input type="text" wire:model="no_po" class="form-control" id="no_po" wire:change="cek_invoice" readonly>
                                                </div>
                                            </div>
                                        @endif
                                        @if($program)
                                            <div class="col-lg-6 col-sm-12 my-2">
                                                <div class="form-group">
                                                    <label for="program" class="form-label">
                                                        Program
                                                    </label>
                                                    <input type="text" wire:model="program" class="form-control" id="program" wire:change="cek_invoice" readonly>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="nama" class="form-label">
                                                    Nama
                                                </label>
                                                <input type="text" class="form-control" wire:model="nama" id="nama" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="perusahaan" class="form-label">
                                                    Perusahaan
                                                </label>
                                                <input type="text" class="form-control" wire:model="perusahaan" id="perusahaan" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="deskripsi" class="form-label">
                                                    Deskripsi
                                                </label>
                                                <input type="text" class="form-control" wire:model="deskripsi" id="deskripsi" readonly>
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
                                                <select wire:model="status_pkp" id="status_pkp" class="form-select" disabled>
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
                                                <select wire:model="payment_type" id="payment_type" class="form-select" disabled>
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
                                                <input type="text" wire:model="total_nominal" id="total_nominal" class="form-control" x-mask:dynamic="$money($input, ',')" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="nomor_va" class="form-label">
                                                    Nomor VA
                                                </label>
                                                <input type="text" wire:model="nomor_va" id="nomor_va" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="nomor_rekening" class="form-label">
                                                    Nomor Rekening
                                                </label>
                                                <input type="text" wire:model="nomor_rekening" id="nomor_rekening" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="bank" class="form-label">
                                                    Bank
                                                </label>
                                                <input type="text" wire:model="bank" id="bank" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card my-2">
                                <div class="card-body">
                                    <h4 class="card-title">
                                        Status Approval
                                    </h4>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="status_approval" class="form-label">
                                                    Status Approval
                                                </label>
                                                <select wire:model="status_approval" id="status_approval" class="form-select">
                                                    <option value="waiting">Waiting</option>
                                                    <option value="proses">Proses</option>
                                                    <option value="done">Done</option>
                                                    <option value="reject">Reject</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12 my-2">
                                            <div class="form-group">
                                                <label for="alasan_reject" class="form-label">
                                                    Alasan Reject
                                                </label>
                                                <input type="text" class="form-control" wire:model="alasan_reject" id="alasan_reject">
                                            </div>
                                        </div>
                                        <div class="col-lg-9 my-2">
                                            <div class="form-group">
                                                <label for="bukti" class="form-label">
                                                    Upload Bukti
                                                </label>
                                                <input type="file" class="form-control" wire:model.live="bukti" id="bukti" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 my-2 d-flex align-items-end">
                                            <div class="form-group">
                                                <a
                                                    @if($bukti)
                                                        @if($bukti instanceof Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                                            href="{{$bukti->temporaryUrl()}}"
                                                        @else
                                                            href="{{ asset('storage/bukti_reimburse/' . $bukti) }}"
                                                        @endif
                                                    @else
                                                        href="#"
                                                    @endif
                                                    target="_blank"
                                                    class="btn btn-outline-primary w-100"
                                                    wire:loading.attr="disabled"
                                                    wire:target="bukti"
                                                    {{ !$bukti ? 'disabled' : '' }}>
                                                    <span wire:loading.remove wire:target="bukti">
                                                        <i class="fas fa-eye"></i> Preview
                                                    </span>
                                                    <span wire:loading wire:target="bukti">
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
                <button type="submit"
                        class="btn btn-primary"
                        wire:loading.attr="disabled"
                        wire:target="bukti">
                    <span wire:loading.remove wire:target="bukti">
                        <i class="fas fa-save"></i> Simpan
                    </span>
                    <span wire:loading wire:target="bukti">
                        <i class="fas fa-spinner fa-spin"></i> Processing...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
