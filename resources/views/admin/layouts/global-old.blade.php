<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Bootstrap 5">
    <meta name="author" content="JSI">
    <meta name="keywords"
        content="bootstrap, bootstrap 5, bootstrap5, admin, dashboard, template, responsive, css, sass, html, front-end, ui kit, web">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @vite('resources/css/app.css')
    <title>{{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- End fonts -->

    <!-- core:css -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/core/core.css') }}">
    <!-- endinject -->

    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/flatpickr/flatpickr.min.css') }}">
    <!-- End plugin css for this page -->

    <!-- Plugin css for all page -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/sweetalert2/sweetalert2.min.css') }}">
    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <!-- End plugin css for all page -->

    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather-font/css/iconfont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/demo1/style.css') }}">
    <!-- End layout styles -->


    <style>
        .select2-container {
            width: 100% !important;
        }

        .table-responsive table th {
            /* overflow: hidden; this is what fixes the expansion */
            overflow: hidden;
            text-overflow: ellipsis;
            /*not supported in all browsers, but I accepted the tradeoff */
            white-space: normal;
        }

        .table-responsive table td {
            /* overflow: hidden; this is what fixes the expansion */
            /* overflow: hidden; */
            text-overflow: ellipsis;
            /*not supported in all browsers, but I accepted the tradeoff */
            white-space: normal;
        }

        .table-responsive table {
            table-layout: fixed
        }
    </style>

    @yield('style')

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />
</head>

<body>

    <div class="main-wrapper">

        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard.index') }}" class="sidebar-brand">
                    <img src="{{ asset('../assets/images/jaya-long.png') }}" width="90x" height="30px"
                        alt="">
                </a>
                <div class="sidebar-toggler not-active">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="sidebar-body">
                <ul class="nav">
                    <li class="nav-item nav-category">Utama</li>
                    <li class="nav-item {{ request()->getRequestUri() == '/dashboard' ? 'active' : '' }}">
                        <a href="{{ route('dashboard.index') }}" class="nav-link">
                            <i class="link-icon" data-feather="box"></i>
                            <span class="link-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item nav-category">Statistik</li>
                    <li class="nav-item {{ request()->getRequestUri() == '/dashboard/statistik' ? 'active' : '' }}">
                        <a href="{{ route('dashboard.statistik.index') }}" class="nav-link">
                            <i class="link-icon" data-feather="bar-chart"></i>
                            <span class="link-title">Statistik</span>
                        </a>
                    </li>

                    {{-- Pembelian Aset --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Wrapper untuk click.away -->
                        <div @click.away="openMain = false">
                            <!-- Button Utama -->
                            <button @click="openMain = !openMain"
                                class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                                <span>PEMBELIAN ASET</span>
                                <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Utama -->
                            <div x-show="openMain" class="bg-white space-y-2 z-50 w-[200px]">
                                <!-- Produk -->
                                <div x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full py-1 hover:text-[#6571ff] rounded">
                                        <div class="flex items-center gap-3">
                                            <i data-feather="archive" class="w-4 h-4"></i>
                                            <span>Produk</span>
                                        </div>
                                        <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div x-show="open" class="ml-8 space-y-1">
                                        <a href="{{ route('alat-produk.index') }}" class="block py-1 rounded">Alat</a>
                                        <a href="{{ route('brand-produk.index') }}"
                                            class="block py-1 rounded">Brand</a>
                                        <a href="{{ route('tipe-produk.index') }}" class="block py-1 rounded">Tipe</a>
                                        <a href="{{ route('produk.index') }}" class="block py-1 rounded">Produk</a>
                                    </div>
                                </div>

                                <!-- Aksesoris -->
                                <div x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full py-1 hover:text-[#6571ff] rounded">
                                        <div class="flex items-center gap-3">
                                            <i data-feather="feather" class="w-4 h-4"></i>
                                            <span>Aksesoris</span>
                                        </div>
                                        <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div x-show="open" class="ml-8 space-y-1">
                                        <a href="{{ route('sku-aksesoris.index') }}" class="block py-1 rounded">SKU
                                            Aksesoris</a>
                                        <a href="{{ route('stok-aksesoris.index') }}" class="block py-1 rounded">Stok
                                            Aksesoris</a>
                                    </div>
                                </div>

                                <!-- Log -->
                                <div class="flex items-center gap-3 hover:text-[#6571ff]">
                                    <i data-feather="file-text" class="w-4 h-4"></i>
                                    <a href="{{ route('log-aset.index') }}">Log Aset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Customer --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>CUSTOMER</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Kelola -->
                            <a href="{{ route('customer.index') }}">
                                <div
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="user" class="w-4 h-4"></i>
                                        <span>Customer</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    {{-- Purchasing Order --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>PURCHASING ORDER</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Pemabayaran -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="file" class="w-4 h-4"></i>
                                        <span>Purchasing Order</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('vendor.index') }}" class="block py-1 rounded">Vendor</a>
                                    <a href="{{ route('purchasing-order.index') }}"
                                        class="block py-1 rounded">Purchasing Order</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Dokumen --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>DOKUMEN</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Pemabayaran -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="file" class="w-4 h-4"></i>
                                        <span>Dokumen</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('kategori-dokumen.index') }}"
                                        class="block py-1 rounded">Kategori Dokumen</a>
                                    <a href="{{ route('upload-dokumen.index') }}" class="block py-1 rounded">Upload
                                        Dokumen</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Penawaran --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>PENAWARAN</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Pemabayaran -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="tag" class="w-4 h-4"></i>
                                        <span>Penawaran</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('penawaran.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Penawaran Perusahaan</a>
                                    <a href="{{ route('penawaran.index', 'toko') }}"
                                        class="block py-1 rounded">Penawaran Toko</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Layanan Perusahaan --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>LAYANAN PERUSAHAAN</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class=" bg-white space-y-2 z-50 w-[200px]">

                            <!-- Sewa -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 hover:text-[#6571ff] rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="truck" class="w-4 h-4"></i>
                                        <span>Sewa</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('sewa.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('sewa.pengembalian.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Pengembalian</a>
                                    <a href="{{ route('sewa.reminder-pengembalian.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Reminder Pengembalian</a>
                                </div>
                            </div>
                            <!-- Jual -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 hover:text-[#6571ff] rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="dollar-sign" class="w-4 h-4"></i>
                                        <span>Jual</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('jual.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                </div>
                            </div>
                            <!-- Jasa -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 hover:text-[#6571ff] rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="book" class="w-4 h-4"></i>
                                        <span>Jasa</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('jasa.kategori-jasa.index') }}"
                                        class="block py-1 rounded">Kategori Jasa</a>
                                    <a href="{{ route('jasa.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('jasa.surat-tugas.index') }}" class="block py-1 rounded">Surat
                                        Tugas</a>
                                </div>
                            </div>
                            <!-- Service dan Kalibrasi -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 hover:text-[#6571ff] rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="briefcase" class="w-4 h-4"></i>
                                        <span>Service dan Kalibrasi</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('service-kalibrasi.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('service-kalibrasi.barang-service.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Service</a>
                                    <a href="{{ route('service-kalibrasi.barang-kalibrasi.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Kalibrasi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Layanan Toko --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>LAYANAN TOKO</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Sewa -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="truck" class="w-4 h-4"></i>
                                        <span>Sewa</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('sewa.index', 'toko') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('sewa.pengembalian.index', 'toko') }}"
                                        class="block py-1 rounded">Pengembalian</a>
                                    <a href="{{ route('sewa.reminder-pengembalian.index', 'toko') }}"
                                        class="block py-1 rounded">Reminder Pengembalian</a>
                                </div>
                            </div>
                            <!-- Jual -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 rounded hover:text-[#6571ff]">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="dollar-sign" class="w-4 h-4"></i>
                                        <span>Jual</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('jual.index', 'toko') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                </div>
                            </div>
                            <!-- Jasa -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 rounded hover:text-[#6571ff]">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="book" class="w-4 h-4"></i>
                                        <span>Jasa</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('jasa.kategori-jasa.index') }}"
                                        class="block py-1 rounded">Kategori Jasa</a>
                                    <a href="{{ route('jasa.index', 'toko') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('jasa.surat-tugas.index') }}" class="block py-1 rounded">Surat
                                        Tugas</a>
                                </div>
                            </div>
                            <!-- Service dan Kalibrasi -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 rounded hover:text-[#6571ff]">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="briefcase" class="w-4 h-4"></i>
                                        <span>Service dan Kalibrasi</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('service-kalibrasi.index', 'toko') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('service-kalibrasi.barang-service.index', 'toko') }}"
                                        class="block py-1 rounded">Service</a>
                                    <a href="{{ route('service-kalibrasi.barang-kalibrasi.index', 'toko') }}"
                                        class="block py-1 rounded">Kalibrasi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Layanan Mitra --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>LAYANAN MITRA</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Sewa -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="truck" class="w-4 h-4"></i>
                                        <span>Sewa</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('sewa.index', 'mitra') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('sewa.pengembalian.index', 'mitra') }}"
                                        class="block py-1 rounded">Pengembalian</a>
                                    <a href="{{ route('sewa.reminder-pengembalian.index', 'mitra') }}"
                                        class="block py-1 rounded">Reminder Pengembalian</a>
                                </div>
                            </div>
                            <!-- Jual -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 rounded hover:text-[#6571ff]">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="dollar-sign" class="w-4 h-4"></i>
                                        <span>Jual</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('jual.index', 'mitra') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                </div>
                            </div>
                            <!-- Jasa -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 rounded hover:text-[#6571ff]">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="book" class="w-4 h-4"></i>
                                        <span>Jasa</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('jasa.kategori-jasa.index') }}"
                                        class="block py-1 rounded">Kategori Jasa</a>
                                    <a href="{{ route('jasa.index', 'mitra') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('jasa.surat-tugas.index') }}" class="block py-1 rounded">Surat
                                        Tugas</a>
                                </div>
                            </div>
                            <!-- Service dan Kalibrasi -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full py-1 rounded hover:text-[#6571ff]">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="briefcase" class="w-4 h-4"></i>
                                        <span>Service dan Kalibrasi</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('service-kalibrasi.index', 'mitra') }}"
                                        class="block py-1 rounded">Transaksi</a>
                                    <a href="{{ route('service-kalibrasi.barang-service.index', 'mitra') }}"
                                        class="block py-1 rounded">Service</a>
                                    <a href="{{ route('service-kalibrasi.barang-kalibrasi.index', 'mitra') }}"
                                        class="block py-1 rounded">Kalibrasi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Pengiriman --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>PENGIRIMAN</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Sewa -->
                            <div class="flex items-center gap-3 hover:text-[#6571ff]">
                                <i data-feather="truck" class="w-4 h-4"></i>
                                <a href="{{ route('pengiriman.sewa.index') }}">Sewa</a>
                            </div>
                            <!-- Jual -->
                            <div class="flex items-center gap-3 hover:text-[#6571ff]">
                                <i data-feather="dollar-sign" class="w-4 h-4"></i>
                                <a href="{{ route('pengiriman.jual.index') }}">Jual</a>
                            </div>
                            <!-- Jasa -->
                            <div class="flex items-center gap-3 hover:text-[#6571ff]">
                                <i data-feather="book" class="w-4 h-4"></i>
                                <a href="{{ route('pengiriman.jasa.index') }}">Jasa</a>
                            </div>
                            <!-- Service dan Kalibrasi -->
                            <div class="flex items-center gap-3 hover:text-[#6571ff]">
                                <i data-feather="briefcase" class="w-4 h-4"></i>
                                <a href="{{ route('pengiriman.service-kalibrasi.index') }}">Service Kalibrasi</a>
                            </div>
                        </div>
                    </div>
                    {{-- Pembayaran --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>PEMBAYARAN</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Pemabayaran -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="credit-card" class="w-4 h-4"></i>
                                        <span>Pembayaran</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('pembayaran.index', 'perusahaan') }}"
                                        class="block py-1 rounded">Pembayaran Perusahaan</a>
                                    <a href="{{ route('pembayaran.index', 'toko') }}"
                                        class="block py-1 rounded">Pembayaran Toko</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Surat Perjanjian --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>SURAT PERJANJIAN</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Surat Perjanjian -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="file-text" class="w-4 h-4"></i>
                                        <span>Surat Perjanjian</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('surat-perjanjian.index') }}"
                                        class="block py-1 rounded">Sewa</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Reimburse --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>REIMBURSE</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Pemabayaran -->
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="file" class="w-4 h-4"></i>
                                        <span>Reimburse</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" class="ml-8 space-y-1">
                                    <a href="{{ route('request-reimburse.index') }}"
                                        class="block py-1 rounded">Request Reimburse</a>
                                    <a href="{{ route('daftar-reimburse.index') }}" class="block py-1 rounded">Daftar
                                        Reimburse</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Kelola user --}}
                    <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>USERS</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Kelola -->
                            <a href="{{ route('kelola-user.index') }}">
                                <div
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="users" class="w-4 h-4"></i>
                                        <span>Kelola User</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- Kelola role --}}
                    {{-- <div class="relative w-[200px]" x-data="{ openMain: false }">
                        <!-- Button Utama -->
                        <button @click="openMain = !openMain"
                            class="w-full flex justify-between tracking-wide items-center py-2 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                            <span>ROLE</span>
                            <svg :class="{ 'rotate-180': openMain }" class="w-5 h-5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Utama -->
                        <div x-show="openMain" @click.away="openMain = false"
                            class="bg-white space-y-2 z-50 w-[200px]">
                            <!-- Kelola -->
                            <a href="{{ route('kelola-role.index') }}">
                                <div
                                    class="flex items-center justify-between w-full hover:text-[#6571ff] py-1 rounded">
                                    <div class="flex items-center gap-3">
                                        <i data-feather="paperclip" class="w-4 h-4"></i>
                                        <span>Kelola Role</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div> --}}
                </ul>
            </div>
        </nav>
        <!-- partial -->

        <div class="page-wrapper">
            <!-- partial:partials/_navbar.html -->
            <nav class="navbar">
                <a href="#" class="sidebar-toggler">
                    <i data-feather="menu"></i>
                </a>
                <div class="navbar-content">
                    <ul class="navbar-nav">
                        {{-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mt-1 flag-icon flag-icon-id" title="id"></i> <span
                                    class="ms-1 me-1 d-none d-md-inline-block">Indonesia</span>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="languageDropdown">
                                <a href="javascript:;" class="py-2 dropdown-item"><i class="flag-icon flag-icon-us"
                                        title="us" id="us"></i> <span class="ms-1"> English </span></a>

                            </div>
                        </li> --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown"
                                role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i data-feather="bell"></i>
                                @if (count($notifications) > 0)
                                    <div class="indicator">
                                        <div class="circle"></div>
                                    </div>
                                @endif
                            </a>
                            <div class="p-0 dropdown-menu" aria-labelledby="notificationDropdown">
                                @if (count($notifications) > 0)
                                    <div
                                        class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                                        <p>{{ count($notifications) }} Notifikasi Baru!</p>
                                        <form action="{{ route('notifikasi.mark_all_as_read') }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-text text-muted">Hapus
                                                Semua</button>
                                            {{-- <a  class="text-muted btn-hapus">Hapus Semua</a> --}}
                                        </form>
                                    </div>
                                @endif
                                <div class="p-1">
                                    @forelse($notifications as $notification)
                                        <form action="{{ route('notifikasi.mark_as_read', $notification->id) }}"
                                            method="post">
                                            @csrf
                                            <button type="submit"
                                                class="py-2 dropdown-item d-flex align-items-center">
                                                <div class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3 btn-hapus-notifikasi"
                                                    data-id="{{ $notification->id }}">
                                                    <i class="text-white icon-sm" data-feather="calendar"></i>
                                                </div>
                                                <div class="flex-grow-1 me-2">
                                                    <p>Sewa {{ $notification->data['status_pkp'] }} -
                                                        {{ $notification->data['no_transaksi'] }} -
                                                        {{ $notification->data['nama_customer'] }} <br>
                                                        Selesai pada tanggal
                                                        {{ $notification->data['tgl_selesai_sewa'] }}
                                                    </p>
                                                    <p class="tx-12 text-muted">Klik untuk hapus</p>
                                                </div>
                                            </button>
                                        </form>
                                    @empty
                                        <button class="py-2 dropdown-item d-flex align-items-center">
                                            <div
                                                class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                                <i class="text-white icon-sm" data-feather="gift"></i>
                                            </div>
                                            <div class="flex-grow-1 me-2">
                                                <p>Belum ada notifikasi</p>
                                                {{-- <p class="tx-12 text-muted">30 min ago</p> --}}
                                            </div>
                                        </button>
                                    @endforelse
                                </div>
                                {{-- <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                                    <a href="javascript:;">View all</a>
                                </div> --}}
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="wd-30 ht-30 rounded-circle" src="{{ asset('assets/images/profil.png') }}"
                                    alt="profile">
                            </a>
                            <div class="p-0 dropdown-menu" aria-labelledby="profileDropdown">
                                <div class="px-5 py-3 d-flex flex-column align-items-center border-bottom">
                                    <div class="mb-3">
                                        <img class="wd-80 ht-80 rounded-circle"
                                            src="{{ asset('assets/images/profil.png') }}" alt="">
                                    </div>
                                    <div class="text-center">
                                        <p class="tx-16 fw-bolder">{{ Auth::user()->name }}
                                        </p>
                                        <p class="tx-12 text-muted"> {{ Auth::user()->email }} </p>
                                    </div>
                                </div>
                                <ul class="p-1 list-unstyled">
                                    <li class="py-2 dropdown-item">
                                        <a href="{{ route('profile.index') }}" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="user"></i>
                                            <span>Profile</span>
                                        </a>
                                    </li>
                                    <li class="py-2 dropdown-item">
                                        <a href="#" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="edit"></i>
                                            <span>Pengajuan Tugas</span>
                                        </a>
                                    </li>
                                    <li class="py-2 dropdown-item">
                                        <a href="#" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="list"></i>
                                            <span>Daftar Tugas</span>
                                        </a>
                                    </li>
                                    <li class="py-2 dropdown-item">
                                        <a href="{{ route('logout') }}" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="log-out"></i>
                                            <span>Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                    </ul>
                </div>
            </nav>
            <!-- partial -->
            @yield('content')
            <footer
                class="px-4 py-3 footer d-flex flex-column flex-md-row align-items-center justify-content-between border-top small">
                <p class="mb-1 text-muted mb-md-0">Copyright ©{{ date('Y') }} <a href="#"
                        target="_blank">Jaya Survey
                        Indonesia</a>. </p>
            </footer>
        </div>
        <!-- core:js -->
        <script src="{{ asset('assets/vendors/core/core.js') }}"></script>
        <!-- endinject -->

        <!-- Plugin js for this page -->
        <script src="{{ asset('assets/vendors/flatpickr/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
        <!-- End plugin js for this page -->

        <!-- Plugin js for all page -->
        <script src="{{ asset('assets/vendors/datatables.net/jquery.dataTables.js') }}"></script>
        <script src="{{ asset('assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js') }}"></script>
        <script src="{{ asset('assets/vendors/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/vendors/autonumeric/autonumeric.js') }}"></script>
        <!-- End plugin js for all page -->

        <!-- inject:js -->
        <script src="{{ asset('assets/vendors/feather-icons/feather.min.js') }}"></script>
        <script src="{{ asset('assets/js/template.js') }}"></script>
        <!-- endinject -->

        <!-- Custom js for this page -->
        <script src="{{ asset('assets/js/dashboard-light.js') }}"></script>
        <!-- End custom js for this page -->
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        </script>

        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://unpkg.com/alpinejs" defer></script>


        <script>
            $(document).on('click', '.btn-hapus-notifikasi', function(e) {
                e.preventDefault();
                // var id = $(this).data('id');
                $.ajax({
                    url: "{{ route('notifikasi.mark_all_as_read') }}",
                    method: "POST",
                    success: function(data) {
                        location.reload();
                    }
                })
            })
        </script>
        @yield('script')

</body>

</html>
