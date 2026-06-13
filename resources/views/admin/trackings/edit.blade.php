@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Éditer suivi #{{ $tracking->id }}</h1>

  <div class="mb-4 bg-white p-4 rounded shadow">
    <div class="grid gap-4 md:grid-cols-2">
      <div>
        <div class="text-sm text-gray-500">Commande</div>
        <div class="font-semibold">{{ $tracking->order->reference ?? $tracking->order->transaction_id ?? 'N/A' }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">Client</div>
        <div class="font-semibold">{{ optional($tracking->order->user)->prenom }} {{ optional($tracking->order->user)->nom }}</div>
        <div class="text-xs text-gray-500">{{ optional($tracking->order->user)->email }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">Produit</div>
        <div class="font-semibold">{{ optional($tracking->order->product)->title }}</div>
        <div class="text-xs text-gray-500">{{ optional($tracking->order->product)->description }}</div>
      </div>
      <div>
        <div class="text-sm text-gray-500">Statut commande</div>
        <div class="font-semibold">{{ $tracking->order->status }}</div>
        <div class="text-xs text-gray-500">{{ $tracking->order->payment_method ? 'Paiement: ' . $tracking->order->payment_method : '' }}</div>
        <div class="text-xs text-gray-500">{{ $tracking->order->total ? 'Montant: ' . number_format($tracking->order->total, 0, ',', ' ') . ' FCFA' : '' }}</div>
      </div>
    </div>
  </div>

  <form action="{{ route('admin.trackings.update', $tracking->id) }}" method="POST" class="bg-white p-4 rounded shadow">
    @csrf
    @method('PUT')
    <div class="grid gap-4">
      <label class="block">Statut
        <input name="status" value="{{ old('status', $tracking->status) }}" class="w-full border p-2 mt-1" required>
      </label>
      <label class="block">Localisation
        <input name="location" value="{{ old('location', $tracking->location) }}" class="w-full border p-2 mt-1">
      </label>
      <label class="block">Note
        <textarea name="note" class="w-full border p-2 mt-1">{{ old('note', $tracking->note) }}</textarea>
      </label>
      <div>
        <button class="rounded-3xl bg-blue-600 px-4 py-2 text-white">Enregistrer</button>
        <a href="{{ route('admin.trackings.index') }}" class="ml-2 text-gray-600">Annuler</a>
      </div>
    </div>
  </form>
</div>
@endsection
