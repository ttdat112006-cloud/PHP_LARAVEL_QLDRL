@extends('layouts.app')

@section('title', 'Quản lý Khoa')
@section('page-title', 'Danh sách Khoa')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createKhoaModal">
    <i class="fas fa-plus me-1"></i>Thêm Khoa
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã Khoa</th>
                        <th>Tên Khoa</th>
                        <th>Số Lớp</th>
                        <th>Số Sinh Viên</th>
                        <th>Mô tả</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($khoas as $khoa)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $khoa->ma_khoa }}</td>
                            <td>{{ $khoa->ten_khoa }}</td>
                            <td>{{ $khoa->lops_count }}</td>
                            <td>{{ $khoa->sinh_viens_count }}</td>
                            <td>{{ Str::limit($khoa->mo_ta, 50) }}</td>
                            <td>
                                @if($khoa->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Ngưng hoạt động</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editKhoaModal{{ $khoa->id }}">
                                    <i class="fas fa-edit"></i> Sửa
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Edit Khoa -->
                        <div class="modal fade" id="editKhoaModal{{ $khoa->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                    <form action="{{ route('admin.khoa.update', $khoa->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-bottom-0">
                                            <h5 class="modal-title fw-bold">Chỉnh sửa Khoa</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body py-3">
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Mã Khoa</label>
                                                <input type="text" class="form-control" value="{{ $khoa->ma_khoa }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Tên Khoa</label>
                                                <input type="text" name="ten_khoa" class="form-control" required value="{{ $khoa->ten_khoa }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Mô tả</label>
                                                <textarea name="mo_ta" class="form-control" rows="3">{{ $khoa->mo_ta }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Trạng thái</label>
                                                <select name="trang_thai" class="form-select" required>
                                                    <option value="1" {{ $khoa->trang_thai ? 'selected' : '' }}>Hoạt động</option>
                                                    <option value="0" {{ !$khoa->trang_thai ? 'selected' : '' }}>Ngưng hoạt động</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Chưa có khoa nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $khoas->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create Khoa -->
<div class="modal fade" id="createKhoaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.khoa.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Khoa Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Khoa</label>
                        <input type="text" name="ma_khoa" class="form-control" required placeholder="VD: CNTT...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên Khoa</label>
                        <input type="text" name="ten_khoa" class="form-control" required placeholder="VD: Công nghệ thông tin...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="3" placeholder="Nhập mô tả ngắn..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm khoa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
