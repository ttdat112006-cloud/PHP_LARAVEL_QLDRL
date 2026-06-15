@extends('layouts.app')

@section('title', 'Phân công Cố vấn')
@section('page-title', 'Phân công Cố vấn phụ trách Lớp')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
    <i class="fas fa-plus me-1"></i>Thêm Phân công
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Cố vấn học tập</th>
                        <th>Lớp hành chính</th>
                        <th>Học kỳ / Năm học</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $asn)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $asn->coVan->ho_ten ?? 'N/A' }}</div>
                                <div class="small text-muted">Mã: {{ $asn->coVan->ma_cv ?? '' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace fw-bold fs-7">{{ $asn->lop->ma_lop ?? 'N/A' }}</span>
                                <div class="small text-muted">{{ $asn->lop->ten_lop ?? '' }}</div>
                            </td>
                            <td>{{ $asn->hoc_ky }}</td>
                            <td>
                                @if($asn->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Đang phân công</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Hủy</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Chưa có phân công nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $assignments->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Create Assignment -->
<div class="modal fade" id="createAssignmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.phan_cong.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Phân công Cố vấn học tập</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Chọn Cố vấn</label>
                        <select name="co_van_id" class="form-select" required>
                            @foreach($coVans as $cv)
                                <option value="{{ $cv->id }}">{{ $cv->ma_cv }} - {{ $cv->ho_ten }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Chọn Lớp</label>
                        <select name="lop_id" class="form-select" required>
                            @foreach($lops as $lop)
                                <option value="{{ $lop->id }}">{{ $lop->ma_lop }} - {{ $lop->ten_lop }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Học kỳ / Năm học</label>
                        <input type="text" name="hoc_ky" class="form-control" required placeholder="VD: HK1 2025-2026...">
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Lưu Phân công</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
