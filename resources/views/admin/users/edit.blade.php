@extends('layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
    <div class="admin-page">
        <h1>Sửa người dùng</h1>

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Tên</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
            </div>

            <div class="form-group">
                <label>Vai trò</label>
                <select name="role" required>
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <button class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('admin.users.index') }}" class="btn">Quay lại</a>
        </form>
    </div>
@endsection
@push('styles')
    <style>
        /* ===== PAGE ===== */
        .admin-page {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .admin-page h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 22px;
            color: #1f2937;
            text-align: center;
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            transition: all .2s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
        }

        /* ===== BUTTON ===== */
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all .25s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn:not(.btn-primary) {
            background: #e5e7eb;
            color: #374151;
            margin-left: 6px;
        }

        .btn:not(.btn-primary):hover {
            background: #d1d5db;
        }

        /* ===== ACTION ===== */
        form {
            display: flex;
            flex-direction: column;
        }

        form .btn {
            margin-top: 10px;
        }
    </style>
@endpush
