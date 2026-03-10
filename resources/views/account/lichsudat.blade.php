@extends('layouts.app')

@section('title', 'Lịch sử đặt sân')

@section('content')
<div class="container">

    <div class="history-box">
        <h2 class="history-title">📋 Lịch sử đặt sân</h2>

        @if($datsans->isEmpty())
            <div class="history-empty">
                Bạn chưa có lượt đặt sân nào.
            </div>
        @else
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên sân</th>
                          
                            <th>Ngày</th>
                            <th>Khung giờ</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datsans as $index => $dat)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $dat->san->ten_san ?? '—' }}
                                </td>

                                

                                <td>
                                    {{ \Carbon\Carbon::parse($dat->ngay_dat)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ substr($dat->gio_bat_dau, 0, 5) }}
                                    -
                                    {{ substr($dat->gio_ket_thuc, 0, 5) }}
                                </td>

                                <td>
                                    {{ number_format($dat->tong_tien) }} đ
                                </td>

                                <td>
                                    @if($dat->trang_thai === 'da_duyet')
                                        <span class="badge success">Đã duyệt</span>
                                    @elseif($dat->trang_thai === 'cho_duyet')
                                        <span class="badge warning">Chờ duyệt</span>
                                    @else
                                        <span class="badge danger">Đã hủy</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<style>
.history-box {
    background: #ffffff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    margin: 20px auto;
    max-width: 1000px;
}

.history-title {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 20px;
}

.history-empty {
    text-align: center;
    padding: 40px;
    color: #777;
    font-size: 16px;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
}

.history-table th,
.history-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.history-table th {
    background: #f5f7fa;
    font-weight: 600;
}

.history-table tr:hover {
    background: #f9fbff;
}

.badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    display: inline-block;
}

.badge.success {
    background: #d4edda;
    color: #155724;
}

.badge.warning {
    background: #fff3cd;
    color: #856404;
}

.badge.danger {
    background: #f8d7da;
    color: #721c24;
}

@media (max-width: 768px) {
    .history-table th,
    .history-table td {
        font-size: 14px;
        padding: 10px;
    }
}
</style>
@endsection
