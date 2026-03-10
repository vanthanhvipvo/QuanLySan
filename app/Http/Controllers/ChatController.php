<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller 
{
    // Lấy lịch sử chat của user đang đăng nhập
    public function getHistory()
    {
        if (!Auth::check()) {
            return response()->json([]);
        }

        $userId = Auth::id();
        $messages = Chat::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($chat) {
                return [
                    'text' => $chat->message,
                    'sender' => $chat->sender, // 'user' hoặc 'admin'
                    'time' => $chat->created_at->toIso8601String(),
                ];
            });

        return response()->json($messages);
    }

    // Gửi tin nhắn mới
    public function sendMessage(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        Chat::create([
            'user_id' => Auth::id(),
            'sender' => 'user', // User gửi thì sender là user
            'message' => $request->message,
        ]);

        return response()->json(['status' => 'success']);
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================

    // 1. Trang danh sách chat của Admin
    public function index()
    {
        // Lấy danh sách User đã từng chat (có user_id trong bảng tbl_chat)
        $userIds = Chat::distinct()->pluck('user_id');
        $users = \App\Models\User::whereIn('id', $userIds)->get();

        return view('admin.chat.index', compact('users'));
    }

    // 2. Lấy lịch sử chat với 1 user cụ thể (cho Admin)
    public function getAdminHistory($userId)
    {
        $messages = Chat::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($chat) {
                return [
                    'text' => $chat->message,
                    'sender' => $chat->sender, // 'user' hoặc 'admin'
                    'time' => $chat->created_at->toIso8601String(),
                ];
            });

        return response()->json($messages);
    }

    // 3. Admin gửi tin nhắn cho User
    public function sendAdminMessage(Request $request)
    {
        // Tái sử dụng logic gửi tin, chỉ khác sender là admin
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        Chat::create([
            'user_id' => $request->user_id,
            'sender' => 'admin',
            'message' => $request->message,
        ]);

        return response()->json(['status' => 'success']);
    }
}
