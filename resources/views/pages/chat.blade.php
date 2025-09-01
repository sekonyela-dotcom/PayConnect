<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayConnect AI Chat</title>
    <link rel="stylesheet" href="{{ asset('styles/chat.css') }}">
</head>
<body>
    <div id="chat-container">
        <h1 class="chat">PayChat</h1>
        <div id="chat-box">
            @foreach($messages as $msg)
                <div class="message {{ $msg->sender }}">{{ $msg->message }}</div>
            @endforeach
        </div>
        <div id="chat-input-container">
            <input type="text" id="chat-input" placeholder="Ask me anything...">
            <button id="send-btn">Send</button>
        </div>
    </div>
    <script>
        const chatBox = document.getElementById("chat-box");
        const input = document.getElementById("chat-input");
        const button = document.getElementById("send-btn");

        function appendMessage(sender, text) {
            const msg = document.createElement('div');
            msg.classList.add('message', sender);
            msg.innerHTML = text;
            chatBox.appendChild(msg);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        button.onclick = async () => {
            let msg = input.value.trim();
            if (!msg) return;
            appendMessage('user', msg);
            input.value = '';
            button.disabled = true;
            try {
                let res = await fetch("{{ route('chat.send') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message: msg })
                });
                let data = await res.json();
                appendMessage('bot', data.reply);
            } catch (error) {
                appendMessage('bot', '⚠️ Something went wrong. Please try again.');
            }
            button.disabled = false;
        };

        input.addEventListener("keyup", function(event) {
            if (event.key === "Enter") {
                button.click();
            }
        });
    </script>
    <div class="back-icon">
        <a href="javascript:history.back()">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</body>
</html>