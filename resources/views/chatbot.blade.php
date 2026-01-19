<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chatbot - Desa Wisata Cemagi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            height: 600px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
        }
        .chat-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 15px;
            text-align: center;
        }
        .chat-messages {
            height: 450px;
            overflow-y: auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .message {
            margin-bottom: 15px;
            display: flex;
        }
        .message.user {
            justify-content: flex-end;
        }
        .message.bot {
            justify-content: flex-start;
        }
        .message-content {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            word-wrap: break-word;
        }
        .message.user .message-content {
            background-color: #007bff;
            color: white;
        }
        .message.bot .message-content {
            background-color: white;
            color: #333;
            border: 1px solid #ddd;
        }
        .chat-input {
            padding: 15px;
            border-top: 1px solid #ddd;
            background-color: white;
        }
        .typing-indicator {
            display: none;
            padding: 10px 15px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 18px;
            margin-bottom: 15px;
            max-width: 70%;
        }
        .typing-dots {
            display: inline-block;
        }
        .typing-dots span {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #999;
            margin: 0 2px;
            animation: typing 1.4s infinite ease-in-out;
        }
        .typing-dots span:nth-child(1) { animation-delay: -0.32s; }
        .typing-dots span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
        }
        .debug-info {
            font-size: 0.8em;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="chat-container">
                    <!-- Header -->
                    <div class="chat-header">
                        <h4><i class="fas fa-robot"></i> Chatbot Desa Wisata Cemagi</h4>
                        <small>Tanyakan tentang desa wisata, fasilitas, atau informasi lainnya</small>
                    </div>

                    <!-- Messages Area -->
                    <div class="chat-messages" id="chatMessages">
                        <div class="message bot">
                            <div class="message-content">
                                <i class="fas fa-robot"></i> Halo! Selamat datang di Desa Wisata Cemagi. Ada yang bisa saya bantu?
                            </div>
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="chat-input">
                        <div class="input-group">
                            <input type="text" id="messageInput" class="form-control" placeholder="Ketik pesan Anda..." autocomplete="off">
                            <button class="btn btn-primary" id="sendButton">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <span id="connectionStatus" class="badge bg-secondary">Connecting...</span>
                                Session ID: <span id="sessionId"></span>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Debug Panel (hapus di production) -->
                <div class="mt-3">
                    <button class="btn btn-sm btn-outline-secondary" onclick="testConnection()">Test Connection</button>
                    <button class="btn btn-sm btn-outline-info" onclick="showDebugInfo()">Debug Info</button>
                    <button class="btn btn-sm btn-outline-warning" onclick="clearChat()">Clear Chat</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Setup CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Generate session ID
        const sessionId = 'user_' + Date.now();
        $('#sessionId').text(sessionId);

        // DOM elements
        const messagesContainer = $('#chatMessages');
        const messageInput = $('#messageInput');
        const sendButton = $('#sendButton');
        const connectionStatus = $('#connectionStatus');

        // Test connection on load
        $(document).ready(function() {
            testConnection();
        });

        // Send message function
        function sendMessage() {
            const message = messageInput.val().trim();
            if (!message) return;

            // Add user message to chat
            addMessage('user', message);
            messageInput.val('');
            
            // Show typing indicator
            showTypingIndicator();

            // Send to server
            $.post('/chatbot/send', {
                message: message,
                session_id: sessionId
            })
            .done(function(response) {
                hideTypingIndicator();
                
                if (response.success) {
                    addMessage('bot', response.reply, {
                        intent: response.intent,
                        confidence: response.confidence
                    });
                    connectionStatus.removeClass('bg-danger').addClass('bg-success').text('Connected');
                } else {
                    addMessage('bot', response.reply, {
                        error: response.error
                    });
                    connectionStatus.removeClass('bg-success').addClass('bg-warning').text('Error');
                }
            })
            .fail(function(xhr) {
                hideTypingIndicator();
                let errorMessage = 'Terjadi kesalahan koneksi.';
                
                if (xhr.responseJSON && xhr.responseJSON.reply) {
                    errorMessage = xhr.responseJSON.reply;
                }
                
                addMessage('bot', errorMessage, {
                    error: 'Connection failed',
                    status: xhr.status
                });
                connectionStatus.removeClass('bg-success').addClass('bg-danger').text('Connection Failed');
            });
        }

        // Add message to chat
        function addMessage(sender, content, debugInfo = null) {
            const messageDiv = $(`
                <div class="message ${sender}">
                    <div class="message-content">
                        ${sender === 'bot' ? '<i class="fas fa-robot"></i> ' : ''}
                        ${content}
                        ${debugInfo ? `<div class="debug-info">${formatDebugInfo(debugInfo)}</div>` : ''}
                    </div>
                </div>
            `);
            
            messagesContainer.append(messageDiv);
            scrollToBottom();
        }

        // Format debug info
        function formatDebugInfo(info) {
            let debug = [];
            if (info.intent) debug.push(`Intent: ${info.intent}`);
            if (info.confidence) debug.push(`Confidence: ${(info.confidence * 100).toFixed(1)}%`);
            if (info.error) debug.push(`Error: ${info.error}`);
            if (info.status) debug.push(`Status: ${info.status}`);
            return debug.join(' | ');
        }

        // Show typing indicator
        function showTypingIndicator() {
            const typingDiv = $(`
                <div class="message bot" id="typingIndicator">
                    <div class="typing-indicator">
                        <div class="typing-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            `);
            messagesContainer.append(typingDiv);
            scrollToBottom();
        }

        // Hide typing indicator
        function hideTypingIndicator() {
            $('#typingIndicator').remove();
        }

        // Scroll to bottom
        function scrollToBottom() {
            messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
        }

        // Test connection
        function testConnection() {
            connectionStatus.removeClass('bg-success bg-danger bg-warning').addClass('bg-secondary').text('Testing...');
            
            $.get('/chatbot/test')
            .done(function(response) {
                if (response.result && response.result.success) {
                    connectionStatus.removeClass('bg-secondary bg-danger').addClass('bg-success').text('Connected');
                } else {
                    connectionStatus.removeClass('bg-secondary bg-success').addClass('bg-warning').text('Connection Issues');
                }
            })
            .fail(function() {
                connectionStatus.removeClass('bg-secondary bg-success').addClass('bg-danger').text('Connection Failed');
            });
        }

        // Show debug info
        function showDebugInfo() {
            $.get('/chatbot/debug')
            .done(function(response) {
                console.log('Debug Info:', response);
                alert('Debug info logged to console. Check browser developer tools.');
            })
            .fail(function() {
                alert('Failed to get debug info');
            });
        }

        // Clear chat
        function clearChat() {
            messagesContainer.html(`
                <div class="message bot">
                    <div class="message-content">
                        <i class="fas fa-robot"></i> Halo! Selamat datang di Desa Wisata Cemagi. Ada yang bisa saya bantu?
                    </div>
                </div>
            `);
        }

        // Event listeners
        sendButton.click(sendMessage);
        
        messageInput.keypress(function(e) {
            if (e.which === 13) { // Enter key
                sendMessage();
            }
        });

        // Focus on input
        messageInput.focus();
    </script>
</body>
</html>