@extends('layouts.app')

@section('title', 'Quản lý Đợt Đánh Giá')
@section('page-title', 'Danh sách Đợt đánh giá')

@section('content')
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Tên đợt</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Quy tắc tính điểm</th>
                        <th>Trạng thái</th>
                        <th>Người tạo</th>
                        <th class="text-end pe-4">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dots as $dot)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-secondary">{{ $dot->ten_dot }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($dot->ngay_bat_dau)->format('d/m/Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($dot->ngay_ket_thuc)->format('d/m/Y H:i') }}</td>
                            <td>{{ $dot->quyTac->ten_quy_tac ?? 'Mặc định' }}</td>
                            <td>
                                @if($dot->trang_thai === 'Đang mở')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5">Đang mở</span>
                                @elseif($dot->trang_thai === 'Đã đóng')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1.5">Đã đóng</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1.5">Đã khóa</span>
                                @endif
                            </td>
                            <td>{{ $dot->createdBy->ho_ten ?? 'Hệ thống' }}</td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <!-- Change status -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-toggle-on me-1"></i>Trạng thái
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: 8px;">
                                        <li>
                                            <form action="{{ route('ctsv.dot.toggle', $dot->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hanh_dong" value="Mo">
                                                <button type="submit" class="dropdown-item py-2 {{ $dot->trang_thai == 'Đang mở' ? 'disabled text-muted' : '' }}"><i class="fas fa-lock-open text-success me-2"></i>Mở đợt</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('ctsv.dot.toggle', $dot->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hanh_dong" value="Dong">
                                                <button type="submit" class="dropdown-item py-2 {{ $dot->trang_thai == 'Đã đóng' ? 'disabled text-muted' : '' }}"><i class="fas fa-lock text-warning me-2"></i>Đóng đợt</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('ctsv.dot.toggle', $dot->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hanh_dong" value="Khoa">
                                                <button type="submit" class="dropdown-item py-2 {{ $dot->trang_thai == 'Đã khóa' ? 'disabled text-muted' : '' }}"><i class="fas fa-ban text-danger me-2"></i>Khóa đợt</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Lock Results -->
                                <button type="button" class="btn btn-sm btn-outline-danger ms-1" data-bs-toggle="modal" data-bs-target="#khoaModal{{ $dot->id }}" {{ $dot->trang_thai == 'Đã khóa' ? 'disabled' : '' }}>
                                    <i class="fas fa-lock me-1"></i>Khóa KQ
                                </button>

                                <!-- Extension -->
                                <button type="button" class="btn btn-sm btn-outline-primary ms-1" data-bs-toggle="modal" data-bs-target="#giaHanModal{{ $dot->id }}">
                                    <i class="fas fa-clock-rotate-left me-1"></i>Gia hạn
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Gia hạn -->
                        <div class="modal fade" id="giaHanModal{{ $dot->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                    <form action="{{ route('ctsv.dot.gia_han', $dot->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header border-bottom-0">
                                            <h5 class="modal-title fw-bold">Gia hạn thời gian đánh giá</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body py-3">
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Đợt đánh giá</label>
                                                <input type="text" class="form-control" value="{{ $dot->ten_dot }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Đối tượng gia hạn</label>
                                                <select name="doi_tuong" class="form-select" required onchange="toggleGiaHanFields(this, {{ $dot->id }})">
                                                    <option value="Khoa">Khoa</option>
                                                    <option value="Lớp">Lớp</option>
                                                    <option value="Sinh viên">Sinh viên</option>
                                                </select>
                                            </div>

                                            <!-- Khoa field -->
                                            <div class="mb-3" id="giaHanKhoaDiv{{ $dot->id }}">
                                                <label class="form-label text-secondary small fw-bold">Chọn Khoa</label>
                                                <select name="khoa_id" class="form-select">
                                                    @foreach(\App\Models\Khoa::where('trang_thai', true)->get() as $khoa)
                                                        <option value="{{ $khoa->id }}">{{ $khoa->ten_khoa }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Lop field -->
                                            <div class="mb-3 d-none" id="giaHanLopDiv{{ $dot->id }}">
                                                <label class="form-label text-secondary small fw-bold">Chọn Lớp</label>
                                                <select name="lop_id" class="form-select">
                                                    @foreach(\App\Models\Lop::all() as $lop)
                                                        <option value="{{ $lop->id }}">{{ $lop->ma_lop }} - {{ $lop->ten_lop }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Sinh Vien field -->
                                            <div class="mb-3 d-none" id="giaHanSvDiv{{ $dot->id }}">
                                                <label class="form-label text-secondary small fw-bold">Chọn Sinh viên (nhập ID/Mã)</label>
                                                <select name="sv_id" class="form-select">
                                                    @foreach(\App\Models\SinhVien::all() as $sv)
                                                        <option value="{{ $sv->id }}">{{ $sv->ma_sinh_vien }} - {{ $sv->ho_ten }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Hạn gia hạn mới</label>
                                                <input type="datetime-local" name="ngay_gia_han" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Lý do gia hạn</label>
                                                <textarea name="ly_do" class="form-control" rows="3" placeholder="Nhập lý do gia hạn..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-primary px-4">Lưu lại</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Khóa KQ -->
                        <div class="modal fade" id="khoaModal{{ $dot->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                    <form action="{{ route('ctsv.dot.khoa', $dot->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header border-bottom-0">
                                            <h5 class="modal-title fw-bold">Khóa kết quả điểm rèn luyện</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body py-3">
                                            <div class="alert alert-warning small border-0 mb-3" style="border-radius: 8px;">
                                                <i class="fas fa-exclamation-triangle me-2"></i>Các phiếu điểm của đối tượng được chọn sẽ chuyển sang trạng thái <strong>Đã khóa</strong> và không thể chỉnh sửa thêm.
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Đối tượng khóa</label>
                                                <select name="doi_tuong" class="form-select" required onchange="toggleKhoaFields(this, {{ $dot->id }})">
                                                    <option value="Tất cả">Tất cả</option>
                                                    <option value="Khoa">Khoa</option>
                                                    <option value="Lớp">Lớp</option>
                                                </select>
                                            </div>

                                            <!-- Khoa field -->
                                            <div class="mb-3 d-none" id="khoaKhoaDiv{{ $dot->id }}">
                                                <label class="form-label text-secondary small fw-bold">Chọn Khoa</label>
                                                <select name="khoa_id" class="form-select">
                                                    @foreach(\App\Models\Khoa::where('trang_thai', true)->get() as $khoa)
                                                        <option value="{{ $khoa->id }}">{{ $khoa->ten_khoa }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Lop field -->
                                            <div class="mb-3 d-none" id="khoaLopDiv{{ $dot->id }}">
                                                <label class="form-label text-secondary small fw-bold">Chọn Lớp</label>
                                                <select name="lop_id" class="form-select">
                                                    @foreach(\App\Models\Lop::all() as $lop)
                                                        <option value="{{ $lop->id }}">{{ $lop->ma_lop }} - {{ $lop->ten_lop }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Ghi chú khóa</label>
                                                <textarea name="ghi_chu" class="form-control" rows="3" placeholder="Ghi chú..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-danger px-4">Đồng ý khóa</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fs-2 mb-3"></i>
                                <p class="mb-0">Chưa có đợt đánh giá nào được tạo.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $dots->links('pagination::bootstrap-5') }}
</div>

@push('scripts')
<script>
    function toggleGiaHanFields(select, dotId) {
        const val = select.value;
        const khoaDiv = document.getElementById('giaHanKhoaDiv' + dotId);
        const lopDiv = document.getElementById('giaHanLopDiv' + dotId);
        const svDiv = document.getElementById('giaHanSvDiv' + dotId);

        khoaDiv.classList.add('d-none');
        lopDiv.classList.add('d-none');
        svDiv.classList.add('d-none');

        if (val === 'Khoa') {
            khoaDiv.classList.remove('d-none');
        } else if (val === 'Lớp') {
            lopDiv.classList.remove('d-none');
        } else if (val === 'Sinh viên') {
            svDiv.classList.remove('d-none');
        }
    }

    function toggleKhoaFields(select, dotId) {
        const val = select.value;
        const khoaDiv = document.getElementById('khoaKhoaDiv' + dotId);
        const lopDiv = document.getElementById('khoaLopDiv' + dotId);

        khoaDiv.classList.add('d-none');
        lopDiv.classList.add('d-none');

        if (val === 'Khoa') {
            khoaDiv.classList.remove('d-none');
        } else if (val === 'Lớp') {
            lopDiv.classList.remove('d-none');
        }
    }
</script>
@endpush
@endsection
