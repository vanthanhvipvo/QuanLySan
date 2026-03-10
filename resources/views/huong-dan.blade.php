@extends('layouts.app')

@section('title', 'Hướng dẫn đặt sân')

@section('content')

    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #218838;
            --text-color: #333;
            --bg-light: #f8f9fa;
        }

        body {
            color: var(--text-color);
            background-color: var(--bg-light);
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .guide-header {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            margin-bottom: 50px;
            border-radius: 0 0 50% 50% / 20px;
        }

        .guide-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .steps-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .step-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .step-number {
            font-size: 4rem;
            font-weight: 900;
            color: rgba(26, 108, 45, 0.508);
            position: absolute;
            top: -10px;
            right: 10px;
            line-height: 1;
            z-index: 0;
        }

        .step-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .step-content {
            position: relative;
            z-index: 1;
        }

        .step-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }

        .step-desc {
            color: #666;
            line-height: 1.6;
        }

        .cta-section {
            text-align: center;
            padding: 50px 20px;
            background: white;
            margin-top: 50px;
        }

        .btn-action {
            display: inline-block;
            padding: 15px 40px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2rem;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-action:hover {
            background: var(--secondary-color);
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
        }
    </style>

    <div class="guide-header reveal">
        <h1>Quy Trình Đặt Sân</h1>
        <p>Đơn giản - Nhanh chóng - Tiện lợi</p>
    </div>

    <div class="steps-container">
        <!-- Step 1 -->
        <div class="step-card reveal">
            <div class="step-number">01</div>
            <div class="step-icon">🏟️</div>
            <div class="step-content">
                <h3 class="step-title">Chọn Loại Sân</h3>
                <p class="step-desc">Truy cập trang chủ hoặc danh sách sân, lựa chọn loại sân phù hợp với nhu cầu của bạn
                    (Sân trong nhà, ngoài trời, v.v.).</p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="step-card reveal">
            <div class="step-number">02</div>
            <div class="step-icon">📍</div>
            <div class="step-content">
                <h3 class="step-title">Chọn Sân Cụ Thể</h3>
                <p class="step-desc">Xem chi tiết các sân đang trống, xem hình ảnh để chọn sân ưng ý nhất.</p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step-card reveal">
            <div class="step-number">03</div>
            <div class="step-icon">📅</div>
            <div class="step-content">
                <h3 class="step-title">Chọn Thời Gian</h3>
                <p class="step-desc">Lựa chọn ngày và khung giờ bạn muốn chơi. Hệ thống sẽ hiển thị các khung giờ còn trống.
                </p>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="step-card reveal">
            <div class="step-number">04</div>
            <div class="step-icon">📝</div>
            <div class="step-content">
                <h3 class="step-title">Xác Nhận Thông Tin</h3>
                <p class="step-desc">Kiểm tra lại thông tin đặt sân (Sân, giờ, giá tiền) và nhập thông tin ghi chú nếu có.
                </p>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="step-card reveal">
            <div class="step-number">05</div>
            <div class="step-icon">💳</div>
            <div class="step-content">
                <h3 class="step-title">Thanh Toán</h3>
                <p class="step-desc">Tiến hành thanh toán hoặc đặt cọc để hoàn tất quá trình giữ sân.</p>
            </div>
        </div>

        <!-- Step 6 -->
        <div class="step-card reveal">
            <div class="step-number">06</div>
            <div class="step-icon">✅</div>
            <div class="step-content">
                <h3 class="step-title">Hoàn Tất</h3>
                <p class="step-desc">Nhận xác nhận đặt sân thành công. Hãy đến sân đúng giờ và tận hưởng trận đấu!</p>
            </div>
        </div>
    </div>

    <div class="cta-section reveal">
        <h2 style="margin-bottom: 20px; color: var(--text-color);">Bạn đã sẵn sàng ra sân chưa?</h2>
        <a href="{{ route('dat-san') }}" class="btn-action">
            Đặt Sân Ngay
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reveals = document.querySelectorAll('.reveal');

            const revealOnScroll = () => {
                const windowHeight = window.innerHeight;
                const elementVisible = 50;

                reveals.forEach((reveal) => {
                    const elementTop = reveal.getBoundingClientRect().top;
                    if (elementTop < windowHeight - elementVisible) {
                        reveal.classList.add('active');
                    }
                });
            };

            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll(); // Trigger on load
        });
    </script>

@endsection
