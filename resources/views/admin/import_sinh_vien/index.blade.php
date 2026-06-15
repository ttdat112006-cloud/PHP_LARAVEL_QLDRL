@extends('layouts.app')

@section('title', 'Import sinh vien')
@section('page-title', 'Import sinh vien tu CSV')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Tai file CSV</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.import_sv.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">File CSV</label>
                        <input type="file" name="file" class="form-control" accept=".csv,.txt" required>
                    </div>
                    <div class="alert alert-info small mb-3">
                        Cot bat buoc: <strong>ma_sv, ho_ten, email, ma_lop</strong>.
                        Cot tuy chon: <strong>so_dien_thoai, gioi_tinh, ngay_sinh</strong>.
                        Mat khau mac dinh se la ma sinh vien.
                    </div>
                    <button class="btn btn-primary w-100">Import sinh vien</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Lich su import</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">File</th>
                                <th>Trang thai</th>
                                <th class="text-center">Tong</th>
                                <th class="text-center">Thanh cong</th>
                                <th class="text-center">Loi</th>
                                <th>Nguoi import</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($imports as $import)
                                <tr>
                                    <td class="ps-4">{{ $import->ten_file }}</td>
                                    <td><span class="badge bg-secondary-subtle text-secondary border">{{ $import->trang_thai }}</span></td>
                                    <td class="text-center">{{ $import->tong_dong }}</td>
                                    <td class="text-center text-success fw-bold">{{ $import->so_dong_thanh_cong }}</td>
                                    <td class="text-center text-danger fw-bold">{{ $import->so_dong_loi }}</td>
                                    <td>{{ $import->importBoi?->ho_ten }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Chua co lan import nao.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3 px-2">
            {{ $imports->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
