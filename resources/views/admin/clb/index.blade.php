@extends('layouts.app')

@section('title', 'Quản lý Câu lạc bộ')
@section('page-title', 'Danh sách Câu lạc bộ')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createClbModal">
    <i class="fas fa-plus me-1"></i>Thêm CLB
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã CLB</th>
                        <th>Tên Câu lạc bộ</th>
                        <th>Khoa trực thuộc</th>
                        <th>Thành viên</th>
                        <th>Ngày thành lập</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clbs as $clb)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $clb->ma_clb }}</td>
                            <td>{{ $clb->ten_clb }}</td>
                            <td>{{ $clb->khoa->ten_khoa ?? 'N/A' }}</td>
                            <td>{{ $clb->thanh_viens_count }} thành viên</td>
                            <td>{{ $clb->ngay_thanh_lap ? \Carbon\Carbon::parse($clb->ngay_thanh_lap)->format('d/m/Y') : 'N/A' }}</td>
                            <td>
                                @if($clb->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Chưa có câu lạc bộ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $clbs->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create CLB -->
<div class="modal fade" id="createClbModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.clb.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Câu lạc bộ Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Câu lạc bộ</label>
                        <input type="text" name="ma_clb" class="form-control" required placeholder="VD: CLB_IT...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên Câu lạc bộ</label>
                        <input type="text" name="ten_clb" class="form-control" required placeholder="VD: CLB Tin học...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="3" placeholder="Mô tả hoạt động của CLB..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Khoa trực thuộc</label>
                        <select name="khoa_id" class="form-select">
                            <option value="">Không trực thuộc khoa nào (Cấp trường)</option>
                            @foreach($khoas as $khoa)
                                <option value="{{ $khoa->id }}">{{ $khoa->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ngày thành lập</label>
                        <input type="date" name="ngay_thanh_lap" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm CLB</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
