@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $news->title }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.news.edit', $news->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Chỉnh sửa
                            </a>
                            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($news->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}"
                                    class="img-fluid">
                            </div>
                        @endif

                        @if ($news->summary)
                            <div class="mb-3">
                                <h5>Tóm tắt:</h5>
                                <p>{{ $news->summary }}</p>
                            </div>
                        @endif

                        <div class="mb-3">
                            <h5>Nội dung:</h5>
                            <div>{!! $news->content !!}</div>
                        </div>

                        <div class="mb-3">
                            <strong>Ngày xuất bản:</strong>
                            {{ $news->published_at ? $news->published_at->format('d/m/Y H:i') : 'Chưa xuất bản' }}
                        </div>

                        <div class="mb-3">
                            <strong>Slug:</strong> {{ $news->slug }}
                        </div>

                        <div class="mb-3">
                            <strong>Ngày tạo:</strong> {{ $news->created_at->format('d/m/Y H:i') }}
                        </div>

                        <div class="mb-3">
                            <strong>Ngày cập nhật:</strong> {{ $news->updated_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
