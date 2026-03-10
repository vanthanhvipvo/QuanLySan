@extends('layouts.admin')

@section('title', 'Cài đặt Website')

@section('content')
    <div class="admin-page">
        <h1>Cài đặt Website</h1>

        @if (session('success'))
            <div class="acc-alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.settings') }}" method="POST" enctype="multipart/form-data" class="setting-card">
            @csrf

            {{-- GRID --}}
            <div class="setting-grid">
                <div class="form-group">
                    <label>Giờ mở cửa</label>
                    <input type="time" name="gio_mo_cua" value="{{ $settings['gio_mo_cua'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label>Hotline</label>
                    <input type="text" name="hotline" value="{{ $settings['hotline'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label>Facebook</label>
                    <input type="text" name="facebook" value="{{ $settings['facebook'] ?? '' }}">
                </div>

                <div class="form-group">
                    <label>Zalo</label>
                    <input type="text" name="zalo" value="{{ $settings['zalo'] ?? '' }}">
                </div>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <textarea name="dia_chi" rows="3">{{ $settings['dia_chi'] ?? '' }}</textarea>
            </div>




            <button class="btn btn-primary">💾 Lưu cài đặt</button>
        </form>
    </div>
@endsection




@push('styles')
    <style>
        .setting-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            max-width: 900px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
        }

        .setting-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .d-none {
            display: none;
        }

        @media (max-width:768px) {
            .setting-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
