@extends('layouts.admin')

@section('title', 'Quản lý tin tức')

@section('content')
    <div class="admin-page">
        <h1>Quản lý tin tức</h1>

        @if (session('success'))
            <div class="acc-alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <button class="btn btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Thêm tin tức mới
            </button>
        </div>

        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th width="120">Hình ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Tóm tắt</th>
                        <th width="150">Ngày xuất bản</th>
                        <th width="150">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>
                                @if ($item->image)
                                    @php
                                        $imgSrc = Str::startsWith($item->image, 'http')
                                            ? $item->image
                                            : asset('storage/' . $item->image);
                                    @endphp
                                    <img src="{{ $imgSrc }}" alt="{{ $item->title }}" class="news-thumb">
                                @else
                                    <span class="text-muted small">Không có ảnh</span>
                                @endif
                            </td>
                            <td>
                                <div class="news-title">{{ $item->title }}</div>
                            </td>
                            <td>
                                <div class="news-summary">{{ Str::limit($item->summary, 80) }}</div>
                            </td>
                            <td>
                                @if ($item->published_at)
                                    {{ $item->published_at->format('d/m/Y') }}
                                @else
                                    <span class="badge badge-warning">Chưa xuất bản</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-warning btn-sm"
                                        onclick='openEditModal(@json($item))'>
                                        Sửa
                                    </button>
                                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa tin tức này?')">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Chưa có tin tức nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $news->links() }}
        </div>
    </div>

    <!-- Modal Form -->
    <div id="newsModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Thêm tin tức</h2>

            <form id="newsForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodField"></div>

                <div class="form-group">
                    <label for="title">Tiêu đề *</label>
                    <input type="text" name="title" id="newsTitle" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="summary">Tóm tắt</label>
                    <textarea name="summary" id="newsSummary" rows="3" class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label for="content">Nội dung *</label>
                    <textarea name="content" id="newsContent" class="form-control" required></textarea>
                </div>

                <div class="form-group">
                    <label for="image">Hình ảnh</label>
                    <input type="file" name="image" id="newsImage" accept="image/*" class="form-control" onchange="previewFile(this)">
                    <input type="url" name="image_url" id="newsImageUrl" class="form-control"
                        placeholder="Hoặc dán URL hình ảnh vào đây" style="margin-top: 8px;" oninput="previewUrl(this)">

                    <div id="imagePreviewContainer" style="margin-top: 10px; display: none;">
                        <img id="imagePreview" src="" alt="Preview" style="max-height: 150px; border-radius: 8px;">
                    </div>
                </div>

                <div class="form-group">
                    <label for="published_at">Ngày xuất bản</label>
                    <input type="datetime-local" name="published_at" id="newsPublishedAt" class="form-control">
                </div>

                <div class="form-group" style="text-align: right; margin-top: 20px;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()"
                        style="background: #6b7280; margin-right: 10px;">Hủy</button>
                    <button type="submit" class="btn btn-primary">Lưu tin tức</button>
                </div>
            </form>
        </div>
    </div>

    {{-- CKEditor CDN --}}
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <script>
        // Initialize CKEditor
        CKEDITOR.replace('newsContent');

        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Thêm tin tức mới';
            document.getElementById('newsForm').action = "{{ route('admin.news.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('newsForm').reset();
            document.getElementById('imagePreviewContainer').style.display = 'none';

            // Set default published_at to now
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            document.getElementById('newsPublishedAt').value = now.toISOString().slice(0, 16);

            CKEDITOR.instances.newsContent.setData('');

            document.getElementById('newsModal').style.display = 'flex';
        }

        function openEditModal(item) {
            document.getElementById('modalTitle').innerText = 'Cập nhật tin tức';
            document.getElementById('newsForm').action = "/admin/news/" + item.id;
            document.getElementById('methodField').innerHTML = '@method('PUT')';

            document.getElementById('newsTitle').value = item.title;
            document.getElementById('newsSummary').value = item.summary || '';

            CKEDITOR.instances.newsContent.setData(item.content);

            if (item.published_at) {
                document.getElementById('newsPublishedAt').value = item.published_at.substring(0, 16);
            } else {
                document.getElementById('newsPublishedAt').value = '';
            }

            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImg = document.getElementById('imagePreview');
            const urlInput = document.getElementById('newsImageUrl');

            document.getElementById('newsImage').value = ''; // Reset file input

            if (item.image) {
                previewContainer.style.display = 'block';
                const isUrl = item.image.startsWith('http');
                previewImg.src = isUrl ? item.image : "/storage/" + item.image;
                urlInput.value = isUrl ? item.image : '';
            } else {
                previewContainer.style.display = 'none';
                urlInput.value = '';
            }

            document.getElementById('newsModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('newsModal').style.display = 'none';
        }

        function previewFile(input) {
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImg = document.getElementById('imagePreview');
            const urlInput = document.getElementById('newsImageUrl');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewContainer.style.display = 'block';
                    urlInput.value = ''; // Clear URL input if file is used
                }
                reader.readAsDataURL(input.files[0]);
            } else if (urlInput.value.trim() === '') {
                previewContainer.style.display = 'none';
            }
        }

        function previewUrl(input) {
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImg = document.getElementById('imagePreview');
            const fileInput = document.getElementById('newsImage');

            try {
                new URL(input.value); // Check if it's a valid URL
                previewImg.src = input.value.trim();
                previewContainer.style.display = 'block';
                fileInput.value = ''; // Clear file input
            } catch (_) {
                if (!fileInput.files || fileInput.files.length === 0) {
                    previewContainer.style.display = 'none';
                }
            }
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('newsModal')) {
                closeModal();
            }
        }
    </script>

    <style>
        /* ====== PAGE ====== */
        .admin-page {
            background: #f5f7fb;
            padding: 24px;
            border-radius: 12px;
        }

        .admin-page h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1f2937;
        }

        /* ====== ALERT ====== */
        .acc-alert-success {
            background: #e6fffa;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border-left: 4px solid #10b981;
        }

        /* ====== BUTTONS ====== */
        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all .25s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #25eb60;
            color: #fff;
        }

        .btn-primary:hover {
            background: #33d263;
        }

        .btn-warning {
            background: #f59e0b;
            color: #fff;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: #fff;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 13px;
        }

        /* ====== TABLE ====== */
        .table-responsive {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            background: #f1f5f9;
        }

        .table th {
            padding: 14px;
            text-align: left;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
        }

        .table td {
            padding: 14px;
            font-size: 14px;
            color: #475569;
            border-top: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .news-thumb {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .news-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .news-summary {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.4;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
        }

        .badge-warning {
            background: #fffbeb;
            color: #b45309;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            border: 1px solid #fcd34d;
        }

        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        /* Pagination Styles (nếu chưa có global) */
        .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            padding: 0;
        }

        .pagination li a,
        .pagination li span {
            padding: 6px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #374151;
            text-decoration: none;
        }

        .pagination li.active span {
            background: #25eb60;
            color: #fff;
            border-color: #25eb60;
        }

        /* ====== MODAL ====== */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            width: 100%;
            max-width: 800px;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
            animation: modalFade .25s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalFade {
            from {
                transform: translateY(-10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #9ca3af;
        }

        .close:hover {
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }
    </style>
@endsection
