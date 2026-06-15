@extends('layouts.app')

@section('title', 'Nam hoc va hoc ky')
@section('page-title', 'Nam hoc va hoc ky')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Them nam hoc</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.nam_hoc.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ma nam hoc</label>
                        <input type="text" name="ma_nam_hoc" class="form-control" required placeholder="2025-2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ten nam hoc</label>
                        <input type="text" name="ten_nam_hoc" class="form-control" required placeholder="Nam hoc 2025-2026">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Nam bat dau</label>
                            <input type="number" name="nam_bat_dau" class="form-control" required min="2000" max="2100">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Nam ket thuc</label>
                            <input type="number" name="nam_ket_thuc" class="form-control" required min="2001" max="2101">
                        </div>
                    </div>
                    <button class="btn btn-primary w-100">Luu nam hoc</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-4" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Them hoc ky</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.hoc_ky.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Nam hoc</label>
                        <select name="nam_hoc_id" class="form-select" required>
                            @foreach($namHocs as $namHoc)
                                <option value="{{ $namHoc->id }}">{{ $namHoc->ten_nam_hoc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ma hoc ky</label>
                        <input type="text" name="ma_hoc_ky" class="form-control" required placeholder="HK1_2025_2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Ten hoc ky</label>
                        <input type="text" name="ten_hoc_ky" class="form-control" required placeholder="Hoc ky 1 nam hoc 2025-2026">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Thu tu</label>
                            <input type="number" name="thu_tu" class="form-control" required min="1" max="3">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Bat dau</label>
                            <input type="date" name="ngay_bat_dau" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Ket thuc</label>
                            <input type="date" name="ngay_ket_thuc" class="form-control">
                        </div>
                    </div>
                    <button class="btn btn-outline-primary w-100">Luu hoc ky</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Danh sach nam hoc</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Ma</th>
                                <th>Ten nam hoc</th>
                                <th>Khoang nam</th>
                                <th>Hoc ky</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($namHocs as $namHoc)
                                <tr>
                                    <td class="ps-4 font-monospace fw-bold">{{ $namHoc->ma_nam_hoc }}</td>
                                    <td>{{ $namHoc->ten_nam_hoc }}</td>
                                    <td>{{ $namHoc->nam_bat_dau }} - {{ $namHoc->nam_ket_thuc }}</td>
                                    <td>
                                        @forelse($namHoc->hocKys as $hocKy)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1 mb-1">
                                                {{ $hocKy->ten_hoc_ky }}
                                            </span>
                                        @empty
                                            <span class="text-muted">Chua co hoc ky</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Chua co nam hoc.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3 px-2">
            {{ $namHocs->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
