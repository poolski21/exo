<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Commandes - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <!-- HEADER -->
  <header class="bg-black text-white py-6 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <h1 class="text-2xl md:text-3xl font-bold">
        Mes Commandes 🛒
      </h1>
      <a href="{{ route('client') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
        Retour
      </a>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="max-w-6xl mx-auto px-6 py-12">
    @if (session('success'))
      <div class="rounded-3xl border border-green-300 bg-green-50 p-5 text-green-900 mb-6">
        {{ session('success') }}
      </div>
    @endif
    @if (session('error'))
      <div class="rounded-3xl border border-red-300 bg-red-50 p-5 text-red-900 mb-6">
        {{ session('error') }}
      </div>
    @endif

    <section class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Historique de vos commandes</h2>
      
      @if(isset($orders) && $orders->count() > 0)
        <div class="space-y-4">
          @foreach($orders as $order)
            <div class="rounded-3xl border border-gray-200 p-6 hover:bg-gray-50 transition">
              <div class="grid gap-4 lg:grid-cols-5 lg:items-center">
                <div>
                  <p class="font-semibold text-lg">{{ $order->product->title }}</p>
                  <p class="text-sm text-gray-500">{{ Str::limit($order->product->description, 60) }}</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Quantité</p>
                  <p class="font-bold text-lg">{{ $order->quantity }}x</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Montant</p>
                  <p class="font-bold text-lg text-green-600">{{ number_format($order->total, 2, ',', ' ') }}FCFA</p>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Statut</p>
                  <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-800 text-xs font-semibold">{{ $order->status }}</span>
                </div>
                <div class="text-center">
                  <p class="text-sm text-gray-600">Date</p>
                  <p class="font-semibold">{{ $order->created_at->format('d/m/Y') }}</p>
                </div>
              </div>
              <div class="mt-4 text-sm text-gray-600">
                <span class="rounded-full border border-gray-300 bg-gray-50 px-3 py-1 inline-block mr-2">Commande n°{{ $order->id }}</span>
                <span class="rounded-full border border-gray-300 bg-gray-50 px-3 py-1 inline-block">{{ $order->payment_method ?? 'N/A' }}</span>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-center text-gray-600">
          Vous n'avez pas encore de commandes. <a href="{{ route('accueil') }}" class="text-blue-600 hover:underline">Commencez vos achats!</a>
        </div>
      @endif
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-black text-white text-center py-6 mt-8">
    <p>© 2026 Sport+ - Tous droits réservés</p>
  </footer>
</body>
</html>