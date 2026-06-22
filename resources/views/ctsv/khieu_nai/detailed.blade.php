@extends('layouts.app')

@section('title', 'Xử lý khiếu nại')
@section('page-title', 'Phân công và xử lý khiếu nại')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('ctsv.kn') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Trạng thái</label>
                <select name="trang_thai" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach(['Chờ xử lý', 'Đang xử lý', 'Đã giải quyết', 'Từ chối'] as $status)
                        <option value="{{ $status }}" @selected(request('trang_thai') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Mức độ</label>
                <select name="muc_do" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach(['Bình thường', 'Ưu tiên', 'Khẩn'] as $priority)
                        <option value="{{ $priority }}" @selected(request('muc_do') === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Người phụ trách</label>
                <select name="nguoi_phu_trach_id" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(request('nguoi_phu_trach_id') == $user->id)>{{ $user->ho_ten }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Lọc</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Sinh viên</th>
                        <th>Nội dung</th>
                        <th>Phân công</th>
                        <th>Hạn xử lý</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kns as $kn)
                        @php
                            $isOverdue = $kn->han_xu_ly
                                && $kn->han_xu_ly->isPast()
                                && !in_array($kn->trang_thai, ['Đã giải quyết', 'Từ chối'], true);
                        @endphp
                        <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                            <td class="ps-4">
                                <div class="fw-bold">{{ $kn->sinhVien?->ho_ten ?? 'N/A' }}</div>
                                <div class="small text-muted">{{ $kn->sinhVien?->ma_sv ?? 'N/A' }}</div>
                                <span class="badge bg-light text-dark border mt-1">{{ $kn->muc_do }}</span>
                            </td>
                            <td style="max-width: 300px;">
                                <div class="small">{{ Str::limit($kn->noi_dung, 120) }}</div>
                                <div class="small text-primary mt-1">Điểm đề nghị: {{ $kn->diem_de_nghi ?? 0 }}</div>
                            </td>
                            <td>
                                {{ $kn->nguoiPhuTrach?->ho_ten ?? 'Chưa phân công' }}
                                @if($kn->ngay_tiep_nhan)<div class="small text-muted">Tiếp nhận {{ $kn->ngay_tiep_nhan->format('d/m/Y H:i') }}</div>@endif
                            </td>
                            <td>
                                {{ $kn->han_xu_ly?->format('d/m/Y H:i') ?? 'Chưa đặt' }}
                                @if($isOverdue)<div class="small fw-bold text-danger">Đã quá hạn</div>@endif
                            </td>
                            <td><span class="badge bg-secondary-subtle text-secondary border">{{ $kn->trang_thai }}</span></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#processComplaint{{ $kn->id }}">
                                    Phân công / xử lý
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="processComplaint{{ $kn->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('ctsv.kn.xu_ly', $kn->id) }}" method="POST" class="modal-content">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Xử lý khiếu nại #{{ $kn->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="alert alert-light border">{{ $kn->noi_dung }}</div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Người phụ trách</label>
                                            <select name="nguoi_phu_trach_id" class="form-select" required>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" @selected(($kn->nguoi_phu_trach_id ?? auth()->id()) === $user->id)>{{ $user->ho_ten }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-5 mb-3">
                                                <label class="form-label fw-bold">Mức độ</label>
                                                <select name="muc_do" class="form-select" required>
                                                    @foreach(['Bình thường', 'Ưu tiên', 'Khẩn'] as $priority)
                                                        <option value="{{ $priority }}" @selected($kn->muc_do === $priority)>{{ $priority }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-7 mb-3">
                                                <label class="form-label fw-bold">Hạn xử lý</label>
                                                <input type="datetime-local" name="han_xu_ly" class="form-control" value="{{ $kn->han_xu_ly?->format('Y-m-d\TH:i') }}">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Trạng thái</label>
                                            <select name="trang_thai" class="form-select" required>
                                                @foreach(['Đang xử lý', 'Đã giải quyết', 'Từ chối'] as $status)
                                                    <option value="{{ $status }}" @selected($kn->trang_thai === $status)>{{ $status }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Kết quả / phản hồi</label>
                                            <textarea name="ket_qua_xu_ly" class="form-control" rows="4">{{ $kn->ket_qua_xu_ly }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">Lưu xử lý</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">Không có khiếu nại phù hợp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3">{{ $kns->links('pagination::bootstrap-5') }}</div>
@endsection
