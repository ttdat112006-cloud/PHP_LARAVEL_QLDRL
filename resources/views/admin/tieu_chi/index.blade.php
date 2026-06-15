@extends('layouts.app')

@section('title', 'Tiêu Chí Chi Tiết')
@section('page-title', 'Danh sách Tiêu chí ĐRL')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createTieuChiModal">
    <i class="fas fa-plus me-1"></i>Thêm Tiêu chí
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 10%;">Mã TC</th>
                        <th style="width: 15%;">Bộ tiêu chí</th>
                        <th style="width: 45%;">Nội dung tiêu chí</th>
                        <th style="width: 10%;">Tối đa</th>
                        <th style="width: 10%;">Loại</th>
                        <th style="width: 10%;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tcs as $tc)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold text-primary">{{ $tc->ma_tieu_chi }}</td>
                            <td class="small text-muted">{{ $tc->boTieuChi->ma_bo_tieu_chi ?? 'N/A' }}</td>
                            <td class="text-wrap">
                                <div>{{ $tc->ten_tieu_chi }}</div>
                                <div class="small text-muted">{{ Str::limit($tc->mo_ta, 80) }}</div>
                            </td>
                            <td class="fw-bold text-secondary">{{ $tc->diem_toida ?? 0 }}đ</td>
                            <td>
                                <span class="badge {{ $tc->loai === 'Minh chứng' ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-dark border' }}">{{ $tc->loai }}</span>
                            </td>
                            <td>
                                @if($tc->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Chưa có tiêu chí chi tiết nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $tcs->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create TieuChi -->
<div class="modal fade" id="createTieuChiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.tc.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Tiêu chí mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Thuộc Bộ tiêu chí</label>
                        <select name="bo_tc_id" class="form-select" required>
                            @foreach($boTCs as $btc)
                                <option value="{{ $btc->id }}">{{ $btc->ma_bo_tieu_chi }} - {{ $btc->ten_bo_tieu_chi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Tiêu chí</label>
                        <input type="text" name="ma_tc" class="form-control" required placeholder="VD: TC_I_1_a...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên Tiêu chí (Nội dung)</label>
                        <textarea name="ten_tc" class="form-control" rows="2" required placeholder="VD: Đi học đầy đủ, đúng giờ..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Loại tiêu chí</label>
                        <select name="loai" class="form-select" required>
                            <option value="Tu đánh giá">Tự đánh giá (Sinh viên tự nhập/chọn)</option>
                            <option value="Minh chứng">Minh chứng (Yêu cầu đính kèm tệp)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Thứ tự hiển thị</label>
                        <input type="number" name="thu_tu" class="form-control" required value="1" min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả thêm</label>
                        <textarea name="mo_ta" class="form-control" rows="2" placeholder="Nhập mô tả hoặc hướng dẫn tự chấm..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm tiêu chí</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
