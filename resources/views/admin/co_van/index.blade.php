@extends('layouts.app')

@section('title', 'Quản lý Cố Vấn')
@section('page-title', 'Danh sách Cố vấn Học tập')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createCoVanModal">
    <i class="fas fa-plus me-1"></i>Thêm Cố vấn
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã Cố vấn</th>
                        <th>Họ và tên</th>
                        <th>Chức danh</th>
                        <th>Khoa</th>
                        <th>SĐT</th>
                        <th>Tài khoản</th>
                        <th>Lớp phụ trách</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coVans as $cv)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $cv->ma_cv }}</td>
                            <td>{{ $cv->ho_ten }}</td>
                            <td>{{ $cv->chuc_danh ?? 'N/A' }}</td>
                            <td>{{ $cv->khoa->ten_khoa ?? 'N/A' }}</td>
                            <td>{{ $cv->so_dien_thoai ?? 'N/A' }}</td>
                            <td>{{ $cv->user->username ?? 'N/A' }}</td>
                            <td>
                                @foreach($cv->phanCongCoVans as $pc)
                                    <span class="badge bg-light text-secondary border small">{{ $pc->lop->ma_lop ?? '' }}</span>
                                @endforeach
                            </td>
                            <td>
                                @if($cv->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Chưa có cố vấn nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $coVans->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create Advisor -->
<div class="modal fade" id="createCoVanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.co_van.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Cố vấn Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Liên kết Tài khoản (User)</label>
                        <select name="user_id" class="form-select" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->username }} ({{ $user->ho_ten }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Cố vấn (Mã giảng viên)</label>
                        <input type="text" name="ma_cv" class="form-control" required placeholder="VD: GV001...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Họ và tên</label>
                        <input type="text" name="ho_ten" class="form-control" required placeholder="Nhập tên cố vấn...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Chức danh</label>
                        <input type="text" name="chuc_danh" class="form-control" placeholder="VD: Tiến sĩ, Thạc sĩ...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Khoa</label>
                        <select name="khoa_id" class="form-select" required>
                            @foreach($khoas as $khoa)
                                <option value="{{ $khoa->id }}">{{ $khoa->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" class="form-control" placeholder="Nhập số điện thoại...">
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
