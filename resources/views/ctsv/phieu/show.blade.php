@extends('layouts.app')

@section('title', 'Chi tiết Phiếu Điểm')
@section('page-title', 'Chi tiết Phiếu đánh giá')

@section('content')
<div class="row">
    <!-- Student and Status Info Card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-user-circle text-primary me-2"></i>Thông tin sinh viên</h5>
            </div>
            <div class="card-body pt-0">
                <div class="text-center mb-4">
                    <img src="{{ $phieu->sinhVien->user->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5($phieu->sinhVien->user->email ?? '') . '?d=mp&s=150' }}" class="rounded-circle img-thumbnail mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h5 class="fw-bold mb-1">{{ $phieu->sinhVien->ho_ten }}</h5>
                    <p class="text-muted small mb-0">MSSV: {{ $phieu->sinhVien->ma_sinh_vien }}</p>
                </div>

                <div class="list-group list-group-flush small">
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary">Lớp:</span>
                        <span class="fw-bold text-dark">{{ $phieu->sinhVien->lop->ma_lop ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary">Khoa:</span>
                        <span class="fw-bold text-dark">{{ $phieu->sinhVien->lop->khoa->ten_khoa ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary">Đợt đánh giá:</span>
                        <span class="fw-semibold text-dark">{{ $phieu->dot->ten_dot }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary">Trạng thái phiếu:</span>
                        <span>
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
                        </span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5 align-items-center">
                        <span class="text-secondary">Tổng điểm tự chấm:</span>
                        <span class="badge bg-light text-dark border fw-bold fs-6">{{ $phieu->tong_diem_sinh_vien ?? 0 }}đ</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5 align-items-center">
                        <span class="text-secondary">Tổng điểm Cố vấn:</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold fs-6">{{ $phieu->tong_diem_co_van ?? 0 }}đ</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5 align-items-center">
                        <span class="text-secondary">Tổng điểm chốt:</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold fs-6">{{ $phieu->tong_diem_cuoi ?? 0 }}đ</span>
                    </div>
                </div>

                <!-- Approval Form -->
                @if($phieu->trang_thai === 'CV đã duyệt')
                    <div class="mt-4 pt-3 border-top">
                        <form action="{{ route('ctsv.phieu.duyet', $phieu->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Ghi chú duyệt CTSV</label>
                                <textarea name="ghi_chu_ctsv" class="form-control" rows="3" placeholder="Nhập ghi chú hoặc ý kiến phê duyệt..."></textarea>
                            </div>
                            <button type="button" class="btn btn-outline-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#ctsvReturnModal">Trả về cố vấn</button>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">
                                <i class="fas fa-check-double me-2"></i>Duyệt & Chốt điểm
                            </button>
                        </form>
                    </div>
                @endif
                <div class="mt-4 pt-3 border-top">
                    @if(!$phieu->da_khoa)
                        <form action="{{ route('ctsv.phieu.khoa', $phieu->id) }}" method="POST">
                            @csrf
                            <input type="text" name="ly_do" class="form-control mb-2" placeholder="Ly do khoa ket qua">
                            <button class="btn btn-dark w-100" type="submit">Khoa ket qua</button>
                        </form>
                    @else
                        <form action="{{ route('ctsv.phieu.mo_khoa', $phieu->id) }}" method="POST">
                            @csrf
                            <input type="text" name="ly_do" class="form-control mb-2" required placeholder="Ly do mo khoa">
                            <button class="btn btn-outline-danger w-100" type="submit">Mo khoa dac biet</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Evidence attachment list -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-paperclip text-secondary me-2"></i>Tập tin minh chứng</h5>
            </div>
            <div class="card-body pt-0">
                @forelse($phieu->minhChungs as $mc)
                    <div class="p-3 bg-light rounded-3 mb-2 border">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="fw-bold small text-secondary">Mã TC: {{ $mc->tieuChi->ma_tieu_chi ?? 'N/A' }}</span>
                            <span class="badge {{ $mc->trang_thai == 'Hợp lệ' ? 'bg-success' : ($mc->trang_thai == 'Không hợp lệ' ? 'bg-danger' : 'bg-warning') }} small">{{ $mc->trang_thai }}</span>
                        </div>
                        <p class="small text-dark mb-2">{{ Str::limit($mc->mo_ta, 80) }}</p>
                        <a href="{{ asset($mc->file_minh_chung) }}" target="_blank" class="btn btn-xs btn-outline-primary d-inline-flex align-items-center">
                            <i class="fas fa-external-link-alt me-1"></i>Xem minh chứng
                        </a>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted small">Không có minh chứng đính kèm.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Evaluation Sheet Criteria Breakdown -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-list-ol text-primary me-2"></i>Chi tiết thang điểm rèn luyện</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" style="font-size: 0.9rem;">
                        <thead>
                            <tr class="table-light">
                                <th class="ps-4" style="width: 10%;">Tiêu chí</th>
                                <th style="width: 50%;">Nội dung tiêu chí</th>
                                <th class="text-center" style="width: 10%;">Tối đa</th>
                                <th class="text-center" style="width: 10%;">SV Chấm</th>
                                <th class="text-center" style="width: 10%;">CV Chấm</th>
                                <th class="text-center pe-4" style="width: 10%;">Chốt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $currentBoTieuChi = null;
                            @endphp
                            @forelse($phieu->chiTiets as $ct)
                                @if($ct->tieuChi && $ct->tieuChi->boTieuChi && $currentBoTieuChi !== $ct->tieuChi->boTieuChi->id)
                                    @php
                                        $currentBoTieuChi = $ct->tieuChi->boTieuChi->id;
                                    @endphp
                                    <tr class="table-secondary border-0">
                                        <td colspan="6" class="ps-4 fw-bold text-dark py-2.5" style="font-size: 0.85rem; letter-spacing: 0.02em;">
                                            {{ $ct->tieuChi->boTieuChi->ma_bo_tieu_chi }} — {{ $ct->tieuChi->boTieuChi->ten_bo_tieu_chi }}
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td class="ps-4 font-monospace fw-bold text-secondary">{{ $ct->tieuChi->ma_tieu_chi ?? '' }}</td>
                                    <td class="text-wrap">{{ $ct->tieuChi->ten_tieu_chi ?? '' }}</td>
                                    <td class="text-center fw-semibold text-muted">{{ $ct->tieuChi->diem_toida ?? 0 }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">{{ $ct->diem_sv ?? 0 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-primary border border-primary-subtle fw-semibold">{{ $ct->diem_cv ?? 0 }}</span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold fs-7">{{ $ct->diem_cuoi ?? 0 }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Chi tiết phiếu đánh giá chưa được khởi tạo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="ctsvReturnModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('ctsv.phieu.tra_ve', $phieu->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Trả phiếu về cố vấn</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label fw-bold">Lý do cần rà soát lại</label>
                <textarea name="ly_do_tra_ve" class="form-control mb-3" rows="4" required></textarea>
                <label class="form-label fw-bold">Hạn xử lý lại</label>
                <input type="datetime-local" name="han_bo_sung_phieu" class="form-control" required>
            </div>
            <div class="modal-footer"><button class="btn btn-danger">Xác nhận trả về</button></div>
        </form>
    </div>
</div>
@endsection
