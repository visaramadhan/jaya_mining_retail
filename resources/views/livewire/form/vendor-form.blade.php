<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
    <form wire:submit.prevent="submit" id="form-tambah" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Form Vendor</h5>
                        <div class="col-12" id="form-vendor">
                            <div class="row">
                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="kode">
                                        <h6>Kode</h6>
                                    </label>
                                    <input type="text" wire:model="kode" id="kode"
                                        class="form-control" value="" required>
                                    @error('kode')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="vcd">
                                        <h6>VCD</h6>
                                    </label>
                                    <input type="text" wire:model="vcd" id="vcd"
                                        class="form-control" value="" req   uired>
                                    @error('vcd')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="nama_vendor">
                                        <h6>Nama Vendor</h6>
                                    </label>
                                    <input type="text" wire:model="nama_vendor" id="nama_vendor"
                                        class="form-control" value="" required>
                                    @error('nama_vendor')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="status_ppn">
                                        <h6>Status PPN</h6>
                                    </label>
                                    <select wire:model="status_ppn" id="status_ppn" class="form-control" required>
                                        <option value="">-- Pilih Status PPN --</option>
                                        <option value="1">PPN</option>
                                        <option value="0">Non PPN</option>
                                    </select>
                                    @error('status_ppn')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="nama">
                                        <h6>Nama</h6>
                                    </label>
                                    <input type="text" wire:model="nama" id="nama"
                                        class="form-control" required>
                                    @error('nama')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="no_telp">
                                        <h6>No. Telepon</h6>
                                    </label>
                                    <input type="text" wire:model="no_telp" id="no_telp"
                                        class="form-control" required>
                                    @error('no_telp')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="bank">
                                        <h6>Bank</h6>
                                    </label>
                                    <input type="text" wire:model="bank" id="bank"
                                        class="form-control" required>
                                    @error('bank')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="no_rekening">
                                        <h6>No. Rekening</h6>
                                    </label>
                                    <input type="text" wire:model="no_rekening" id="no_rekening"
                                        class="form-control" required>
                                    @error('no_rekening')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="my-3 col-lg-6 col-sm-12">
                                    <label for="nama_rekening">
                                        <h6>Nama Pemilik Rekening</h6>
                                    </label>
                                    <input type="text" wire:model="nama_rekening" id="nama_rekening"
                                        class="form-control" required>
                                    @error('nama_rekening')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Daftar Brand</h5>
                        <div class="col-12" id="form-brand">
                            <div class="row">
                                <div class="mb-3 col-8">
                                    <button type="button"
                                        class="btn btn-success btn-sm"
                                        wire:click="tambahBrand"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="btn btn-secondary btn-sm">
                                        <span wire:loading.remove wire:target="tambahBrand">Tambah</span>
                                        <span wire:loading wire:target="tambahBrand">
                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                            Tambah...
                                        </span>
                                    </button>
                                </div>
                                @foreach ($vendor_brands as $key => $vendor_brand)
                                <div class="row" wire:key="brands-{{ $key }}">
                                    <div class="my-3 col-8">
                                        <label for="vendor_brands.{{$key}}.nama_brand">
                                            <h6>Nama Brand {{$key + 1}}</h6>
                                        </label>
                                        <input type="text" wire:model.lazy="vendor_brands.{{$key}}.nama_brand" id="vendor_brands.{{$key}}.nama_brand"
                                            class="form-control" required>
                                        @error('vendor_brands.'.$key.'.nama_brand')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="my-3 col-4">
                                        <label class="d-block form-label" style="visibility: hidden">
                                            <h6>Placeholder</h6>
                                        </label>
                                        <button type="button"
                                            class="btn btn-danger btn-sm"
                                            wire:click="hapusBrand({{$key}})"
                                            wire:loading.attr="disabled"
                                            wire:loading.class="btn-secondary btn-sm">
                                            <span wire:loading.remove wire:target="hapusBrand({{$key}})">Hapus</span>
                                            <span wire:loading wire:target="hapusBrand({{$key}})">Hapus...</span>
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Daftar Tipe Alat</h5>
                        <div class="col-12" id="form-tipe-alat">
                            <div class="row">
                                <div class="mb-3 col-8">
                                    <button type="button"
                                        class="btn btn-success btn-sm"
                                        wire:click="tambahTipeAlat"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="btn btn-secondary btn-sm">
                                        <span wire:loading.remove wire:target="tambahTipeAlat">Tambah</span>
                                        <span wire:loading wire:target="tambahTipeAlat">
                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                            Tambah...
                                        </span>
                                    </button>
                                </div>
                                @foreach ($vendor_tipe_alats as $key => $vendor_tipe_alat)
                                    <div class="row" wire:key="tipe-alats-{{ $key }}">
                                        <div class="my-3 col-8">
                                            <label for="vendor_tipe_alats.{{$key}}.nama_tipe_alat">
                                                <h6>Nama Tipe Alat {{$key + 1}}</h6>
                                            </label>
                                            <input type="text" wire:model.lazy="vendor_tipe_alats.{{$key}}.nama_tipe_alat" id="vendor_tipe_alats.{{$key}}.nama_tipe_alat"
                                                class="form-control" required>
                                            @error('vendor_tipe_alats.'.$key.'.nama_tipe_alat')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="my-3 col-4">
                                            <label class="d-block form-label" style="visibility: hidden">
                                                <h6>Placeholder</h6>
                                            </label>
                                            <button type="button"
                                                class="btn btn-danger btn-sm"
                                                wire:click="hapusTipeAlat({{$key}})"
                                                wire:loading.attr="disabled"
                                                wire:loading.class="btn-secondary btn-sm">
                                                <span wire:loading.remove wire:target="hapusTipeAlat({{$key}})">Hapus</span>
                                                <span wire:loading wire:target="hapusTipeAlat({{$key}})">Hapus...</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-right col-12">
                <button type="submit" class="btn btn-primary" style="float: right;">Submit</button>
                {{-- <input class="btn btn-primary" button style="float: right" type="submit" value="Tambah Data"> --}}
            </div>
        </div>
    </form>
</div>
