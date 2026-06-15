@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Thêm ' : 'Sửa ').$item['label'])
@section('heading', $mode === 'create' ? 'Thêm '.$item['label'] : 'Sửa '.$item['label'])
@section('subtitle', 'Bảng '.$item['table'].' · '.$item['description'])

@section('content')
    <div class="card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">{{ $mode === 'create' ? 'Tạo bản ghi mới' : 'Cập nhật bản ghi #'.$record->id }}</h2>
                <div class="module-desc" style="margin-top: 6px;">
                    Các trường được sinh tự động từ schema trong database.
                </div>
            </div>
            <a class="btn btn-secondary" href="{{ route('admin.module', $item['code']) }}">Quay lại</a>
        </div>

        <div class="panel-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="crud-form" action="{{ $mode === 'create' ? route('admin.module.store', $item['code']) : route('admin.module.update', [$item['code'], $record->id]) }}" method="POST">
                @csrf
                @if($mode === 'edit')
                    @method('PUT')
                @endif

                <div class="form-grid">
                    @foreach($columns as $column)
                        @php
                            $name = $column['name'];
                            $oldValue = old($name, $record->{$name} ?? $column['default']);
                            $type = $column['type'];
                            $options = $fieldOptions[$name] ?? null;
                            $isText = str_contains($type, 'text') || str_contains($name, 'mo_ta') || str_contains($name, 'ghi_chu') || str_contains($name, 'noi_dung');
                            $isDate = str_contains($type, 'date') && ! str_contains($type, 'datetime') && ! str_contains($type, 'timestamp');
                            $isDateTime = str_contains($type, 'datetime') || str_contains($type, 'timestamp');
                            $isNumber = str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float') || str_contains($type, 'double') || str_contains($type, 'year');
                            $inputType = $isDate ? 'date' : ($isDateTime ? 'datetime-local' : ($isNumber ? 'number' : 'text'));

                            if ($isDateTime && filled($oldValue) && ! str_contains(strtoupper((string) $oldValue), 'CURRENT_TIMESTAMP')) {
                                $oldValue = \Carbon\Carbon::parse($oldValue)->format('Y-m-d\TH:i');
                            }
                        @endphp

                        <label class="form-field {{ $isText ? 'span-2' : '' }}">
                            <span>
                                {{ $name }}
                                @if(! $column['nullable'] && is_null($column['default']))
                                    <strong>*</strong>
                                @endif
                            </span>

                            @if($options)
                                <select name="{{ $name }}" {{ ! $column['nullable'] && is_null($column['default']) ? 'required' : '' }}>
                                    @if($column['nullable'] || ! is_null($column['default']))
                                        <option value="">-- Không chọn --</option>
                                    @endif
                                    @foreach($options as $value => $label)
                                        <option value="{{ $value }}" @selected((string) $oldValue === (string) $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            @elseif($isText)
                                <textarea name="{{ $name }}" rows="4" {{ ! $column['nullable'] && is_null($column['default']) ? 'required' : '' }}>{{ $oldValue }}</textarea>
                            @else
                                <input
                                    type="{{ $name === 'password' ? 'password' : $inputType }}"
                                    name="{{ $name }}"
                                    value="{{ $name === 'password' && $mode === 'edit' ? '' : $oldValue }}"
                                    step="{{ str_contains($type, 'decimal') ? '0.01' : '1' }}"
                                    {{ ! $column['nullable'] && is_null($column['default']) && ! ($name === 'password' && $mode === 'edit') ? 'required' : '' }}
                                    placeholder="{{ $name === 'password' && $mode === 'edit' ? 'Để trống nếu không đổi mật khẩu' : '' }}"
                                >
                            @endif

                            @if($column['comment'])
                                <small>{{ $column['comment'] }}</small>
                            @endif
                        </label>
                    @endforeach
                </div>

                <div class="form-actions">
                    <a class="btn btn-secondary" href="{{ route('admin.module', $item['code']) }}">Hủy</a>
                    <button class="btn" type="submit">{{ $mode === 'create' ? 'Tạo mới' : 'Lưu thay đổi' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
