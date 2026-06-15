@extends('layouts.app')

@section('title', 'Quản lý Phiếu Điểm')
@section('page-title', 'Danh sách Phiếu đánh giá')

@section('content')
<!-- Filter bar -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('ctsv.phieu') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label text-secondary small fw-bold">Tìm kiếm sinh viên</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tên hoặc Mã số sinh viên..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label text-secondary small fw-bold">Lọc theo Đợt đánh giá</label>
                <select name="dot_id" class="form-select">
                    <option value="">Tất cả các đợt</option>
                    @foreach($dots as $dot)
                        <option value="{{ $dot->id }}" {{ request('dot_id') == $dot->id ? 'selected' : '' }}>{{ $dot->ten_dot }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-secondary small fw-bold">Lọc theo Trạng thái</label>
                <select name="trang_thai" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('trang_thai') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="w-100 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-filter me-2"></i>Lọc
                    </button>
                    <a href="{{ route('ctsv.phieu') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- List table -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã số SV</th>
                        <th>Họ và tên</th>
                        <th>Lớp</th>
                        <th>Đợt đánh giá</th>
                        <th>Điểm Tự chấm / CV / Chốt</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phieus as $phieu)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $phieu->sinhVien->ma_sinh_vien }}</td>
                            <td>
                                <span class="fw-semibold text-secondary">{{ $phieu->sinhVien->ho_ten }}</span>
                            </td>
                            <td>{{ $phieu->sinhVien->lop->ma_lop ?? 'Không có' }}</td>
                            <td class="small">{{ $phieu->dot->ten_dot }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-1 small text-muted">
                                    <span class="badge bg-light text-dark border">{{ $phieu->tong_diem_sinh_vien ?? 0 }}</span>
                                    <span>/</span>
                                    <span class="badge bg-light text-primary border border-primary-subtle">{{ $phieu->tong_diem_co_van ?? 0 }}</span>
                                    <span>/</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">{{ $phieu->tong_diem_cuoi ?? 0 }}</span>
                                </div>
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
                                <a href="{{ route('ctsv.phieu.show', $phieu->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>Chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fs-2 mb-3"></i>
                                <p class="mb-0">Không tìm thấy phiếu rèn luyện nào phù hợp.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $phieus->links('pagination::bootstrap-5') }}
</div>
@endsection
