<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayConnect AI Chat</title>
    <link rel="stylesheet" href="{{ asset('styles/chat.css') }}">
    <style>
     /* chat.css */
body {
    font-family: 'Inter', Arial, sans-serif;
    background-color: #f5f5f7;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

#chat-container {
    width: 100%;
    max-width: 1000px;
    height: 80vh;
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

#chat-box {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background-color: #f9f9f9;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.message {
    padding: 12px 18px;
    border-radius: 18px;
    max-width: 80%;
    word-wrap: break-word;
    line-height: 1.5;
    font-size: 20px;
}

.user {
    align-self: flex-end;
    background-color: #28a745;
    color: #fff;
    border-bottom-right-radius: 4px;
}

.bot {
    align-self: flex-start;
    background-color: #e5e5ea;
    color: #000;
    border-bottom-left-radius: 4px;
}

/* Typing indicator */
#typing-indicator {
    display: none;
    align-self: flex-start;
    background-color: #e5e5ea;
    border-radius: 18px;
    padding: 10px 15px;
    max-width: 80%;
    display: flex;
    gap: 6px;
}
.dot {
    width: 8px;
    height: 8px;
    background-color: #555;
    border-radius: 50%;
    animation: bounce 1.2s infinite;
}
.dot:nth-child(2) { animation-delay: 0.2s; }
.dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes bounce {
    0%, 80%, 100% { transform: scale(0.6); opacity: 0.5; }
    40% { transform: scale(1); opacity: 1; }
}

#chat-input-container {
    display: flex;
    padding: 15px;
    border-top: 1px solid #ddd;
    background-color: #fff;
}

#chat-input {
    flex: 1;
    padding: 12px 15px;
    border-radius: 20px;
    border: 1px solid #ccc;
    outline: none;
    font-size: 20px;
    margin-right: 10px;
}

#send-btn {
    padding: 12px 20px;
    border: none;
    border-radius: 20px;
    background-color: #28a745;
    color: #fff;
    cursor: pointer;
    font-size: 15px;
    transition: background 0.2s;
}

#send-btn:hover {
    background-color:#007bff;
}

#send-btn:disabled {
    background-color: #aaa;
    cursor: not-allowed;
}
.chat {
    font-size: 30px;
    font-weight: bold;
    color: #28a745;
    margin: 20px;
}

.back-icon {
    position: absolute;
    bottom: 20px;
    left: 100px;   
}

.back-icon a {
    color: #28a745;
    text-decoration: none;
}

.back-icon svg {
    width: 50px;
    height: 50px;
}
    </style>
</head>
<body>
    <div id="chat-container">
        <h1 class="chat">PayChat</h1>
        <div id="chat-box">
            @foreach($messages as $msg)
                <div class="message {{ $msg->sender }}">{{ $msg->message }}</div>
            @endforeach
            <!-- Typing indicator -->
            <div id="typing-indicator">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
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
        const typingIndicator = document.getElementById("typing-indicator");

        function appendMessage(sender, text) {
            const msg = document.createElement('div');
            msg.classList.add('message', sender);
            msg.innerHTML = text;
            chatBox.insertBefore(msg, typingIndicator);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function showTyping() {
            typingIndicator.style.display = "flex";
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function hideTyping() {
            typingIndicator.style.display = "none";
        }

        button.onclick = async () => {
            let msg = input.value.trim();
            if (!msg) return;

            appendMessage('user', msg);
            input.value = '';
            button.disabled = true;

            showTyping();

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

                hideTyping();
                appendMessage('bot', data.reply);
            } catch (error) {
                hideTyping();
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
