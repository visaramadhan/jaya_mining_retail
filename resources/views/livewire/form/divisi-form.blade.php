<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
    <form wire:submit.prevent="submit" id="form-tambah" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Form Divisi</h5>
                        <div class="col-12" id="form-vendor">
                            <div class="row">
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <label for="nama">
                                        <h6>Nama Divisi</h6>
                                    </label>
                                    <input type="text" wire:model="nama" id="nama"
                                        class="form-control" required>
                                    @error('nama')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <label for="kode_rfp_pkp">
                                        <h6>Kode RFP PKP</h6>
                                    </label>
                                    <input type="text" wire:model="kode_rfp_pkp" id="kode_rfp_pkp"
                                        class="form-control">
                                    @error('kode_rfp_pkp')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-4 col-sm-12 my-3">
                                    <label for="kode_rfp_non_pkp">
                                        <h6>Kode RFP Non PKP</h6>
                                    </label>
                                    <input type="text" wire:model="kode_rfp_non_pkp" id="kode_rfp_non_pkp"
                                        class="form-control">
                                    @error('kode_rfp_non_pkp')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 text-right">
                <button type="submit" class="btn btn-primary" style="float: right;">Submit</button>
                {{-- <input class="btn btn-primary" button style="float: right" type="submit" value="Tambah Data"> --}}
            </div>
        </div>
    </form>
</div>
