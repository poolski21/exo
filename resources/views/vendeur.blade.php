<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Vendeur - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <header class="bg-black text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold">Dashboard Vendeur</h1>
        <p class="text-sm text-gray-300">Gérez vos produits, commandes et revenus</p>
      </div>
      <button id="menuButton" type="button" aria-expanded="false" aria-controls="mobileMenu" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20 transition">
        <span>Menu</span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

    <nav id="mobileMenu" class="hidden border-t border-white/10 bg-black/95">
      <div class="max-w-7xl mx-auto px-5 py-4 grid gap-2 lg:grid-flow-col lg:auto-cols-fr">
        <a href="{{ route('messages') }}" class="rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10 transition">
          Messages
          @if($user->unreadMessages()->count() > 0)
            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">{{ $user->unreadMessages()->count() }}</span>
          @endif
        </a>
        <a href="{{ route('notifications') }}" class="rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10 transition">
          Notifications
          @if($user->unreadNotifications()->count() > 0)
            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">{{ $user->unreadNotifications()->count() }}</span>
          @endif
        </a>
        <a href="#commandes" class="rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10 transition">Commandes</a>
        <a href="#revenus" class="rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10 transition">Revenus</a>
        <a href="#publications" class="rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10 transition">Articles</a>
        <a href="#profil" class="rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10 transition">Profil</a>
        <form action="{{ route('logout') }}" method="POST" class="lg:mx-0">
          @csrf
          <button type="submit" class="w-full rounded-3xl border border-white/10 bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700 transition">Déconnexion</button>
        </form>
      </div>
    </nav>
  </header>

  <main class="max-w-7xl mx-auto px-5 py-10 space-y-10">
    @if (session('success'))
      <div class="rounded-3xl border border-green-300 bg-green-50 p-5 text-green-900">
        {{ session('success') }}
      </div>
    @endif
    @if (session('error'))
      <div class="rounded-3xl border border-red-300 bg-red-50 p-5 text-red-900">
        {{ session('error') }}
      </div>
    @endif

    <!-- Profil Section -->
    <section id="profil" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Votre Profil</h2>
      <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-xl font-semibold mb-4">Informations</h3>
          <ul class="space-y-3 text-gray-700">
            <li><strong>Nom :</strong> {{ $user->nom }}</li>
            <li><strong>Prénom :</strong> {{ $user->prenom }}</li>
            <li><strong>Email :</strong> {{ $user->email }}</li>
            <li><strong>Téléphone :</strong> {{ $user->telephone }}</li>
            <li><strong>Ville :</strong> {{ $user->ville }}</li>
            <li><strong>Rôle :</strong> Vendeur</li>
            <li class="pt-2 border-t border-gray-300">
              <strong class="text-blue-600">Followers :</strong>
              <span class="inline-flex items-center gap-2 ml-2">
                <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                </svg>
                {{ $user->followers()->count() }}
              </span>
            </li>
          </ul>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white p-6">
          <h3 class="text-xl font-semibold mb-4">Photo de Profil</h3>
          <div class="text-center mb-4">
            @if($user->profile_photo)
              <img src="{{ asset('storage/profile_photos/' . $user->profile_photo) }}" alt="Photo de profil" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-gray-200">
            @else
              <div class="w-24 h-24 rounded-full mx-auto mb-4 bg-gray-200 flex items-center justify-center border-4 border-gray-200">
                <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                </svg>
              </div>
            @endif
          </div>
          <form action="{{ route('profil.photo') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-3">
              <input type="file" name="profile_photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
              <button type="submit" class="w-full rounded-3xl bg-blue-600 px-5 py-3 text-center text-white font-semibold hover:bg-blue-700 transition">Mettre à jour la photo</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Modification du Profil Vendeur -->
      <div class="rounded-3xl border border-gray-200 bg-white p-6 mt-6">
        <h3 class="text-xl font-semibold mb-4">Modifier Mes Informations</h3>
        <form action="{{ route('profil.vendor') }}" method="POST" class="space-y-4">
          @csrf
          
          <div class="grid gap-4 lg:grid-cols-2">
            <div>
              <label class="text-sm font-semibold text-gray-700 block mb-2">Prénom</label>
              <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}" placeholder="Votre prénom" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
              @error('prenom')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700 block mb-2">Téléphone Principal</label>
              <input type="tel" name="telephone" value="{{ old('telephone', $user->telephone) }}" placeholder="Votre numéro de téléphone" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
              @error('telephone')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700 block mb-2">Numéro Wave (Versement)</label>
              <input type="tel" name="vendor_phone" value="{{ old('vendor_phone', $user->vendor_phone) }}" placeholder="Numéro pour les versements Wave (+225...)" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
              <p class="text-xs text-gray-500 mt-1">💡 Ce numéro sera utilisé pour vos versements Wave. Assurez-vous qu'il est correct.</p>
              @error('vendor_phone')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700 block mb-2">WhatsApp</label>
              <input type="tel" name="whatsapp_phone" value="{{ old('whatsapp_phone', $user->whatsapp_phone) }}" placeholder="Numéro WhatsApp (+225...)" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600">
              <p class="text-xs text-gray-500 mt-1">💡 Ce numéro sera utilisé pour vous contacter par WhatsApp si besoin.</p>
              @error('whatsapp_phone')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700 block mb-2">Commune (Localité)</label>
              <select name="ville" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                <option value="">Sélectionnez votre commune</option>
                <option value="Abobo" {{ old('ville', $user->ville) == 'Abobo' ? 'selected' : '' }}>Abobo</option>
                <option value="Adjamé" {{ old('ville', $user->ville) == 'Adjamé' ? 'selected' : '' }}>Adjamé</option>
                <option value="Attécoubé" {{ old('ville', $user->ville) == 'Attécoubé' ? 'selected' : '' }}>Attécoubé</option>
                <option value="Cocody" {{ old('ville', $user->ville) == 'Cocody' ? 'selected' : '' }}>Cocody</option>
                <option value="Koumassi" {{ old('ville', $user->ville) == 'Koumassi' ? 'selected' : '' }}>Koumassi</option>
                <option value="Marcory" {{ old('ville', $user->ville) == 'Marcory' ? 'selected' : '' }}>Marcory</option>
                <option value="Plateau" {{ old('ville', $user->ville) == 'Plateau' ? 'selected' : '' }}>Plateau</option>
                <option value="Port-Bouët" {{ old('ville', $user->ville) == 'Port-Bouët' ? 'selected' : '' }}>Port-Bouët</option>
                <option value="Treichville" {{ old('ville', $user->ville) == 'Treichville' ? 'selected' : '' }}>Treichville</option>
                <option value="Yopougon" {{ old('ville', $user->ville) == 'Yopougon' ? 'selected' : '' }}>Yopougon</option>
                <option value="Angré" {{ old('ville', $user->ville) == 'Angré' ? 'selected' : '' }}>Angré</option>
                <option value="Bingerville" {{ old('ville', $user->ville) == 'Bingerville' ? 'selected' : '' }}>Bingerville</option>
                <option value="Anyama" {{ old('ville', $user->ville) == 'Anyama' ? 'selected' : '' }}>Anyama</option>
                <option value="Grand-Bassam" {{ old('ville', $user->ville) == 'Grand-Bassam' ? 'selected' : '' }}>Grand-Bassam</option>
                <option value="Jacqueville" {{ old('ville', $user->ville) == 'Jacqueville' ? 'selected' : '' }}>Jacqueville</option>
                <option value="Songon" {{ old('ville', $user->ville) == 'Songon' ? 'selected' : '' }}>Songon</option>
                <option value="Yamoussoukro" {{ old('ville', $user->ville) == 'Yamoussoukro' ? 'selected' : '' }}>Yamoussoukro</option>
                <option value="Bouaké" {{ old('ville', $user->ville) == 'Bouaké' ? 'selected' : '' }}>Bouaké</option>
                <option value="San Pedro" {{ old('ville', $user->ville) == 'San Pedro' ? 'selected' : '' }}>San Pedro</option>
              </select>
              @error('ville')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <button type="submit" class="w-full rounded-3xl bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700 transition">
            💾 Sauvegarder les modifications
          </button>
        </form>
      </div>
    </section>
    <section id="commandes" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Commandes Reçues</h2>
      <div class="space-y-4">
        @if($orders->isEmpty())
          <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-center text-gray-600">
            Aucune commande reçue pour le moment.
          </div>
        @else
          @foreach($orders as $order)
            <div class="rounded-3xl border border-gray-200 p-6 hover:bg-gray-50 transition">
              <div class="grid gap-4 lg:grid-cols-5 lg:items-center">
                <div>
                  <p class="font-semibold text-lg">{{ $order->product->title }}</p>
                  <p class="text-sm text-gray-500">{{ $order->product->description }}</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Quantité</p>
                  <p class="font-bold text-lg">{{ $order->quantity }}x</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Montant</p>
                  <p class="font-bold text-lg text-green-600">{{ number_format($order->total, 2, ',' , ' ') }}FCFA</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Client</p>
                  <p class="font-semibold">{{ $order->user->prenom }} {{ $order->user->nom }}</p>
                </div>
                <div class="flex flex-col gap-2">
                  @if($order->vendor_status === 'pending')
                    <form action="{{ route('vendeur.accepter', $order->id) }}" method="POST" class="inline">
                      @csrf
                      <button type="submit" class="w-full rounded-3xl bg-green-600 px-4 py-2 text-white text-sm font-semibold hover:bg-green-700 transition">Accepter</button>
                    </form>
                    <form action="{{ route('vendeur.refuser', $order->id) }}" method="POST" class="inline">
                      @csrf
                      <button type="submit" class="w-full rounded-3xl bg-red-600 px-4 py-2 text-white text-sm font-semibold hover:bg-red-700 transition">Refuser</button>
                    </form>
                  @elseif($order->vendor_status === 'accepted')
                    <span class="rounded-3xl bg-green-100 px-4 py-2 text-center text-green-800 text-sm font-semibold">✓ Acceptée</span>
                  @else
                    <span class="rounded-3xl bg-red-100 px-4 py-2 text-center text-red-800 text-sm font-semibold">✗ Refusée</span>
                  @endif
                </div>
              </div>
              <div class="mt-4">
                <details class="bg-gray-50 p-3 rounded">
                  <summary class="cursor-pointer font-semibold">Ajouter une mise à jour de suivi</summary>
                  <form action="{{ route('admin.order.tracking', $order->id) }}" method="POST" class="mt-3 grid gap-2 lg:grid-cols-3">
                    @csrf
                    <select name="status" class="border p-2 rounded" required>
                      <option value="Préparé">Préparé</option>
                      <option value="En livraison">En livraison</option>
                      <option value="Livré">Livré</option>
                      <option value="Échoué">Échoué</option>
                    </select>
                    <input name="location" placeholder="Localisation (ex: Abidjan)" class="border p-2 rounded" />
                    <input name="note" placeholder="Note (ex: Colis remis au transporteur)" class="border p-2 rounded" />
                    <div class="lg:col-span-3">
                      <button type="submit" class="mt-2 rounded-3xl bg-blue-600 px-4 py-2 text-white">Envoyer mise à jour</button>
                    </div>
                  </form>
                </details>
              </div>
              </div>
              <div class="mt-4 text-sm text-gray-600">
                <span class="rounded-full border border-gray-300 bg-gray-50 px-3 py-1 inline-block mr-2">Commande n°{{ $order->id }}</span>
                <span class="rounded-full border border-gray-300 bg-gray-50 px-3 py-1 inline-block mr-2">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                <span class="rounded-full border border-gray-300 bg-gray-50 px-3 py-1 inline-block">{{ $order->payment_method ?? 'N/A' }}</span>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </section>

    <!-- Clients Section -->
    <section id="clients" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Mes Clients</h2>
      <p class="text-gray-600 mb-6">Contactez vos clients pour améliorer votre service et fidéliser votre clientèle.</p>

      @if($clients->count() > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          @foreach($clients as $client)
            <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 hover:shadow-md transition">
              <div class="flex items-center mb-4">
                @if($client->profile_photo)
                  <img src="{{ asset('storage/profile_photos/' . $client->profile_photo) }}" alt="Photo de {{ $client->prenom }}" class="w-12 h-12 rounded-full mr-3 object-cover">
                @else
                  <div class="w-12 h-12 rounded-full bg-gray-300 mr-3 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                  </div>
                @endif
                <div>
                  <h3 class="font-semibold text-gray-900">{{ $client->prenom }} {{ $client->nom }}</h3>
                  <p class="text-sm text-gray-600">{{ $client->email }}</p>
                </div>
              </div>

              <div class="mb-4">
                <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                  <span>Commandes totales:</span>
                  <span class="font-semibold">{{ $client->orders->count() }}</span>
                </div>
                <div class="flex items-center justify-between text-sm text-gray-600">
                  <span>Dernière commande:</span>
                  <span class="font-semibold">{{ $client->orders->sortByDesc('created_at')->first()->created_at->format('d/m/Y') }}</span>
                </div>
              </div>

              <div class="flex space-x-2">
                <button onclick="openMessageModal({{ $client->id }}, '{{ $client->prenom }} {{ $client->nom }}')"
                        class="flex-1 rounded-3xl bg-blue-600 px-4 py-2 text-white text-sm font-semibold hover:bg-blue-700 transition">
                  <i class="fas fa-envelope mr-2"></i>Message
                </button>
                <a href="{{ route('messages') }}" class="rounded-3xl border border-gray-300 bg-white px-4 py-2 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition">
                  <i class="fas fa-history mr-2"></i>Voir historique
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-12">
          <i class="fas fa-users text-gray-400 text-6xl mb-4"></i>
          <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun client</h3>
          <p class="text-gray-500">Vous n'avez encore aucun client ayant passé commande.</p>
        </div>
      @endif
    </section>

    <!-- Revenus Section -->
    <section id="revenus" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Suivi des Revenus</h2>
      <div class="grid gap-6 lg:grid-cols-4 mb-8">
        <div class="rounded-3xl border-2 border-green-600 bg-green-50 p-6 text-center">
          <p class="text-sm text-gray-600 font-semibold mb-2">Total du Mois</p>
          <p class="text-4xl font-bold text-green-600">{{ number_format($totalMois, 2, ',' , ' ') }}FCFA</p>
        </div>
        <div class="rounded-3xl border-2 border-blue-600 bg-blue-50 p-6 text-center">
          <p class="text-sm text-gray-600 font-semibold mb-2">Commandes Acceptées</p>
          <p class="text-4xl font-bold text-blue-600">{{ $acceptedOrdersCount }}</p>
        </div>
        <div class="rounded-3xl border-2 border-yellow-600 bg-yellow-50 p-6 text-center">
          <p class="text-sm text-gray-600 font-semibold mb-2">En Attente</p>
          <p class="text-4xl font-bold text-yellow-600">{{ $pendingOrdersCount }}</p>
        </div>
        <div class="rounded-3xl border-2 border-red-600 bg-red-50 p-6 text-center">
          <p class="text-sm text-gray-600 font-semibold mb-2">Refusées</p>
          <p class="text-4xl font-bold text-red-600">{{ $rejectedOrdersCount }}</p>
        </div>
      </div>

      <div class="rounded-3xl border border-gray-200 p-6">
        <h3 class="font-semibold text-lg mb-4">Détail des Paiements Reçus</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50">
              <tr class="border-b border-gray-200">
                <th class="text-left px-4 py-3 font-semibold">Commande</th>
                <th class="text-left px-4 py-3 font-semibold">Produit</th>
                <th class="text-center px-4 py-3 font-semibold">Montant</th>
                <th class="text-center px-4 py-3 font-semibold">Statut</th>
                <th class="text-left px-4 py-3 font-semibold">Date</th>
              </tr>
            </thead>
            <tbody>
              @forelse($orders->where('vendor_status', 'accepted') as $order)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                  <td class="px-4 py-3">#{{ $order->id }}</td>
                  <td class="px-4 py-3">{{ $order->product->title }}</td>
                  <td class="text-center px-4 py-3 font-bold text-green-600">{{ number_format($order->total, 2, ',' , ' ') }}FCFA</td>
                  <td class="text-center px-4 py-3">
                    <span class="rounded-full bg-green-100 px-3 py-1 text-green-800 text-xs font-semibold">Payé</span>
                  </td>
                  <td class="px-4 py-3">{{ $order->created_at->format('d/m/Y') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="px-4 py-3 text-center text-gray-600">Aucun paiement reçu pour le moment</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- Publications Section -->
    <section id="publications" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Publier un Produit</h2>
      <form action="{{ route('vendeur.produit') }}" method="POST" enctype="multipart/form-data" class="rounded-3xl border border-gray-200 bg-gray-50 p-6 mb-8">
        @csrf
        <div class="grid gap-6 lg:grid-cols-2">
          <div>
            <label class="text-sm font-semibold text-gray-700">Titre du Produit</label>
            <input name="title" type="text" placeholder="Ex: Nike Air Force 1" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required>
          </div>
          <div>
            <label class="text-sm font-semibold text-gray-700">Prix (FCFA)</label>
            <input name="price" type="number" step="0.01" placeholder="99.99" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required>
          </div>
          <div>
            <label class="text-sm font-semibold text-gray-700">Stock Disponible</label>
            <input name="stock" type="number" placeholder="Nombre d'articles" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required>
          </div>
        </div>
        <div class="mt-6">
          <label class="text-sm font-semibold text-gray-700">Description</label>
          <textarea name="description" rows="4" placeholder="Décrivez votre produit en détail..." class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required></textarea>
        </div>
        <div class="mt-6">
          <label class="text-sm font-semibold text-gray-700">Image du Produit (optionnel)</label>
          <input type="file" name="image" accept="image/*" class="mt-2 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
          <p class="text-xs text-gray-500 mt-1">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</p>
        </div>
        <button type="submit" class="mt-6 w-full rounded-3xl bg-black px-6 py-4 text-white font-semibold hover:bg-gray-900 transition">Publier l'Article</button>
      </form>

      <h3 class="text-2xl font-bold mb-4">Vos Articles Publiés</h3>
      <div class="space-y-4">
        @if($products->isEmpty())
          <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-center text-gray-600">
            Aucun produit publié. Publiez votre premier article ci-dessus.
          </div>
        @else
          @foreach($products as $product)
            <div class="rounded-3xl border border-gray-200 overflow-hidden hover:bg-gray-50 transition bg-white">
              @if($product->image)
                <div class="h-56 overflow-hidden">
                  <img src="{{ asset('storage/product_images/' . $product->image) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                </div>
              @endif
              <div class="p-6">
                <div class="grid gap-6 lg:grid-cols-5 lg:items-center">
                  <div>
                    <p class="font-semibold text-lg">{{ $product->title }}</p>
                    <p class="text-sm text-gray-500">{{ Str::limit($product->description, 60) }}</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600">Prix</p>
                    <p class="font-bold text-lg">{{ number_format($product->price, 2, ',' , ' ') }}FCFA</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600">Stock</p>
                    <p class="font-bold text-lg @if($product->stock < 5) text-red-600 @elseif($product->stock < 15) text-yellow-600 @else text-green-600 @endif">
                      {{ $product->stock }}
                    </p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600">Commandes</p>
                    <p class="font-bold text-lg">{{ $product->orders->count() }}</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600">Gains</p>
                    <p class="font-bold text-lg text-green-600">{{ number_format($product->orders->where('vendor_status', 'accepted')->sum(fn($o) => $o->total), 2, ',' , ' ') }}FCFA</p>
                  </div>
                </div>
                <div class="mt-4">
                  <div class="flex flex-wrap gap-2">
                    <span class="rounded-full border border-blue-300 bg-blue-50 px-3 py-1 text-blue-800 text-xs font-semibold">{{ $product->created_at->format('d/m/Y') }}</span>
                    @if($product->stock === 0)
                      <span class="rounded-full border border-red-300 bg-red-50 px-3 py-1 text-red-800 text-xs font-semibold">Rupture de stock</span>
                    @elseif($product->stock < 5)
                      <span class="rounded-full border border-orange-300 bg-orange-50 px-3 py-1 text-orange-800 text-xs font-semibold">Stock faible</span>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </section>
  </main>

  <script>
    const menuButton = document.getElementById('menuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuButton && mobileMenu) {
      const closeMenu = () => {
        mobileMenu.classList.add('hidden');
        menuButton.setAttribute('aria-expanded', 'false');
      };

      menuButton.addEventListener('click', (event) => {
        event.stopPropagation();
        const isHidden = mobileMenu.classList.toggle('hidden');
        menuButton.setAttribute('aria-expanded', (!isHidden).toString());
      });

      mobileMenu.querySelectorAll('a, button').forEach((item) => {
        item.addEventListener('click', () => {
          closeMenu();
        });
      });

      document.addEventListener('click', (event) => {
        if (!mobileMenu.classList.contains('hidden') && !mobileMenu.contains(event.target) && !menuButton.contains(event.target)) {
          closeMenu();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
          closeMenu();
        }
      });
    }

    // Fonction pour ouvrir le modal de message
    function openMessageModal(clientId, clientName) {
      // Créer le modal dynamiquement
      const modal = document.createElement('div');
      modal.id = 'messageModal';
      modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
      modal.innerHTML = `
        <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4">
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold">Envoyer un message</h3>
            <button onclick="closeMessageModal()" class="text-gray-400 hover:text-gray-600">
              <i class="fas fa-times"></i>
            </button>
          </div>
          <form action="${window.location.origin}/messages/send" method="POST">
            @csrf
            <input type="hidden" name="receiver_id" value="${clientId}">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">À : ${clientName}</label>
            </div>
            <div class="mb-4">
              <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
              <textarea id="message" name="message" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-3xl focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Tapez votre message..." required></textarea>
            </div>
            <div class="flex justify-end space-x-3">
              <button type="button" onclick="closeMessageModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-3xl hover:bg-gray-50 transition">
                Annuler
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-3xl hover:bg-blue-700 transition">
                Envoyer
              </button>
            </div>
          </form>
        </div>
      `;
      document.body.appendChild(modal);
    }

    // Fonction pour fermer le modal
    function closeMessageModal() {
      const modal = document.getElementById('messageModal');
      if (modal) {
        modal.remove();
      }
    }
  </script>
</body>
</html>