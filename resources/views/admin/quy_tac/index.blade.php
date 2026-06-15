@extends('layouts.app')

@section('title', 'Quy tắc chấm điểm')
@section('page-title', 'Quy tắc tính điểm rèn luyện')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createQuyTacModal">
    <i class="fas fa-plus me-1"></i>Thêm Quy tắc
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Tên quy tắc</th>
                        <th>Điểm tối đa</th>
                        <th>Xuất sắc</th>
                        <th>Tốt</th>
                        <th>Khá</th>
                        <th>Trung bình</th>
                        <th>Ngày áp dụng</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($qts as $qt)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $qt->ten_qt }}</div>
                                <div class="small text-muted">{{ Str::limit($qt->mo_ta, 80) }}</div>
                            </td>
                            <td class="fw-bold text-secondary">{{ $qt->tong_diem_max }}đ</td>
                            <td>&ge; {{ $qt->nguong_xuat_sac }}đ</td>
                            <td>&ge; {{ $qt->nguong_tot }}đ</td>
                            <td>&ge; {{ $qt->nguong_kha }}đ</td>
                            <td>&ge; {{ $qt->nguong_tb }}đ</td>
                            <td>{{ $qt->ap_dung_tu ? \Carbon\Carbon::parse($qt->ap_dung_tu)->format('d/m/Y') : 'Chưa cài đặt' }}</td>
                            <td>
                                @if($qt->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Hết hiệu lực</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Chưa có quy tắc nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $qts->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create QuyTac -->
<div class="modal fade" id="createQuyTacModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.quy_tac.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Quy tắc tính điểm mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên quy tắc</label>
                        <input type="text" name="ten_qt" class="form-control" required placeholder="VD: Quy chế 2026...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="2" placeholder="Nhập mô tả quy tắc tính điểm..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Điểm tổng tối đa</label>
                            <input type="number" name="tong_diem_max" class="form-control" required value="100" min="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngưỡng Xuất sắc</label>
                            <input type="number" name="nguong_xuat_sac" class="form-control" required value="90" min="1">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngưỡng Tốt</label>
                            <input type="number" name="nguong_tot" class="form-control" required value="80" min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngưỡng Khá</label>
                            <input type="number" name="nguong_kha" class="form-control" required value="65" min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngưỡng Trung bình</label>
                            <input type="number" name="nguong_tb" class="form-control" required value="50" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ngày bắt đầu áp dụng</label>
                        <input type="date" name="ap_dung_tu" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm quy tắc</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
