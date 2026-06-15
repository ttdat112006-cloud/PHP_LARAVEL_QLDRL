@extends('layouts.app')

@section('title', 'Cố vấn Dashboard')
@section('page-title', 'Phân hệ Cố vấn học tập')

@section('content')
<div class="row">
    <!-- Stat boxes -->
    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning border-0 shadow-sm text-dark" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3 class="text-dark">{{ $stats['da_nop'] }}</h3>
                <p class="mb-0 fw-semibold text-dark-50">Phiếu chờ cố vấn duyệt</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock text-dark" style="opacity: 0.15;"></i>
            </div>
            <div class="small-box-footer bg-dark bg-opacity-10 text-dark py-2 text-center small">
                Yêu cầu cần xử lý gấp
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-success border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['da_duyet'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Phiếu cố vấn đã duyệt</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="small-box-footer bg-dark bg-opacity-10 text-white py-2 text-center small">
                Đã chuyển lên cấp CTSV
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-info border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['cho_duyet'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Tổng số phiếu liên quan</p>
            </div>
            <div class="icon">
                <i class="fas fa-folder"></i>
            </div>
            <div class="small-box-footer bg-dark bg-opacity-10 text-white py-2 text-center small">
                Tất cả các lớp phụ trách
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-users text-primary me-2"></i>Danh sách Phiếu điểm rèn luyện của Lớp</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead>
                    <tr>
                        <th class="ps-4">Mã số SV</th>
                        <th>Họ và tên</th>
                        <th>Lớp hành chính</th>
                        <th>Đợt đánh giá</th>
                        <th>Tổng điểm SV / CV</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sheets as $phieu)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $phieu->sinhVien->ma_sinh_vien ?? 'N/A' }}</td>
                            <td class="fw-semibold text-secondary">{{ $phieu->sinhVien->ho_ten ?? 'N/A' }}</td>
                            <td>{{ $phieu->sinhVien->lop->ma_lop ?? 'N/A' }}</td>
                            <td>{{ $phieu->dot->ten_dot ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $phieu->tong_diem_sv ?? 0 }}đ</span>
                                <span class="text-muted">/</span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">{{ $phieu->tong_diem_cv ?? 0 }}đ</span>
                            </td>
                            <td>
                                @if($phieu->trang_thai === 'Chưa nộp')
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Chưa nộp</span>
                                @elseif($phieu->trang_thai === 'Đã nộp')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">Đã nộp</span>
                                @elseif($phieu->trang_thai === 'CV đã duyệt')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">CV đã duyệt</span>
                                @elseif($phieu->trang_thai === 'CTSV đã duyệt')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">CTSV đã duyệt</span>
                                @else
                                    <span class="badge bg-dark-subtle text-dark border border-dark-subtle">Đã khóa</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($phieu->trang_thai === 'Đã nộp')
                                    <a href="{{ route('advisor.phieu.show', $phieu->id) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-gavel me-1"></i> Duyệt phiếu
                                    </a>
                                @else
                                    <a href="{{ route('advisor.phieu.show', $phieu->id) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye me-1"></i> Chi tiết
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Không tìm thấy phiếu nào cần duyệt.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $sheets->links('pagination::bootstrap-5') }}
</div>
@endsection
