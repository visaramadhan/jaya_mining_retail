@extends('admin.layouts.global')
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">Reimburse</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a href="{{route('daftar-reimburse.export')}}" class="btn btn-success">
                    Export
                </a>
            </div>
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Reimburse</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 2%;">No</th>
                                        <th>Diajukan Oleh</th>
                                        <th>No RFP</th>
                                        <th>Nama</th>
                                        <th>Perusahaan</th>
                                        <th>Deskripsi</th>
                                        <th>Total Nominal</th>
                                        <th>Status Approval</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reimburses as $reimburse)
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                                {{ $reimburse->user->name }}
                                            </td>
                                            <td>
                                                {{ $reimburse->no_reimburse }}
                                            </td>
                                            <td>
                                                {{ $reimburse->nama }}
                                            </td>
                                            <td>
                                                {{ $reimburse->perusahaan }}
                                            </td>
                                            <td>
                                                {{ $reimburse->deskripsi }}
                                            </td>
                                            <td>
                                                {{ number_format($reimburse->total_nominal, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                @if($reimburse->status_approval == 'waiting')
                                                    <span class="badge bg-warning text-dark">Waiting</span>
                                                @elseif($reimburse->status_approval == 'proses')
                                                    <span class="badge bg-primary">Proses</span>
                                                @elseif($reimburse->status_approval == 'done')
                                                    <span class="badge bg-success">Done</span>
                                                @elseif($reimburse->status_approval == 'reject')
                                                    <span class="badge bg-danger">Reject</span>
                                                    <br>
                                                    <span>
                                                        {{$reimburse->alasan_reject}}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <!-- Option 1: Button Group with Better Spacing -->
                                                <div class="btn-group" role="group" aria-label="Actions">
                                                    <a href="{{ route('daftar-reimburse.edit', $reimburse->id) }}"
                                                    class="btn btn-outline-primary btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                                        <i class="link-icon" height="15" width="15" data-feather="edit"></i>
                                                    </a>
                                                    <a @if($reimburse->bukti_request)
                                                        href="{{ asset('storage/bukti_reimburse/' . $reimburse->bukti_request) }}"
                                                        target="_blank"
                                                    @else
                                                        href="#"
                                                        onclick="return false;"
                                                    @endif
                                                    class="btn btn-outline-info btn-sm {{ !$reimburse->bukti_request ? 'disabled' : '' }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat Bukti Request">
                                                        <i class="link-icon" height="15" width="15" data-feather="file-text"></i>
                                                    </a>
                                                    <a @if($reimburse->bukti)
                                                        href="{{ asset('storage/bukti_reimburse/' . $reimburse->bukti) }}"
                                                        target="_blank"
                                                    @else
                                                        href="#"
                                                        onclick="return false;"
                                                    @endif
                                                    class="btn btn-outline-success btn-sm {{ !$reimburse->bukti ? 'disabled' : '' }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat Bukti Pembayaran">
                                                        <i class="link-icon" height="15" width="15" data-feather="clipboard"></i>
                                                    </a>
                                                </div>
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
@endsection

@section('script')

<script>
    $(document).ready(function() {
        $('#table').DataTable();
    });
</script>

@endsection
