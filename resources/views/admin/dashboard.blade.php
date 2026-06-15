@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Hệ thống Quản Trị Viên (Admin)')

@section('content')
<!-- Top stats cards -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['tong_sinh_vien'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Sinh viên hệ thống</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('admin.users') }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Quản lý tài khoản <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['tong_co_van'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Cố vấn học tập</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <a href="{{ route('admin.co_van') }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Quản lý cố vấn <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['tong_lop'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Lớp hành chính</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ route('admin.lop') }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Chi tiết các lớp <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-purple border-0 shadow-sm mb-4 text-white" style="border-radius: 12px; overflow: hidden; background-color: var(--secondary) !important;">
            <div class="inner p-3">
                <h3>{{ $stats['tong_clb'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Câu lạc bộ</p>
            </div>
            <div class="icon">
                <i class="fas fa-star text-white" style="opacity: 0.15;"></i>
            </div>
            <a href="{{ route('admin.clb') }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Xem CLB <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Lower grid: status and log -->
<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-list-check text-primary me-2"></i>Trạng thái hoạt động</h5>
            </div>
            <div class="card-body pt-0">
                <div class="list-group list-group-flush small">
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary"><i class="fas fa-calendar-check me-2 text-success"></i>Đợt đang mở:</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">{{ $stats['dot_dang_mo'] }} đợt</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary"><i class="fas fa-file-signature me-2 text-warning"></i>Phiếu chờ duyệt (CV):</span>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle fw-bold">{{ $stats['phieu_cho_duyet'] }} phiếu</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary"><i class="fas fa-paperclip me-2 text-info"></i>Minh chứng chờ duyệt (CTSV):</span>
                        <span class="badge bg-info-subtle text-info border border-info-subtle fw-bold">{{ $stats['mc_cho_duyet'] }} tệp</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary"><i class="fas fa-gavel me-2 text-danger"></i>Khiếu nại chờ giải quyết:</span>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold">{{ $stats['kn_cho_xu_ly'] }} yêu cầu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Audit Trail Log -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history text-secondary me-2"></i>Nhật ký hệ thống gần đây</h5>
                <a href="{{ route('admin.nhat_ky') }}" class="btn btn-xs btn-outline-secondary">Tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                        <thead>
                            <tr class="table-light">
                                <th class="ps-4">Tài khoản</th>
                                <th>Hành động</th>
                                <th>Mô tả</th>
                                <th>IP</th>
                                <th class="pe-4">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td class="ps-4 fw-semibold text-secondary">{{ $log->user->username ?? 'Hệ thống' }}</td>
                                    <td>
                                        <span class="badge {{ $log->hanh_dong === 'LOGIN' ? 'bg-success' : ($log->hanh_dong === 'CREATE' ? 'bg-primary' : 'bg-secondary') }}">
                                            {{ $log->hanh_dong }}
                                        </span>
                                    </td>
                                    <td class="text-wrap" style="max-width: 250px;">{{ $log->mo_ta }}</td>
                                    <td class="font-monospace text-muted">{{ $log->ip_address }}</td>
                                    <td class="pe-4 text-muted">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Chưa có nhật ký hoạt động nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
