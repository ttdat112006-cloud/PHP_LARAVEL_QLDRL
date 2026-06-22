@extends('layouts.app')

@section('title', 'Quản lý sự kiện')
@section('page-title', 'Quy trình tạo, duyệt và giám sát sự kiện')

@section('content')
@php
    $statusClasses = [
        'Nháp' => 'secondary',
        'Chờ duyệt' => 'warning',
        'Đã duyệt' => 'primary',
        'Từ chối' => 'danger',
        'Mở đăng ký' => 'info',
        'Đang diễn ra' => 'success',
        'Đã kết thúc' => 'dark',
        'Đã tổng kết' => 'success',
        'Đã hủy' => 'danger',
    ];
@endphp

<div class="alert alert-info border-0 shadow-sm">
    <div class="fw-bold mb-1"><i class="fas fa-route me-2"></i>Quy trình sự kiện</div>
    <div class="small">Đơn vị tạo bản nháp → gửi duyệt → Admin/CTSV duyệt và phân công giám sát → mở đăng ký → diễn ra → kết thúc → tổng kết.</div>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="card shadow-sm border-0 sticky-xl-top" style="border-radius: 12px; top: 1rem;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Tạo đề xuất sự kiện</h5>
                <div class="small text-muted mt-1">CTSV hoặc ban quản lý CLB có thể tạo.</div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.su_kien.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="form-label small fw-bold">Mã sự kiện</label>
                            <input type="text" name="ma_sk" value="{{ old('ma_sk') }}" class="form-control @error('ma_sk') is-invalid @enderror" required>
                            @error('ma_sk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="form-label small fw-bold">Đơn vị CLB</label>
                            <select name="clb_id" class="form-select @error('clb_id') is-invalid @enderror">
                                <option value="">Phòng CTSV / đơn vị trường</option>
                                @foreach($clbs as $clb)
                                    <option value="{{ $clb->id }}" @selected(old('clb_id') == $clb->id)>{{ $clb->ten_clb }}</option>
                                @endforeach
                            </select>
                            @error('clb_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tên sự kiện</label>
                        <input type="text" name="ten_sk" value="{{ old('ten_sk') }}" class="form-control @error('ten_sk') is-invalid @enderror" required>
                        @error('ten_sk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Mô tả và điều kiện tham gia</label>
                        <textarea name="mo_ta" class="form-control" rows="3">{{ old('mo_ta') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Mở đăng ký</label>
                            <input type="datetime-local" name="mo_dang_ky_luc" value="{{ old('mo_dang_ky_luc') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Đóng đăng ký</label>
                            <input type="datetime-local" name="dong_dang_ky_luc" value="{{ old('dong_dang_ky_luc') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Bắt đầu <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="bat_dau_luc" value="{{ old('bat_dau_luc') }}" class="form-control @error('bat_dau_luc') is-invalid @enderror" required>
                            @error('bat_dau_luc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Kết thúc <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="ket_thuc_luc" value="{{ old('ket_thuc_luc') }}" class="form-control @error('ket_thuc_luc') is-invalid @enderror" required>
                            @error('ket_thuc_luc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label small fw-bold">Địa điểm</label>
                            <input type="text" name="dia_diem" value="{{ old('dia_diem') }}" class="form-control">
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label small fw-bold">Số lượng tối đa</label>
                            <input type="number" name="so_luong_tham_gia" value="{{ old('so_luong_tham_gia') }}" class="form-control" min="1">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Đơn vị trường phối hợp</label>
                        <select name="don_vi_bo_phan_ids[]" class="form-select" multiple size="4">
                            @foreach($boPhans as $boPhan)
                                <option value="{{ $boPhan->id }}">{{ $boPhan->ten_bo_phan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr>
                    <div class="fw-bold mb-2">Đối tượng được tham gia</div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="doi_tuong_toan_truong" value="1" id="toanTruong">
                        <label class="form-check-label" for="toanTruong">Toàn trường</label>
                    </div>

                    <div class="accordion mb-3" id="audienceAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#audienceFields">Chọn phạm vi chi tiết</button>
                            </h2>
                            <div id="audienceFields" class="accordion-collapse collapse" data-bs-parent="#audienceAccordion">
                                <div class="accordion-body">
                                    <label class="form-label small fw-bold">Khoa</label>
                                    <select name="khoa_ids[]" class="form-select mb-3" multiple size="3">
                                        @foreach($khoas as $khoa)<option value="{{ $khoa->id }}">{{ $khoa->ten_khoa }}</option>@endforeach
                                    </select>
                                    <label class="form-label small fw-bold">Lớp</label>
                                    <select name="lop_ids[]" class="form-select mb-3" multiple size="3">
                                        @foreach($lops as $lop)<option value="{{ $lop->id }}">{{ $lop->ten_lop }}</option>@endforeach
                                    </select>
                                    <label class="form-label small fw-bold">Khóa học</label>
                                    <select name="khoa_hoc_ids[]" class="form-select mb-3" multiple size="3">
                                        @foreach($khoaHocs as $khoaHoc)<option value="{{ $khoaHoc->id }}">{{ $khoaHoc->ten_kh }}</option>@endforeach
                                    </select>
                                    <label class="form-label small fw-bold">CLB</label>
                                    <select name="clb_ids[]" class="form-select" multiple size="3">
                                        @foreach($clbs as $clb)<option value="{{ $clb->id }}">{{ $clb->ten_clb }}</option>@endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-secondary" name="gui_duyet" value="0">Lưu bản nháp</button>
                        <button class="btn btn-primary" name="gui_duyet" value="1"><i class="fas fa-paper-plane me-1"></i>Tạo và gửi duyệt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
            <div class="card-body">
                <form method="GET" class="row g-2">
                    <div class="col-md-6">
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tìm mã hoặc tên sự kiện">
                    </div>
                    <div class="col-md-4">
                        <select name="trang_thai" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" @selected(request('trang_thai') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid"><button class="btn btn-dark">Lọc</button></div>
                </form>
            </div>
        </div>

        @forelse($events as $event)
            @php
                $supervisor = $eventUsers->get($event->nguoi_giam_sat_id);
                $reviewer = $eventUsers->get($event->nguoi_duyet_id);
                $statusColor = $statusClasses[$event->trang_thai_quy_trinh] ?? 'secondary';
                $eventScoreConfigs = $scoreConfigs->get($event->id, collect());
                $eventScoreProposals = $scoreProposals->get($event->id, collect());
                $pendingScoreCount = $eventScoreProposals->where('trang_thai', 'Chờ CTSV duyệt')->count();
            @endphp
            <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-3 flex-wrap">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h5 class="fw-bold mb-0">{{ $event->ten_sk }}</h5>
                                <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }} border">{{ $event->trang_thai_quy_trinh }}</span>
                                <span class="badge bg-light text-dark border">{{ $event->loai_don_vi_tao }}</span>
                            </div>
                            <div class="small text-muted mt-1">{{ $event->ma_sk }} · tạo bởi {{ $event->createdBy?->ho_ten ?? 'N/A' }}</div>
                        </div>
                        <div class="text-end small">
                            <div><strong>{{ $event->bat_dau_luc?->format('d/m/Y H:i') }}</strong></div>
                            <div class="text-muted">đến {{ $event->ket_thuc_luc?->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <div class="small text-muted">Địa điểm</div>
                            <div>{{ $event->dia_diem ?: 'Chưa cập nhật' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted">Thời gian đăng ký</div>
                            <div>{{ $event->mo_dang_ky_luc?->format('d/m/Y H:i') ?? 'Không yêu cầu' }} — {{ $event->dong_dang_ky_luc?->format('d/m/Y H:i') ?? 'Không giới hạn' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted">Đơn vị tổ chức</div>
                            <div>
                                @if($event->clb)<span class="badge bg-primary-subtle text-primary border">{{ $event->clb->ten_clb }}</span>@endif
                                @foreach($event->donViToChucs as $unit)
                                    @if($unit->boPhan)<span class="badge bg-light text-dark border">{{ $unit->boPhan->ten_bo_phan }}</span>@endif
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted">Người giám sát</div>
                            <div class="{{ $supervisor ? '' : 'text-danger' }}">{{ $supervisor?->ho_ten ?? 'Chưa phân công' }}</div>
                        </div>
                    </div>

                    @if($event->ly_do_tu_choi)
                        <div class="alert alert-danger py-2 mt-3 mb-0"><strong>Lý do từ chối:</strong> {{ $event->ly_do_tu_choi }}</div>
                    @endif

                    @if($reviewer)
                        <div class="small text-muted mt-2">Duyệt bởi {{ $reviewer->ho_ten }} lúc {{ $event->ngay_duyet?->format('d/m/Y H:i') }}</div>
                    @endif

                    <div class="d-flex gap-2 flex-wrap mt-3 pt-3 border-top">
                        @if(in_array($event->trang_thai_quy_trinh, ['Nháp', 'Từ chối'], true))
                            <form action="{{ route('admin.su_kien.submit', $event->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-primary"><i class="fas fa-paper-plane me-1"></i>Gửi duyệt</button>
                            </form>
                        @endif

                        @if($canReview && $event->trang_thai_quy_trinh === 'Chờ duyệt')
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#reviewEvent{{ $event->id }}">Duyệt / từ chối</button>
                        @endif

                        @if($canReview && in_array($event->trang_thai_quy_trinh, ['Đã duyệt', 'Mở đăng ký', 'Đang diễn ra'], true))
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#supervisorEvent{{ $event->id }}">Phân công giám sát</button>
                        @endif

                        @foreach([
                            'Đã duyệt' => ['mo_dang_ky', 'Mở đăng ký', 'info'],
                            'Mở đăng ký' => ['bat_dau', 'Bắt đầu sự kiện', 'success'],
                            'Đang diễn ra' => ['ket_thuc', 'Kết thúc sự kiện', 'dark'],
                            'Đã kết thúc' => ['tong_ket', 'Xác nhận tổng kết', 'success'],
                        ] as $current => [$action, $label, $color])
                            @if($event->trang_thai_quy_trinh === $current)
                                @php
                                    $tooEarly = ($action === 'bat_dau' && $event->bat_dau_luc && now()->lt($event->bat_dau_luc))
                                        || ($action === 'ket_thuc' && $event->ket_thuc_luc && now()->lt($event->ket_thuc_luc));
                                    $scheduledTime = $action === 'bat_dau' ? $event->bat_dau_luc : $event->ket_thuc_luc;
                                @endphp
                                <form action="{{ route('admin.su_kien.transition', $event->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="hanh_dong" value="{{ $action }}">
                                    @if($tooEarly && $action === 'bat_dau' && $canReview)
                                        <input type="hidden" name="bat_dau_som" value="1">
                                        <input type="hidden" name="ghi_chu" value="Bắt đầu sớm trước lịch bởi {{ auth()->user()->ho_ten }}">
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Sự kiện chưa đến giờ. Bạn có chắc muốn bắt đầu sớm?')">Bắt đầu sớm</button>
                                    @else
                                        <button class="btn btn-sm btn-{{ $color }}" @disabled($tooEarly) title="{{ $tooEarly ? 'Chưa đến giờ: '.$scheduledTime?->format('d/m/Y H:i') : '' }}">
                                            {{ $tooEarly ? 'Chưa đến giờ '.$scheduledTime?->format('d/m H:i') : $label }}
                                        </button>
                                    @endif
                                </form>
                            @endif
                        @endforeach

                        @if($event->trang_thai_quy_trinh === 'Đang diễn ra')
                            <a href="{{ route('admin.su_kien.qr.present', $event->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-qrcode me-1"></i>Mở QR 10 giây</a>
                            <a href="{{ route('admin.su_kien.attendance.review', $event->id) }}" class="btn btn-sm btn-outline-primary">Duyệt ảnh điểm danh</a>
                        @endif

                        @if(in_array($event->trang_thai_quy_trinh, ['Đã duyệt', 'Mở đăng ký', 'Đang diễn ra', 'Đã kết thúc', 'Đã tổng kết'], true))
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#scoreConfig{{ $event->id }}">Cấu hình điểm</button>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#participants{{ $event->id }}">Người tham gia ({{ $event->thamGias->count() }})</button>
                        @endif

                        @if(in_array($event->trang_thai_quy_trinh, ['Đã kết thúc', 'Đã tổng kết'], true) && $eventScoreConfigs->isNotEmpty())
                            <form action="{{ route('admin.su_kien.score_generate', $event->id) }}" method="POST">@csrf<button class="btn btn-sm btn-warning">Lập đề xuất điểm</button></form>
                        @endif

                        @if($canReview && $pendingScoreCount > 0)
                            <form action="{{ route('admin.su_kien.score_approve', $event->id) }}" method="POST">
                                @csrf<input type="hidden" name="hanh_dong" value="duyet">
                                <button class="btn btn-sm btn-success">Duyệt {{ $pendingScoreCount }} đề xuất điểm</button>
                            </form>
                        @endif

                        @if(!in_array($event->trang_thai_quy_trinh, ['Đã kết thúc', 'Đã tổng kết', 'Đã hủy'], true))
                            <form action="{{ route('admin.su_kien.transition', $event->id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn hủy sự kiện này?')">
                                @csrf
                                <input type="hidden" name="hanh_dong" value="huy">
                                <button class="btn btn-sm btn-outline-danger">Hủy</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            @if($canReview && $event->trang_thai_quy_trinh === 'Chờ duyệt')
                <div class="modal fade" id="reviewEvent{{ $event->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.su_kien.review', $event->id) }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header"><h5 class="modal-title">Duyệt {{ $event->ma_sk }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <label class="form-label fw-bold">Người giám sát khi duyệt</label>
                                <select name="nguoi_giam_sat_id" class="form-select mb-3">
                                    <option value="">Chọn người giám sát</option>
                                    @foreach($users as $user)<option value="{{ $user->id }}">{{ $user->ho_ten }} — {{ $user->email }}</option>@endforeach
                                </select>
                                <label class="form-label fw-bold">Nhận xét / lý do từ chối</label>
                                <textarea name="ghi_chu" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="modal-footer">
                                <button name="hanh_dong" value="tu_choi" class="btn btn-outline-danger">Từ chối</button>
                                <button name="hanh_dong" value="duyet" class="btn btn-success">Duyệt sự kiện</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if(in_array($event->trang_thai_quy_trinh, ['Đã duyệt', 'Mở đăng ký', 'Đang diễn ra', 'Đã kết thúc', 'Đã tổng kết'], true))
                <div class="modal fade" id="scoreConfig{{ $event->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.su_kien.score_config', $event->id) }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header"><h5 class="modal-title">Cấu hình điểm sự kiện</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <label class="form-label fw-bold">Đợt đánh giá nhận điểm</label>
                                <select name="dot_id" class="form-select mb-3" required>@foreach($dots as $dot)<option value="{{ $dot->id }}" @selected($event->dot_id === $dot->id)>{{ $dot->ten_dot }}</option>@endforeach</select>
                                <label class="form-label fw-bold">Tiêu chí</label>
                                <select name="tieu_chi_id" class="form-select mb-3" required>@foreach($tieuChis as $tc)<option value="{{ $tc->id }}">{{ $tc->ma_tc }} — {{ $tc->ten_tc }}</option>@endforeach</select>
                                <div class="row"><div class="col-6"><label class="form-label fw-bold">Điểm cộng</label><input type="number" step="0.25" min="0.25" name="diem_cong" class="form-control" required></div><div class="col-6"><label class="form-label fw-bold">Tối đa từ sự kiện</label><input type="number" step="0.25" min="0.25" name="diem_toi_da" class="form-control"></div></div>
                                <label class="form-label fw-bold mt-3">Điều kiện nhận điểm</label><input type="text" name="dieu_kien_nhan_diem" value="Hoàn thành và được giám sát xác nhận" class="form-control mb-3" required>
                                <textarea name="ghi_chu" class="form-control" rows="2" placeholder="Ghi chú cấu hình"></textarea>
                                @if($eventScoreConfigs->isNotEmpty())<div class="small text-muted mt-3">Đã cấu hình: @foreach($eventScoreConfigs as $config)<span class="badge bg-light text-dark border">{{ $config->tieuChi?->ma_tc }} +{{ $config->diem_cong }}</span>@endforeach</div>@endif
                            </div>
                            <div class="modal-footer"><button class="btn btn-warning">Lưu cấu hình</button></div>
                        </form>
                    </div>
                </div>

                <div class="modal fade" id="participants{{ $event->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Xác nhận người tham gia</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <form action="{{ route('admin.su_kien.participant', $event->id) }}" method="POST" class="row g-2 mb-3">
                                    @csrf
                                    <div class="col-md-5"><input name="ma_sv" class="form-control" placeholder="Mã sinh viên" required></div>
                                    <div class="col-md-4"><input name="ghi_chu" class="form-control" placeholder="Ghi chú"></div>
                                    <div class="col-md-3"><div class="form-check pt-2"><input type="checkbox" name="xac_nhan" value="1" class="form-check-input" id="confirm{{ $event->id }}"><label class="form-check-label" for="confirm{{ $event->id }}">Đã hoàn thành</label></div></div>
                                    <div class="col-12"><button class="btn btn-primary btn-sm">Thêm/cập nhật</button></div>
                                </form>
                                <table class="table table-sm"><thead><tr><th>MSSV</th><th>Họ tên</th><th>Xác nhận</th><th></th></tr></thead><tbody>
                                @forelse($event->thamGias as $participant)<tr><td>{{ $participant->sinhVien?->ma_sv }}</td><td>{{ $participant->sinhVien?->ho_ten }}</td><td>{{ $participant->xac_nhan ? 'Đã hoàn thành' : 'Chưa xác nhận' }}</td><td class="text-end"><form action="{{ route('admin.su_kien.participant.confirm', [$event->id, $participant->id]) }}" method="POST">@csrf<input type="hidden" name="xac_nhan" value="{{ $participant->xac_nhan ? 0 : 1 }}"><button class="btn btn-xs btn-outline-primary">{{ $participant->xac_nhan ? 'Bỏ xác nhận' : 'Xác nhận' }}</button></form></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">Chưa có người tham gia.</td></tr>@endforelse
                                </tbody></table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($canReview)
                <div class="modal fade" id="supervisorEvent{{ $event->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.su_kien.supervisor', $event->id) }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header"><h5 class="modal-title">Phân công người giám sát</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <select name="nguoi_giam_sat_id" class="form-select mb-3" required>
                                    @foreach($users as $user)<option value="{{ $user->id }}" @selected($event->nguoi_giam_sat_id === $user->id)>{{ $user->ho_ten }} — {{ $user->email }}</option>@endforeach
                                </select>
                                <textarea name="ghi_chu_giam_sat" class="form-control" rows="3" placeholder="Nhiệm vụ, phạm vi giám sát...">{{ $event->ghi_chu_giam_sat }}</textarea>
                            </div>
                            <div class="modal-footer"><button class="btn btn-primary">Lưu phân công</button></div>
                        </form>
                    </div>
                </div>
            @endif
        @empty
            <div class="card border-0 shadow-sm"><div class="card-body text-center py-5 text-muted">Chưa có sự kiện phù hợp.</div></div>
        @endforelse

        <div class="d-flex justify-content-end">{{ $events->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
