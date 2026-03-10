@extends('layouts.app')

@section('content')
    <style>
        /* Animation Container */
        .success-animation,
        .error-animation {
            margin: 20px auto;
        }

        /* Card Styling */
        .booking-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            background: #fff;
            transition: transform 0.3s ease;
        }

        .booking-card:hover {
            transform: translateY(-5px);
        }

        /* Receipt Box Styling */
        .receipt-details {
            background: #f8f9fa;
            border-radius: 15px;
            border: 2px dashed #e9ecef;
            position: relative;
            overflow: hidden;
        }

        /* Cutout effect for receipt */
        .receipt-details::before,
        .receipt-details::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            transform: translateY(-50%);
        }

        .receipt-details::before {
            left: -10px;
        }

        .receipt-details::after {
            right: -10px;
        }

        /* Typography & Buttons */
        .total-amount {
            font-weight: 800;
            color: #2c3e50;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .booking-card,
            .booking-card * {
                visibility: visible;
            }

            .booking-card {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
                transform: none !important;
            }

            .no-print {
                display: none !important;
            }
        }

        /* SUCCESS ANIMATION (Green Check) */
        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #4bb71b;
            stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px #4bb71b;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
            margin: 0 auto;
        }

        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #4bb71b;
            fill: #fff;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        /* ERROR ANIMATION (Red Cross) */
        .crossmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #ff4b4b;
            stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px #ff4b4b;
            animation: fill-error .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
            margin: 0 auto;
        }

        .crossmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #ff4b4b;
            fill: #fff;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .crossmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        /* Keyframes */
        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale {

            0%,
            100% {
                transform: none;
            }

            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill {
            100% {
                box-shadow: inset 0px 0px 0px 50px #4bb71b;
            }
        }

        @keyframes fill-error {
            100% {
                box-shadow: inset 0px 0px 0px 50px #ff4b4b;
            }
        }
    </style>

    <div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 85vh;">
        <div class="card booking-card w-100" style="max-width: 600px;">
            <div class="card-body text-center p-5">

                @php
                    // Xác định trạng thái dựa trên dữ liệu DB
                    $isSuccess = $datsan->trang_thai === 'da_duyet';
                @endphp

                @if ($isSuccess)
                    <!-- Hiệu ứng tích xanh -->
                    <div class="success-animation">
                        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                            <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                        </svg>
                    </div>
                    <h2 class="text-success mb-3 fw-bold">Đặt sân thành công!</h2>
                    <p class="text-muted mb-4">Cảm ơn bạn đã thanh toán. Dưới đây là thông tin đặt sân của bạn.</p>
                @else
                    <!-- Hiệu ứng chéo đỏ -->
                    <div class="error-animation">
                        <svg class="crossmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="crossmark__circle" cx="26" cy="26" r="25" fill="none" />
                            <path class="crossmark__check" fill="none" d="M16 16 36 36 M36 16 16 36" />
                        </svg>
                    </div>
                    <h2 class="text-danger mb-3 fw-bold">Thanh toán thất bại!</h2>
                    <p class="text-muted mb-4">Có lỗi xảy ra trong quá trình thanh toán. Vui lòng thử lại hoặc liên hệ
                        admin.</p>
                @endif

                <!-- Thông tin chi tiết (Dạng bảng/List) -->
                <div class="receipt-details p-4 text-start mb-4">
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Mã đặt sân:</div>
                        <div class="col-7 fw-bold">#{{ $datsan->iddatsan }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Tên sân:</div>
                        <div class="col-7 fw-bold">{{ $datsan->san->ten_san }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Thời gian:</div>
                        <div class="col-7">
                            {{ \Carbon\Carbon::parse($datsan->ngay_dat)->format('d/m/Y') }} <br>
                            <span class="badge bg-info text-dark">
                                {{ \Carbon\Carbon::parse($datsan->gio_bat_dau)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($datsan->gio_ket_thuc)->format('H:i') }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Khách hàng:</div>
                        <div class="col-7">{{ $datsan->ten_khach }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Số điện thoại:</div>
                        <div class="col-7">{{ $datsan->so_dien_thoai }}</div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-5 text-muted align-self-center">Tổng tiền:</div>
                        <div class="col-7 fs-4 total-amount text-primary">
                            {{ number_format($datsan->tong_tien) }} VNĐ
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center no-print">
                    <a href="{{ route('dat-san') }}" class="btn btn-outline-primary btn-custom px-4">
                        <i class="fas fa-arrow-left me-2"></i> Đặt thêm sân khác
                    </a>
                    @if ($isSuccess)
                        <button onclick="window.print()" class="btn btn-primary btn-custom px-4">
                            <i class="fas fa-print me-2"></i> In phiếu
                        </button>
                    @else
                        <a href="{{ route('lien-he') }}" class="btn btn-secondary btn-custom px-4">
                            Liên hệ hỗ trợ
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
