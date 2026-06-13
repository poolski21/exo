@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Suivi de colis</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ url('/suivi') }}" class="mb-6">
        <label class="block mb-2">Référence ou numéro de transaction</label>
        <input name="ref" value="{{ old('ref', $ref ?? '') }}" class="border p-2 w-full" placeholder="Ex: REF-12345" />
        <button class="mt-2 bg-blue-600 text-white px-4 py-2">Rechercher</button>
    </form>

    @if(isset($order) && $order)
        <div class="border p-4 rounded space-y-4">
            <div class="bg-blue-50 border border-blue-100 rounded p-4">
                <h2 class="text-xl font-semibold">Commande: {{ $order->reference ?? $order->transaction_id }}</h2>
                <div class="grid gap-3 lg:grid-cols-2 mt-3">
                    <div class="space-y-2">
                        <p><strong>Numéro de commande :</strong> {{ $order->id }}</p>
                        <p><strong>Référence :</strong> {{ $order->reference ?? '—' }}</p>
                        <p><strong>Transaction :</strong> {{ $order->transaction_id ?? '—' }}</p>
                        <p><strong>Statut actuel :</strong> <span class="font-semibold">{{ $order->status }}</span></p>
                        <p><strong>Mode de paiement :</strong> {{ $order->payment_method ?? '—' }}</p>
                        <p><strong>Fournisseur de paiement :</strong> {{ $order->payment_provider ?? '—' }}</p>
                    </div>
                    <div class="space-y-2">
                        <p><strong>Produit :</strong> {{ optional($order->product)->title ?? '—' }}</p>
                        <p><strong>Quantité :</strong> {{ $order->quantity }}</p>
                        <p><strong>Total :</strong> {{ number_format($order->total, 2, ',', ' ') }} FCFA</p>
                        <p><strong>Vendeur :</strong> {{ optional($order->product->vendor)->prenom ?? '—' }} {{ optional($order->product->vendor)->nom ?? '' }}</p>
                        <p><strong>Client :</strong> {{ optional($order->user)->prenom ?? '—' }} {{ optional($order->user)->nom ?? '' }}</p>
                        <p><strong>Dernière mise à jour :</strong> {{ $order->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded p-4">
                <h3 class="text-lg font-semibold mb-3">Détails de livraison</h3>
                <p class="text-sm text-gray-700">Suivez le colis en cours de livraison avec l'historique complet des étapes.</p>
                <div class="grid gap-3 lg:grid-cols-2 mt-3">
                    <div class="rounded-lg bg-gray-50 p-3 border">
                        <p class="text-sm text-gray-600">Statut de livraison</p>
                        <p class="text-lg font-semibold">{{ $order->status }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-3 border">
                        <p class="text-sm text-gray-600">Dernière localisation</p>
                        <p class="text-lg font-semibold">{{ optional($order->orderTrackings->first())->location ?? 'Non renseignée' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded p-4">
                <h3 class="text-lg font-semibold mb-3">Historique de suivi</h3>
                @if($order->orderTrackings->count())
                    <ul class="divide-y">
                        @foreach($order->orderTrackings as $t)
                            <li class="py-3">
                                <div class="text-sm text-gray-500">{{ $t->created_at->format('d/m/Y H:i') }} • {{ $t->location ?? 'Localisation non disponible' }}</div>
                                <div class="mt-1 font-semibold text-gray-900">{{ $t->status }}</div>
                                @if($t->note)
                                    <div class="text-gray-700 mt-1">{{ $t->note }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-gray-600">Aucune mise à jour de suivi pour le moment.</div>
                @endif
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded p-4">
                <h3 class="text-lg font-semibold mb-3">API de suivi disponibles</h3>
                <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700">
                    <li><strong>Recherche de suivi public :</strong> <code>GET /suivi?ref={référence|transaction_id}</code></li>
                    <li><strong>API JSON interne :</strong> <code>GET /api/suivi?ref={référence|transaction_id}</code></li>
                    <li><strong>Ajout d'une mise à jour de suivi :</strong> <code>POST /admin/orders/{order}/tracking</code> (authentification requise)</li>
                    <li><strong>Ajout d'une mise à jour de suivi via API JSON :</strong> <code>POST /api/admin/orders/{order}/tracking</code> (authentification requise)</li>
                </ul>
                <div class="mt-3 rounded-lg bg-white border border-gray-200 p-3 text-sm text-gray-700">
                    <p class="font-semibold">Exemple de réponse JSON interne :</p>
                    <pre class="whitespace-pre-wrap bg-gray-100 p-3 rounded text-xs">{
  "order": {
    "id": 123,
    "reference": "REF-12345",
    "transaction_id": "TXN-98765",
    "status": "En livraison",
    "payment_method": "Wave",
    "payment_provider": "wave",
    "quantity": 2,
    "total": 12000.00,
    "product": {
      "id": 10,
      "title": "Chaussures",
      "description": "...</description>"
    },
    "client": {
      "id": 55,
      "prenom": "Ali",
      "nom": "Diallo",
      "email": "ali@example.com"
    },
    "trackings": [
      {"id": 1, "status": "Préparé", "note": "Préparé au dépôt", "location": "Abidjan", "created_at": "2026-05-27 10:12:00"},
      {"id": 2, "status": "En livraison", "note": "Pris en charge par le transporteur", "location": "Yopougon", "created_at": "2026-05-27 14:30:00"}
    ]
  }
}</pre>
                </div>
                <p class="mt-3 text-xs text-gray-500">Utilisez ces endpoints pour intégrer ce suivi dans des applications internes ou futures interfaces externes.</p>
            </div>
        </div>
    @elseif(isset($ref))
        <div class="text-yellow-800 bg-yellow-100 p-3">Aucune commande trouvée pour cette référence.</div>
    @endif
</div>
@endsection
