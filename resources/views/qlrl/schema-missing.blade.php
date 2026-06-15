@extends('qlrl.layout')

@section('title', 'Thiếu schema')

@section('content')
    <div class="card">
        <h1>Database chưa theo schema mới</h1>
        <p class="muted">Các bảng sau chưa tồn tại trong database hiện tại:</p>
        <ul>
            @foreach($missing as $table)
                <li><strong>{{ $table }}</strong></li>
            @endforeach
        </ul>
        <p>Hãy chạy/import các migration trong thư mục <strong>database/migrations</strong> trước khi dùng portal mới.</p>
    </div>
@endsection
