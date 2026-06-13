<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historique des Commandes - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <!-- HEADER -->
  <header class="bg-black text-white py-6 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <h1 class="text-2xl md:text-3xl font-bold">
        Historique des Commandes 📋
      </h1>
      <a href="{{ route('client') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
        Retour au Dashboard
      </a>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="max-w-6xl mx-auto px-6 py-12">
    <section class="rounded-3xl bg-white p-8 shadow-lg">
      <h2 class="text-3xl font-bold mb-6">Vos commandes passées</h2>
      
      @if(isset($orders) && $orders->count() > 0)
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50">
              <tr class="border-b border-gray-200">
                <th class="text-left px-4 py-3 font-semibold">N° Commande</th>
                <th class="text-left px-4 py-3 font-semibold">Produit</th>
                <th class="text-center px-4 py-3 font-semibold">Quantité</th>
                <th class="text-center px-4 py-3 font-semibold">Montant</th>
                <th class="text-center px-4 py-3 font-semibold">Statut</th>
                <th class="text-center px-4 py-3 font-semibold">Date</th>
                <th class="text-center px-4 py-3 font-semibold">Paiement</th>
              </tr>
            </thead>
            <tbody>
              @foreach($orders as $order)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                  <td class="px-4 py-3 font-semibold">#{{ $order->id }}</td>
                  <td class="px-4 py-3">{{ $order->product->title }}</td>
                  <td class="text-center px-4 py-3">{{ $order->quantity }}</td>
                  <td class="text-center px-4 py-3 font-bold text-green-600">{{ number_format($order->total, 2, ',', ' ') }}FCFA</td>
                  <td class="text-center px-4 py-3">
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-800 text-xs font-semibold">{{ $order->status }}</span>
                  </td>
                  <td class="text-center px-4 py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                  <td class="text-center px-4 py-3">
                    <span class="text-xs text-gray-600">{{ $order->payment_method ?? 'N/A' }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-3">
          <div class="rounded-3xl border-2 border-green-600 bg-green-50 p-6 text-center">
            <p class="text-sm text-gray-600 font-semibold mb-2">Total dépensé</p>
            <p class="text-3xl font-bold text-green-600">{{ number_format($orders->sum('total'), 2, ',', ' ') }}FCFA</p>
          </div>
          <div class="rounded-3xl border-2 border-blue-600 bg-blue-50 p-6 text-center">
            <p class="text-sm text-gray-600 font-semibold mb-2">Nombre de commandes</p>
            <p class="text-3xl font-bold text-blue-600">{{ $orders->count() }}</p>
          </div>
          <div class="rounded-3xl border-2 border-purple-600 bg-purple-50 p-6 text-center">
            <p class="text-sm text-gray-600 font-semibold mb-2">Articles achetés</p>
            <p class="text-3xl font-bold text-purple-600">{{ $orders->sum('quantity') }}</p>
          </div>
        </div>
      @else
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-8 text-center text-gray-600">
          <p class="mb-4">Vous n'avez pas encore de commandes.</p>
          <a href="{{ route('accueil') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
            Commencer les achats
          </a>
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