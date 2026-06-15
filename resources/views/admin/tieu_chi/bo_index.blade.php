@extends('layouts.app')

@section('title', 'Bộ Tiêu Chí')
@section('page-title', 'Danh sách Bộ tiêu chí rèn luyện')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createBoTCModal">
    <i class="fas fa-plus me-1"></i>Thêm Bộ tiêu chí
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 10%;">Thứ tự</th>
                        <th style="width: 20%;">Mã bộ tiêu chí</th>
                        <th style="width: 40%;">Tên bộ tiêu chí</th>
                        <th style="width: 15%;">Số tiêu chí con</th>
                        <th style="width: 15%;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($boTCs as $btc)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">{{ $btc->thu_tu }}</td>
                            <td class="font-monospace fw-bold text-primary">{{ $btc->ma_bo_tieu_chi }}</td>
                            <td>
                                <div>{{ $btc->ten_bo_tieu_chi }}</div>
                                <div class="small text-muted">{{ Str::limit($btc->mo_ta, 80) }}</div>
                            </td>
                            <td>{{ $btc->tieu_chis_count }} tiêu chí</td>
                            <td>
                                @if($btc->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Đang áp dụng</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Chưa có bộ tiêu chí nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $boTCs->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create BoTC -->
<div class="modal fade" id="createBoTCModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.bo_tc.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Bộ tiêu chí mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Bộ tiêu chí</label>
                        <input type="text" name="ma_btc" class="form-control" required placeholder="VD: BTC_I...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên Bộ tiêu chí</label>
                        <input type="text" name="ten_btc" class="form-control" required placeholder="VD: Đánh giá về ý thức học tập...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Thứ tự hiển thị</label>
                        <input type="number" name="thu_tu" class="form-control" required value="1" min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="3" placeholder="Nhập mô tả bộ tiêu chí..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
