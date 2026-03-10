@extends('layouts.app')


@section('title', 'Thuê Sân Pickleball')

@section('content')

    <style>
        /* Global Styles */
        :root {
            --primary-color: #28a745;
            --secondary-color: #218838;
            --text-color: #333;
            --bg-light: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
        }

        /* Animations */
        .reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Hero Section */
        .hero {
            position: relative;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            background-attachment: fixed;
            /* Parallax effect */
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.7));
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        /* Sections */
        section {
            padding: 80px 0;
        }

        h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Cards */
        .court-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .court-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .court-card:hover {
            transform: translateY(-10px);
        }

        .court-img img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .court-content {
            padding: 20px;
            text-align: center;
        }

        .court-content h3 {
            color: var(--secondary-color);
            margin-bottom: 10px;
        }

        .court-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #e74c3c;
            margin: 10px 0;
        }

        /* Pricing */
        .pricing-box {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .price-item {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            width: 300px;
            border: 1px solid #eee;
        }

        .price-item.highlight {
            border: 2px solid var(--primary-color);
            transform: scale(1.05);
        }

        .price-item .price {
            font-size: 1.5rem;
            color: var(--primary-color);
            font-weight: bold;
        }

        /* CTA */
        .cta {
            color: white;
            text-align: center;
        }

        .btn-cta {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 20px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-cta:hover {
            background: #f1f1f1;
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
    </style>

    @php
        $bannerHome = setting('banner_home');
        // Lấy dữ liệu loại sân từ DB
        $loaiSans = \App\Models\LoaiSan::all();

        // Mảng ảnh mẫu để hiển thị random (vì DB chưa có trường ảnh)
        $sampleImages = [
            'https://munichgroup.vn/wp-content/uploads/2024/09/1-mau-san-pickleball-2.webp',
            'https://atsport.vn/wp-content/uploads/2024/06/san-pickleball-tai-quan-7.jpg',
            'https://sonsanepoxy.vn/wp-content/uploads/2024/07/Thi-c%C3%B4ng-s%C3%A2n-Pickleball-11.png',
            'https://toplist.vn/images/800px/san-pickleball-ha-noi-1025656.jpg',
        ];
    @endphp

    <!-- HERO SECTION -->
    <section class="hero"
        style="
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-image: url('{{ $bannerHome ? asset('storage/' . $bannerHome) : 'https://plus.unsplash.com/premium_photo-1709048991290-1d36455a2895?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D' }}');
    ">
        <div class="hero-overlay"></div>

        <div class="hero-content reveal">
            <h1>Chào mừng đến với sân Pickleball</h1>
            <p>Đặt sân nhanh – Giá tốt – Phục vụ chuyên nghiệp</p>
            <a href="{{ route('dat-san') }}" class="btn-cta">Đặt sân ngay</a>
        </div>
    </section>


    <!-- GIỚI THIỆU -->
    <section class="intro container reveal">
        <h2>Pickleball – Môn thể thao bùng nổ</h2>
        <p style="text-align: center; max-width: 700px; margin: 0 auto; font-size: 1.1rem; line-height: 1.6;">
            Pickleball đang trở thành môn thể thao phát triển nhanh nhất thế giới.
            Chúng tôi cung cấp hệ thống sân hiện đại, thoáng mát, giá hợp lý và đặt sân dễ dàng.
        </p>
    </section>

    <!-- DANH SÁCH SÂN -->
    <section class="courts container reveal">
        <h2>Sân nổi bật</h2>

        <div class="courts">
            <div class="court-grid">
                @foreach ($loaiSans as $index => $san)
                    <div class="court-card reveal">
                        <div class="court-img">
                            {{-- Lấy ảnh theo thứ tự vòng lặp để demo --}}
                            <img src="{{ $sampleImages[$index % count($sampleImages)] }}" alt="{{ $san->ten_san }}">
                        </div>
                        <div class="court-content">
                            <h3>{{ $san->ten_san }}</h3>
                            <p class="court-price">{{ number_format($san->gia, 0, ',', '.') }}đ / giờ</p>
                            <p>Sân tiêu chuẩn thi đấu – Thoáng mát</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </section>



    <!-- CTA -->
    <section class="cta reveal">
        <h2 style="color: #fff">Sẵn sàng để chơi Pickleball?</h2>
        <p>Đặt sân ngay để có trải nghiệm tốt nhất!</p>
        <a href="{{ route('dat-san') }}" class="btn-cta">Đặt sân ngay</a>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reveals = document.querySelectorAll('.reveal');

            const revealOnScroll = () => {
                const windowHeight = window.innerHeight;
                const elementVisible = 100;

                reveals.forEach((reveal) => {
                    const elementTop = reveal.getBoundingClientRect().top;
                    if (elementTop < windowHeight - elementVisible) {
                        reveal.classList.add('active');
                    }
                });
            };

            window.addEventListener('scroll', revealOnScroll);
            // Trigger once on load
            revealOnScroll();
        });
    </script>

@endsection
