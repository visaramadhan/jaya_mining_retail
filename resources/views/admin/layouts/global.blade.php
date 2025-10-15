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
    @livewireStyles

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
                    <!-- Static Menu Items -->
                    <div class="w-[200px] space-y-2 mb-4">
                        <!-- Utama Category -->
                        <div class="py-2">
                            <span class="font-medium text-[11px] text-[#7987a1]">UTAMA</span>
                        </div>

                        <!-- Dashboard -->
                        <div class="relative">
                            <a href="{{ route('dashboard.index') }}"
                               class="flex items-center gap-2 py-2 rounded hover:text-[#6571ff] {{ request()->getRequestUri() == '/dashboard' ? 'text-[#6571ff]' : 'text-[black]' }}">
                                <i data-feather="box" class="w-4 h-4"></i>
                                <span>Dashboard</span>
                            </a>
                        </div>

                        <!-- Statistik Category -->
                        <div class="py-2">
                            <span class="font-medium text-[11px] text-[#7987a1]">STATISTIK</span>
                        </div>

                        <!-- Statistik -->
                        <div class="relative">
                            <a href="{{ route('dashboard.statistik.index') }}"
                               class="flex items-center gap-2 py-2 rounded hover:text-[#6571ff] {{ request()->getRequestUri() == '/dashboard/statistik' ? 'text-[#6571ff]' : 'text-[#black]' }}">
                                <i data-feather="bar-chart" class="w-4 h-4"></i>
                                <span>Statistik</span>
                            </a>
                        </div>

                        @foreach ($menus as $menu)
                            <div class="relative" x-data="{ open: false }">
                                <div @click.away="open = false">
                                    <button @click="open = !open"
                                        class="w-full flex justify-between items-center py-1 font-medium text-[11px] text-[#7987a1] hover:text-[#6571ff] rounded-lg">
                                        <span>{{ strtoupper($menu->name) }}</span>
                                        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>

                                    <!-- Dropdown (Submenus) -->
                                    @if ($menu->children->isNotEmpty())
                                        <div x-show="open" class="bg-white ml-2 space-y-1">
                                            @foreach ($menu->children as $child)
                                                @if ($child->children->isNotEmpty())
                                                    <!-- 3rd Level Dropdown -->
                                                    <div x-data="{ openSub: false }">
                                                        <button @click="openSub = !openSub"
                                                            class="flex justify-between items-center w-full py-1 hover:text-[#6571ff] rounded">
                                                            <div class="flex items-center gap-2">
                                                                <i data-feather="{{$child->icon}}" class="w-4 h-4"></i>
                                                                <span>{{ $child->name }}</span>
                                                            </div>
                                                            <svg :class="{ 'rotate-180': openSub }" class="w-4 h-4 transition-transform"
                                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M19 9l-7 7-7-7"></path>
                                                            </svg>
                                                        </button>
                                                        <div x-show="openSub" class="ml-8 space-y-1">
                                                            @foreach ($child->children as $subchild)
                                                                @if($subchild->parameter)
                                                                <a href="{{ route($subchild->route, $subchild->parameter) }}"
                                                                    class="block py-1 rounded hover:text-[#6571ff]">{{ $subchild->name }}</a>

                                                                @else
                                                                <a href="{{ route($subchild->route) }}"
                                                                    class="block py-1 rounded hover:text-[#6571ff]">{{ $subchild->name }}</a>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @else
                                                    @if($child->parameter)
                                                        <a href="{{ route($child->route, $child->parameter) }}"
                                                            class="flex items-center gap-2 py-1 rounded hover:text-[#6571ff]">
                                                            <i data-feather="{{ $child->icon ?? 'user' }}" class="w-4 h-4"></i>
                                                            <span>{{ $child->name }}</span>
                                                        </a>
                                                    @else
                                                        <a href="{{ route($child->route) }}"
                                                            class="flex items-center gap-2 py-1 rounded hover:text-[#6571ff]">
                                                            <i data-feather="{{ $child->icon ?? 'user' }}" class="w-4 h-4"></i>
                                                            <span>{{ $child->name }}</span>
                                                        </a>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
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
                            <div class="dropdown-menu p-0" aria-labelledby="notificationDropdown">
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
                                                class="dropdown-item d-flex align-items-center py-2">
                                                <div class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3 btn-hapus-notifikasi"
                                                    data-id="{{ $notification->id }}">
                                                    <i class="icon-sm text-white" data-feather="calendar"></i>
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
                                        <button class="dropdown-item d-flex align-items-center py-2">
                                            <div
                                                class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                                <i class="icon-sm text-white" data-feather="gift"></i>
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
                            <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                                <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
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
                                <ul class="list-unstyled p-1">
                                    <li class="dropdown-item py-2">
                                        <a href="{{ route('profile.index') }}" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="user"></i>
                                            <span>Profile</span>
                                        </a>
                                    </li>
                                    <li class="dropdown-item py-2">
                                        <a href="#" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="edit"></i>
                                            <span>Pengajuan Tugas</span>
                                        </a>
                                    </li>
                                    <li class="dropdown-item py-2">
                                        <a href="#" class="text-body ms-0">
                                            <i class="me-2 icon-md" data-feather="list"></i>
                                            <span>Daftar Tugas</span>
                                        </a>
                                    </li>
                                    <li class="dropdown-item py-2">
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
                class="footer d-flex flex-column flex-md-row align-items-center justify-content-between px-4 py-3 border-top small">
                <p class="text-muted mb-1 mb-md-0">Copyright ©{{ date('Y') }} <a href="#"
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
        {{-- <script src="https://unpkg.com/alpinejs" defer></script> --}}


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
        @livewireScripts
        @yield('script')

</body>

</html>
