<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
    <form wire:submit.prevent="submit" id="form-tambah" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-12 col-sm-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Form Role</h5>
                        <div class="col-12" id="form-vendor">
                            <div class="row">
                                <div class="my-3 col-lg-4 col-sm-12">
                                    <label for="divisi_id">
                                        <h6>Divisi</h6>
                                    </label>
                                    <select wire:model="divisi_id" id="divisi_id" class="form-select select2">
                                        <option value="null" disabled selected>Pilih Divisi</option>
                                        @foreach ($data_divisi as $divisi)
                                            <option value="{{$divisi->id}}"> {{$divisi->nama}} </option>
                                        @endforeach
                                    </select>
                                    @error('divisi_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="my-3 col-lg-4 col-sm-12">
                                    <label for="jabatan">
                                        <h6>Jabatan</h6>
                                    </label>
                                    <input type="text" wire:model="jabatan" id="jabatan"
                                        class="form-control" required>
                                    @error('jabatan')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center" width="10%">No</th>
                                                <th class="text-center">Menu</th>
                                                <th class="text-center">Permissions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data_permissions as $key => $permission)
                                                <tr>
                                                    <td class="text-center">
                                                        {{ $key + 1}}
                                                    </td>
                                                    <td>
                                                        {{ $permission->display_name }}
                                                    </td>
                                                    <td>
                                                        <select wire:model="permissions.{{$key}}.role" id="permissions.{{$key}}.role" class="form-select">
                                                            <option value="" disabled selected>Pilih Permission</option>
                                                            <option value="no_access">No Access</option>
                                                            <option value="editor">Editor</option>
                                                            <option value="viewer">Viewer</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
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
