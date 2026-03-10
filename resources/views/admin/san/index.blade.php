@extends('layouts.admin')

@section('title', 'Quản lý sân')

@section('content')
    <div class="admin-page">
        <h1>Quản lý sân</h1>

        @if (session('success'))
            <div class="acc-alert-success">{{ session('success') }}</div>
        @endif


        <button class="btn btn-primary" onclick="openAddModal()">Thêm sân mới</button>

        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên sân</th>
                        <th>Mô tả</th>
                        <th>Loại sân</th>
                        <th>Giá</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sans as $san)
                        <tr>
                            <td>{{ $san->idsan }}</td>
                            <td>{{ $san->ten_san }}</td>
                            <td>{{ $san->mo_ta }}</td>
                            <td>{{ $san->loaiSan->ten_san ?? 'N/A' }}</td>
                            <td>{{ number_format($san->loaiSan->gia ?? 0) }} VND</td>
                            <td>{{ $san->trang_thai == 'con_trong' ? 'Đang hoạt động' : 'Bảo trì' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-warning btn-sm"
                                        onclick="openEditModal({{ $san->idsan }}, '{{ $san->ten_san }}', '{{ $san->mo_ta }}', {{ $san->idloaisan }}, '{{ $san->trang_thai }}')">Sửa</button>
                                    <form action="{{ route('admin.san.destroy', $san) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa sân này?')">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination-wrapper">
                {{ $sans->links() }}
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Thêm sân mới</h2>
            <form action="{{ route('admin.san.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="ten_san">Tên sân:</label>
                    <input type="text" id="ten_san" name="ten_san" required>
                </div>
                <div class="form-group">
                    <label for="mo_ta">Mô tả:</label>
                    <textarea id="mo_ta" name="mo_ta"></textarea>
                </div>
                <div class="form-group">
                    <label for="idloaisan">Loại sân:</label>
                    <select id="idloaisan" name="idloaisan" required>
                        @foreach ($loaiSans as $loaiSan)
                            <option value="{{ $loaiSan->idloaisan }}">{{ $loaiSan->ten_san }} -
                                {{ number_format($loaiSan->gia) }} VND</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>

                    <input type="file" name="hinh_anh_file" accept="image/*" onchange="previewFile(this, 'addPreview')">

                    <input type="text" name="hinh_anh_link" placeholder="Hoặc nhập link ảnh"
                        oninput="previewLink(this, 'addPreview')" style="margin-top:6px;">

                    <img id="addPreview" class="preview-img d-none">
                </div>
                <div class="form-group">
                    <label for="trang_thai">Trạng thái:</label>
                    <select id="trang_thai" name="trang_thai" required>
                        <option value="con_trong">Đang hoạt động</option>
                        <option value="bao_tri">Bảo trì</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Thêm</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Sửa sân</h2>
            <form id="editForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_ten_san">Tên sân:</label>
                    <input type="text" id="edit_ten_san" name="ten_san" required>
                </div>
                <div class="form-group">
                    <label for="edit_mo_ta">Mô tả:</label>
                    <textarea id="edit_mo_ta" name="mo_ta"></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_idloaisan">Loại sân:</label>
                    <select id="edit_idloaisan" name="idloaisan" required>
                        @foreach ($loaiSans as $loaiSan)
                            <option value="{{ $loaiSan->idloaisan }}">{{ $loaiSan->ten_san }} -
                                {{ number_format($loaiSan->gia) }} VND</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>

                    <input type="file" name="hinh_anh_file" accept="image/*" onchange="previewFile(this, 'editPreview')">

                    <input type="text" name="hinh_anh_link" placeholder="Hoặc nhập link ảnh"
                        oninput="previewLink(this, 'editPreview')" style="margin-top:6px;">

                    <img id="editPreview" class="preview-img d-none">
                </div>
                <div class="form-group">
                    <label for="edit_trang_thai">Trạng thái:</label>
                    <select id="edit_trang_thai" name="trang_thai" required>
                        <option value="con_trong">Đang hoạt động</option>
                        <option value="bao_tri">Bảo trì</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }

        function openEditModal(id, ten_san, mo_ta, idloaisan, trang_thai) {
            document.getElementById('edit_ten_san').value = ten_san;
            document.getElementById('edit_mo_ta').value = mo_ta;
            document.getElementById('edit_idloaisan').value = idloaisan;
            document.getElementById('edit_trang_thai').value = trang_thai;
            document.getElementById('editForm').action = '/admin/san/' + id;
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }

        function previewFile(input, previewId) {
            const img = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const url = URL.createObjectURL(input.files[0]);
                img.src = url;
                img.classList.remove('d-none');
                img.onload = () => URL.revokeObjectURL(url);
            }
        }

        function previewLink(input, previewId) {
            const img = document.getElementById(previewId);
            if (input.value.trim() !== '') {
                img.src = input.value.trim();
                img.classList.remove('d-none');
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

        /* ====== BUTTON ====== */
        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all .25s ease;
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
            margin: 5px;
            font-size: 14px;
            color: #475569;
            border-top: 1px solid #e5e7eb;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }


        .table tbody tr:hover {
            background: #f8fafc;
        }

        /* ====== STATUS ====== */
        .status-badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-con-trong {
            background: #dcfce7;
            color: #166534;
        }

        .status-bao-tri {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ====== MODAL ====== */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .modal-content {
            background: #fff;
            width: 100%;
            max-width: 520px;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
            animation: modalFade .25s ease;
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

        .modal-content h2 {
            margin-bottom: 16px;
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }

        .close {
            float: right;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
            color: #9ca3af;
        }

        .close:hover {
            color: #111827;
        }

        /* ====== FORM ====== */
        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #374151;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            transition: border .2s, box-shadow .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .2);
            outline: none;
        }

        /* ====== IMAGE PREVIEW ====== */
        .preview-img {
            margin-top: 10px;
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px dashed #cbd5f5;
        }

        .d-none {
            display: none;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            min-width: 900px;
            /* ép bảng rộng để có scroll */
        }

        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }










        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: flex;
            gap: 6px;
        }

        .pagination li {
            list-style: none;
        }

        .pagination li a,
        .pagination li span {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            border: 1px solid #e5e7eb;
            color: #374151;
            text-decoration: none;
            transition: all .2s ease;
        }

        .pagination li a:hover {
            background: #25eb60;
            color: #fff;
            border-color: #25eb60;
        }

        .pagination li.active span {
            background: #25eb60;
            color: #fff;
            border-color: #25eb60;
        }

        .pagination li.disabled span {
            color: #9ca3af;
        }
    </style>


@endsection
