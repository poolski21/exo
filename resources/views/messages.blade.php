<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes Messages - SportShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .message-bubble-sent {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 18px 18px 4px 18px;
        }
        .message-bubble-received {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 18px 18px 18px 4px;
        }
        .chat-container::-webkit-scrollbar {
            width: 6px;
        }
        .chat-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .chat-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
        .chat-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
        .conversation-item:hover {
            transform: translateX(5px);
            transition: all 0.3s ease;
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .typing-indicator {
            display: none;
        }
        .typing-indicator.show {
            display: flex;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-indigo-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-lg border-b border-white/20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('accueil') }}" class="text-xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                        <i class="fas fa-dumbbell mr-2"></i>SportShop
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('messages') }}" class="relative text-purple-600 hover:text-purple-800 transition-colors">
                        <i class="fas fa-comments text-xl"></i>
                        @if($user->unreadMessages()->count() > 0)
                            <span class="absolute -top-2 -right-2 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs rounded-full px-2 py-1 font-bold pulse-animation">
                                {{ $user->unreadMessages()->count() }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('notifications') }}" class="relative text-gray-600 hover:text-gray-800 transition-colors">
                        <i class="fas fa-bell text-xl"></i>
                        @if($user->unreadNotifications()->count() > 0)
                            <span class="absolute -top-2 -right-2 bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs rounded-full px-2 py-1 font-bold pulse-animation">
                                {{ $user->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>
                    <div class="flex items-center space-x-3">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/profile_photos/' . $user->profile_photo) }}" alt="Profile" class="w-8 h-8 rounded-full border-2 border-purple-200">
                        @else
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-400 to-blue-400 flex items-center justify-center border-2 border-purple-200">
                                <span class="text-white font-bold text-sm">{{ substr($user->prenom, 0, 1) }}{{ substr($user->nom, 0, 1) }}</span>
                            </div>
                        @endif
                        <a href="{{ $user->role === 'vendeur' ? route('vendeur') : route('client') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">
                            {{ $user->prenom }} {{ $user->nom }}
                        </a>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-500 transition-colors">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Chat Interface -->
    <div class="flex h-screen bg-gradient-to-br from-purple-50 via-blue-50 to-indigo-100">
        <!-- Conversations Sidebar -->
        <div class="w-1/3 bg-white/80 backdrop-blur-lg border-r border-white/20 shadow-xl">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                        <i class="fas fa-comments mr-2"></i>Messages
                    </h2>
                    <button onclick="openNewMessageModal()" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white p-2 rounded-full hover:shadow-lg transition-all duration-300 transform hover:scale-110">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="relative">
                    <input type="text" id="searchConversations" placeholder="Rechercher une conversation..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>

            <div class="overflow-y-auto h-full pb-20">
                @if($messages->count() > 0)
                    @php
                        $conversations = [];
                        foreach($messages as $message) {
                            $otherUser = $message->sender_id === $user->id ? $message->receiver : $message->sender;
                            $key = $otherUser->id;
                            if (!isset($conversations[$key])) {
                                $conversations[$key] = [
                                    'user' => $otherUser,
                                    'last_message' => $message,
                                    'unread_count' => 0
                                ];
                            }
                            if ($message->receiver_id === $user->id && !$message->is_read) {
                                $conversations[$key]['unread_count']++;
                            }
                        }
                    @endphp

                    @foreach($conversations as $conversation)
                        <div class="conversation-item p-4 border-b border-gray-50 hover:bg-purple-50/50 cursor-pointer transition-all duration-300" onclick="openConversation({{ $conversation['user']->id }}, '{{ $conversation['user']->prenom }} {{ $conversation['user']->nom }}')">
                            <div class="flex items-center space-x-3">
                                @if($conversation['user']->profile_photo)
                                    <img src="{{ asset('storage/profile_photos/' . $conversation['user']->profile_photo) }}" alt="Profile" class="w-12 h-12 rounded-full border-2 border-purple-200">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-400 to-blue-400 flex items-center justify-center border-2 border-purple-200">
                                        <span class="text-white font-bold">{{ substr($conversation['user']->prenom, 0, 1) }}{{ substr($conversation['user']->nom, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $conversation['user']->prenom }} {{ $conversation['user']->nom }}</p>
                                        <span class="text-xs text-gray-500">{{ $conversation['last_message']->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600 truncate mt-1">{{ Str::limit($conversation['last_message']->content, 30) }}</p>
                                    @if($conversation['unread_count'] > 0)
                                        <div class="flex items-center mt-2">
                                            <span class="bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs rounded-full px-2 py-1 font-bold">
                                                {{ $conversation['unread_count'] }} nouveau{{ $conversation['unread_count'] > 1 ? 'x' : '' }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="flex flex-col items-center justify-center h-64 text-gray-500">
                        <i class="fas fa-comments text-6xl mb-4 text-gray-300"></i>
                        <h3 class="text-lg font-medium mb-2">Aucune conversation</h3>
                        <p class="text-center text-sm">Commencez une nouvelle conversation en cliquant sur le bouton +</p>
                    </div>
                @endif
            </div>
        </div>
                    
        <!-- Chat Area -->
        <div class="flex-1 flex flex-col">
            <!-- Chat Header -->
            <div id="chatHeader" class="bg-white/80 backdrop-blur-lg border-b border-white/20 p-4 shadow-sm hidden">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div id="chatAvatar" class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-400 to-blue-400 flex items-center justify-center border-2 border-purple-200">
                            <span class="text-white font-bold text-sm" id="chatInitials"></span>
                        </div>
                        <div>
                            <h3 id="chatName" class="font-semibold text-gray-900"></h3>
                            <p class="text-sm text-gray-500" id="chatStatus">En ligne</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-phone"></i>
                        </button>
                        <button class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-video"></i>
                        </button>
                        <button class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Messages Container -->
            <div id="messagesContainer" class="flex-1 overflow-y-auto p-4 space-y-4 chat-container hidden">
                <!-- Messages will be loaded here -->
            </div>

            <!-- Typing Indicator -->
            <div id="typingIndicator" class="typing-indicator px-4 py-2">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-400 to-blue-400 flex items-center justify-center">
                        <span class="text-white font-bold text-xs" id="typingInitials"></span>
                    </div>
                    <div class="flex space-x-1">
                        <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            </div>

            <!-- Message Input -->
            <div id="messageInput" class="bg-white/80 backdrop-blur-lg border-t border-white/20 p-4 hidden">
                <form id="sendMessageForm" class="flex items-end space-x-3">
                    <input type="hidden" id="currentReceiverId" name="receiver_id">
                    <div class="flex-1">
                        <div class="relative">
                            <textarea id="messageContent" name="content" rows="1" placeholder="Tapez votre message..."
                                class="w-full px-4 py-3 border border-gray-200 rounded-3xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none max-h-32"
                                onkeydown="handleKeyPress(event)"></textarea>
                            <button type="button" class="absolute right-3 top-3 text-gray-400 hover:text-purple-500 transition-colors">
                                <i class="fas fa-paperclip"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white p-3 rounded-full hover:shadow-lg transition-all duration-300 transform hover:scale-110 disabled:opacity-50 disabled:cursor-not-allowed" id="sendButton">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="flex-1 flex flex-col items-center justify-center text-gray-500">
                <div class="text-center">
                    <i class="fas fa-comments text-8xl mb-6 text-gray-300"></i>
                    <h3 class="text-2xl font-bold mb-2 bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Sélectionnez une conversation</h3>
                    <p class="text-gray-400">Choisissez une conversation dans la liste pour commencer à discuter</p>
                </div>
            </div>
        </div>
    </div>

    <!-- New Message Modal -->
    <div id="newMessageModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Nouveau message</h3>
                <button onclick="closeNewMessageModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="newMessageForm">
                @csrf
                <div class="mb-6">
                    <label for="recipientSelect" class="block text-sm font-semibold text-gray-700 mb-3">Destinataire</label>
                    <select id="recipientSelect" class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Sélectionner un destinataire</option>
                        @foreach(\App\Models\User::where('id', '!=', $user->id)->get() as $recipient)
                            <option value="{{ $recipient->id }}">{{ $recipient->prenom }} {{ $recipient->nom }} ({{ $recipient->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="newMessageSubject" class="block text-sm font-semibold text-gray-700 mb-3">Sujet</label>
                    <input type="text" id="newMessageSubject" class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Sujet de votre message">
                </div>
                <div class="mb-6">
                    <label for="newMessageContent" class="block text-sm font-semibold text-gray-700 mb-3">Message</label>
                    <textarea id="newMessageContent" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none" placeholder="Tapez votre message..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeNewMessageModal()" class="px-6 py-3 text-gray-600 border border-gray-300 rounded-2xl hover:bg-gray-50 transition-colors font-medium">
                        Annuler
                    </button>
                    <button type="button" onclick="sendNewMessage()" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-2xl hover:shadow-lg transition-all duration-300 transform hover:scale-105 font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentConversation = null;
        let messagesContainer = document.getElementById('messagesContainer');
        let messageInput = document.getElementById('messageInput');
        let emptyState = document.getElementById('emptyState');
        let chatHeader = document.getElementById('chatHeader');

        // Auto-resize textarea
        document.getElementById('messageContent').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 128) + 'px';
        });

        function openConversation(userId, userName) {
            currentConversation = userId;

            // Update header
            document.getElementById('chatName').textContent = userName;
            const initials = userName.split(' ').map(n => n[0]).join('').toUpperCase();
            document.getElementById('chatInitials').textContent = initials;
            document.getElementById('typingInitials').textContent = initials;

            // Show chat interface
            chatHeader.classList.remove('hidden');
            messagesContainer.classList.remove('hidden');
            messageInput.classList.remove('hidden');
            emptyState.classList.add('hidden');

            // Set receiver ID
            document.getElementById('currentReceiverId').value = userId;

            // Load messages
            loadMessages(userId);

            // Mark conversation as active
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.classList.remove('bg-purple-100');
            });
            event.currentTarget.classList.add('bg-purple-100');
        }

        function loadMessages(userId) {
            messagesContainer.innerHTML = `
                <div class="text-center py-12">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto mb-4"></div>
                    <p class="text-gray-500">Chargement des messages...</p>
                </div>
            `;

            fetch(`/messages/conversation/${userId}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayMessages(data.messages);
                } else {
                    messagesContainer.innerHTML = `
                        <div class="text-center py-12">
                            <i class="fas fa-exclamation-triangle text-6xl mb-4 text-red-300"></i>
                            <p class="text-gray-500">Erreur lors du chargement des messages</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                messagesContainer.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-exclamation-triangle text-6xl mb-4 text-red-300"></i>
                        <p class="text-gray-500">Erreur lors du chargement des messages</p>
                    </div>
                `;
            });
        }

        function displayMessages(messages) {
            if (messages.length === 0) {
                messagesContainer.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-comments text-6xl mb-4 text-gray-300"></i>
                        <p class="text-gray-500">Aucun message dans cette conversation</p>
                        <p class="text-sm text-gray-400 mt-2">Envoyez le premier message !</p>
                    </div>
                `;
                return;
            }

            let currentDate = null;
            let html = '';

            messages.forEach(message => {
                // Add date separator if date changed
                if (currentDate !== message.date) {
                    currentDate = message.date;
                    html += `
                        <div class="flex justify-center my-4">
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">${message.date}</span>
                        </div>
                    `;
                }

                // Add message bubble
                const bubbleClass = message.is_sent ? 'message-bubble-sent ml-auto' : 'message-bubble-received mr-auto';
                const textAlign = message.is_sent ? 'text-right' : 'text-left';

                html += `
                    <div class="flex ${message.is_sent ? 'justify-end' : 'justify-start'} mb-4">
                        <div class="${bubbleClass} max-w-xs lg:max-w-md px-4 py-2 shadow-lg">
                            <p class="text-white text-sm leading-relaxed">${message.content}</p>
                            <p class="text-xs text-white/70 mt-1 ${textAlign}">${message.created_at}</p>
                        </div>
                    </div>
                `;
            });

            messagesContainer.innerHTML = html;
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage();
            }
        }

        function sendMessage() {
            const content = document.getElementById('messageContent').value.trim();
            if (!content || !currentConversation) return;

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('receiver_id', currentConversation);
            formData.append('subject', 'Message de conversation');
            formData.append('content', content);

            fetch('/messages/send', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('messageContent').value = '';
                    document.getElementById('messageContent').style.height = 'auto';
                    loadMessages(currentConversation); // Reload messages instead of page reload
                    showSuccessMessage('Message envoyé !');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorMessage('Erreur lors de l\'envoi du message');
            });
        }

        function openNewMessageModal() {
            document.getElementById('newMessageModal').classList.remove('hidden');
        }

        function closeNewMessageModal() {
            document.getElementById('newMessageModal').classList.add('hidden');
            document.getElementById('newMessageForm').reset();
        }

        function sendNewMessage() {
            const recipientId = document.getElementById('recipientSelect').value;
            const subject = document.getElementById('newMessageSubject').value.trim();
            const content = document.getElementById('newMessageContent').value.trim();

            if (!recipientId || !subject || !content) {
                showErrorMessage('Veuillez remplir tous les champs');
                return;
            }

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('receiver_id', recipientId);
            formData.append('subject', subject);
            formData.append('content', content);

            fetch('/messages/send', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeNewMessageModal();
                    showSuccessMessage('Message envoyé !');
                    // Reload page to show new conversation
                    setTimeout(() => location.reload(), 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorMessage('Erreur lors de l\'envoi du message');
            });
        }

        function showSuccessMessage(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-2xl shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => toast.classList.remove('translate-x-full'), 100);
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function showErrorMessage(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-2xl shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => toast.classList.remove('translate-x-full'), 100);
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Search functionality
        document.getElementById('searchConversations').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.conversation-item').forEach(item => {
                const name = item.querySelector('p.font-semibold').textContent.toLowerCase();
                const message = item.querySelector('p.text-gray-600').textContent.toLowerCase();
                if (name.includes(searchTerm) || message.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Form submission
        document.getElementById('sendMessageForm').addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
    </script>
</body>
</html>