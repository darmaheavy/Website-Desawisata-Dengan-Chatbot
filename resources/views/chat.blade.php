<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat with Desawisata Cemagi Bot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .chat-container {
            height: calc(100vh - 200px);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h1 class="text-2xl font-bold mb-4 text-center">Desawisata Cemagi Chatbot</h1>
                
                <div id="chat-messages" class="chat-container overflow-y-auto mb-4 p-4 bg-gray-50 rounded-lg">
                    <div class="message bot mb-4">
                        <div class="bg-blue-100 rounded-lg p-3 inline-block">
                            Hello! How can I help you today?
                        </div>
                    </div>
                </div>

                <form id="chat-form" class="flex gap-2">
                    <input type="text" id="message-input" 
                           class="flex-1 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:border-blue-500"
                           placeholder="Type your message...">
                    <button type="submit" 
                            class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 focus:outline-none">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('chat-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const messageInput = document.getElementById('message-input');
            const message = messageInput.value.trim();
            
            if (!message) return;

            // Add user message to chat
            addMessage(message, 'user');
            messageInput.value = '';

            try {
                const response = await fetch('/api/chat/webhook', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();
                
                if (data.error) {
                    addMessage('Sorry, something went wrong. Please try again.', 'bot');
                } else {
                    addMessage(data.fulfillment_text, 'bot');
                }
            } catch (error) {
                addMessage('Sorry, something went wrong. Please try again.', 'bot');
            }
        });

        function addMessage(text, sender) {
            const messagesContainer = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender} mb-4`;
            
            const messageBubble = document.createElement('div');
            messageBubble.className = sender === 'user' 
                ? 'bg-green-100 rounded-lg p-3 inline-block ml-auto'
                : 'bg-blue-100 rounded-lg p-3 inline-block';
            messageBubble.textContent = text;
            
            messageDiv.appendChild(messageBubble);
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    </script>
</body>
</html> 