<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thuê sân Pickleball')</title>

    <!-- LINK CSS (handled by Vite) -->
    @vite(['resources/css/style.css', 'resources/css/index.css'])
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />


</head>

<body>

    @include('partials.header')

    @include('partials.menu')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')


    <!-- BONG BÓNG CHAT -->
    @if (auth()->check() && auth()->user()->role === 'user')
        <div id="chat-bubble" style="position:fixed; bottom:20px; right:20px; cursor:pointer; font-size:24px;">💬</div>

        <!-- KHUNG CHAT -->
        <div id="chat-container"
            style="display:none; position:fixed; bottom:70px; right:20px; width:350px; max-height:400px; background:#fff; border:1px solid #ccc; border-radius:8px; flex-direction:column; box-shadow:0 2px 10px rgba(0,0,0,0.2);">
            <div id="chat-header"
                style="padding:10px; background:#2ed573; color:white; border-top-left-radius:8px; border-top-right-radius:8px;">
                Chat với Admin
                <span id="chat-close" style="float:right; cursor:pointer;">❌</span>
            </div>
            <div id="chat-messages" style="flex:1; overflow-y:auto; padding:10px; background:#f1f1f1;"></div>
            <div id="chat-input" style="display:flex; padding:10px; border-top:1px solid #ccc;">
                <input type="text" id="chat-text" placeholder="Nhập tin nhắn..." style="flex:1; padding:5px;">
                <button id="send-btn"
                    style="margin-left:5px; padding:5px 10px; background:#2ed573; color:white; border:none; border-radius:5px;">Gửi</button>
            </div>
        </div>
    @endif




    <script>
        // ===================== CHAT =====================
        const chatBubble = document.getElementById('chat-bubble');
        const chatContainer = document.getElementById('chat-container');
        const chatClose = document.getElementById('chat-close');
        const chatMessages = document.getElementById('chat-messages');
        const chatInput = document.getElementById('chat-text');
        const sendBtn = document.getElementById('send-btn');

        let chatInterval = null;

        chatBubble.addEventListener('click', () => {
            chatContainer.style.display = 'flex';
            chatBubble.style.display = 'none';
            loadChat();
            if (chatInterval) clearInterval(chatInterval);
            chatInterval = setInterval(loadChat, 2000);
        });

        chatClose.addEventListener('click', () => {
            chatContainer.style.display = 'none';
            chatBubble.style.display = 'flex';
            if (chatInterval) clearInterval(chatInterval);
        });

        function getRelativeTime(dateString) {
            if (!dateString) return '';
            const now = new Date();
            const messageTime = new Date(dateString);

            // Kiểm tra nếu ngày không hợp lệ
            if (isNaN(messageTime.getTime())) return '';

            const diffInSeconds = Math.floor((now - messageTime) / 1000);

            if (diffInSeconds < 60) return 'vài giây trước';
            else if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' phút trước';
            else if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' giờ trước';
            else if (diffInSeconds < 604800) return Math.floor(diffInSeconds / 86400) + ' ngày trước';
            else
                return messageTime.toLocaleDateString('vi-VN') + ' ' + messageTime.toLocaleTimeString('vi-VN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
        }

        function addMessage(text, sender, time) {
            const div = document.createElement('div');
            div.classList.add('chat-bubble', sender);
            if (sender === 'admin') {
                div.style.background = '#eee';
                div.style.color = '#333';
                div.style.marginLeft = 'auto';
                div.style.textAlign = 'right';
            } else {
                div.style.background = '#2ed573';
                div.style.color = 'white';
                div.style.marginRight = 'auto';
                div.style.textAlign = 'left';
            }

            div.style.padding = '8px 12px';
            div.style.borderRadius = '15px';
            div.style.marginBottom = '5px';
            div.style.maxWidth = '80%';
            div.style.wordWrap = 'break-word';

            const relativeTime = time ? getRelativeTime(time) : '';
            div.innerHTML = text + (relativeTime ?
                `<br><small style="font-size:10px; color:#888;">${relativeTime}</small>` : '');
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function loadChat() {
            fetch('{{ route('chat.history') }}')
                .then(res => res.json())
                .then(messages => {
                    chatMessages.innerHTML = '';
                    if (messages.length === 0) {
                        chatMessages.innerHTML = "<p style='text-align:center; color:#666;'>Không có tin nhắn nào.</p>";
                        return;
                    }
                    messages.forEach(msg => {
                        if (msg.text && msg.text.trim() !== '') {
                            addMessage(msg.text, msg.sender, msg.time);
                        }
                    });
                })
                .catch(err => {
                    console.error("Lỗi load chat:", err);
                });
        }

        function sendMessage() {
            const text = chatInput.value.trim();
            if (!text) return;

            addMessage(text, 'user', new Date().toISOString());
            chatInput.value = '';

            fetch('{{ route('chat.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: text
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status !== 'success') alert('❌ Lỗi gửi tin nhắn!');
                    else loadChat();
                })
                .catch(err => {
                    console.error("Lỗi gửi tin nhắn:", err);
                });
        }

        sendBtn.addEventListener('click', sendMessage);
        chatInput.addEventListener('keypress', e => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>

</body>

</html>
