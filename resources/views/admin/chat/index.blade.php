@extends('layouts.admin')

@section('title', 'Chat hỗ trợ')

@section('content')
    <style>
        .chat-wrapper {
            height: 75vh;
            display: flex;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        /* USER LIST */
        .chat-users {
            width: 30%;
            border-right: 1px solid #e5e7eb;
            overflow-y: auto;
        }

        .chat-user {
            padding: 15px;
            cursor: pointer;
            border-bottom: 1px solid #f1f1f1;
            transition: 0.2s;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .chat-user:hover,
        .chat-user.active {
            background: #f0f4ff;
        }

        .chat-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #4e73df;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* CHAT AREA */
        .chat-area {
            width: 70%;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            background: #f8f9fc;
            overflow-y: auto;
        }

        .msg {
            max-width: 70%;
            padding: 10px 14px;
            border-radius: 18px;
            margin-bottom: 10px;
            font-size: 14px;
            word-wrap: break-word;
        }

        .msg-admin {
            background: #4e73df;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .msg-user {
            background: white;
            border: 1px solid #ddd;
            border-bottom-left-radius: 4px;
        }

        .chat-input {
            display: flex;
            padding: 15px;
            border-top: 1px solid #e5e7eb;
            gap: 10px;
        }
    </style>

    <h1 class="h3 mb-4 text-gray-800">Hỗ trợ khách hàng</h1>

    <div class="chat-wrapper shadow">

        <!-- USER LIST -->
        <div class="chat-users">
            @forelse($users as $user)
                <div class="chat-user" data-id="{{ $user->id }}"
                    onclick="openChat({{ $user->id }}, '{{ $user->name }}')">
                    <div class="chat-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $user->name }}</strong><br>
                        <small class="text-muted">{{ $user->email }}</small>
                    </div>
                </div>
            @empty
                <div class="p-4 text-muted text-center">
                    Chưa có khách hàng
                </div>
            @endforelse
        </div>

        <!-- CHAT AREA -->
        <div class="chat-area">
            <div class="chat-header" id="chat-title">
                Chọn khách hàng để chat
            </div>

            <div class="chat-messages" id="chat-messages">
                <div class="text-center text-muted mt-5">
                    <i class="fas fa-comments fa-2x mb-2"></i><br>
                    Chưa chọn cuộc trò chuyện
                </div>
            </div>

            <div class="chat-input">
                <input type="text" id="chat-input" class="form-control" placeholder="Nhập tin nhắn..." disabled>
                <button class="btn btn-primary" onclick="sendMessage()" id="send-btn" disabled> Gửi
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        let currentUserId = null;
        let interval = null;

        function openChat(id, name) {
            currentUserId = id;
            document.getElementById('chat-title').innerText = 'Chat với: ' + name;
            document.getElementById('chat-input').disabled = false;
            document.getElementById('send-btn').disabled = false;

            document.querySelectorAll('.chat-user').forEach(u => u.classList.remove('active'));
            document.querySelector(`.chat-user[data-id="${id}"]`).classList.add('active');

            loadMessages();
            if (interval) clearInterval(interval);
            interval = setInterval(loadMessages, 3000);
        }

        function loadMessages() {
            if (!currentUserId) return;

            let url = "{{ route('admin.chat.history', ['userId' => '__ID__']) }}";
            url = url.replace('__ID__', currentUserId);

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    const box = document.getElementById('chat-messages');
                    box.innerHTML = '';

                    data.forEach(m => {
                        const div = document.createElement('div');
                        div.className = 'msg ' + (m.sender === 'admin' ? 'msg-admin' : 'msg-user');
                        div.innerText = m.text;
                        box.appendChild(div);
                    });

                    box.scrollTop = box.scrollHeight;
                });
        }

        function sendMessage() {
            const input = document.getElementById('chat-input');
            if (!input.value.trim()) return;

            fetch("{{ route('admin.chat.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    user_id: currentUserId,
                    message: input.value
                })
            }).then(() => {
                input.value = '';
                loadMessages();
            });
        }
    </script>
@endpush
