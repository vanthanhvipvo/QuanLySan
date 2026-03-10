{{-- resources/views/cac-san.blade.php --}}
@extends('layouts.app')

@section('title', 'Các sân Pickleball')

@section('content')
    @php
        // Lấy dữ liệu loại sân nếu chưa được truyền từ Controller
        if (!isset($loaiSans)) {
            $loaiSans = \App\Models\LoaiSan::with('sans')->get();
        }
    @endphp
    <style>
        .courts-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 15px;
            overflow: hidden;
            /* Tránh thanh cuộn ngang khi animation */
        }

        .courts-section h2 {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        /* --- CAROUSEL CONTAINER --- */
        .carousel-container {
            position: relative;
            height: 450px;
            /* Chiều cao khu vực xoay */
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1000px;
            margin-bottom: 40px;
        }

        /* --- CAROUSEL ITEM (CARD) --- */
        .carousel-item {
            position: absolute;
            width: 320px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.5s ease-in-out;
            cursor: pointer;
            overflow: hidden;
            text-align: center;
            /* Mặc định ẩn */
            opacity: 0;
            transform: scale(0.5);
            z-index: 0;
            pointer-events: none;
            /* Không cho click khi ẩn */
        }

        /* --- TRẠNG THÁI: CENTER (Ở GIỮA - LỚN NHẤT) --- */
        .carousel-item.active {
            opacity: 1;
            transform: translateX(0) scale(1.1);
            /* Phóng to 1.1 lần */
            z-index: 10;
            pointer-events: auto;
            box-shadow: 0 15px 40px rgba(31, 140, 255, 0.3);
            /* Glow xanh nhẹ */
            border: 2px solid #1f8cff;
        }

        /* --- TRẠNG THÁI: LEFT (BÊN TRÁI - NHỎ) --- */
        .carousel-item.prev {
            opacity: 0.7;
            transform: translateX(-380px) scale(0.8);
            /* Dịch trái và thu nhỏ */
            z-index: 5;
            pointer-events: auto;
            filter: blur(1px);
        }

        /* --- TRẠNG THÁI: RIGHT (BÊN PHẢI - NHỎ) --- */
        .carousel-item.next {
            opacity: 0.7;
            transform: translateX(380px) scale(0.8);
            /* Dịch phải và thu nhỏ */
            z-index: 5;
            pointer-events: auto;
            filter: blur(1px);
        }

        /* Nội dung bên trong Card */
        .c-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .c-content {
            padding: 15px;
        }

        .c-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #333;
        }

        .c-price {
            font-size: 18px;
            color: #1f8cff;
            font-weight: bold;
        }

        /* --- NAVIGATION BUTTONS --- */
        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #fff;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-size: 24px;
            color: #333;
            cursor: pointer;
            z-index: 20;
            transition: 0.3s;
        }

        .nav-btn:hover {
            background: #1f8cff;
            color: #fff;
        }

        .btn-prev {
            left: 20px;
        }

        .btn-next {
            right: 20px;
        }

        /* --- DETAILS SECTION (Bên dưới) --- */
        .details-container {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            min-height: 200px;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .detail-block {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .detail-block.active {
            display: block;
        }

        .sub-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .sub-item {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .sub-item img {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="courts-section">
        <h2>Các sân Pickleball</h2>

        <!-- CAROUSEL -->
        <div class="carousel-container">
            <button class="nav-btn btn-prev" onclick="moveCarousel(-1)">&#10094;</button>

            @foreach ($loaiSans as $index => $loaiSan)
                <div class="carousel-item" onclick="clickItem({{ $index }})">
                    <img src="{{ $loaiSan->sans->first()?->hinh_anh ?? '
                    https://munichgroup.vn/wp-content/uploads/2024/09/1-mau-san-pickleball-2.webp' }}"
                        class="c-img" alt="{{ $loaiSan->ten_san }}">
                    <div class="c-content">
                        <div class="c-title">{{ $loaiSan->ten_san }}</div>
                        <div class="c-price">{{ number_format($loaiSan->gia) }} ₫ / giờ</div>

                    </div>
                </div>
            @endforeach

            <button class="nav-btn btn-next" onclick="moveCarousel(1)">&#10095;</button>
        </div>

        <!-- DETAILS SECTION -->
        <div class="details-container">
            @foreach ($loaiSans as $index => $loaiSan)
                <div class="detail-block" id="detail-{{ $index }}">
                    <h3 style="border-bottom:2px solid #ddd; padding-bottom:10px; margin-top:0;">
                        Danh sách sân thuộc: <span style="color:#1f8cff">{{ $loaiSan->ten_san }}</span>
                    </h3>

                    <div class="sub-list">
                        @if ($loaiSan->sans->count() > 0)
                            @foreach ($loaiSan->sans as $san)
                                <div class="sub-item">
                                    <img src="{{ $san->hinh_anh }}" alt="{{ $san->ten_san }}">
                                    <div>
                                        <div style="font-weight:bold;">{{ $san->ten_san }}</div>
                                        <div style="font-size:13px; color:#666;">{{ $san->mo_ta }}</div>
                                        <div style="font-size:12px;">
                                            Trạng thái:
                                            <span style="color: {{ $san->trang_thai == 'con_trong' ? 'green' : 'red' }}">
                                                {{ $san->trang_thai == 'con_trong' ? 'Còn trống' : 'Bảo trì' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p style="color:#777; font-style:italic;">Chưa có sân nào thuộc loại này.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        let items = document.querySelectorAll('.carousel-item');
        let details = document.querySelectorAll('.detail-block');
        let currentIndex = 0; // Bắt đầu từ phần tử đầu tiên
        const total = items.length;

        // Khởi tạo
        updateCarousel();

        function updateCarousel() {
            items.forEach((item, index) => {
                // Reset classes
                item.className = 'carousel-item';

                // Tính toán vị trí tương đối
                // Sử dụng modulo để tạo vòng lặp
                let prevIndex = (currentIndex - 1 + total) % total;
                let nextIndex = (currentIndex + 1) % total;

                if (index === currentIndex) {
                    item.classList.add('active');
                } else if (index === prevIndex) {
                    item.classList.add('prev');
                } else if (index === nextIndex) {
                    item.classList.add('next');
                }
                // Các item khác sẽ giữ class mặc định (ẩn)
            });

            // Cập nhật phần chi tiết bên dưới
            details.forEach(d => d.classList.remove('active'));
            if (details[currentIndex]) {
                details[currentIndex].classList.add('active');
            }
        }

        // Hàm cho nút mũi tên
        function moveCarousel(direction) {
            currentIndex = (currentIndex + direction + total) % total;
            updateCarousel();
        }

        // Hàm khi click vào item
        function clickItem(index) {
            // Nếu click vào item đang active -> không làm gì (hoặc có thể scroll xuống detail)
            if (index === currentIndex) return;

            // Nếu click vào item bên trái hoặc phải -> chuyển nó thành active
            let prevIndex = (currentIndex - 1 + total) % total;
            let nextIndex = (currentIndex + 1) % total;

            if (index === prevIndex || index === nextIndex) {
                currentIndex = index;
                updateCarousel();
            }
        }
    </script>
@endsection
