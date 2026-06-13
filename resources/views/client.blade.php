<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Client - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <header class="bg-black text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold">Dashboard Client</h1>
        <p class="text-sm text-gray-300">Bonjour {{ $user->prenom }}, retrouvez ici toutes vos informations.</p>
      </div>
      <div class="relative">
        <button id="menuButton" type="button" aria-expanded="false" aria-controls="mobileMenu" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20 transition">
          <span>Menu</span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <nav id="mobileMenu" class="hidden absolute right-0 top-full z-50 mt-2 w-60 min-w-[14rem] rounded-3xl border border-white/10 bg-black/95 p-3 shadow-2xl transition duration-200">
          <div class="grid gap-2">
            <a href="{{route('article')}}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Article</a>
            <a href="{{ route('messages') }}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
              Messages
              @if($user->unreadMessages()->count() > 0)
                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">{{ $user->unreadMessages()->count() }}</span>
              @endif
            </a>
            <a href="{{ route('notifications') }}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
              Notifications
              @if($user->unreadNotifications()->count() > 0)
                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1">{{ $user->unreadNotifications()->count() }}</span>
              @endif
            </a>
            <a href="#vendeurs-suivis" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Vendeurs suivis</a>
            <a href="#profil" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Profil</a>
            <a href="{{ route('paiement') }}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Paiement</a>
            <a href="{{ route('historique') }}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Historique</a>
            <a href="{{ route('suivi') }}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Suivre le colis</a>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="w-full rounded-3xl border border-white/10 bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700 transition">Déconnexion</button>
            </form>
          </div>
        </nav>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-5 py-10 space-y-10">
    @if(session('success'))
      <div class="rounded-3xl border border-green-300 bg-green-50 px-6 py-5 text-green-900">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="rounded-3xl border border-red-300 bg-red-50 px-6 py-5 text-red-900">
        {{ session('error') }}
      </div>
    @endif

    <section id="boutique" class="rounded-3xl bg-white p-8 shadow-lg">
      <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-3xl font-bold">Boutique client</h2>
          <p class="mt-2 text-gray-600">Commandez en toute simplicité les produits publiés par les vendeurs, sans distinction de compte.</p>
        </div>
        <div class="flex flex-wrap gap-3 text-sm text-gray-600">
          <span class="rounded-full border border-gray-200 bg-gray-50 px-4 py-2">Produits disponibles : {{ $products->count() }}</span>
          <span class="rounded-full border border-gray-200 bg-gray-50 px-4 py-2">Vendeurs suivis : {{ $user->following()->count() }}</span>
          <a href="#historique" class="rounded-full border border-black bg-black px-4 py-2 text-white hover:bg-gray-900 transition">Voir mes commandes</a>
        </div>
      </div>

      <div class="mt-8 rounded-3xl border border-gray-200 bg-gray-50 p-6">
        <form method="GET" action="{{ route('client') }}" class="space-y-4">
          <div class="grid gap-4 lg:grid-cols-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Recherche</label>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="Chercher un produit..." class="w-full rounded-3xl border border-gray-300 px-4 py-2 focus:border-black focus:outline-none">
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Catégorie</label>
              <select name="category" class="w-full rounded-3xl border border-gray-300 px-4 py-2 focus:border-black focus:outline-none">
                <option value="all">Toutes les catégories</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->category }}" {{ request('category') === $cat->category ? 'selected' : '' }}>{{ $cat->category }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Tri</label>
              <select name="sort" class="w-full rounded-3xl border border-gray-300 px-4 py-2 focus:border-black focus:outline-none">
                <option value="recent" {{ request('sort') === 'recent' ? 'selected' : '' }}>Récemment publié</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
              </select>
            </div>

            <div class="flex items-end gap-2">
              <button type="submit" class="flex-1 rounded-3xl bg-black px-4 py-2 text-white font-semibold hover:bg-gray-900 transition">Filtrer</button>
              <a href="{{ route('client') }}" class="rounded-3xl border border-gray-300 bg-white px-4 py-2 text-gray-700 font-semibold hover:bg-gray-50 transition">Réinitialiser</a>
            </div>
          </div>
        </form>
      </div>

      <div id="productsGrid" class="mt-8 grid gap-6 xl:grid-cols-2">
        @include('partials.client_products')
      </div>
    </section>

    <section id="vendeurs-suivis" class="rounded-3xl bg-white p-8 shadow-lg">
      <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-3xl font-bold">Vendeurs suivis</h2>
          <p class="mt-2 text-gray-600">Retrouvez les vendeurs que vous suivez et leurs derniers produits.</p>
        </div>
        <a href="#boutique" class="rounded-full border border-black bg-black px-4 py-2 text-sm text-white hover:bg-gray-900 transition">Retour à la boutique</a>
      </div>

      <div class="mt-8 grid gap-6 lg:grid-cols-2">
        @php
          $followedVendors = $user->following;
        @endphp
        @forelse($followedVendors as $vendor)
          @php
            $vendorProducts = $vendor->products()->latest()->take(3)->get();
          @endphp
          <div class="rounded-3xl border border-gray-200 p-6 bg-gray-50">
            <div class="flex items-center gap-4">
              @if($vendor->profile_photo)
                <img src="{{ asset('storage/profile_photos/' . $vendor->profile_photo) }}" alt="Photo de {{ $vendor->prenom }}" class="w-14 h-14 rounded-full object-cover">
              @else
                <div class="w-14 h-14 rounded-full bg-gray-300 flex items-center justify-center text-gray-500">
                  <span>{{ strtoupper(substr($vendor->prenom, 0, 1)) }}</span>
                </div>
              @endif
              <div>
                <p class="text-xl font-semibold">{{ $vendor->prenom }} {{ $vendor->nom }}</p>
                <p class="text-sm text-gray-500">{{ $vendor->followers()->count() }} followers</p>
              </div>
            </div>
            @if($vendorProducts->isNotEmpty())
              <div class="mt-6 grid gap-4">
                @foreach($vendorProducts as $product)
                  <div class="rounded-3xl border border-gray-200 bg-white p-4">
                    <p class="font-semibold">{{ $product->title }}</p>
                    <p class="text-sm text-gray-500">{{ Str::limit($product->description, 80) }}</p>
                    <p class="mt-2 text-lg font-bold text-black">{{ number_format($product->price, 2, ',', ' ') }} FCFA</p>
                  </div>
                @endforeach
              </div>
            @else
              <div class="mt-6 rounded-3xl border border-gray-200 bg-white p-4 text-gray-600">
                Aucun produit récent pour ce vendeur.
              </div>
            @endif
          </div>
        @empty
          <div class="lg:col-span-2 rounded-3xl border border-gray-200 p-8 text-center text-gray-600">
            Vous ne suivez encore aucun vendeur. Suivez-en depuis les fiches produit pour recevoir leurs nouveautés.
          </div>
        @endforelse
      </div>
    </section>

    <section id="historique" class="rounded-3xl bg-white p-8 shadow-lg">
      <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-3xl font-bold">Historique des commandes</h2>
          <p class="mt-2 text-gray-600">Retrouvez toutes vos commandes passées et suivez leur statut.</p>
        </div>
        <a href="#suivi" class="rounded-full border border-black bg-black px-4 py-2 text-sm text-white hover:bg-gray-900 transition">Voir le suivi</a>
      </div>

      <div class="mt-8 space-y-4">
        @if($orders->isEmpty())
          <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-gray-600">Vous n'avez encore passé aucune commande.</div>
        @else
          @foreach($orders as $order)
            <div class="rounded-3xl border border-gray-200 p-6 hover:bg-gray-50 transition">
              <div class="grid gap-4 lg:grid-cols-4 lg:items-center">
                <div>
                  <p class="font-semibold text-lg">{{ $order->product->title }}</p>
                  <p class="text-sm text-gray-500">Vendeur : {{ $order->product->vendor->prenom }} {{ $order->product->vendor->nom }}</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Quantité</p>
                  <p class="font-semibold">{{ $order->quantity }}</p>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Total</p>
                  <p class="font-semibold text-black">{{ number_format($order->total, 2, ',', ' ') }} FCFA</p>
                </div>
                <div class="text-right">
                  <p class="text-sm text-gray-500">Statut</p>
                  <p class="mt-2 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $order->status === 'payé' ? 'bg-green-100 text-green-800' : ($order->status === 'expédié' ? 'bg-blue-100 text-blue-800' : ($order->status === 'livré' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800')) }}">{{ ucfirst($order->status) }}</p>
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </section>

    <section id="suivi" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold">Suivi de colis</h2>
      <p class="mt-2 text-gray-600">Visualisez l’avancement de vos livraisons directement ici.</p>
      <div class="mt-8 space-y-4">
        @if($orders->isEmpty())
          <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-gray-600">Aucune commande en cours.</div>
        @else
          @foreach($orders as $order)
            <div class="rounded-3xl border border-gray-200 p-6">
              <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
                <div>
                  <p class="font-semibold">{{ $order->product->title }}</p>
                  <p class="text-sm text-gray-500">Commande n°{{ $order->id }} - {{ $order->created_at->format('d/m/Y') }}</p>
                </div>
                <div class="text-sm text-gray-700">
                  @if($order->status === 'payé')
                    En préparation
                  @elseif($order->status === 'expédié')
                    En route
                  @elseif($order->status === 'livré')
                    Livré
                  @else
                    {{ ucfirst($order->status) }}
                  @endif
                </div>
              </div>
              <div class="mt-4 rounded-3xl bg-gray-50 p-4 text-gray-700">
                @if($order->status === 'payé')
                  Votre colis est en préparation chez le vendeur.
                @elseif($order->status === 'expédié')
                  Votre colis est en route vers votre adresse.
                @elseif($order->status === 'livré')
                  Votre colis a été livré.
                @else
                  Suivi indisponible pour ce statut.
                @endif
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </section>

    <section id="profil" class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold">Profil</h2>
      <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6">
          <h3 class="text-xl font-semibold mb-4">Détails du compte</h3>
          <ul class="space-y-3 text-gray-700">
            <li><strong>Nom :</strong> {{ $user->nom }}</li>
            <li><strong>Prénom :</strong> {{ $user->prenom }}</li>
            <li><strong>Email :</strong> {{ $user->email }}</li>
            <li><strong>Téléphone :</strong> {{ $user->telephone }}</li>
            <li><strong>Ville :</strong> {{ $user->ville }}</li>
            <li><strong>Adresse :</strong> {{ $user->adresse ?? 'Non définie' }}</li>
            <li><strong>Rôle :</strong> Client</li>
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

    const refreshProductGrid = async () => {
      const grid = document.getElementById('productsGrid');
      if (!grid) return;

      const params = new URLSearchParams(window.location.search);
      const response = await fetch(`{{ route('client.refresh.products') }}?${params.toString()}`);
      if (!response.ok) return;

      const data = await response.json();
      if (data.html) {
        grid.innerHTML = data.html;
      }
    };

    setInterval(refreshProductGrid, 10000);
  </script>
</body>
</html>
