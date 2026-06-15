@extends('qlrl.layout')

@section('title', 'Cố vấn học tập')

@section('content')
    <h1>Cố vấn học tập</h1>
    <p class="muted">{{ $advisor->ho_ten }} · {{ $advisor->ma_cv }}</p>

    <div class="card section">
        <h2>Phiếu đánh giá của lớp phụ trách</h2>
        <table>
            <thead>
                <tr>
                    <th>SV</th>
                    <th>Lớp</th>
                    <th>Trạng thái</th>
                    <th>Điểm SV</th>
                    <th>Điểm CV</th>
                    <th>Duyệt</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sheets as $sheet)
                    <tr>
                        <td>{{ $sheet->ho_ten }}<br><span class="muted">{{ $sheet->ma_sv }}</span></td>
                        <td>{{ $sheet->ma_lop }}</td>
                        <td>{{ $sheet->trang_thai }}</td>
                        <td>{{ $sheet->tong_diem_sv ?? '-' }}</td>
                        <td>{{ $sheet->tong_diem_cv ?? '-' }}</td>
                        <td>
                            <form action="{{ route('qlrl.advisor.approve', $sheet->id) }}" method="POST">
                                @csrf
                                <textarea name="ghi_chu_cv" rows="2" placeholder="Ghi chú duyệt">{{ $sheet->ghi_chu_cv }}</textarea>
                                <button class="btn section" type="submit">Duyệt theo điểm SV</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Chưa có phiếu trong lớp phụ trách.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
