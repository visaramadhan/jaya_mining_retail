@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <style>
        table {
            /* Fixed Table */
            /* table-layout: fixed; */
        }

        td {
            /* white-space: normal !important;
                word-wrap: break-word; */
        }
    </style>
@endsection
@section('content')
    <div class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar {{ $title }}</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
            <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a class="btn btn-success" href="{{ route('pengiriman.service-kalibrasi.export', ['from' => request('from'), 'to' => request('to')]) }}">
                    Export
                </a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-3">Daftar {{ $title }}</h6>
                <form method="GET" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="from" class="form-label">Dari Tanggal</label>
                        <input type="date" name="from" id="from" value="{{ request('from') }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="to" class="form-label">Sampai Tanggal</label>
                        <input type="date" name="to" id="to" value="{{ request('to') }}" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="{{ route('pengiriman.service-kalibrasi.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-striped" id="datatable">
                        <thead class="thead-light text-center">
                            <tr>
                                <th class="text-center">NO</th>
                                <th>NAMA KURIR</th>
                                <th>NOMOR RESI</th>
                                <th>STATUS PENGIRIMAN</th>
                                <th>TANGGAL PENGIRIMAN</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengiriman as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_kurir }}</td>
                                    <td>{{ $item->nomor_resi }}</td>
                                    {{-- Perbaiki Dropdownmenu --}}
                                    <td>
                                        @switch($item->status_pengiriman)
                                            @case(0)
                                                <span class="badge bg-info">Diproses</span>
                                                @break
                                            @case(1)
                                                <span class="badge bg-secondary">Dikemas</span>
                                                @break
                                            @case(2)
                                                <span class="badge bg-warning">Diserahkan ke Kurir</span>
                                                @break
                                            @case(3)
                                                <span class="badge bg-warning text-dark">Dalam Perjalanan</span>
                                                @break
                                            @case(4)
                                                <span class="badge bg-success">Diterima</span>
                                                @break
                                            @case(5)
                                                <span class="badge bg-danger">Cancel</span>
                                                @break
                                            @case(6)
                                                <span class="badge bg-danger">Dikembalikan</span>
                                                @break
                                            @case(7)
                                                <span class="badge bg-danger">Pending</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">-</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->translatedFormat('d/m/Y') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('pengiriman.service-kalibrasi.edit', $item->id) }}"
                                            class="btn btn-sm btn-link p-0 me-0">
                                            <i class="link-icon" data-feather="edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($pengiriman->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data {{ $title }}.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        $('.table').DataTable({
            responsive: true,
            autoWidth: false,
        });
    });
</script>
@endsection
