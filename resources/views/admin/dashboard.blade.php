@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <style>
        /* Hiệu ứng Hover cho Card */
        .card-hover-effect {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .card-hover-effect:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15) !important;
            border-left-width: 6px !important;
        }

        /* Hiệu ứng icon xoay nhẹ khi hover */
        .card-hover-effect:hover .fa-2x {
            transform: scale(1.2) rotate(15deg);
            transition: transform 0.3s ease;
        }

        /* Animation xuất hiện dần */
        .animate-fade-up {
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        .delay-5 {
            animation-delay: 0.5s;
        }

        .delay-6 {
            animation-delay: 0.6s;
        }
    </style>

    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-up">
            <h1 class="h3 mb-0 text-gray-800">Tổng quan hệ thống</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Xuất báo cáo
            </a>
        </div>

        <!-- Filter Form -->
        <div class="row mb-4 animate-fade-up">
            <div class="col-12">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="form-inline bg-white p-3 shadow rounded">
                    <label class="mr-2 font-weight-bold text-gray-700"><i class="fas fa-filter mr-1"></i> Bộ lọc:</label>

                    <select name="year" class="form-control mr-3 custom-select">
                        @for ($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>Năm {{ $y }}
                            </option>
                        @endfor
                    </select>

                    <select name="month" class="form-control mr-3 custom-select">
                        <option value="">-- Cả năm --</option>
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng
                                {{ $m }}</option>
                        @endfor
                    </select>

                    <button type="submit" class="btn btn-primary shadow-sm">
                        Xem thống kê
                    </button>
                </form>
            </div>
        </div>

        <!-- Content Row -->
        <div class="row">
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4 animate-fade-up delay-1">
                <div class="card border-left-primary shadow h-100 py-2 card-hover-effect">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tổng số sân</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalFields ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-futbol fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4 animate-fade-up delay-2">
                <div class="card border-left-success shadow h-100 py-2 card-hover-effect">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    {{ $cardRevenueLabel }}</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ number_format($periodRevenue ?? 0) }} VNĐ</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4 animate-fade-up delay-3">
                <div class="card border-left-info shadow h-100 py-2 card-hover-effect">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Lượt đặt hôm nay</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayBookings ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4 animate-fade-up delay-4">
                <div class="card border-left-warning shadow h-100 py-2 card-hover-effect">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Khách hàng</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers ?? 0 }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row (Charts) -->
        <div class="row">
            <!-- Area Chart -->
            <div class="col-xl-8 col-lg-7 animate-fade-up delay-5">
                <div class="card shadow mb-4 card-hover-effect">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">{{ $chartTitle }}</h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="chart-area" style="height: 320px;">
                            <canvas id="myAreaChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="col-xl-4 col-lg-5 animate-fade-up delay-5">
                <div class="card shadow mb-4 card-hover-effect">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Trạng thái đặt sân</h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2" style="height: 250px;">
                            <canvas id="myPieChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            <span class="mr-2">
                                <i class="fas fa-circle text-success"></i> Đã duyệt
                            </span>
                            <span class="mr-2">
                                <i class="fas fa-circle text-danger"></i> Hủy
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="row">
            <div class="col-lg-12 mb-4 animate-fade-up delay-6">
                <div class="card shadow mb-4 card-hover-effect">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Đơn đặt sân mới nhất</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Khách hàng</th>
                                        <th>Sân</th>
                                        <th>Ngày đặt</th>
                                        <th>Khung giờ</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentBookings as $booking)
                                        <tr>
                                            <td>
                                                <div class="font-weight-bold">{{ $booking->ten_khach }}</div>
                                                <small class="text-muted">{{ $booking->so_dien_thoai }}</small>
                                            </td>
                                            <td>{{ $booking->san->ten_san ?? 'Sân đã xóa' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($booking->ngay_dat)->format('d/m/Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($booking->gio_bat_dau)->format('H:i') }} -
                                                {{ \Carbon\Carbon::parse($booking->gio_ket_thuc)->format('H:i') }}</td>
                                            <td class="text-success font-weight-bold">
                                                {{ number_format($booking->tong_tien) }} đ</td>
                                            <td>
                                                @if ($booking->trang_thai == 'da_duyet')
                                                    <span class="badge badge-success">Đã duyệt</span>
                                                @elseif($booking->trang_thai == 'cho_duyet')
                                                    <span class="badge badge-warning">Chờ duyệt</span>
                                                @else
                                                    <span class="badge badge-danger">Hủy</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Chưa có dữ liệu đặt sân mới.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Dữ liệu từ Controller
        var revenueData = @json($revenueData);
        var chartLabels = @json($chartLabels);
        var statusData = @json($statusData);

        // 1. Biểu đồ Doanh thu (Area Chart)
        var ctxArea = document.getElementById("myAreaChart");
        var myAreaChart = new Chart(ctxArea, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: "Doanh thu",
                    lineTension: 0.3,
                    backgroundColor: "rgba(78, 115, 223, 0.05)",
                    borderColor: "rgba(78, 115, 223, 1)",
                    pointRadius: 3,
                    pointBackgroundColor: "rgba(78, 115, 223, 1)",
                    pointBorderColor: "rgba(78, 115, 223, 1)",
                    pointHoverRadius: 3,
                    pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                    pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    data: revenueData, // Dữ liệu thật
                }],
            },
            options: {
                maintainAspectRatio: false,
                animation: {
                    duration: 2000, // Chạy trong 2 giây
                    easing: 'easeOutQuart', // Hiệu ứng mượt mà
                    delay: 500 // Đợi 0.5s (sau khi card hiện ra) mới chạy
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // 2. Biểu đồ Trạng thái (Pie Chart)
        var ctxPie = document.getElementById("myPieChart");
        var myPieChart = new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ["Đã duyệt", "Hủy"],
                datasets: [{
                    data: statusData, // Dữ liệu thật: [Đã duyệt, Hủy]
                    backgroundColor: ['#1cc88a', '#e74a3b'],
                    hoverBackgroundColor: ['#17a673', '#be2617'],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }],
            },
            options: {
                maintainAspectRatio: false,
                cutout: '80%',
                animation: {
                    animateRotate: true, // ✅ xoay khi load
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
    </script>
@endsection
