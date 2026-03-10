@extends('layouts.app')

@section('title', $item->title)

@section('content')

    <style>
        .news-detail {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .news-detail h1 {
            font-family: Arial, sans-serif;
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #1a202c;
            line-height: 1.3;
        }

        .news-date {
            color: #718096;
            font-size: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Ảnh đại diện bài viết */
        .news-featured-img {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .news-content {
            font-size: 18px;
            line-height: 1.8;
            color: #2d3748;
        }

        .news-content p {
            margin-bottom: 20px;
            text-align: justify;
        }

        /* Ảnh trong nội dung bài viết */
        .news-content img {
            max-width: 100%;
            height: auto !important;
            /* Đảm bảo tỉ lệ ảnh */
            display: block;
            margin: 30px auto;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .news-content h2,
        .news-content h3 {
            margin-top: 40px;
            margin-bottom: 15px;
            font-weight: 700;
            color: #1a202c;
        }

        .news-content ul,
        .news-content ol {
            margin-bottom: 20px;
            padding-left: 20px;
        }

        .news-content blockquote {
            border-left: 4px solid #3182ce;
            padding-left: 20px;
            margin: 25px 0;
            font-style: italic;
            color: #4a5568;
            background: #f7fafc;
            padding: 15px 20px;
            border-radius: 0 8px 8px 0;
        }

        /* Related News */
        .related-news {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
        }

        .related-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #1a202c;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
        }

        .related-item {
            text-decoration: none;
            display: block;
        }

        .related-thumb {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 12px;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .related-item:hover .related-thumb {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .related-item h3 {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            line-height: 1.5;
            margin: 0;
            transition: color 0.2s;
        }

        .related-item:hover h3 {
            color: #3182ce;
        }
    </style>

    <div class="news-detail">
        <h1>{{ $item->title }}</h1>

        <div class="news-date">
            Ngày đăng: {{ \Carbon\Carbon::parse($item->published_at)->format('d/m/Y') }}
        </div>

        {{-- @if ($item->image)
            @php
                $imgSrc = str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image);
            @endphp
            <img src="{{ $imgSrc }}" class="news-featured-img" alt="{{ $item->title }}">
        @endif --}}

        <div class="news-content">
            {!! $item->content !!}
        </div>

        @if (isset($relatedNews) && $relatedNews->count() > 0)
            <div class="related-news">
                <h3 class="related-title">Tin tức liên quan</h3>
                <div class="related-grid">
                    @foreach ($relatedNews as $related)
                        <a href="{{ route('tin-tuc.chi-tiet', $related->slug) }}" class="related-item">
                            @php
                                $rImg = $related->image
                                    ? (str_starts_with($related->image, 'http')
                                        ? $related->image
                                        : asset('storage/' . $related->image))
                                    : 'https://via.placeholder.com/400x250?text=No+Image';
                            @endphp
                            <img src="{{ $rImg }}" class="related-thumb" alt="{{ $related->title }}">
                            <h3>{{ $related->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

@endsection
