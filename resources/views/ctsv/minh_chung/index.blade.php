@extends('layouts.app')

@section('title', 'Duyet minh chung')
@section('page-title', 'Danh sach minh chung')

@section('content')
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('ctsv.mc') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label text-secondary small fw-bold">Trang thai</label>
                <select name="trang_thai" class="form-select">
                    <option value="">Tat ca</option>
                    <option value="Chờ duyệt" {{ request('trang_thai') === 'Chờ duyệt' ? 'selected' : '' }}>Cho duyet</option>
                    <option value="Hợp lệ" {{ request('trang_thai') === 'Hợp lệ' ? 'selected' : '' }}>Hop le</option>
                    <option value="Cần bổ sung" {{ request('trang_thai') === 'Cần bổ sung' ? 'selected' : '' }}>Can bo sung</option>
                    <option value="Không hợp lệ" {{ request('trang_thai') === 'Không hợp lệ' ? 'selected' : '' }}>Khong hop le</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary px-4 me-2">
                    <i class="fas fa-filter me-2"></i>Loc
                </button>
                <a href="{{ route('ctsv.mc') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Sinh vien / Lop</th>
                        <th>Tieu chi</th>
                        <th>Mo ta</th>
                        <th>Minh chung</th>
                        <th>Trang thai</th>
                        <th>Nguoi duyet</th>
                        <th class="text-end pe-4">Thao tac</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mcs as $mc)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $mc->phieu->sinhVien->ho_ten ?? 'N/A' }}</div>
                                <div class="small text-muted">MSSV: {{ $mc->phieu->sinhVien->ma_sv ?? 'N/A' }} ({{ $mc->phieu->sinhVien->lop->ma_lop ?? 'N/A' }})</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border font-monospace">{{ $mc->tieuChi->ma_tc ?? 'N/A' }}</span>
                                <div class="small text-muted text-truncate" style="max-width: 180px;">{{ $mc->tieuChi->ten_tc ?? '' }}</div>
                            </td>
                            <td class="text-wrap small text-secondary" style="max-width: 250px;">{{ $mc->mo_ta }}</td>
                            <td>
                                <a href="{{ asset($mc->url_xem_truoc ?? $mc->duong_dan) }}" target="_blank" class="btn btn-xs btn-outline-primary d-inline-flex align-items-center">
                                    <i class="fas fa-file me-1"></i>{{ $mc->ten_goc ?? $mc->ten_file ?? 'Xem tep' }}
                                </a>
                                @if($mc->ly_do_tu_choi)
                                    <div class="small text-danger mt-1">{{ $mc->ly_do_tu_choi }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border">{{ $mc->trang_thai_xu_ly ?? $mc->trang_thai }}</span>
                                @if($mc->han_bo_sung)<div class="small text-danger mt-1">Hạn: {{ $mc->han_bo_sung->format('d/m/Y H:i') }}</div>@endif
                                @if($mc->so_lan_bo_sung)<div class="small text-muted">Nộp lại {{ $mc->so_lan_bo_sung }} lần</div>@endif
                            </td>
                            <td class="small text-muted">{{ $mc->duyetBoi->ho_ten ?? 'Chua duyet' }}</td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#duyetMcModal{{ $mc->id }}">
                                    <i class="fas fa-check-circle me-1"></i>Duyet
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="duyetMcModal{{ $mc->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow" style="border-radius: 12px;">
                                    <form action="{{ route('ctsv.mc.duyet', $mc->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header border-bottom-0">
                                            <h5 class="modal-title fw-bold">Duyet minh chung</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body py-3">
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Sinh vien nop</label>
                                                <input type="text" class="form-control" value="{{ $mc->phieu->sinhVien->ho_ten ?? 'N/A' }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Mo ta cua sinh vien</label>
                                                <textarea class="form-control" rows="3" disabled>{{ $mc->mo_ta }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Danh gia</label>
                                                <select name="trang_thai" class="form-select" required>
                                                    <option value="Hợp lệ" {{ $mc->trang_thai == 'Hợp lệ' ? 'selected' : '' }}>Hop le</option>
                                                    <option value="Cần bổ sung" {{ ($mc->trang_thai_xu_ly ?? $mc->trang_thai) == 'Cần bổ sung' ? 'selected' : '' }}>Can bo sung</option>
                                                    <option value="Không hợp lệ" {{ ($mc->trang_thai_xu_ly ?? $mc->trang_thai) == 'Không hợp lệ' ? 'selected' : '' }}>Khong hop le</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Ghi chu duyet</label>
                                                <textarea name="ghi_chu_duyet" class="form-control" rows="3">{{ $mc->ghi_chu_duyet }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Han bo sung (neu yeu cau bo sung)</label>
                                                <input type="datetime-local" name="han_bo_sung" class="form-control" value="{{ $mc->han_bo_sung?->format('Y-m-d\TH:i') }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold">Ly do / noi dung can bo sung</label>
                                                <textarea name="ly_do_tu_choi" class="form-control" rows="2">{{ $mc->ly_do_tu_choi }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Huy</button>
                                            <button type="submit" class="btn btn-primary px-4">Xac nhan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Khong tim thay minh chung nao.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end px-2">
    {{ $mcs->links('pagination::bootstrap-5') }}
</div>
@endsection
