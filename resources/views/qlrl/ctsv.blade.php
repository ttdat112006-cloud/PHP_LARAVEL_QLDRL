@extends('qlrl.layout')

@section('title', 'CTSV')

@section('content')
    <h1>Phòng Công tác sinh viên</h1>
    <p class="muted">Duyệt điểm cuối cùng, minh chứng và khiếu nại theo schema mới.</p>

    <div class="grid section">
        <div class="card"><strong>Đợt đánh giá</strong><h2>{{ $dots->count() }}</h2></div>
        <div class="card"><strong>Phiếu đánh giá</strong><h2>{{ $sheets->count() }}</h2></div>
        <div class="card"><strong>Khiếu nại</strong><h2>{{ $complaints->count() }}</h2></div>
    </div>

    <div class="card section">
        <h2>Duyệt điểm cuối cùng</h2>
        <table>
            <thead>
                <tr>
                    <th>Sinh viên</th>
                    <th>Trạng thái</th>
                    <th>SV</th>
                    <th>CV</th>
                    <th>Cuối</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sheets as $sheet)
                    <tr>
                        <td>{{ $sheet->ho_ten }}<br><span class="muted">{{ $sheet->ma_sv }}</span></td>
                        <td>{{ $sheet->trang_thai }}</td>
                        <td>{{ $sheet->tong_diem_sv ?? '-' }}</td>
                        <td>{{ $sheet->tong_diem_cv ?? '-' }}</td>
                        <td>{{ $sheet->tong_diem_cuoi ?? '-' }}<br><span class="muted">{{ $sheet->xep_loai }}</span></td>
                        <td>
                            <form action="{{ route('qlrl.ctsv.approve', $sheet->id) }}" method="POST">
                                @csrf
                                <textarea name="ghi_chu_ctsv" rows="2" placeholder="Ghi chú CTSV">{{ $sheet->ghi_chu_ctsv }}</textarea>
                                <button class="btn section" type="submit">Chốt điểm</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Chưa có phiếu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="two section">
        <div class="card">
            <h2>Minh chứng</h2>
            <table>
                <thead><tr><th>File</th><th>Trạng thái</th><th>Xử lý</th></tr></thead>
                <tbody>
                    @forelse($evidences as $evidence)
                        <tr>
                            <td>{{ $evidence->ten_file }}</td>
                            <td>{{ $evidence->trang_thai }}</td>
                            <td>
                                <form action="{{ route('qlrl.ctsv.evidence', $evidence->id) }}" method="POST">
                                    @csrf
                                    <select name="trang_thai">
                                        <option>Chờ duyệt</option>
                                        <option>Hợp lệ</option>
                                        <option>Không hợp lệ</option>
                                    </select>
                                    <textarea name="ghi_chu_duyet" rows="2" placeholder="Ghi chú"></textarea>
                                    <button class="btn section" type="submit">Lưu</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">Chưa có minh chứng.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Khiếu nại</h2>
            <table>
                <thead><tr><th>Nội dung</th><th>Trạng thái</th><th>Xử lý</th></tr></thead>
                <tbody>
                    @forelse($complaints as $complaint)
                        <tr>
                            <td>{{ $complaint->noi_dung }}</td>
                            <td>{{ $complaint->trang_thai }}</td>
                            <td>
                                <form action="{{ route('qlrl.ctsv.complaints', $complaint->id) }}" method="POST">
                                    @csrf
                                    <select name="trang_thai">
                                        <option>Chờ xử lý</option>
                                        <option>Đang xử lý</option>
                                        <option>Đã giải quyết</option>
                                        <option>Từ chối</option>
                                    </select>
                                    <textarea name="ket_qua_xu_ly" rows="2" placeholder="Kết quả xử lý"></textarea>
                                    <button class="btn section" type="submit">Lưu</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">Chưa có khiếu nại.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
