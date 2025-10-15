@extends('admin.layouts.global')
@section('style')
    <style>
        .kecil{
            max-width: 500px !important;
            white-space: normal !important;
            width: 100%;
        }
    </style>
@endsection
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('customer.index') }}">Daftar Customer</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{$title}}</h4>
            </div>
            {{-- <div class="d-flex align-items-center flex-wrap text-nowrap">
                <a class="btn btn-success mx-2" href="{{route('customer.export')}}" target="_blank">
                    Export
                </a>
                <a href="{{route('customer.create')}}" class="btn btn-primary" target="_blank">
                    + Tambah {{$title}}
                </a>
            </div> --}}
        </div>
        <div class = "row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Transaksi {{$customer->nama_customer}}</h6>
                        <p class="text-muted mb-3"></p>
                        <div class="table-responsive">
                            <table id="table" class="table">
                                <thead>
                                    <tr>
                                        <th class="p-1 text-center">No</th>
                                        <th class="p-2">Nomor Invoice</th>
                                        <th class="p-2">Layanan</th>
                                        <th class="p-2">Perihal</th>
                                        <th class="p-2 text-center">Status Pembayaran</th>
                                        <th class="p-2">Jumlah Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    {{-- Sewa --}}
                                    @if($customer->sewa != null)
                                        @foreach ($customer->sewa as $sewa)
                                            @if($sewa->status_termin == 1)
                                                @foreach ($sewa->group_termin_sewa as $termin_sewa)
                                                    <tr>
                                                        <td class="text-center">{{$i++}}</td>
                                                        <td>{{$termin_sewa->nomor_invoice->no_invoice}}</td>
                                                        <td>Sewa</td>
                                                        <td>{{$sewa->perihal}}</td>
                                                        <td class="text-center"> {{$termin_sewa->nomor_invoice->status_pembayaran}} </td>
                                                        <td>
                                                            @if($sewa->status_pkp == 1)
                                                                {{ number_format( ($sewa->subtotal * 11/100 * $termin_sewa->persentase / 100) + $sewa->subtotal * $termin_sewa->persentase / 100, 0, ',', '.' ) }}
                                                            @else
                                                                {{ number_format( ($sewa->subtotal * $termin_sewa->persentase / 100), 0, ',', '.' ) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td class="text-center">{{$i++}}</td>
                                                    <td>{{$sewa->nomor_invoice->no_invoice}}</td>
                                                    <td>Sewa</td>
                                                    <td>{{$sewa->perihal}}</td>
                                                    <td class="text-center"> {{$sewa->nomor_invoice->status_pembayaran}} </td>
                                                    <td>
                                                        @if($sewa->status_pkp == 1)
                                                            {{ number_format( ($sewa->subtotal * 11/100) + $sewa->subtotal, 0, ',', '.' ) }}
                                                        @else
                                                            {{ number_format( $sewa->subtotal, 0, ',', '.' ) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif

                                        @endforeach
                                    @endif
                                    {{-- End Sewa --}}
                                    {{-- Jual --}}
                                    @if($customer->jual != null)
                                        @foreach ($customer->jual as $jual)
                                            @if($jual->status_termin == 1)
                                                @foreach ($jual->group_termin_jual as $termin_jual)
                                                    <tr>
                                                        <td class="text-center">{{$i++}}</td>
                                                        <td>
                                                            @if($termin_jual->nomor_invoice_id == null)
                                                                <span class="badge bg-danger">Belum Ada Invoice</span>
                                                            @else
                                                                {{$termin_jual->nomor_invoice->no_invoice}}
                                                            @endif
                                                        </td>
                                                        <td>Jual</td>
                                                        <td>{{$jual->perihal}} (Termin ke-{{$termin_jual->nomor}}) </td>
                                                        <td class="text-center">
                                                            @switch($termin_jual->nomor_invoice->status_pembayaran)
                                                                @case(0)
                                                                    <span class="badge bg-danger">Belum Bayar</span>
                                                                    @break
                                                                @case(1)
                                                                    <span class="badge bg-success">Sudah Dibayar</span>
                                                                    @break
                                                                @default

                                                            @endswitch
                                                        </td>
                                                        <td>
                                                            @if($jual->status_pkp == 1)
                                                                {{ number_format( ($jual->subtotal * 11/100 * $termin_jual->persentase / 100) + $jual->subtotal * $termin_jual->persentase / 100, 0, ',', '.' ) }}
                                                            @else
                                                                {{ number_format( ($jual->subtotal * $termin_jual->persentase / 100), 0, ',', '.' ) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td class="text-center">{{$i++}}</td>
                                                    <td>{{$jual->nomor_invoice->no_invoice}}</td>
                                                    <td>Jual</td>
                                                    <td>{{$jual->perihal}}</td>
                                                    <td class="text-center"> {{$jual->nomor_invoice->status_pembayaran}} </td>
                                                    <td>
                                                        @if($jual->status_pkp == 1)
                                                            {{ number_format( ($jual->subtotal * 11/100) + $jual->subtotal, 0, ',', '.' ) }}
                                                        @else
                                                            {{ number_format( $jual->subtotal, 0, ',', '.' ) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif

                                        @endforeach
                                    @endif
                                    {{-- End Jual --}}
                                    {{-- Jasa --}}
                                    @if($customer->jasa != null)
                                        @foreach ($customer->jasa as $jasa)
                                            @if($jasa->status_termin == 1)
                                                @foreach ($jasa->group_termin_jasa as $termin_jasa)
                                                    <tr>
                                                        <td class="text-center">{{$i++}}</td>
                                                        <td>{{$termin_jasa->nomor_invoice->no_invoice}}</td>
                                                        <td>Jasa</td>
                                                        <td>{{$jasa->perihal}} (Termin ke-{{$termin_jasa->nomor}}) </td>
                                                        <td class="text-center">
                                                            @switch($termin_jasa->nomor_invoice->status_pembayaran)
                                                                @case(0)
                                                                    <span class="badge bg-danger">Belum Bayar</span>
                                                                    @break
                                                                @case(1)
                                                                    <span class="badge bg-success">Sudah Dibayar</span>
                                                                    @break
                                                                @default

                                                            @endswitch
                                                        </td>
                                                        <td>
                                                            @if($jasa->status_pkp == 1)
                                                                {{ number_format( ($jasa->subtotal * 11/100 * $termin_jasa->persentase / 100) + $jasa->subtotal * $termin_jasa->persentase / 100, 0, ',', '.' ) }}
                                                            @else
                                                                {{ number_format( ($jasa->subtotal * $termin_jasa->persentase / 100), 0, ',', '.' ) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td class="text-center">{{$i++}}</td>
                                                    <td>{{$jasa->nomor_invoice->no_invoice}}</td>
                                                    <td>Jasa</td>
                                                    <td>{{$jasa->perihal}}</td>
                                                    <td class="text-center"> {{$jasa->nomor_invoice->status_pembayaran}} </td>
                                                    <td>
                                                        @if($jasa->status_pkp == 1)
                                                            {{ number_format( ($jasa->subtotal * 11/100) + $jasa->subtotal, 0, ',', '.' ) }}
                                                        @else
                                                            {{ number_format( $jasa->subtotal, 0, ',', '.' ) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif

                                        @endforeach
                                    @endif
                                    {{-- End Jasa --}}
                                    {{-- Service Kalibrasi --}}
                                    @if($customer->service_kalibrasi != null)
                                        @foreach ($customer->service_kalibrasi as $service_kalibrasi)
                                            <tr>
                                                <td class="text-center">{{$i++}}</td>
                                                <td>
                                                    @if($service_kalibrasi->nomor_invoice_id == null)
                                                        <span class="badge bg-danger">Belum Ada Invoice</span>
                                                    @else
                                                        {{$service_kalibrasi->nomor_invoice->no_invoice}}
                                                    @endif
                                                </td>
                                                {{-- <td>{{$service_kalibrasi->nomor_invoice->no_invoice}}</td> --}}
                                                <td>Service dan Kalibrasi</td>
                                                <td>{{$service_kalibrasi->perihal}}</td>
                                                <td class="text-center">
                                                    @if($service_kalibrasi->nomor_invoice_id == null)
                                                        <span class="badge bg-danger">Belum Ada Invoice</span>
                                                    @else
                                                        {{$service_kalibrasi->nomor_invoice->status_pembayaran}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($service_kalibrasi->status_pkp == 1)
                                                        {{ number_format( ($service_kalibrasi->subtotal * 11/100) + $service_kalibrasi->subtotal, 0, ',', '.' ) }}
                                                    @else
                                                        {{ number_format( $service_kalibrasi->subtotal, 0, ',', '.' ) }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    {{-- End Service Kalibrasi --}}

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
        $('#table').DataTable({
            processing: true,
            responsive: false,
            autoWidth: true,
        });
    });
</script>

@endsection
