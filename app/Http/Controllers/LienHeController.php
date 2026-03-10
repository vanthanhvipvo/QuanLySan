<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LienHeController extends Controller
{ 
    public function index()
    {
        return view('lien_he');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        $data = $request->only('name', 'email', 'message');

        Mail::raw(
            "Tin nhắn từ: {$data['name']} ({$data['email']})\n\nNội dung:\n{$data['message']}",
            function ($message) {
                $message->to('admin@example.com')
                    ->subject('Tin nhắn liên hệ từ website');
            }
        );

        return back()->with('success', 'Tin nhắn của bạn đã được gửi thành công!');
    }
}
