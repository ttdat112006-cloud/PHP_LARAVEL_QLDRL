@extends('layouts.app')

@section('title', 'Quản lý Lớp')
@section('page-title', 'Danh sách Lớp')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createLopModal">
    <i class="fas fa-plus me-1"></i>Thêm Lớp
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã Lớp</th>
                        <th>Tên Lớp</th>
                        <th>Khoa</th>
                        <th>Khóa học</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lops as $lop)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $lop->ma_lop }}</td>
                            <td>{{ $lop->ten_lop }}</td>
                            <td>{{ $lop->khoa->ten_khoa ?? 'N/A' }}</td>
                            <td>{{ $lop->khoaHoc->ten_khoa_hoc ?? 'N/A' }}</td>
                            <td>
                                @if($lop->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Chưa có lớp nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $lops->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create Lop -->
<div class="modal fade" id="createLopModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.lop.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Lớp Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Lớp</label>
                        <input type="text" name="ma_lop" class="form-control" required placeholder="VD: 221102A...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên Lớp</label>
                        <input type="text" name="ten_lop" class="form-control" required placeholder="VD: Lớp Công nghệ thông tin...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Khoa quản lý</label>
                        <select name="khoa_id" class="form-select" required>
                            @foreach($khoas as $khoa)
                                <option value="{{ $khoa->id }}">{{ $khoa->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Khóa học</label>
                        <select name="khoa_hoc_id" class="form-select" required>
                            @foreach($khs as $kh)
                                <option value="{{ $kh->id }}">{{ $kh->ten_khoa_hoc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm lớp</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
