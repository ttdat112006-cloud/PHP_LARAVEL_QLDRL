@extends('layouts.app')

@section('title', 'Sinh viên Dashboard')
@section('page-title', 'Phiếu rèn luyện Sinh viên')

@section('content')
<div class="row">
    <!-- Profile Card Sidebar -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-user-graduate text-primary me-2"></i>Thông tin cá nhân</h5>
            </div>
            <div class="card-body pt-0 text-center">
                <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle img-thumbnail mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                <h5 class="fw-bold mb-1">{{ $sinhVien->ho_ten }}</h5>
                <p class="text-muted small mb-3">MSSV: {{ $sinhVien->ma_sinh_vien }}</p>

                <div class="list-group list-group-flush text-start small mb-4">
                    <div class="list-group-item d-flex justify-content-between px-0 py-2">
                        <span class="text-secondary">Lớp:</span>
                        <span class="fw-bold text-dark">{{ $sinhVien->lop->ma_lop ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2">
                        <span class="text-secondary">Khoa:</span>
                        <span class="fw-bold text-dark">{{ $sinhVien->lop->khoa->ten_khoa ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0 py-2">
                        <span class="text-secondary">Niên khóa:</span>
                        <span class="fw-bold text-dark">{{ $sinhVien->lop->khoaHoc->ten_kh ?? 'N/A' }}</span>
                    </div>
                    @if($phieu)
                    <div class="list-group-item d-flex justify-content-between px-0 py-2">
                        <span class="text-secondary">Trạng thái phiếu:</span>
                        <span class="fw-bold text-primary">{{ $phieu->trang_thai }}</span>
                    </div>
                    @endif
                </div>

                @if($phieu)
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted small text-uppercase">Tự chấm</div>
                                <div class="fs-4 fw-bold text-primary">{{ $phieu->tong_diem_sv ?? 0 }}đ</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted small text-uppercase">Chốt điểm</div>
                                <div class="fs-4 fw-bold text-success">{{ $phieu->tong_diem_cuoi ?? 0 }}đ</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- History card -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history text-secondary me-2"></i>Lịch sử các học kỳ</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr class="table-light">
                                <th class="ps-3">Đợt đánh giá</th>
                                <th class="text-center">Điểm chốt</th>
                                <th class="pe-3 text-center">Xếp loại</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lichSuPhieu as $p)
                                <tr>
                                    <td class="ps-3 fw-semibold text-secondary">{{ $p->dot->ten_dot }}</td>
                                    <td class="text-center fw-bold">{{ $p->tong_diem_cuoi ?? 0 }}đ</td>
                                    <td class="pe-3 text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $p->xep_loai ?? 'N/A' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Chưa có dữ liệu học kỳ trước.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-body p-0">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs border-bottom-0 p-3 bg-light" style="border-radius: 12px 12px 0 0;" id="studentTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold border-0 bg-transparent py-2.5 px-4" id="evaluate-tab" data-bs-toggle="tab" data-bs-target="#evaluate" type="button" role="tab"><i class="fas fa-file-signature me-2"></i>Tự đánh giá</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold border-0 bg-transparent py-2.5 px-4" id="evidence-tab" data-bs-toggle="tab" data-bs-target="#evidence" type="button" role="tab"><i class="fas fa-paperclip me-2"></i>Minh chứng</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold border-0 bg-transparent py-2.5 px-4" id="complaint-tab" data-bs-toggle="tab" data-bs-target="#complaint" type="button" role="tab"><i class="fas fa-gavel me-2"></i>Khiếu nại</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold border-0 bg-transparent py-2.5 px-4" id="events-tab" data-bs-toggle="tab" data-bs-target="#events" type="button" role="tab"><i class="fas fa-bullhorn me-2"></i>Sự kiện</button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content p-4">
                    <!-- Tab 1: Evaluate -->
                    <div class="tab-pane fade show active" id="evaluate" role="tabpanel">
                        @if($dot && $phieu)
                            <div class="alert alert-info border-0 mb-4 d-flex align-items-center" style="border-radius: 8px;">
                                <i class="fas fa-info-circle me-3 fs-5"></i>
                                <div>
                                    Đợt đánh giá: <strong>{{ $dot->ten_dot }}</strong> đang mở. Hạn chốt tự đánh giá: <strong>{{ \Carbon\Carbon::parse($dot->ngay_ket_thuc)->format('d/m/Y H:i') }}</strong>
                                </div>
                            </div>

                            @if($phieu->trang_thai_quy_trinh === 'Trả về chỉnh sửa')
                                <div class="alert alert-danger">
                                    <strong>Phiếu được trả về để bổ sung.</strong><br>
                                    {{ $phieu->ly_do_tra_ve }}
                                    @if($phieu->han_bo_sung_phieu)<div class="mt-1">Hạn nộp lại: <strong>{{ $phieu->han_bo_sung_phieu->format('d/m/Y H:i') }}</strong></div>@endif
                                </div>
                            @endif

                            @if($phieu->trang_thai === 'Chưa nộp')
                                <form action="{{ route('student.evaluate') }}" method="POST">
                                    @csrf
                                    <div class="table-responsive">
                                        <table class="table align-middle" style="font-size: 0.9rem;">
                                            <thead>
                                                <tr class="table-light">
                                                    <th style="width: 12%;">Mã</th>
                                                    <th style="width: 58%;">Nội dung tiêu chí</th>
                                                    <th class="text-center" style="width: 15%;">Tối đa</th>
                                                    <th class="text-center" style="width: 15%;">Tự chấm</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $currentBTC = null; @endphp
                                                @foreach($criteria as $btcName => $tcGroup)
                                                    <tr class="table-secondary border-0">
                                                        <td colspan="4" class="fw-bold py-2 ps-3">{{ $btcName }}</td>
                                                    </tr>
                                                    @foreach($tcGroup as $tc)
                                                        <tr>
                                                            <td class="font-monospace fw-bold ps-3">{{ $tc->ma_tc }}</td>
                                                            <td class="text-wrap">
                                                                <div>{{ $tc->ten_tc }}</div>
                                                                @if($tc->loai === 'Minh chứng')
                                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle small mt-1">Yêu cầu minh chứng</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-center fw-semibold text-muted">{{ $tc->diem_max }}đ</td>
                                                            <td class="text-center">
                                                                <input type="number" step="0.5" name="scores[{{ $tc->id }}]" class="form-control text-center mx-auto" style="width: 75px;" value="{{ $tc->diem_sv ?? 0 }}" max="{{ $tc->diem_max }}" min="0">
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mb-4 mt-3">
                                        <label class="form-label text-secondary small fw-bold">Ghi chú tự chấm</label>
                                        <textarea name="ghi_chu_sv" class="form-control" rows="3" placeholder="Nhập ghi chú (nếu có)...">{{ $phieu->ghi_chu_sv }}</textarea>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="submit" class="btn btn-outline-primary px-4"><i class="fas fa-save me-2"></i>Lưu nháp</button>
                                </form>
                                        
                                        <form action="{{ route('student.nop') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn nộp phiếu không? Sau khi nộp sẽ không thể chỉnh sửa.')">
                                            @csrf
                                            <button type="submit" class="btn btn-success px-4"><i class="fas fa-paper-plane me-2"></i>Nộp phiếu chính thức</button>
                                        </form>
                                    </div>
                            @else
                                <!-- Readonly Table -->
                                <div class="table-responsive">
                                    <table class="table align-middle" style="font-size: 0.9rem;">
                                        <thead>
                                            <tr class="table-light">
                                                <th style="width: 12%;">Mã</th>
                                                <th style="width: 58%;">Nội dung tiêu chí</th>
                                                <th class="text-center" style="width: 10%;">Tối đa</th>
                                                <th class="text-center" style="width: 10%;">Tự chấm</th>
                                                <th class="text-center" style="width: 10%;">Chốt</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($criteria as $btcName => $tcGroup)
                                                <tr class="table-secondary border-0">
                                                    <td colspan="5" class="fw-bold py-2 ps-3">{{ $btcName }}</td>
                                                </tr>
                                                @foreach($tcGroup as $tc)
                                                    <tr>
                                                        <td class="font-monospace fw-bold ps-3">{{ $tc->ma_tc }}</td>
                                                        <td class="text-wrap">{{ $tc->ten_tc }}</td>
                                                        <td class="text-center text-muted">{{ $tc->diem_max }}đ</td>
                                                        <td class="text-center">
                                                            <span class="badge bg-light text-dark border">{{ $tc->diem_sv ?? 0 }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">{{ $tc->diem_cuoi ?? 0 }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fs-2 mb-3"></i>
                                <p class="mb-0">Hiện tại không có đợt đánh giá rèn luyện nào đang mở.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Tab 2: Evidence Upload -->
                    <div class="tab-pane fade" id="evidence" role="tabpanel">
                        @if($phieu)
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="p-3 bg-light rounded-3 border mb-4">
                                        <h6 class="fw-bold mb-3"><i class="fas fa-upload me-2 text-primary"></i>Nộp minh chứng mới</h6>
                                        <form action="{{ route('student.mc') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Chọn Tiêu chí minh chứng</label>
                                                <select name="tc_id" class="form-select" required>
                                                    @foreach($criteria as $btcName => $tcGroup)
                                                        @foreach($tcGroup->where('loai', 'Minh chứng') as $tc)
                                                            <option value="{{ $tc->id }}">{{ $tc->ma_tc }} - {{ Str::limit($tc->ten_tc, 50) }}</option>
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Tài liệu đính kèm (Hình ảnh/PDF)</label>
                                                <input type="file" name="file" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Mô tả chi tiết</label>
                                                <textarea name="mo_ta" class="form-control" rows="3" placeholder="Nhập lý do giải trình hoạt động..." required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" {{ $phieu->trang_thai !== 'Chưa nộp' ? 'disabled' : '' }}>
                                                <i class="fas fa-cloud-arrow-up me-2"></i>Tải lên minh chứng
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-list me-2 text-secondary"></i>Danh sách minh chứng đã nộp</h6>
                                    <div class="table-responsive">
                                        <table class="table align-middle small">
                                            <thead>
                                                <tr class="table-light">
                                                    <th>Tiêu chí</th>
                                                    <th>Giải trình</th>
                                                    <th>Xem tệp</th>
                                                    <th>Trạng thái</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($minhChungs as $mc)
                                                    <tr>
                                                        <td class="font-monospace fw-bold">{{ $mc->tieuChi->ma_tc ?? 'N/A' }}</td>
                                                        <td>{{ Str::limit($mc->mo_ta, 40) }}</td>
                                                        <td>
                                                            <a href="{{ asset($mc->file_minh_chung ?? $mc->duong_dan) }}" target="_blank" class="btn btn-xs btn-outline-primary py-0.5 px-2">
                                                                Xem tệp
                                                            </a>
                                                        </td>
                                                        <td>
                                                            @php($evidenceStatus = $mc->trang_thai_xu_ly ?? $mc->trang_thai)
                                                            @if($evidenceStatus === 'Chờ duyệt')
                                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chờ duyệt</span>
                                                            @elseif($evidenceStatus === 'Hợp lệ')
                                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Hợp lệ</span>
                                                            @elseif($evidenceStatus === 'Cần bổ sung')
                                                                <span class="badge bg-info-subtle text-info border border-info-subtle">Cần bổ sung</span>
                                                                <div class="small text-danger mt-1">{{ $mc->ly_do_tu_choi }}</div>
                                                                @if($mc->han_bo_sung)<div class="small text-muted">Hạn {{ $mc->han_bo_sung->format('d/m/Y H:i') }}</div>@endif
                                                                <form action="{{ route('student.mc.nop_lai', $mc->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                                                                    @csrf
                                                                    <input type="file" name="file" class="form-control form-control-sm mb-1" required>
                                                                    <input type="text" name="mo_ta" class="form-control form-control-sm mb-1" value="{{ $mc->mo_ta }}" required>
                                                                    <button class="btn btn-sm btn-info">Nộp lại</button>
                                                                </form>
                                                            @else
                                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Không hợp lệ</span>
                                                                <div class="small text-danger mt-1">{{ $mc->ly_do_tu_choi }}</div>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4 text-muted">Chưa nộp minh chứng nào.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted">Không có đợt đánh giá nào đang mở để nộp minh chứng.</div>
                        @endif
                    </div>

                    <!-- Tab 3: Complaints -->
                    <div class="tab-pane fade" id="complaint" role="tabpanel">
                        @if($phieu)
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="p-3 bg-light rounded-3 border mb-4">
                                        <h6 class="fw-bold mb-3"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Gửi Khiếu nại mới</h6>
                                        <form action="{{ route('student.kn') }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Chọn Tiêu chí khiếu nại (Không bắt buộc)</label>
                                                <select name="tc_id" class="form-select">
                                                    <option value="">Không chọn (Khiếu nại toàn bộ phiếu)</option>
                                                    @foreach($criteria as $btcName => $tcGroup)
                                                        @foreach($tcGroup as $tc)
                                                            <option value="{{ $tc->id }}">{{ $tc->ma_tc }} - {{ Str::limit($tc->ten_tc, 50) }}</option>
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Điểm đề nghị thay đổi</label>
                                                <input type="number" step="0.5" name="diem_de_nghi" class="form-control" required placeholder="Nhập số điểm mong muốn...">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Nội dung khiếu nại</label>
                                                <textarea name="noi_dung" class="form-control" rows="4" placeholder="Nhập mô tả chi tiết lý do khiếu nại điểm..." required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" {{ $phieu->trang_thai === 'Chưa nộp' ? 'disabled' : '' }}>
                                                <i class="fas fa-paper-plane me-2"></i>Gửi yêu cầu khiếu nại
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-list me-2 text-secondary"></i>Lịch sử khiếu nại</h6>
                                    <div class="table-responsive">
                                        <table class="table align-middle small">
                                            <thead>
                                                <tr class="table-light">
                                                    <th>Tiêu chí</th>
                                                    <th>Nội dung</th>
                                                    <th>Điểm đề xuất</th>
                                                    <th>Trạng thái</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($khieuNais as $kn)
                                                    <tr>
                                                        <td class="font-monospace fw-bold">{{ $kn->tieuChi->ma_tc ?? 'Cả phiếu' }}</td>
                                                        <td class="text-wrap">{{ Str::limit($kn->noi_dung, 60) }}</td>
                                                        <td class="fw-bold text-primary">{{ $kn->diem_de_nghi ?? $kn->diem_de_nghi_thay_doi ?? 0 }}đ</td>
                                                        <td>
                                                            @if($kn->trang_thai === 'Chờ xử lý')
                                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chờ xử lý</span>
                                                            @elseif($kn->trang_thai === 'Đang xử lý')
                                                                <span class="badge bg-info-subtle text-info border border-info-subtle">Đang xử lý</span>
                                                            @elseif($kn->trang_thai === 'Đã giải quyết')
                                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Đã giải quyết</span>
                                                            @else
                                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Từ chối</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4 text-muted">Không có khiếu nại nào.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted">Không có đợt đánh giá nào đang mở để gửi khiếu nại.</div>
                        @endif
                    </div>

                    <!-- Tab 4: Events List -->
                    <div class="tab-pane fade" id="events" role="tabpanel">
                        <div class="row">
                            @forelse($events as $event)
                                <div class="col-md-6 mb-3">
                                    <div class="card border p-3 shadow-none rounded-3 h-100">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">{{ $event->trang_thai }}</span>
                                            <span class="small text-muted font-monospace">{{ $event->ma_sk }}</span>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-2">{{ $event->ten_sk }}</h5>
                                        <p class="small text-secondary mb-3 text-wrap">{{ Str::limit($event->mo_ta, 100) }}</p>
                                        
                                        <div class="list-group list-group-flush text-start small mb-3">
                                            <div class="list-group-item d-flex justify-content-between px-0 py-1 bg-transparent border-0">
                                                <span class="text-secondary"><i class="far fa-calendar-alt me-1"></i> Ngày tổ chức:</span>
                                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($event->ngay_to_chuc)->format('d/m/Y H:i') }}</span>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between px-0 py-1 bg-transparent border-0">
                                                <span class="text-secondary"><i class="fas fa-map-marker-alt me-1"></i> Địa điểm:</span>
                                                <span class="fw-semibold">{{ $event->dia_diem ?? 'Không rõ' }}</span>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between px-0 py-1 bg-transparent border-0">
                                                <span class="text-secondary"><i class="fas fa-users-cog me-1"></i> Đơn vị tổ chức:</span>
                                                <span class="fw-semibold">{{ $event->clb->ten_clb ?? $event->khoa->ten_khoa ?? 'Cấp trường' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-5 text-muted">
                                    <i class="fas fa-bullhorn fs-2 mb-3"></i>
                                    <p class="mb-0">Hiện tại không có phong trào hay hoạt động/sự kiện nào sắp diễn ra.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
