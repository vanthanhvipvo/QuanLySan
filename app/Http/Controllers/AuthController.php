<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Otp;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Determine default route based on role
            $user = Auth::user();
            $defaultRoute = ($user && $user->role === 'admin') ? route('admin.dashboard') : route('home');

            // Optional debug logging for redirect issues
            $intended = $request->session()->get('url.intended');
            if ($intended) {
                Log::info('Login redirect: using intended url', ['intended' => $intended, 'user_id' => $user->id ?? null]);
            } else {
                Log::info('Login redirect: no intended url, using default route', ['default' => $defaultRoute, 'user_id' => $user->id ?? null]);
            }

            return redirect()->intended($defaultRoute);
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
        ]);

        // Check if email already exists
        if (User::where('email', $request->email)->exists()) {
            return response()->json(['error' => 'Email đã được sử dụng.'], 422);
        }

        // Generate OTP
        $otpCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Save OTP to database
        Otp::updateOrCreate(
            ['email' => $request->email],
            [
                'otp_code' => Hash::make($otpCode),
                'expires_at' => now()->addMinutes(5),
                'used' => false,
            ]
        );

        // Send OTP via email
        try {
            Mail::raw("Mã OTP của bạn là: {$otpCode}. Mã này sẽ hết hạn sau 5 phút.", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Mã OTP đăng ký tài khoản');
            });

            return response()->json(['success' => true, 'message' => 'Mã OTP đã được gửi đến email của bạn.']);
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage(), ['exception' => $e]);
            if (config('app.debug')) {
                return response()->json(['error' => 'Không thể gửi email. Chi tiết: ' . $e->getMessage()], 500);
            }
            return response()->json(['error' => 'Không thể gửi email. Vui lòng thử lại.'], 500);
        }
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Check if email already exists
        if (User::where('email', $request->email)->exists()) {
            return response()->json(['success' => false, 'message' => 'Email đã được sử dụng.'], 422);
        }

        // Check if there's an existing unused OTP for this email
        $existingOtp = Otp::where('email', $request->email)
                          ->where('used', false)
                          ->where('expires_at', '>', now())
                          ->first();

        if (!$existingOtp) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu OTP hợp lệ. Vui lòng bắt đầu lại quá trình đăng ký.'], 422);
        }

        // Generate new OTP
        $otpCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Update existing OTP record
        $existingOtp->update([
            'otp_code' => Hash::make($otpCode),
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send OTP via email
        try {
            Mail::raw("Mã OTP mới của bạn là: {$otpCode}. Mã này sẽ hết hạn sau 5 phút.", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Mã OTP mới - Đăng ký tài khoản');
            });

            return response()->json(['success' => true, 'message' => 'Mã OTP mới đã được gửi đến email của bạn.']);
        } catch (\Exception $e) {
            Log::error('Failed to resend OTP email: ' . $e->getMessage(), ['exception' => $e]);
            if (config('app.debug')) {
                return response()->json(['success' => false, 'message' => 'Không thể gửi email. Chi tiết: ' . $e->getMessage()], 500);
            }
            return response()->json(['success' => false, 'message' => 'Không thể gửi email. Vui lòng thử lại.'], 500);
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify OTP
        $otp = Otp::where('email', $request->email)
                  ->where('used', false)
                  ->where('expires_at', '>', now())
                  ->first();

        if (!$otp || !Hash::check($request->otp, $otp->otp_code)) {
            return back()->withErrors(['otp' => 'Mã OTP không hợp lệ hoặc đã hết hạn.'])->withInput();
        }

        // Mark OTP as used
        $otp->update(['used' => true]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role
        ]);

        event(new Registered($user));

        Auth::login($user);

        // After registration redirect based on role
        $default = ($user->role === 'admin') ? '/admin' : '/';
        return redirect($default)->with('success', 'Đăng ký thành công! Chào mừng bạn đến với hệ thống.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Update authenticated user's profile (name, phone, avatar image)
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'selected_avatar' => 'nullable|string',
        ]);

        // Xử lý ảnh đại diện được chọn từ public/img (trình chọn ảnh) — lưu trực tiếp tên tệp vào cơ sở dữ liệu
        if ($request->filled('selected_avatar')) {
            $sel = basename($request->input('selected_avatar'));
            // Lưu trực tiếp tên tệp để view có thể sử dụng asset('img/<filename>')
            $data['image'] = $sel;

            $user->image = $sel;
        }

        // Nếu sửa mật khẩu, mã hóa mật khẩu trước khi cập nhật
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $user->update($data);

        //Hiển thị thông báo mà không cần tải lại trang
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thông tin tài khoản thành công.',
                'image' => $user->image,
            ]);
        }

        return back()->with('success', 'Cập nhật thông tin tài khoản thành công.');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }
}
