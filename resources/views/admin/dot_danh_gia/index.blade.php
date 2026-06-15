@extends('layouts.app')

@section('title', 'Dot danh gia')
@section('page-title', 'Cau hinh dot danh gia ren luyen')

@section('page-actions')
<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createDotModal">
    <i class="fas fa-plus me-1"></i>Tao dot danh gia
</button>
@endsection

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Ten dot / Hoc ky</th>
                        <th>Bat dau</th>
                        <th>Ket thuc</th>
                        <th>Quy tac</th>
                        <th>Nguoi tao</th>
                        <th>Trang thai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dots as $dot)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $dot->ten_dot }}</div>
                                <div class="small text-muted">
                                    Hoc ky: {{ $dot->hocKy?->ten_hoc_ky ?? $dot->hoc_ky }}
                                    | Nam hoc: {{ $dot->hocKy?->namHoc?->ten_nam_hoc ?? $dot->nam_hoc }}
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($dot->ngay_bat_dau)->format('d/m/Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($dot->ngay_ket_thuc)->format('d/m/Y H:i') }}</td>
                            <td>{{ $dot->quyTac->ten_qt ?? 'Mac dinh' }}</td>
                            <td>{{ $dot->createdBy->ho_ten ?? 'He thong' }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                    {{ $dot->trang_thai }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Chua co dot danh gia nao.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $dots->links('pagination::bootstrap-5') }}
</div>

<div class="modal fade" id="createDotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <form action="{{ route('admin.dot.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Tao dot danh gia moi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ma dot</label>
                        <input type="text" name="ma_dot" class="form-control" required placeholder="DOT_2025_HK1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ten dot danh gia</label>
                        <input type="text" name="ten_dot" class="form-control" required placeholder="Cham diem ren luyen hoc ky 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Hoc ky da cau hinh</label>
                        <select name="hoc_ky_id" class="form-select">
                            <option value="">Khong chon</option>
                            @foreach($hocKys as $hocKy)
                                <option value="{{ $hocKy->id }}">{{ $hocKy->ten_hoc_ky }} - {{ $hocKy->namHoc?->ten_nam_hoc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Hoc ky hien thi</label>
                            <input type="text" name="hoc_ky" class="form-control" required placeholder="Hoc ky 1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Nam hoc hien thi</label>
                            <input type="text" name="nam_hoc" class="form-control" required placeholder="2025-2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Quy tac ap dung</label>
                        <select name="quy_tac_id" class="form-select" required>
                            @foreach($qts as $qt)
                                <option value="{{ $qt->id }}">{{ $qt->ten_qt }} (Max: {{ $qt->tong_diem_max }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngay bat dau</label>
                            <input type="datetime-local" name="ngay_bat_dau" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ngay ket thuc</label>
                            <input type="datetime-local" name="ngay_ket_thuc" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Mo ta them</label>
                        <textarea name="mo_ta" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Huy</button>
                    <button type="submit" class="btn btn-primary px-4">Tao dot</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
