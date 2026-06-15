@extends('layouts.admin')

@section('title', $item['label'])
@section('heading', $item['label'])
@section('subtitle', $item['description'])

@php
    $visibleColumns = $columns->pluck('name')->take(8)->all();
    $rows = $table['rows'];
@endphp

@section('content')
    <div class="card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">{{ $item['label'] }}</h2>
                <div class="module-desc" style="margin-top: 6px;">
                    Mã module: <strong>{{ $item['code'] }}</strong> · Bảng dữ liệu: <strong>{{ $item['table'] }}</strong>
                </div>
            </div>
            <span class="badge">{{ $table['exists'] ? 'Sẵn sàng CRUD' : 'Chưa có bảng' }}</span>
        </div>

        <div class="panel-body">
            @if(! $table['exists'])
                <div class="empty-state">
                    Bảng <strong>{{ $table['name'] }}</strong> chưa tồn tại trong database đang kết nối.
                    Hãy import/migrate schema trong <strong>database/sql/qlrl_database.sql</strong>, module này sẽ tự hoạt động.
                </div>
            @else
                <div class="toolbar">
                    <form action="{{ route('admin.module', $item['code']) }}" method="GET" class="search-form">
                        <input class="search-box" type="search" name="q" value="{{ $table['search'] }}" placeholder="Tìm kiếm trong {{ $item['label'] }}...">
                        <button class="btn btn-secondary" type="submit">Tìm</button>
                    </form>
                    <a class="btn" href="{{ route('admin.module.create', $item['code']) }}">Thêm mới</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($rows->isEmpty())
                    <div class="empty-state">
                        Bảng <strong>{{ $table['name'] }}</strong> đã tồn tại nhưng chưa có dữ liệu.
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    @foreach($visibleColumns as $column)
                                        <th>{{ $column }}</th>
                                    @endforeach
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    <tr>
                                        @foreach($visibleColumns as $column)
                                            @php
                                                $value = $row->{$column} ?? '';
                                                $displayValue = is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE);
                                            @endphp
                                            <td>{{ \Illuminate\Support\Str::limit($displayValue, 80) }}</td>
                                        @endforeach
                                        <td>
                                            <div class="row-actions">
                                                <a class="link-action" href="{{ route('admin.module.edit', [$item['code'], $row->id]) }}">Sửa</a>
                                                <form action="{{ route('admin.module.destroy', [$item['code'], $row->id]) }}" method="POST" onsubmit="return confirm('Xóa bản ghi #{{ $row->id }} khỏi {{ $item['label'] }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="link-danger" type="submit">Xóa</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrap">
                        {{ $rows->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
