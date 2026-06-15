@extends('layouts.app')

@section('title', 'Dashboard CTSV')
@section('page-title', 'Phòng Công tác Sinh viên (CTSV)')

@section('content')
<div class="row">
    <!-- Stat Cards -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['tong_phieu'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Tổng phiếu đánh giá</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <a href="{{ route('ctsv.phieu') }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Xem chi tiết <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning border-0 shadow-sm text-dark" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3 class="text-dark">{{ $stats['cho_ctsv_duyet'] }}</h3>
                <p class="mb-0 fw-semibold text-dark-50">Chờ CTSV duyệt</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock text-dark" style="opacity: 0.15;"></i>
            </div>
            <a href="{{ route('ctsv.phieu', ['trang_thai' => 'CV đã duyệt']) }}" class="small-box-footer bg-dark bg-opacity-10 text-dark py-2">
                Duyệt ngay <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['mc_cho_duyet'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Minh chứng chờ duyệt</p>
            </div>
            <div class="icon">
                <i class="fas fa-paperclip"></i>
            </div>
            <a href="{{ route('ctsv.mc', ['trang_thai' => 'Chờ duyệt']) }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Duyệt minh chứng <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="inner p-3">
                <h3>{{ $stats['kn_cho_xu_ly'] }}</h3>
                <p class="mb-0 fw-semibold text-white-50">Khiếu nại chờ xử lý</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <a href="{{ route('ctsv.kn', ['trang_thai' => 'Chờ xử lý']) }}" class="small-box-footer bg-dark bg-opacity-10 text-white py-2">
                Giải quyết <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Curent open assessment period info -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header d-flex align-items-center bg-white py-3 border-0">
                <i class="fas fa-info-circle text-primary me-2"></i>
                <h5 class="mb-0 fw-bold">Đợt đánh giá hiện tại</h5>
            </div>
            <div class="card-body p-4">
                @if($dotDangMo)
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6" style="border-radius: 8px;">
                            <i class="fas fa-lock-open me-2"></i>{{ $dotDangMo->trang_thai }}
                        </span>
                        <h4 class="ms-3 mb-0 fw-bold text-dark">{{ $dotDangMo->ten_dot }}</h4>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Thời gian bắt đầu</div>
                            <div class="fw-bold text-secondary">{{ \Carbon\Carbon::parse($dotDangMo->ngay_bat_dau)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Thời gian kết thúc</div>
                            <div class="fw-bold text-secondary">{{ \Carbon\Carbon::parse($dotDangMo->ngay_ket_thuc)->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="text-muted small">Quy tắc áp dụng</div>
                            <div class="fw-bold text-secondary">{{ $dotDangMo->quyTac->ten_quy_tac ?? 'Không có' }}</div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('ctsv.dot') }}" class="btn btn-primary px-4">
                            <i class="fas fa-cog me-2"></i>Quản lý Đợt
                        </a>
                        <form action="{{ route('ctsv.dot.toggle', $dotDangMo->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="hanh_dong" value="Dong">
                            <button type="submit" class="btn btn-outline-danger px-4" onclick="return confirm('Bạn có chắc chắn muốn đóng đợt đánh giá này không?')">
                                <i class="fas fa-lock me-2"></i>Đóng đợt
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-calendar-times fs-1 mb-3 text-secondary"></i>
                        <p class="mb-0">Hiện tại không có đợt đánh giá nào đang mở.</p>
                        <a href="{{ route('ctsv.dot') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-plus me-2"></i>Quản lý và Mở Đợt
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent assessment periods -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header d-flex align-items-center bg-white py-3 border-0">
                <i class="fas fa-history text-secondary me-2"></i>
                <h5 class="mb-0 fw-bold">Các đợt đánh giá gần đây</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tên đợt</th>
                                <th>Hạn chốt</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dotDanhGias as $dot)
                                <tr>
                                    <td class="ps-4 fw-semibold text-secondary">{{ $dot->ten_dot }}</td>
                                    <td>{{ \Carbon\Carbon::parse($dot->ngay_ket_thuc)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($dot->trang_thai === 'Đang mở')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Đang mở</span>
                                        @elseif($dot->trang_thai === 'Đã đóng')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Đã đóng</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Đã khóa</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Không có đợt đánh giá nào.</td>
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
