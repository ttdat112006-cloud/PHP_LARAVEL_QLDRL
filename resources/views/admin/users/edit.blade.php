@extends('layouts.app')

@section('title', 'Chỉnh sửa tài khoản')
@section('page-title', 'Chỉnh sửa Tài Khoản')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px; max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Tên đăng nhập (Username)</label>
                <input type="text" class="form-control" value="{{ $user->username }}" disabled>
            </div>
            
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Nhập email..." required value="{{ old('email', $user->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Họ và tên</label>
                <input type="text" name="ho_ten" class="form-control" placeholder="Nhập họ và tên..." required value="{{ old('ho_ten', $user->ho_ten) }}">
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Mật khẩu mới (Để trống nếu không thay đổi)</label>
                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu mới...">
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Vai trò</label>
                <select name="role_id" class="form-select" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->ten_role }} ({{ $role->ma_role }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Trạng thái</label>
                <select name="trang_thai" class="form-select" required>
                    <option value="1" {{ $user->trang_thai ? 'selected' : '' }}>Hoạt động</option>
                    <option value="0" {{ !$user->trang_thai ? 'selected' : '' }}>Khóa tài khoản</option>
                </select>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Hủy</a>
                <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
