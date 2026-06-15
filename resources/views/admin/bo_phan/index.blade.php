@extends('layouts.app')

@section('title', 'Quản lý Bộ phận')
@section('page-title', 'Danh sách Bộ phận & Cấp quyền')

@section('page-actions')
<div class="d-flex gap-2">
    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#assignUserModal">
        <i class="fas fa-user-shield me-1"></i>Gán quyền Bộ phận
    </button>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createBoPhanModal">
        <i class="fas fa-plus me-1"></i>Thêm Bộ phận
    </button>
</div>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã Bộ phận</th>
                        <th>Tên Bộ phận</th>
                        <th>Loại bộ phận</th>
                        <th>Khoa / CLB trực thuộc</th>
                        <th>Bộ phận Cha</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bps as $bp)
                        <tr>
                            <td class="ps-4 font-monospace fw-bold">{{ $bp->ma_bo_phan }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $bp->ten_bo_phan }}</div>
                                <div class="small text-muted">{{ Str::limit($bp->mo_ta, 80) }}</div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ $bp->loai_bo_phan }}</span>
                            </td>
                            <td>
                                @if($bp->khoa)
                                    Khoa: {{ $bp->khoa->ten_khoa }}
                                @elseif($bp->clb)
                                    CLB: {{ $bp->clb->ten_clb }}
                                @else
                                    <span class="text-muted small">Cấp trường / Khác</span>
                                @endif
                            </td>
                            <td>{{ $bp->boPhanCha->ten_bo_phan ?? 'Không có' }}</td>
                            <td>
                                @if($bp->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Khóa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Chưa có bộ phận nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $bps->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create BoPhan -->
<div class="modal fade" id="createBoPhanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.bo_phan.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Thêm Bộ phận Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mã Bộ phận</label>
                        <input type="text" name="ma_bo_phan" class="form-control" required placeholder="VD: BCH_DOAN_IT...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tên Bộ phận</label>
                        <input type="text" name="ten_bo_phan" class="form-control" required placeholder="VD: Ban Chấp hành Liên chi đoàn Khoa CNTT...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Loại bộ phận</label>
                        <select name="loai_bo_phan" class="form-select" required>
                            <option value="Khoa">Khoa</option>
                            <option value="Bộ môn">Bộ môn</option>
                            <option value="Phòng ban">Phòng ban</option>
                            <option value="Đoàn - Hội">Đoàn - Hội</option>
                            <option value="CLB">CLB</option>
                            <option value="Khác">Khác</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Trực thuộc Khoa (Nếu có)</label>
                        <select name="khoa_id" class="form-select">
                            <option value="">Không chọn</option>
                            @foreach($khoas as $k)
                                <option value="{{ $k->id }}">{{ $k->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Trực thuộc CLB (Nếu có)</label>
                        <select name="clb_id" class="form-select">
                            <option value="">Không chọn</option>
                            @foreach($clbs as $c)
                                <option value="{{ $c->id }}">{{ $c->ten_clb }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Bộ phận cha quản lý</label>
                        <select name="bo_phan_cha_id" class="form-select">
                            <option value="">Không có bộ phận cha</option>
                            @foreach($parents as $p)
                                <option value="{{ $p->id }}">{{ $p->ten_bo_phan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="2" placeholder="Ghi chú thêm..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Thêm bộ phận</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Assign User to BoPhan -->
<div class="modal fade" id="assignUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.bo_phan.gan_user') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Gán Người dùng vào Bộ phận</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Chọn Người dùng (User)</label>
                        <select name="user_id" class="form-select" required>
                            @foreach(\App\Models\User::all() as $u)
                                <option value="{{ $u->id }}">{{ $u->username }} ({{ $u->ho_ten }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Chọn Bộ phận</label>
                        <select name="bo_phan_id" class="form-select" required>
                            @foreach($parents as $bp)
                                <option value="{{ $bp->id }}">{{ $bp->ten_bo_phan }} ({{ $bp->loai_bo_phan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Chức vụ trong bộ phận</label>
                        <select name="chuc_vu_id" class="form-select">
                            <option value="">Không có / Thành viên</option>
                            @foreach(\App\Models\ChucVuBoPhan::all() as $cv)
                                <option value="{{ $cv->id }}">{{ $cv->ten_chuc_vu }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ngày bắt đầu nhiệm kỳ</label>
                        <input type="date" name="tu_ngay" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Gán quyền</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
