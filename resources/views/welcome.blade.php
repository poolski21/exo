<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Poolski Sport+ - Accueil</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

  <!-- HEADER -->
  <header class="bg-black text-white py-6 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <h1 class="text-2xl md:text-3xl font-bold">
        Poolski_Sport+ 🏃‍♂️
      </h1>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-grow">
    <!-- HERO SECTION -->
    <section class="max-w-6xl mx-auto px-6 py-16">
      <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Bienvenue sur Poolski Sport+</h2>
        <p class="text-lg text-gray-600">Plateforme de vente et d'achat d'articles sportifs</p>
      </div>

      <!-- FEATURES GRID -->
      <div class="grid md:grid-cols-2 gap-8 mb-12">
        <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl transition">
          <h3 class="font-bold text-xl mb-2 text-gray-900">🧭 Navigation Simple</h3>
          <p class="text-gray-600">Accédez facilement à votre profil, à vos commandes ou à vos ventes.</p>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl transition">
          <h3 class="font-bold text-xl mb-2 text-gray-900">✨ Expérience Personnalisée</h3>
          <p class="text-gray-600">Chaque rôle dispose d'une page dédiée et adaptée.</p>
        </div>
      </div>

      <!-- CTA BUTTONS -->
      <div class="grid md:grid-cols-2 gap-6 max-w-md mx-auto">
        <a href="{{ route('inscription') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-center transition">
          S'inscrire
        </a>

        <a href="{{ route('connexion') }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-6 rounded-lg text-center transition">
          Se Connecter
        </a>
      </div>
    </section>

    <!-- PRODUCTS SECTION -->
    @if(isset($products) && $products->count() > 0)
    <section class="max-w-6xl mx-auto px-6 py-16">
      <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Produits Disponibles</h2>
        <p class="text-lg text-gray-600">Découvrez notre sélection d'articles sportifs</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($products as $product)
        <div class="bg-white rounded-3xl shadow-lg hover:shadow-xl transition overflow-hidden">
          <!-- Product Image -->
          <div class="h-48 bg-gray-200 flex items-center justify-center">
            @if($product->image)
              <img src="{{ asset('storage/product_images/' . $product->image) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
            @else
              <div class="text-gray-400 text-center">
                <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-sm">Aucune image</p>
              </div>
            @endif
          </div>

          <!-- Product Info -->
          <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $product->title }}</h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($product->description, 100) }}</p>

            <div class="flex items-center justify-between mb-4">
              <span class="text-2xl font-bold text-blue-600">{{ number_format($product->price, 2, ',', ' ') }}FCFA</span>
              <span class="text-sm text-gray-500">Stock: {{ $product->stock }}</span>
            </div>

            <div class="text-sm text-gray-500 mb-4">
              Par {{ $product->vendor->prenom }} {{ $product->vendor->nom }}
            </div>

            @auth
              <form action="{{ route('acheter') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" required>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                  Acheter
                </button>
              </form>
            @else
              <a href="{{ route('connexion') }}" class="block w-full bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg text-center transition">
                Se connecter pour acheter
              </a>
            @endauth
          </div>
        </div>
        @endforeach
      </div>
    </section>
    @endif
  </main>

  <!-- FOOTER -->
  <footer class="bg-black text-white text-center py-6 mt-8">
    <p>© 2026 Sport+ - Tous droits réservés</p>
  </footer>

</body>
</html>