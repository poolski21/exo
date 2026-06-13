<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Notifications - SportShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('accueil') }}" class="text-xl font-bold text-gray-800">SportShop</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('messages') }}" class="text-gray-600 hover:text-gray-800">
                        <i class="fas fa-envelope"></i> Messages
                        @if($user->unreadMessages()->count() > 0)
                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">
                                {{ $user->unreadMessages()->count() }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('notifications') }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-bell"></i> Notifications
                        @if($user->unreadNotifications()->count() > 0)
                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">
                                {{ $user->unreadNotifications()->count() }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ $user->role === 'vendeur' ? route('vendeur') : route('client') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        {{ $user->prenom }} {{ $user->nom }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-800">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Mes Notifications</h1>
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                        <i class="fas fa-check-double"></i> Tout marquer comme lu
                    </button>
                </form>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Notifications List -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                @if($notifications->count() > 0)
                    <ul class="divide-y divide-gray-200">
                        @foreach($notifications as $notification)
                            <li class="px-6 py-4 hover:bg-gray-50 {{ !$notification->is_read ? 'bg-blue-50' : '' }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            <div class="flex-1">
                                                <div class="flex items-center">
                                                    @switch($notification->type)
                                                        @case('new_message')
                                                            <i class="fas fa-envelope text-blue-500 mr-3"></i>
                                                            @break
                                                        @case('order_accepted')
                                                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                                            @break
                                                        @case('order_rejected')
                                                            <i class="fas fa-times-circle text-red-500 mr-3"></i>
                                                            @break
                                                        @case('new_follower')
                                                            <i class="fas fa-user-plus text-purple-500 mr-3"></i>
                                                            @break
                                                        @default
                                                            <i class="fas fa-bell text-gray-500 mr-3"></i>
                                                    @endswitch
                                                    <div>
                                                        <h3 class="text-sm font-medium text-gray-900">
                                                            {{ $notification->title }}
                                                            @if(!$notification->is_read)
                                                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                                    Nouveau
                                                                </span>
                                                            @endif
                                                        </h3>
                                                        <p class="mt-1 text-sm text-gray-600">
                                                            {{ $notification->message }}
                                                        </p>
                                                        <p class="mt-1 text-xs text-gray-500">
                                                            {{ $notification->created_at->format('d/m/Y H:i') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        @if(!$notification->is_read)
                                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                                    Marquer comme lu
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-bell text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune notification</h3>
                        <p class="text-gray-500">Vous n'avez encore reçu aucune notification.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>