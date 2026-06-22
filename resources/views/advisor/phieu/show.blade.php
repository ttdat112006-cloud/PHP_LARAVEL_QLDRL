@extends('layouts.app')

@section('title', 'Duyệt phiếu ĐRL')
@section('page-title', 'Xem & Duyệt Phiếu Rèn Luyện')

@section('content')
<div class="row">
    <!-- Student profile & summary card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-user-circle text-primary me-2"></i>Thông tin Sinh viên</h5>
            </div>
            <div class="card-body pt-0">
                <div class="text-center mb-4">
                    <img src="{{ $phieu->sinhVien->user->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5($phieu->sinhVien->user->email ?? '') . '?d=mp&s=150' }}" class="rounded-circle img-thumbnail mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h5 class="fw-bold mb-1">{{ $phieu->sinhVien->ho_ten ?? 'N/A' }}</h5>
                    <p class="text-muted small mb-0">MSSV: {{ $phieu->sinhVien->ma_sinh_vien ?? 'N/A' }}</p>
                    <p class="text-muted small mb-0">Lớp: {{ $phieu->sinhVien->lop->ma_lop ?? 'N/A' }}</p>
                </div>

                <div class="list-group list-group-flush small mb-3">
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5">
                        <span class="text-secondary">Đợt đánh giá:</span>
                        <span class="fw-bold text-dark">{{ $phieu->dot->ten_dot }}</span>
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
                        <span class="text-secondary">Điểm tự chấm:</span>
                        <span class="badge bg-light text-dark border fw-bold">{{ $phieu->tong_diem_sv ?? 0 }}đ</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2.5 align-items-center">
                        <span class="text-secondary">Điểm Cố vấn duyệt:</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold fs-6">{{ $phieu->tong_diem_cv ?? 0 }}đ</span>
                    </div>
                </div>

                @if($canApprove)
                    <div class="alert alert-warning border-0 small mb-0" style="border-radius: 8px;">
                        <i class="fas fa-exclamation-triangle me-2"></i>Cố vấn hãy kiểm tra điểm tự chấm của sinh viên và nhập điểm duyệt cho từng tiêu chí ở bảng bên phải trước khi nhấn <strong>Duyệt phiếu</strong>.
                    </div>
                @endif
                @if($canBcsConfirm)
                <div class="mt-3">
                    <form action="{{ route('advisor.phieu.bcs', $phieu->id) }}" method="POST">
                        @csrf
                        <input type="text" name="ghi_chu" class="form-control mb-2" placeholder="Ghi chu xac nhan BCS">
                        <button class="btn btn-outline-primary w-100" type="submit">BCS xac nhan</button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <!-- Evidence attachments -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-paperclip text-secondary me-2"></i>Tập tin minh chứng kèm theo</h5>
            </div>
            <div class="card-body pt-0">
                @forelse($phieu->minhChungs as $mc)
                    <div class="p-3 bg-light rounded-3 mb-2 border">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="fw-bold small text-secondary">Mã TC: {{ $mc->tieuChi->ma_tc ?? 'N/A' }}</span>
                            <span class="badge {{ $mc->trang_thai == 'Hợp lệ' ? 'bg-success' : ($mc->trang_thai == 'Không hợp lệ' ? 'bg-danger' : 'bg-warning') }} small">{{ $mc->trang_thai }}</span>
                        </div>
                        <p class="small text-dark mb-2">{{ Str::limit($mc->mo_ta, 80) }}</p>
                        <a href="{{ asset($mc->file_minh_chung ?? $mc->duong_dan) }}" target="_blank" class="btn btn-xs btn-outline-primary d-inline-flex align-items-center">
                            <i class="fas fa-external-link-alt me-1"></i>Xem tệp minh chứng
                        </a>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted small">Không có tài liệu minh chứng nào đính kèm.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Criteria grading form -->
    <div class="col-md-8">
        <form action="{{ route('advisor.phieu.duyet', $phieu->id) }}" method="POST">
            @csrf
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-list-ol text-primary me-2"></i>Chi tiết Điểm tự đánh giá & Duyệt điểm</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="font-size: 0.9rem;">
                            <thead>
                                <tr class="table-light">
                                    <th class="ps-4" style="width: 12%;">Mã</th>
                                    <th style="width: 58%;">Nội dung tiêu chí</th>
                                    <th class="text-center" style="width: 15%;">Tối đa</th>
                                    <th class="text-center" style="width: 15%;">SV tự chấm</th>
                                    <th class="text-center pe-4" style="width: 15%;">CV duyệt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $currentBoTieuChi = null; @endphp
                                @forelse($phieu->chiTiets as $ct)
                                    @if($ct->tieuChi && $ct->tieuChi->boTieuChi && $currentBoTieuChi !== $ct->tieuChi->boTieuChi->id)
                                        @php $currentBoTieuChi = $ct->tieuChi->boTieuChi->id; @endphp
                                        <tr class="table-secondary border-0">
                                            <td colspan="5" class="ps-4 fw-bold text-dark py-2" style="font-size: 0.85rem;">
                                                {{ $ct->tieuChi->boTieuChi->ma_bo_tieu_chi }} — {{ $ct->tieuChi->boTieuChi->ten_bo_tieu_chi }}
                                            </td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <td class="ps-4 font-monospace fw-bold text-secondary">{{ $ct->tieuChi->ma_tc ?? '' }}</td>
                                        <td class="text-wrap">
                                            <div>{{ $ct->tieuChi->ten_tc ?? '' }}</div>
                                            @if($ct->tieuChi->loai === 'Minh chứng')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle small mt-1">Minh chứng</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-muted">{{ $ct->tieuChi->diem_toida ?? 10 }}đ</td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ $ct->diem_sv ?? 0 }}</span>
                                        </td>
                                        <td class="text-center pe-4">
                                            @if($canApprove)
                                                <input type="number" step="0.5" name="scores[{{ $ct->tc_id }}]" class="form-control text-center mx-auto" style="width: 70px;" value="{{ $ct->diem_sv ?? 0 }}" max="{{ $ct->tieuChi->diem_toida ?? 10 }}" min="0" required>
                                            @else
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold">{{ $ct->diem_cv ?? 0 }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Phiếu rèn luyện không có tiêu chí chi tiết.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($canApprove)
                <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Ghi chú hoặc Ý kiến của Cố vấn</label>
                            <textarea name="ghi_chu_cv" class="form-control" rows="3" placeholder="Nhập ý kiến phê duyệt..."></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('advisor.dashboard') }}" class="btn btn-outline-secondary px-4">Hủy bỏ</a>
                            <button type="button" class="btn btn-outline-danger px-4" data-bs-toggle="modal" data-bs-target="#returnSheetModal">Trả về bổ sung</button>
                            <button type="submit" class="btn btn-success px-4 fw-bold">
                                <i class="fas fa-check-double me-2"></i>Duyệt & Chuyển lên Trường
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </form>
    </div>
</div>
<div class="modal fade" id="returnSheetModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('advisor.phieu.tra_ve', $phieu->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Trả phiếu cho sinh viên bổ sung</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label fw-bold">Nội dung cần bổ sung</label>
                <textarea name="ly_do_tra_ve" class="form-control mb-3" rows="4" required></textarea>
                <label class="form-label fw-bold">Hạn nộp lại</label>
                <input type="datetime-local" name="han_bo_sung_phieu" class="form-control" required>
            </div>
            <div class="modal-footer"><button class="btn btn-danger">Xác nhận trả về</button></div>
        </form>
    </div>
</div>
@endsection
