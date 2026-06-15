@extends('layouts.app')

@section('title', 'Giải Quyết Khiếu Nại')
@section('page-title', 'Danh sách Khiếu nại')

@section('content')
<!-- Filter bar -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('ctsv.kn') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label text-secondary small fw-bold">Lọc theo Trạng thái</label>
                <select name="trang_thai" class="form-select">
                    <option value="">Tất cả các trạng thái</option>
                    <option value="Chờ xử lý" {{ request('trang_thai') === 'Chờ xử lý' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="Đang xử lý" {{ request('trang_thai') === 'Đang xử lý' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="Đã giải quyết" {{ request('trang_thai') === 'Đã giải quyết' ? 'selected' : '' }}>Đã giải quyết</option>
                    <option value="Từ chối" {{ request('trang_thai') === 'Từ chối' ? 'selected' : '' }}>Từ chối</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary px-4 me-2">
                    <i class="fas fa-filter me-2"></i>Lọc danh sách
                </button>
                <a href="{{ route('ctsv.kn') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- List table -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Sinh viên</th>
                        <th>Đợt đánh giá</th>
                        <th>Nội dung khiếu nại</th>
                        <th>Điểm đề nghị</th>
                        <th>Trạng thái</th>
                        <th>Ngày gửi</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kns as $kn)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $kn->sinhVien->ho_ten ?? 'N/A' }}</div>
                                <div class="small text-muted">MSSV: {{ $kn->sinhVien->ma_sinh_vien ?? 'N/A' }}</div>
                            </td>
                            <td>{{ $kn->phieu->dot->ten_dot ?? 'N/A' }}</td>
                            <td class="text-wrap small text-secondary" style="max-width: 300px;">{{ $kn->noi_dung }}</td>
                            <td><span class="badge bg-light text-primary border fw-bold">{{ $kn->diem_de_nghi_thay_doi ?? 0 }}đ</span></td>
                            <td>
                                @if($kn->trang_thai === 'Chờ xử lý')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chờ xử lý</span>
                                @elseif($kn->trang_thai === 'Đang xử lý')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">Đang xử lý</span>
                                @elseif($kn->trang_thai === 'Đã giải quyết')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Đã giải quyết</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Từ chối</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($kn->created_at)->format('d/m/Y H:i') }}</td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#xuLyKnModal{{ $kn->id }}">
                                    <i class="fas fa-gavel me-1"></i>Xử lý
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Xử lý khiếu nại -->
                        <div class="modal fade" id="xuLyKnModal{{ $kn->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                    <form action="{{ route('ctsv.kn.xu_ly', $kn->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header border-bottom-0">
                                            <h5 class="modal-title fw-bold">Xử lý yêu cầu khiếu nại</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body py-3">
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Nội dung khiếu nại của Sinh viên</label>
                                                <div class="p-3 bg-light rounded border text-secondary small">{{ $kn->noi_dung }}</div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Điểm đề nghị thay đổi</label>
                                                <input type="text" class="form-control" value="{{ $kn->diem_de_nghi_thay_doi ?? 0 }} điểm" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Trạng thái xử lý</label>
                                                <select name="trang_thai" class="form-select" required>
                                                    <option value="Đang xử lý" {{ $kn->trang_thai == 'Đang xử lý' ? 'selected' : '' }}>Đang xử lý</option>
                                                    <option value="Đã giải quyết" {{ $kn->trang_thai == 'Đã giải quyết' ? 'selected' : '' }}>Đã giải quyết (Chấp nhận)</option>
                                                    <option value="Từ chối" {{ $kn->trang_thai == 'Từ chối' ? 'selected' : '' }}>Từ chối khiếu nại</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Kết quả / Phản hồi xử lý</label>
                                                <textarea name="ket_qua_xu_ly" class="form-control" rows="4" placeholder="Nhập câu trả lời hoặc quyết định xử lý..." required>{{ $kn->ket_qua_xu_ly }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-primary px-4">Lưu kết quả</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-gavel fs-2 mb-3"></i>
                                <p class="mb-0">Không tìm thấy khiếu nại nào.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $kns->links('pagination::bootstrap-5') }}
</div>
@endsection
