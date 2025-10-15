@extends('admin.layouts.global')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/image-uploader/image-uploader.css') }}">
    <style>
        /* Custom styles for enhanced appearance */
        .letter-spacing-1 {
            letter-spacing: 0.5px;
        }

        .child-menu-row:hover {
            background-color: #f8f9fa !important;
            transform: translateX(2px);
            transition: all 0.2s ease;
        }

        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            transform: scale(1.02);
        }

        .permission-select-wrapper select option {
            padding: 8px 12px;
        }

        .child-connector {
            opacity: 0.6;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.04);
        }

        /* Responsive improvements */
        @media (max-width: 768px) {

            .table th,
            .table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.9rem;
            }

            .card-title {
                font-size: 1.1rem;
            }

            .btn-group .btn {
                font-size: 0.8rem;
            }
        }

        /* Animation for select dropdown */
        .form-select {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E");
        }

        .table-dark th {
            background: linear-gradient(135deg, #343a40 0%, #495057 100%);
        }
    </style>
@endsection
@section('content')
    <div class = "page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('kelola-divisi.index') }}">Divisi</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
            <div>
                <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
            </div>
        </div>
        @livewire('form.divisi-form', [
            'id' => null,
        ])
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
@endsection
