<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\San;
use App\Models\DatSan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Lấy tham số filter (Mặc định là năm hiện tại)
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month'); // Nếu null thì xem cả năm

        // 1. Thống kê cho 4 thẻ Cards trên cùng
        $totalFields = San::count();

        // Doanh thu (theo bộ lọc)
        $revenueQuery = DatSan::where('trang_thai', 'da_duyet')->whereYear('created_at', $year);

        if ($month) {
            $revenueQuery->whereMonth('created_at', $month);
            $cardRevenueLabel = "Doanh thu (Tháng $month/$year)";
        } else {
            $cardRevenueLabel = "Doanh thu (Năm $year)";
        }
        $periodRevenue = $revenueQuery->sum('tong_tien');

        // Số lượt đặt sân hôm nay (Luôn là hôm nay thực tế)
        $todayBookings = DatSan::whereDate('created_at', Carbon::today())->count();

        // Tổng số khách hàng (User role user)
        $totalUsers = User::where('role', 'user')->count();

        // 2. Dữ liệu biểu đồ doanh thu (Area Chart)
        $chartLabels = [];
        $revenueData = [];
        $chartTitle = "";

        if ($month) {
            // Xem theo tháng -> Hiển thị các ngày trong tháng (1 -> 30/31)
            $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
            $chartTitle = "Biểu đồ doanh thu Tháng $month/$year";

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $chartLabels[] = "$d/$month";
                $revenueData[] = DatSan::where('trang_thai', 'da_duyet')
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->whereDay('created_at', $d)
                    ->sum('tong_tien');
            }
        } else {
            // Xem cả năm -> Hiển thị 12 tháng
            $chartTitle = "Biểu đồ doanh thu Năm $year";
            $chartLabels = ["T1", "T2", "T3", "T4", "T5", "T6", "T7", "T8", "T9", "T10", "T11", "T12"];

            for ($i = 1; $i <= 12; $i++) {
                $revenueData[] = DatSan::where('trang_thai', 'da_duyet')
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $i)
                    ->sum('tong_tien');
            }
        }

        // 3. Dữ liệu biểu đồ trạng thái (Pie Chart) - Theo bộ lọc
        $statusQuery = DatSan::query()->whereYear('created_at', $year);
        if ($month) {
            $statusQuery->whereMonth('created_at', $month);
        }

        // Clone query để đếm riêng từng trạng thái
        $countDaDuyet = (clone $statusQuery)->where('trang_thai', 'da_duyet')->count();
        $countHuy = (clone $statusQuery)->where('trang_thai', 'huy')->count();

        $statusData = [$countDaDuyet, $countHuy];

        // 4. Danh sách đặt sân gần đây (Table)
        $recentBookings = DatSan::with('san')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalFields', 'periodRevenue', 'cardRevenueLabel', 'todayBookings', 'totalUsers',
            'revenueData', 'statusData', 'recentBookings',
            'chartLabels', 'chartTitle', 'year', 'month'
        ));
    }
}
