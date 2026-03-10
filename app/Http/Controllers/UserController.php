<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Danh sách user
    public function index()
    { 
        $users = User::orderByDesc('created_at')->get();
        return view('admin.users.index', compact('users'));
    }

    // Form sửa user
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Cập nhật user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'role'  => 'required|in:user,admin',
        ]);

        $user->update($request->only('name', 'phone', 'role'));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Cập nhật người dùng thành công!');
    }

    // Xóa user
    public function destroy(User $user)
    {
        // Không cho xóa admin
        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể xóa tài khoản admin!');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Đã xóa người dùng!');
    }
}
