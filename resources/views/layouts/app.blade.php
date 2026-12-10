<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan') - E-Library Admin</title>

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- AdminLTE 3 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
        }
        .main-sidebar {
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%) !important;
        }
        .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        }
        .sidebar-dark-indigo .nav-sidebar > .nav-item > .nav-link {
            color: #e2e8f0;
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .sidebar-dark-indigo .nav-sidebar > .nav-item > .nav-link.active {
            background-color: #4f46e5 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            padding: 1rem 1.25rem;
        }
        .btn-indigo {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-indigo:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: #fff;
        }
        .btn-teal {
            background-color: #0d9488;
            border-color: #0d9488;
            color: #fff;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-teal:hover {
            background-color: #0f766e;
            border-color: #0f766e;
            color: #fff;
        }
        .table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
        }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0 shadow-sm">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link text-dark" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('buku.index') }}" class="nav-link font-weight-bold text-dark">
                    Sistem Perpustakaan Kampus
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-indigo elevation-4">
        <a href="{{ route('buku.index') }}" class="brand-link text-center py-3">
            <i class="fas fa-book-open text-warning mr-2"></i>
            <span class="brand-text font-weight-bold text-white">E-Library <span class="text-warning">Admin</span></span>
        </a>

        <div class="sidebar px-2">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-header text-uppercase text-xs text-light">Menu Utama</li>
                    <li class="nav-item">
                        <a href="{{ route('buku.index') }}" class="nav-link {{ request()->is('buku*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-swatchbook"></i>
                            <p>Manajemen Buku</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2 align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0 font-weight-bold text-dark">@yield('page-title', 'Manajemen Data Buku')</h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 10px;">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer border-top-0 text-sm text-muted">
        <strong>Sistem Manajemen Data Buku Perpustakaan By Mahesa Dziaulhaq</strong> &copy; 2026
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

@stack('scripts')
</body>
</html>