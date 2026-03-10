@extends('layouts.app')

@section('title', 'Tin tức')

@section('content')

    <style>
        .news-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 15px;
        }

        .news-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .news-subtitle {
            text-align: center;
            color: #555;
            font-size: 18px;
            margin-bottom: 35px;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .news-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.09);
            transition: 0.3s;
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .news-img img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .news-content {
            padding: 18px 20px;
        }

        .news-content h3 {
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .news-content p {
            color: #555;
            margin-bottom: 12px;
            font-size: 15px;
            line-height: 1.5;
        }

        .news-date {
            font-size: 14px;
            color: #888;
        }
    </style>

    <div class="news-section">

        <h2 class="news-title">Tin tức Pickleball</h2>
        <p class="news-subtitle">Cập nhật những sự kiện, giải đấu và hoạt động mới nhất.</p>

        <div class="news-grid">
            @foreach ($news as $item)
                <a href="{{ route('tin-tuc.chi-tiet', $item->slug) }}" class="news-card">

                    <div class="news-img">
                        <img src="{{ $item->image }}">
                    </div>

                    <div class="news-content">
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->summary }}</p>
                        <div class="news-date">
                            Ngày đăng: {{ \Carbon\Carbon::parse($item->published_at)->format('d/m/Y') }}
                        </div>
                    </div>

                </a>
            @endforeach
        </div>


    </div>

@endsection
