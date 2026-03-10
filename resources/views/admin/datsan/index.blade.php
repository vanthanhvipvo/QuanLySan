@extends('layouts.admin')

@section('title', 'Quản lý đặt sân')

@section('content')
    <div class="admin-page">
        <h1>Quản lý đặt sân</h1>

        @if (session('success'))
            <div class="acc-alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách</th>
                        <th>SĐT</th>
                        <th>Sân</th>
                        <th>Ngày</th>
                        <th>Giờ</th>
                        <th>Trạng thái</th>
                        <th width="240">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datsans as $ds)
                        <tr>
                            <td>{{ $ds->id }}</td>
                            <td>{{ $ds->ten_khach }}</td>
                            <td>{{ $ds->so_dien_thoai }}</td>
                            <td>{{ $ds->san->ten_san ?? '---' }}</td>
                            <td>{{ \Carbon\Carbon::parse($ds->ngay_dat)->format('d/m/Y') }}</td>
                            <td>{{ $ds->gio_bat_dau }} - {{ $ds->gio_ket_thuc }}</td>
                            <td>
                                @if ($ds->trang_thai === 'cho_duyet')
                                    <span class="badge badge-warning">Chờ duyệt</span>
                                @elseif ($ds->trang_thai === 'da_duyet')
                                    <span class="badge badge-success">Đã duyệt</span>
                                @else
                                    <span class="badge badge-danger">Đã hủy</span>
                                @endif
                            </td>
                            <td>
                                @if ($ds->trang_thai === 'cho_duyet')
                                    <form action="{{ route('admin.datsan.update', $ds) }}" method="POST"
                                        style="display:inline-block">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="trang_thai" value="da_duyet">
                                        <button class="btn btn-success btn-sm">Duyệt</button>
                                    </form>
                                @endif

                                

                                <form action="{{ route('admin.datsan.destroy', $ds) }}" method="POST"
                                    style="display:inline-block" onsubmit="return confirm('Xóa lượt đặt sân này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Chưa có lượt đặt sân</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>







        </div>



        @php
            use App\Models\San;

            $openHour = 5;
            $closeHour = 22;

            // Ngày đang xem (mặc định hôm nay)
            $selectedDate = request('date', now()->toDateString());

            // LẤY TẤT CẢ SÂN (kể cả chưa có booking)
            $allSans = San::with([
                'datSans' => function ($q) use ($selectedDate) {
                    $q->where('ngay_dat', $selectedDate)->whereIn('trang_thai', ['cho_duyet', 'da_duyet']);
                },
            ])->get();
        @endphp

        <form method="GET" style="margin:20px 0">
            <label><strong>Chọn ngày:</strong></label>
            <input type="date" name="date" value="{{ $selectedDate }}">
            <button class="btn btn-sm btn-success">Xem lịch</button>
        </form>

        <div class="table-responsive mt-3">
            <table class="table schedule-table">
                <thead>
                    <tr>
                        <th>Sân / Giờ</th>
                        @for ($h = $openHour; $h < $closeHour; $h++)
                            <th>{{ $h }}:00 - {{ $h + 1 }}:00</th>
                        @endfor
                    </tr>
                </thead>

                <tbody>
                    @foreach ($allSans as $san)
                        <tr>
                            <th>{{ $san->ten_san }}</th>

                            @for ($h = $openHour; $h < $closeHour; $h++)
                                @php
                                    $isBooked = $san->datSans->contains(function ($ds) use ($h) {
                                        $start = (int) substr($ds->gio_bat_dau, 0, 2);
                                        $end = (int) substr($ds->gio_ket_thuc, 0, 2);
                                        return $h >= $start && $h < $end;
                                    });
                                @endphp

                                <td class="{{ $isBooked ? 'booked-cell' : '' }}"></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <style>
        /* ====== PAGE ====== */
        .admin-page {
            background: #f5f7fb;
            padding: 24px;
            border-radius: 12px;
        }

        .admin-page h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1f2937;
        }

        /* ====== ALERT ====== */
        .acc-alert-success {
            background: #e6fffa;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border-left: 4px solid #10b981;
        }

        /* ====== TABLE ====== */
        .table-responsive {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            background: #f1f5f9;
        }

        .table th {
            padding: 14px;
            text-align: left;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
        }

        .table td {
            padding: 14px;
            font-size: 14px;
            color: #475569;
            border-top: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        /* ====== BUTTONS ====== */
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all .2s;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .btn-success {
            background: #10b981;
            color: #fff;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-warning {
            background: #f59e0b;
            color: #fff;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: #fff;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        /* ====== BADGES ====== */
        .badge {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-warning {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fcd34d;
        }

        .badge-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #6ee7b7;
        }

        .badge-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }

        .text-center {
            text-align: center;
        }

        /* ====== SCHEDULE TABLE ====== */
        .mt-5 {
            margin-top: 3rem;
        }

        .schedule-table th,
        .schedule-table td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            height: 40px;
        }

        .booked-cell {
            background-color: #ef4444 !important;
            /* Màu đỏ cho ô đã đặt */
        }
    </style>
@endsection
