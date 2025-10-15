    <div>
        <form wire:submit.prevent="submit" method="POST">
            @csrf
            <div class = "row">
                <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Form Vendor</h5>
                            <div class="row">
                                <div class="my-3 col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="vendor_id" class="form-label">
                                            <h6>Pilih Vendor</h6>
                                        </label>
                                        <select wire:model.live="vendor_id" wire:change="changeVendor()" id="vendor_id"
                                            class="form-select">
                                            <option value="" disabled selected>Pilih Vendor</option>
                                            @foreach ($vendors as $vendor)
                                                <option value="{{ $vendor->id }}">{{ $vendor->nama_vendor }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="my-3 col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="kode_vendor" class="form-label">
                                            <h6>Kode Vendor</h6>
                                        </label>
                                        <input type="text" wire:model.live="kode_vendor" id="kode_vendor"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 grid-margin">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Form Detail Purchasing Order</h5>
                                    <div class="row">
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="tgl_po" class="form-label">
                                                <h6>Tanggal Purchasing Order</h6>
                                            </label>
                                            <input type="date" wire:model="tgl_po" id="tgl_po"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="tgl_pengiriman" class="form-label">
                                                <h6>Tanggal Pengiriman</h6>
                                            </label>
                                            <input type="date" wire:model="tgl_pengiriman" id="tgl_pengiriman"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="tgl_jatuh_tempo" class="form-label">
                                                <h6>Tanggal Jatuh Tempo (Hari)</h6>
                                            </label>
                                            <input type="text" wire:model="tgl_jatuh_tempo" id="tgl_jatuh_tempo"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="tgl_jatuh_tempo" class="form-label">
                                                <h6>Tanggal Pembayaran</h6>
                                            </label>
                                            <input type="date" wire:model="tgl_pembayaran" id="tgl_pembayaran"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="no_invoice" class="form-label">
                                                <h6>Nomor Invoice</h6>
                                            </label>
                                            <input type="text" wire:model="no_invoice" id="no_invoice"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="no_seri_faktur" class="form-label">
                                                <h6>Nomor Seri Faktur</h6>
                                            </label>
                                            <input type="text" wire:model="no_seri_faktur" id="no_seri_faktur"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <label for="referensi" class="form-label">
                                                <h6>Referensi</h6>
                                            </label>
                                            <input type="text" wire:model="referensi" id="referensi"
                                                class="form-control">
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="jenis_pembayaran" class="form-label">
                                                    <h6>Jenis Pembayaran</h6>
                                                </label>
                                                <select wire:model="jenis_pembayaran" id="jenis_pembayaran"
                                                    class="form-select">
                                                    <option value="" disabled selected>Pilih Jenis Pembayaran
                                                    </option>
                                                    <option value="top">TOP</option>
                                                    <option value="cash">CASH</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="status_po" class="form-label">
                                                    <h6>Status PO</h6>
                                                </label>
                                                <select wire:model="status_po" id="status_po" class="form-select">
                                                    <option value="" disabled selected>Pilih Status PO</option>
                                                    <option value="menunggu approval">Menunggu Approval</option>
                                                    <option value="approved">Approved</option>
                                                    <option value="declined">Declined</option>
                                                    <option value="selesai">Selesai</option>
                                                    <option value="cancelled">Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="jumlah_dibayar" class="form-label">
                                                    <h6>Jumlah Dibayar</h6>
                                                </label>
                                                <input type="text" wire:model="jumlah_dibayar" id="jumlah_dibayar"
                                                    class="form-control" x-mask:dynamic="$money($input, ',')">
                                            </div>
                                        </div>
                                        <div class="my-3 col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="catatan" class="form-label">
                                                    <h6>Catatan</h6>
                                                </label>
                                                <input type="text" wire:model="catatan" id="catatan"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="my-3 col-lg-3 col-sm-12">
                                            <button type="button" class="btn btn-primary btn-tambah-item"
                                                style="margin-top: 5%;" wire:click="addItemPurchasingOrder()">Tambah
                                                Item</button>
                                        </div>
                                        <div class="col-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="mb-3 card-title">Daftar Item</h6>
                                                    <div class="accordion" id="accordionExample">
                                                        <div x-data="{ activeAccordion: 0 }">
                                                            @foreach ($group_item_purchasing_order as $index => $item)
                                                                <div class="mb-2 border rounded">
                                                                    <div class="p-3 cursor-pointer bg-light"
                                                                        @click="activeAccordion = activeAccordion === {{ $index }} ? -1 : {{ $index }}">
                                                                        <h6 class="mb-0">Item PO {{ $index + 1 }}
                                                                        </h6>

                                                                        <div class="d-flex align-items-center justify-content-center"
                                                                            style="width: 24px; height: 24px; border: 2px solid currentColor; border-radius: 4px;">
                                                                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                                                <!-- Horizontal line (always visible) -->
                                                                                <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8z"/>
                                                                                <!-- Vertical line (hidden when open) -->
                                                                                <path x-show="activeAccordion !== {{ $index }}"
                                                                                    x-transition
                                                                                    d="M8 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 4z"/>
                                                                            </svg>
                                                                        </div>

                                                                    </div>
                                                                    <div x-show="activeAccordion === {{ $index }}"
                                                                        x-transition:enter="transition ease-out duration-300"
                                                                        x-transition:enter-start="opacity-0 transform scale-95"
                                                                        x-transition:enter-end="opacity-100 transform scale-100"
                                                                        x-transition:leave="transition ease-in duration-200"
                                                                        x-transition:leave-start="opacity-100 transform scale-100"
                                                                        x-transition:leave-end="opacity-0 transform scale-95"
                                                                        class="p-3">
                                                                        <!-- Your form content here -->

                                                                        <div class="accordion-body">
                                                                            <div class="row">
                                                                                <div class="mb-3 col-12">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.status_produk_aksesoris">
                                                                                            <h6>Produk / Aksesoris?</h6>
                                                                                        </label>
                                                                                        <select
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.status_produk_aksesoris"
                                                                                            wire:change="changeStatusItem({{ $index }})"
                                                                                            id="group_item_purchasing_order.{{ $index }}.status_produk_aksesoris"
                                                                                            class="select2 form-select"
                                                                                            data-width="100%">
                                                                                            <option value=""
                                                                                                disabled selected>Pilih
                                                                                                Status</option>
                                                                                            <option value="produk">
                                                                                                Produk</option>
                                                                                            <option value="aksesoris">
                                                                                                Aksesoris</option>
                                                                                            {{-- <option value="3">Penawaran</option> --}}
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            {{-- If Produk --}}
                                                                            @if ($item['status_produk_aksesoris'] == 'produk')
                                                                                <div class="row">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.status_barang">
                                                                                                <h6>Status Barang</h6>
                                                                                            </label>
                                                                                            <select
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.status_barang"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.status_barang"
                                                                                                class="select2 form-select"
                                                                                                data-width="100%">
                                                                                                <option value=""
                                                                                                    disabled selected>
                                                                                                    Pilih Status
                                                                                                    Barang</option>
                                                                                                <option value="1">
                                                                                                    Aset</option>
                                                                                                <option value="2">
                                                                                                    Stok</option>
                                                                                                {{-- <option value="3">Penawaran</option> --}}
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.alat_produk_id">
                                                                                                <h6>Alat</h6>
                                                                                            </label>
                                                                                            <select
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.alat_produk_id"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.alat_produk_id"
                                                                                                class="form-select"
                                                                                                data-width="100%"
                                                                                                required
                                                                                                wire:change="getTipeProduk({{ $index }})">
                                                                                                <option value=""
                                                                                                    disabled selected>
                                                                                                    Pilih Alat</option>
                                                                                                @foreach ($data_alat_produk as $alat)
                                                                                                    <option
                                                                                                        value="{{ $alat->id }}">
                                                                                                        {{ $alat->alat }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.brand_produk_id">
                                                                                                <h6>Brand</h6>
                                                                                            </label>
                                                                                            <select
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.brand_produk_id"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.brand_produk_id"
                                                                                                class="form-select"
                                                                                                data-width="100%"
                                                                                                wire:change="getTipeProduk({{ $index }})"
                                                                                                required>
                                                                                                <option value=""
                                                                                                    disabled selected>
                                                                                                    Pilih Brand</option>
                                                                                                @foreach ($data_brand_produk as $brand)
                                                                                                    <option
                                                                                                        value="{{ $brand->id }}">
                                                                                                        {{ $brand->brand }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.tipe_produk_id">
                                                                                                <h6>Tipe</h6>
                                                                                            </label>
                                                                                            <select
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.tipe_produk_id"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.tipe_produk_id"
                                                                                                class="form-select"
                                                                                                data-width="100%"
                                                                                                required>
                                                                                                <option value=""
                                                                                                    disabled selected>
                                                                                                    Pilih Tipe</option>
                                                                                                @foreach ($item['produk']['data_tipe_produk'] as $tipe_produk)
                                                                                                    <option
                                                                                                        value="{{ $tipe_produk->id }}">
                                                                                                        {{ $tipe_produk->tipe }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12 sku_input">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.sku">
                                                                                                <h6>SKU</h6>
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.sku"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.sku"
                                                                                                class="form-control"
                                                                                                value="">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12 serial_number_input">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.serial_number">
                                                                                                <h6>Serial Number</h6>
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.serial_number"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.serial_number"
                                                                                                class="form-control"
                                                                                                value="">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12 kondisi_barang_input">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.kondisi_barang">
                                                                                                <h6>Kondisi Barang</h6>
                                                                                            </label>
                                                                                            <select
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.kondisi_barang"
                                                                                                id="group_item_purchasing_order.{{ $index }}.produk.kondisi_barang"
                                                                                                class="select2 form-control"
                                                                                                data-width="100%"
                                                                                                required>
                                                                                                <option value=""
                                                                                                    disabled selected>
                                                                                                    Pilih Kondisi
                                                                                                    Barang
                                                                                                </option>
                                                                                                <option value="Baru">
                                                                                                    Baru</option>
                                                                                                <option value="Bekas">
                                                                                                    Bekas</option>
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-sm-12 pemilik_barang_input">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.produk.pemilik_barang">
                                                                                                <h6>Pemilik Barang</h6>
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.produk.pemilik_barang"
                                                                                                id="group_item_purchasing_order.{{ $index }}.pemilik_barang"
                                                                                                class="form-control"
                                                                                            >
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @elseif($item['status_produk_aksesoris'] == 'aksesoris')
                                                                                {{-- If Aksesoris --}}
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.aksesoris.sku">
                                                                                                <h6>SKU</h6>
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.aksesoris.sku"
                                                                                                id="group_item_purchasing_order.{{ $index }}.aksesoris.sku"
                                                                                                class="form-control"
                                                                                                value=""
                                                                                                required>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label class="d-block"
                                                                                                style="visibility: hidden">
                                                                                                <h6>Placeholder</h6>
                                                                                            </label>
                                                                                            <button type="button"
                                                                                                class="btn btn-success"
                                                                                                wire:click="cekSku({{ $index }})">Cek
                                                                                                SKU</button>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.aksesoris.nama_aksesoris">
                                                                                                <h6>Aksesoris</h6>
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.aksesoris.nama_aksesoris"
                                                                                                id="group_item_purchasing_order.{{ $index }}.aksesoris.nama_aksesoris"
                                                                                                class="form-control"
                                                                                                value=""
                                                                                                required>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.aksesoris.keterangan">
                                                                                                <h6>Keterangan</h6>
                                                                                            </label>
                                                                                            <input type="text"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.aksesoris.keterangan"
                                                                                                id="group_item_purchasing_order.{{ $index }}.aksesoris.keterangan"
                                                                                                class="form-control"
                                                                                                value="">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.aksesoris.jumlah_stok_sewa">
                                                                                                <h6>Jumlah Stok Sewa
                                                                                                </h6>
                                                                                            </label>
                                                                                            <input type="number"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.aksesoris.jumlah_stok_sewa"
                                                                                                id="group_item_purchasing_order.{{ $index }}.aksesoris.jumlah_stok_sewa"
                                                                                                class="form-control"
                                                                                                value="">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-3 col-lg-6 col-md-12">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="group_item_purchasing_order.{{ $index }}.aksesoris.jumlah_stok_jual">
                                                                                                <h6>Jumlah Stok Jual
                                                                                                </h6>
                                                                                            </label>
                                                                                            <input type="number"
                                                                                                wire:model="group_item_purchasing_order.{{ $index }}.aksesoris.jumlah_stok_jual"
                                                                                                id="group_item_purchasing_order.{{ $index }}.aksesoris.jumlah_stok_jual"
                                                                                                class="form-control"
                                                                                                value="">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                            <div class="row">
                                                                                <div
                                                                                    class="mt-3 col-lg-6 col-sm-12 harga_pembelian_input">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.harga_satuan">
                                                                                            <h6>Harga Satuan</h6>
                                                                                        </label>
                                                                                        <input type="text"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.harga_satuan"
                                                                                            id="group_item_purchasing_order.{{ $index }}.harga_satuan"
                                                                                            class="form-control"
                                                                                            x-mask:dynamic="$money($input, ',')">
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-6 col-sm-12 ongkir_input">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.ongkir">
                                                                                            <h6>Ongkir</h6>
                                                                                        </label>
                                                                                        <input type="text"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.ongkir"
                                                                                            id="group_item_purchasing_order.{{ $index }}.ongkir"
                                                                                            class="form-control"
                                                                                            x-mask:dynamic="$money($input, ',')">
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-6 col-sm-12 ongkir_input">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.rebate">
                                                                                            <h6>Rebate</h6>
                                                                                        </label>
                                                                                        <input type="text"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.rebate"
                                                                                            id="group_item_purchasing_order.{{ $index }}.rebate"
                                                                                            class="form-control"
                                                                                            x-mask:dynamic="$money($input, ',')">
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-6 col-sm-12 ongkir_input">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.jumlah_dibayar">
                                                                                            <h6>Jumlah Dibayar</h6>
                                                                                        </label>
                                                                                        <input type="text"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.jumlah_dibayar"
                                                                                            id="group_item_purchasing_order.{{ $index }}.jumlah_dibayar"
                                                                                            class="form-control"
                                                                                            x-mask:dynamic="$money($input, ',')">
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-6 col-sm-12 ongkir_input">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.status_pengiriman">
                                                                                            <h6>Status Pengiriman</h6>
                                                                                        </label>
                                                                                        <select
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.status_pengiriman"
                                                                                            id="group_item_purchasing_order.{{ $index }}.status_pengiriman"
                                                                                            class="form-select">
                                                                                            <option value=""
                                                                                                disabled selected>
                                                                                                Pilih Status Pengiriman
                                                                                            </option>
                                                                                            <option
                                                                                                value="waiting for delivery">
                                                                                                Waiting for Delivery
                                                                                            </option>
                                                                                            <option
                                                                                                value="partially received">
                                                                                                Partially Received
                                                                                            </option>
                                                                                            <option value="received">
                                                                                                Received</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-3 col-lg-6 col-sm-12 link_dokumen_input">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.link_dokumen">
                                                                                            <h6>Link Dokumen</h6>
                                                                                        </label>
                                                                                        <input type="text" wire:model="group_item_purchasing_order.{{ $index }}.link_dokumen"
                                                                                            id="group_item_purchasing_order.{{ $index }}.link_dokumen" class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div
                                                                                    class="mt-3 col-lg-8">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.dokumen_purchase_order"
                                                                                            class="form-label">
                                                                                            <h6>Upload Dokumen Purchase Order</h6>
                                                                                        </label>
                                                                                        <input type="file"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.dokumen_purchase_order"
                                                                                            id="group_item_purchasing_order.{{ $index }}.dokumen_purchase_order"
                                                                                            class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-3 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <label class="d-block form-label"
                                                                                            style="visibility: hidden">
                                                                                            <h6>Placeholder</h6>
                                                                                        </label>

                                                                                        @if($item['dokumen_purchase_order'] == null)
                                                                                            <span class="badge bg-danger">Belum ada dokumen!</span>
                                                                                        @else
                                                                                            @if(is_string($item['dokumen_purchase_order']))
                                                                                                <a href="{{asset('storage/' . $item['dokumen_purchase_order'])}}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                    Preview
                                                                                                </a>
                                                                                            @else
                                                                                                @php
                                                                                                    $fileExtension = $item['dokumen_purchase_order']->getClientOriginalExtension();
                                                                                                    $preview_extensions = [
                                                                                                        'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
                                                                                                        'mov', 'avi', 'wmv', 'mp3', 'm4a',
                                                                                                        'jpg', 'jpeg', 'mpga', 'webp', 'wma'
                                                                                                    ];
                                                                                                    $isPreviewable = in_array($fileExtension, $preview_extensions);
                                                                                                @endphp
                                                                                                @if($isPreviewable)
                                                                                                    <a href="{{ $item['dokumen_purchase_order']->temporaryUrl() }}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                        Preview
                                                                                                    </a>
                                                                                                @else
                                                                                                    <span class="badge bg-warning">Tidak dapat dipreview</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-8">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.dokumen_invoice"
                                                                                            class="form-label">
                                                                                            <h6>Upload Dokumen Invoice</h6>
                                                                                        </label>
                                                                                        <input type="file"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.dokumen_invoice"
                                                                                            id="group_item_purchasing_order.{{ $index }}.dokumen_invoice"
                                                                                            class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-3 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <label class="d-block form-label"
                                                                                            style="visibility: hidden">
                                                                                            <h6>Placeholder</h6>
                                                                                        </label>
                                                                                        @if($item['dokumen_invoice'] == null)
                                                                                            <span class="badge bg-danger">Belum ada dokumen!</span>
                                                                                        @else
                                                                                            @if(is_string($item['dokumen_invoice']))
                                                                                                <a href="{{asset('storage/' . $item['dokumen_invoice'])}}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                    Preview
                                                                                                </a>
                                                                                            @else
                                                                                                @php
                                                                                                    $fileExtension = $item['dokumen_invoice']->getClientOriginalExtension();
                                                                                                    $preview_extensions = [
                                                                                                        'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
                                                                                                        'mov', 'avi', 'wmv', 'mp3', 'm4a',
                                                                                                        'jpg', 'jpeg', 'mpga', 'webp', 'wma'
                                                                                                    ];
                                                                                                    $isPreviewable = in_array($fileExtension, $preview_extensions);
                                                                                                @endphp
                                                                                                @if($isPreviewable)
                                                                                                    <a href="{{ $item['dokumen_invoice']->temporaryUrl() }}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                        Preview
                                                                                                    </a>
                                                                                                @else
                                                                                                    <span class="badge bg-warning">Tidak dapat dipreview</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-8">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.dokumen_faktur"
                                                                                            class="form-label">
                                                                                            <h6>Upload Dokumen Faktur</h6>
                                                                                        </label>
                                                                                        <input type="file"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.dokumen_faktur"
                                                                                            id="group_item_purchasing_order.{{ $index }}.dokumen_faktur"
                                                                                            class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-3 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <label class="d-block form-label"
                                                                                            style="visibility: hidden">
                                                                                            <h6>Placeholder</h6>
                                                                                        </label>
                                                                                        @if($item['dokumen_faktur'] == null)
                                                                                            <span class="badge bg-danger">Belum ada dokumen!</span>
                                                                                        @else
                                                                                            @if(is_string($item['dokumen_faktur']))
                                                                                                <a href="{{asset('storage/' . $item['dokumen_faktur'])}}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                    Preview
                                                                                                </a>
                                                                                            @else
                                                                                                @php
                                                                                                    $fileExtension = $item['dokumen_faktur']->getClientOriginalExtension();
                                                                                                    $preview_extensions = [
                                                                                                        'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
                                                                                                        'mov', 'avi', 'wmv', 'mp3', 'm4a',
                                                                                                        'jpg', 'jpeg', 'mpga', 'webp', 'wma'
                                                                                                    ];
                                                                                                    $isPreviewable = in_array($fileExtension, $preview_extensions);
                                                                                                @endphp
                                                                                                @if($isPreviewable)
                                                                                                    <a href="{{ $item['dokumen_faktur']->temporaryUrl() }}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                        Preview
                                                                                                    </a>
                                                                                                @else
                                                                                                    <span class="badge bg-warning">Tidak dapat dipreview</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-8">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.dokumen_delivery_note"
                                                                                            class="form-label">
                                                                                            <h6>Upload Delivery Note</h6>
                                                                                        </label>
                                                                                        <input type="file"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.dokumen_delivery_note"
                                                                                            id="group_item_purchasing_order.{{ $index }}.dokumen_delivery_note"
                                                                                            class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-3 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <label class="d-block form-label"
                                                                                            style="visibility: hidden">
                                                                                            <h6>Placeholder</h6>
                                                                                        </label>
                                                                                        @if($item['dokumen_delivery_note'] == null)
                                                                                            <span class="badge bg-danger">Belum ada dokumen!</span>
                                                                                        @else
                                                                                            @if(is_string($item['dokumen_delivery_note']))
                                                                                                <a href="{{asset('storage/' . $item['dokumen_delivery_note'])}}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                    Preview
                                                                                                </a>
                                                                                            @else
                                                                                                @php
                                                                                                    $fileExtension = $item['dokumen_delivery_note']->getClientOriginalExtension();
                                                                                                    $preview_extensions = [
                                                                                                        'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
                                                                                                        'mov', 'avi', 'wmv', 'mp3', 'm4a',
                                                                                                        'jpg', 'jpeg', 'mpga', 'webp', 'wma'
                                                                                                    ];
                                                                                                    $isPreviewable = in_array($fileExtension, $preview_extensions);
                                                                                                @endphp
                                                                                                @if($isPreviewable)
                                                                                                    <a href="{{ $item['dokumen_delivery_note']->temporaryUrl() }}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                        Preview
                                                                                                    </a>
                                                                                                @else
                                                                                                    <span class="badge bg-warning">Tidak dapat dipreview</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="mt-3 col-lg-8">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="group_item_purchasing_order.{{ $index }}.dokumen_kwitansi"
                                                                                            class="form-label">
                                                                                            <h6>Upload Kwitansi</h6>
                                                                                        </label>
                                                                                        <input type="file"
                                                                                            wire:model="group_item_purchasing_order.{{ $index }}.dokumen_kwitansi"
                                                                                            id="group_item_purchasing_order.{{ $index }}.dokumen_kwitansi"
                                                                                            class="form-control">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-3 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <label class="d-block form-label"
                                                                                            style="visibility: hidden">
                                                                                            <h6>Placeholder</h6>
                                                                                        </label>
                                                                                        @if($item['dokumen_kwitansi'] == null)
                                                                                            <span class="badge bg-danger">Belum ada dokumen!</span>
                                                                                        @else
                                                                                            @if(is_string($item['dokumen_kwitansi']))
                                                                                                <a href="{{asset('storage/' . $item['dokumen_kwitansi'])}}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                    Preview
                                                                                                </a>
                                                                                            @else
                                                                                                @php
                                                                                                    $fileExtension = $item['dokumen_kwitansi']->getClientOriginalExtension();
                                                                                                    $preview_extensions = [
                                                                                                        'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
                                                                                                        'mov', 'avi', 'wmv', 'mp3', 'm4a',
                                                                                                        'jpg', 'jpeg', 'mpga', 'webp', 'wma'
                                                                                                    ];
                                                                                                    $isPreviewable = in_array($fileExtension, $preview_extensions);
                                                                                                @endphp
                                                                                                @if($isPreviewable)
                                                                                                    <a href="{{ $item['dokumen_kwitansi']->temporaryUrl() }}" class="btn btn-primary btn-sm" target="_blank">
                                                                                                        Preview
                                                                                                    </a>
                                                                                                @else
                                                                                                    <span class="badge bg-warning">Tidak dapat dipreview</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="mt-3 col-lg-6 col-md-12">
                                                                                    <div class="form-group">
                                                                                        <label class="d-block"
                                                                                            style="visibility: hidden">
                                                                                            <h6>Placeholder</h6>
                                                                                        </label>
                                                                                        <button type="button"
                                                                                            wire:click="removeItemPurchasingOrder({{ $index }})"
                                                                                            class="btn btn-danger btn-sm">Hapus</button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-right col-12">
                    <button type="submit" class="btn btn-primary" style="float: right;">Submit</button>
                </div>
            </div>
        </form>
    </div>
