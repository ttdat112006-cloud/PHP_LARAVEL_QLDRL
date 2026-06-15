<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QLĐRL') — Quản lý Điểm Rèn Luyện</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #4f46e5;
            --secondary: #7c3aed;
            --success:   #059669;
            --warning:   #d97706;
            --danger:    #dc2626;
            --surface:   #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; background: var(--surface); }
        .main-sidebar { background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%) !important; }
        .main-sidebar .brand-link { background: rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
        .main-sidebar .nav-sidebar .nav-link { color: rgba(255,255,255,0.75) !important; transition: all 0.2s; border-radius: 8px; margin: 2px 8px; }
        .main-sidebar .nav-sidebar .nav-link:hover,
        .main-sidebar .nav-sidebar .nav-link.active { background: rgba(255,255,255,0.15) !important; color: #fff !important; }
        .main-sidebar .nav-sidebar .nav-link i { color: rgba(255,255,255,0.6) !important; }
        .main-sidebar .nav-sidebar .nav-link.active i { color: #a5b4fc !important; }
        .nav-sidebar .nav-treeview { background: rgba(0,0,0,0.2); border-radius: 8px; margin: 0 8px; }
        .main-header { background: #fff; border-bottom: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .main-header .navbar-brand { font-weight: 700; color: var(--primary) !important; font-size: 1.1rem; }
        .content-wrapper { background: #f1f5f9; }
        .content-header h1 { font-weight: 700; color: #1e293b; font-size: 1.5rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; font-weight: 600; border-radius: 12px 12px 0 0 !important; }
        .info-box { border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: none; }
        .btn { border-radius: 8px; font-weight: 500; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #4338ca; border-color: #4338ca; }
        .table thead th { background: #f8fafc; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; border-bottom: 2px solid #e2e8f0; }
        .badge { border-radius: 6px; font-weight: 500; padding: 4px 8px; }
        .sidebar-user-panel .image img { border: 3px solid rgba(255,255,255,0.3); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .content { animation: fadeIn 0.3s ease; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- NAVBAR --}}
    <nav class="main-header navbar navbar-expand navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="28" height="28" alt="">
                    <span class="d-none d-md-inline">{{ auth()->user()->ho_ten }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->role?->ten_role }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Đăng xuất</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                    @yield('page-actions')
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <footer class="main-footer text-muted small">
        <strong>QLĐRL</strong> &copy; {{ date('Y') }} Quản lý Điểm Rèn Luyện Sinh Viên.
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>
