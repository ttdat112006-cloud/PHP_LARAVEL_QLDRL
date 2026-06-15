@extends('layouts.app')

@section('title', 'Quản lý Người Dùng')
@section('page-title', 'Quản lý Tài Khoản')

@section('page-actions')
<a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
    <i class="fas fa-user-plus me-1"></i>Thêm tài khoản
</a>
@endsection

@section('content')
<!-- Filter bar -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('admin.users') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm tên hoặc tên đăng nhập..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">Tất cả vai trò</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->ma_role }}" {{ request('role') == $role->ma_role ? 'selected' : '' }}>{{ $role->ten_role }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Lọc</button>
                <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Users list -->
<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Họ và tên</th>
                        <th>Tên đăng nhập</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">{{ $user->ho_ten }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $user->role->ten_role ?? 'N/A' }}</span>
                            </td>
                            <td>
                                @if($user->trang_thai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Bị khóa</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary me-1">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xác nhận xóa tài khoản?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Không tìm thấy người dùng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-3 px-2">
    {{ $users->links('pagination::bootstrap-5') }}
</div>
@endsection
