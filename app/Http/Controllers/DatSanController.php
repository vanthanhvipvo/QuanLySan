<?php

namespace App\Http\Controllers;

use App\Models\DatSan;
use App\Models\San;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;



class DatSanController extends Controller
{
    /**
     * ===============================
     * PUBLIC – khách đặt sân
     * ===============================
     */
    public function store(Request $request)
    {
        // ✅ VALIDATE
        $request->validate([
            'san_id' => 'required|exists:san_bong,idsan',
            'ten_khach'     => 'required|string|max:255',
            'so_dien_thoai' => 'required|string|max:15',
            'ngay_dat'      => 'required|date|after_or_equal:today',
            'gio_bat_dau'   => 'required|date_format:H:i',
            'gio_ket_thuc'  => 'required|date_format:H:i|after:gio_bat_dau',
            'ghi_chu'       => 'nullable|string',
        ]);

        // ✅ LẤY SÂN (ĐÚNG CỘT PK)
        $san = San::where('idsan', $request->san_id)->firstOrFail();

        // ✅ CHECK TRÙNG GIỜ (COVER MỌI TRƯỜNG HỢP)
        $conflict = DatSan::where('san_id', $request->san_id)
            ->where('ngay_dat', $request->ngay_dat)
            ->where('trang_thai', '!=', 'huy')
            ->where(function ($q) use ($request) {
                $q->where('gio_bat_dau', '<', $request->gio_ket_thuc)
                    ->where('gio_ket_thuc', '>', $request->gio_bat_dau);
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['gio' => 'Khung giờ đã có người đặt'])
                ->withInput();
        }


        $start = strtotime($request->gio_bat_dau);
        $end   = strtotime($request->gio_ket_thuc);
        $soGio = ($end - $start) / 3600; 
        $tong_tien = $soGio * $san->loaiSan->gia;

        // 1. Tạo mã giao dịch tạm thời (Unique ID)
        $vnp_TxnRef = date('YmdHis') . rand(1000, 9999);

        // 2. Chuẩn bị dữ liệu để lưu tạm vào Cache
        $dataBooking = [
            'san_id'            => $request->san_id,
            'ten_khach'         => $request->ten_khach,
            'so_dien_thoai'     => $request->so_dien_thoai,
            'ngay_dat'          => $request->ngay_dat,
            'gio_bat_dau'       => $request->gio_bat_dau,
            'gio_ket_thuc'      => $request->gio_ket_thuc,
            'ghi_chu'           => $request->ghi_chu,
            'trang_thai'        => 'da_duyet', // Nếu thanh toán xong thì là đã duyệt
            'gia_tai_thoi_diem' => $san->loaiSan->gia,
            'tong_tien'         => $tong_tien,
        ];

        // 3. Lưu vào Cache trong 15 phút (900 giây)
        Cache::put('booking_' . $vnp_TxnRef, $dataBooking, 900);

        // Redirect sang VNPay
        return redirect($this->createVnpayUrl($dataBooking, $vnp_TxnRef));
    }

    /**
     * ===============================
     * PUBLIC – lịch đặt sân theo ngày
     * ===============================
     */
    public function lichDat(Request $request)
    {
        $date  = $request->query('date');
        $sanId = $request->query('san_id');


        if (!$date || !$sanId) {
            return response()->json([]);
        }

        $san = San::where('idsan', $sanId)
            ->with(['datSans' => function ($q) use ($date) {
            $q->where('ngay_dat', $date)
                ->where('trang_thai', '!=', 'huy')
                ->select('iddatsan', 'san_id', 'gio_bat_dau', 'gio_ket_thuc');
        }])
            ->first();

        if (!$san) {
            return response()->json([]);
        }

        return response()->json([
            [
                'id'       => $san->idsan,
                'ten_san'  => $san->ten_san,
                'dat_sans' => $san->datSans,
            ]
        ]);
    }


    /**
     * ===============================
     * ADMIN – danh sách đặt sân
     * ===============================
     */
    public function index()
    {
        $datsans = DatSan::with('san')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.datsan.index', compact('datsans'));
    }

    /**
     * ===============================
     * ADMIN – cập nhật trạng thái
     * ===============================
     */
    public function update(Request $request, DatSan $datsan)
    {
        $request->validate([
            'trang_thai' => 'required|in:cho_duyet,da_duyet,huy',
        ]);

        $datsan->update([
            'trang_thai' => $request->trang_thai,
        ]);

        return redirect()
            ->route('admin.datsan.index')
            ->with('success', 'Cập nhật trạng thái thành công!');
    }

