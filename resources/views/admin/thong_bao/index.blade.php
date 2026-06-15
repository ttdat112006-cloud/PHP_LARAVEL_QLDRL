@extends('layouts.app')

@section('title', 'Thông Báo')
@section('page-title', 'Danh sách Thông báo hệ thống')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createThongBaoModal">
    <i class="fas fa-paper-plane me-1"></i>Gửi Thông báo
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 25%;">Tiêu đề</th>
                        <th style="width: 40%;">Nội dung</th>
                        <th style="width: 15%;">Đơn vị / Loại</th>
                        <th style="width: 10%;">Gửi bởi</th>
                        <th style="width: 10%;">Ngày gửi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tbs as $tb)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $tb->tieu_de }}</td>
                            <td class="text-wrap small text-secondary">{{ Str::limit($tb->noi_dung, 200) }}</td>
                            <td>
                                <span class="badge bg-light text-secondary border">{{ $tb->loai }}</span>
                                <div class="small text-muted mt-1">Đối tượng: {{ $tb->doi_tuong_nhan }}</div>
                            </td>
                            <td>{{ $tb->guiBoi->ho_ten ?? 'Hệ thống' }}</td>
                            <td class="small text-muted">{{ \Carbon\Carbon::parse($tb->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Chưa có thông báo nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $tbs->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create ThongBao -->
<div class="modal fade" id="createThongBaoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.thong_bao.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Gửi Thông báo mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Tiêu đề thông báo</label>
                        <input type="text" name="tieu_de" class="form-control" required placeholder="Nhập tiêu đề...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Nội dung thông báo</label>
                        <textarea name="noi_dung" class="form-control" rows="5" required placeholder="Nhập nội dung chi tiết..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Loại tin</label>
                            <select name="loai" class="form-select" required>
                                <option value="Chung">Thông báo chung</option>
                                <option value="Đợt đánh giá">Đợt đánh giá</option>
                                <option value="Khẩn cấp">Khẩn cấp</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Cách thức gửi</label>
                            <select name="doi_tuong_nhan" class="form-select" required onchange="toggleThongBaoDoiTuong(this)">
                                <option value="Tất cả">Tất cả người dùng</option>
                                <option value="Khoa">Gửi theo Khoa</option>
                                <option value="Lớp">Gửi theo Lớp</option>
                                <option value="Vai trò">Gửi theo Vai trò</option>
                            </select>
                        </div>
                    </div>

                    <!-- Khoa select -->
                    <div class="mb-3 d-none" id="tbKhoaDiv">
                        <label class="form-label text-secondary small fw-bold">Chọn Khoa nhận</label>
                        <select name="khoa_id" class="form-select">
                            @foreach($khoas as $k)
                                <option value="{{ $k->id }}">{{ $k->ten_khoa }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lop select -->
                    <div class="mb-3 d-none" id="tbLopDiv">
                        <label class="form-label text-secondary small fw-bold">Chọn Lớp nhận</label>
                        <select name="lop_id" class="form-select">
                            @foreach($lops as $l)
                                <option value="{{ $l->id }}">{{ $l->ma_lop }} - {{ $l->ten_lop }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Role select -->
                    <div class="mb-3 d-none" id="tbRoleDiv">
                        <label class="form-label text-secondary small fw-bold">Chọn Vai trò nhận</label>
                        <select name="role_nhan" class="form-select">
                            @foreach($roles as $r)
                                <option value="{{ $r->ma_role }}">{{ $r->ten_role }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Phát hành</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleThongBaoDoiTuong(select) {
        const val = select.value;
        const khoaDiv = document.getElementById('tbKhoaDiv');
        const lopDiv = document.getElementById('tbLopDiv');
        const roleDiv = document.getElementById('tbRoleDiv');

        khoaDiv.classList.add('d-none');
        lopDiv.classList.add('d-none');
        roleDiv.classList.add('d-none');

        if (val === 'Khoa') {
            khoaDiv.classList.remove('d-none');
        } else if (val === 'Lớp') {
            lopDiv.classList.remove('d-none');
        } else if (val === 'Vai trò') {
            roleDiv.classList.remove('d-none');
        }
    }
</script>
@endpush
@endsection
