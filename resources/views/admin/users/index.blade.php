@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')
    <div class="admin-page">

        <div class="admin-header">
            <h1>Quản lý người dùng</h1>
            <p class="admin-subtitle">Danh sách tài khoản trong hệ thống</p>
        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- TABLE --}}
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Điện thoại</th>
                        <th>Vai trò</th>
                        <th style="width:140px">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->phone ?? '—' }}</td>

                            <td>
                                <span class="role-badge role-{{ $user->role }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>

                            <td class="actions">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-edit">
                                    Sửa
                                </a>

                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                    onsubmit="return confirm('Xóa người dùng này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Không có người dùng
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
