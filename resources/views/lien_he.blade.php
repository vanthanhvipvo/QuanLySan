@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')
    <div class="container mx-auto p-4 max-w-lg">
        <h2 class="text-3xl font-bold mb-6 text-center text-blue-600">Liên hệ</h2>


        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-4 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('lien-he.send') }}" method="POST" class="space-y-6 bg-white p-6 rounded-lg shadow-lg">
            @csrf
            <div class="form-group">
                <label class="form-label">Họ tên</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Nhập họ tên"
                    required>
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="Nhập email"
                    required>
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Tin nhắn</label>
                <textarea name="message" class="form-textarea" placeholder="Nhập tin nhắn" required>{{ old('message') }}</textarea>
                @error('message')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="submit-btn">
                Gửi tin nhắn
            </button>
        </form>
    </div>
@endsection