    /**
     * ===============================
     * ADMIN – xóa
     * ===============================
     */
    public function destroy(DatSan $datsan)
    {
        $datsan->delete();

        return redirect()
            ->route('admin.datsan.index')
            ->with('success', 'Đã xóa lượt đặt sân!');
    }


    public function createVnpayUrl($data, $txnRef)
    {
        $vnpUrl       = config('app.VNP_URL');
        $vnpReturnUrl = config('app.VNP_RETURN_URL');
        $vnpTmnCode   = config('app.VNP_TMNCODE');
        $vnpHashSecret = config('app.VNP_HASHSECRET');

        $vnp_TxnRef = $txnRef;
        $vnp_OrderInfo = 'Thanh toán đặt sân';
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $data['tong_tien'] * 100; // VNPay tính theo đơn vị nhỏ (100đ)
        $vnp_Locale = 'vn';
        $vnp_BankCode = ''; // bỏ trống để hiển thị UI VNPay
        $vnp_IpAddr = request()->ip();
        $vnp_CreateDate = date('YmdHis');

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnpTmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => $vnp_CreateDate,
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnpReturnUrl,
            "vnp_TxnRef" => $vnp_TxnRef,
        ];

        if (!empty($vnp_BankCode)) {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }

        ksort($inputData);
        $query = [];
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            $hashdata .= urlencode($key) . "=" . urlencode($value) . "&";
            $query[] = urlencode($key) . "=" . urlencode($value);
        }
        $vnp_Url = $vnpUrl . "?" . implode('&', $query);
        $vnpSecureHash = hash_hmac('sha512', rtrim($hashdata, "&"), $vnpHashSecret);
        $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;

        return $vnp_Url;
    }

    public function vnpayReturn(Request $request)
    {
        $inputData = $request->all();
        $vnp_HashSecret = config('app.VNP_HASHSECRET'); // Lấy secret key

        $vnp_TxnRef = $inputData['vnp_TxnRef'] ?? null;

        $vnp_SecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHash'], $inputData['vnp_SecureHashType']);

        ksort($inputData);
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if (strlen($value) > 0) $hashData .= urlencode($key) . "=" . urlencode($value) . "&";
        }
        $secureHash = hash_hmac('sha512', rtrim($hashData, "&"), $vnp_HashSecret);

        if ($secureHash === $vnp_SecureHash && $inputData['vnp_ResponseCode'] == '00') {
            // Lấy dữ liệu từ Cache ra
            $bookingData = Cache::get('booking_' . $vnp_TxnRef);

            if ($bookingData) {
                // ✅ CHECK LẠI TRÙNG LỊCH (Quan trọng vì chưa lưu DB)
                $conflict = DatSan::where('san_id', $bookingData['san_id'])
                    ->where('ngay_dat', $bookingData['ngay_dat'])
                    ->where('trang_thai', '!=', 'huy')
                    ->where(function ($q) use ($bookingData) {
                        $q->where('gio_bat_dau', '<', $bookingData['gio_ket_thuc'])
                            ->where('gio_ket_thuc', '>', $bookingData['gio_bat_dau']);
                    })
                    ->exists();

                if ($conflict) {
                    return redirect()->route('dat-san')->with('error', 'Rất tiếc, sân đã bị người khác đặt trong lúc bạn thanh toán. Vui lòng liên hệ admin để được hỗ trợ.');
                }

                // ✅ LƯU VÀO DB
                $datsan = DatSan::create($bookingData);

                // Xóa cache sau khi lưu xong
                Cache::forget('booking_' . $vnp_TxnRef);

                return redirect()->route('dat-san.thanh-cong', ['iddatsan' => $datsan->iddatsan])
                    ->with('status', "🎉 Thanh toán thành công! Sân của bạn đã được đặt.");
            } else {
                return redirect()->route('home')->with('error', 'Giao dịch không tồn tại hoặc đã hết hạn.');
            }
        } else {
            return redirect()->route('dat-san')->with('error', '❌ Thanh toán không thành công hoặc bị hủy.');
        }
    }

    // trang thông báo
    public function thongBaoDatSan($iddatsan)
    {
        $datsan = DatSan::with('san.loaiSan')->findOrFail($iddatsan);
        $status = session('status', '');
        return view('dat-san.thanh-cong', compact('datsan', 'status'));
    }

    public function lichSuDat()
{
    // 🔒 Đảm bảo đã đăng nhập
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    $datsans = DatSan::with('san.loaiSan')
        ->where('ten_khach', $user->name)
        ->where('so_dien_thoai', $user->phone)
        ->orderByDesc('ngay_dat')
        ->get();

    return view('account.lichsudat', compact('datsans'));
}


}
