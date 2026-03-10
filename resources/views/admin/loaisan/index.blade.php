@extends('layouts.admin')

@section('title', 'Quản lý loại sân')

@section('content')
    <div class="admin-page">
        <h1>Quản lý loại sân</h1>

        @if (session('success'))
            <div class="acc-alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="acc-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button class="btn btn-primary" onclick="openAddModal()">Thêm loại sân mới</button>

        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên loại sân</th>
                        <th>Giá</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loaiSans as $loaiSan)
                        <tr>
                            <td>{{ $loaiSan->idloaisan }}</td>
                            <td>{{ $loaiSan->ten_san }}</td>
                            <td>{{ number_format($loaiSan->gia) }} VND</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-warning btn-sm"
                                        onclick="openEditModal({{ $loaiSan->idloaisan }}, '{{ $loaiSan->ten_san }}', {{ $loaiSan->gia }})">Sửa</button>
                                    <form action="{{ route('admin.loaisan.destroy', $loaiSan) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sân này?')">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination-wrapper">
                {{ $loaiSans->links() }}
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Thêm loại sân mới</h2>
            <form action="{{ route('admin.loaisan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="ten_san">Tên loại sân:</label>
                    <input type="text" id="ten_san" name="ten_san" required>
                </div>
                <div class="form-group">
                    <label for="gia">Giá:</label>
                    <input type="number" id="gia" name="gia" required>
                </div>
                <button type="submit" class="btn btn-primary">Thêm</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Sửa loại sân</h2>
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_ten_san">Tên loại sân:</label>
                    <input type="text" id="edit_ten_san" name="ten_san" required>
                </div>
                <div class="form-group">
                    <label for="edit_gia">Giá:</label>
                    <input type="number" id="edit_gia" name="gia" required>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }

        function openEditModal(id, ten_san, gia) {
            document.getElementById('edit_ten_san').value = ten_san;
            document.getElementById('edit_gia').value = gia;
            document.getElementById('editForm').action = '/admin/loaisan/' + id;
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

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            transition: border .2s, box-shadow .2s;
        }

        .form-group input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .2);
            outline: none;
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
