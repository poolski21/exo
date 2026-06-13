@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Gestion des suivis</h1>

  @if(session('success'))
    <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
  @endif

  <div class="grid gap-4 md:grid-cols-5 mb-4">
    <div class="rounded-xl bg-white p-4 shadow">
      <div class="text-sm uppercase text-gray-500">Total suivis</div>
      <div class="text-3xl font-semibold">{{ $stats['total'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow">
      <div class="text-sm uppercase text-gray-500">Préparé</div>
      <div class="text-3xl font-semibold">{{ $stats['prepares'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow">
      <div class="text-sm uppercase text-gray-500">En livraison</div>
      <div class="text-3xl font-semibold">{{ $stats['en_livraison'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow">
      <div class="text-sm uppercase text-gray-500">Livré</div>
      <div class="text-3xl font-semibold">{{ $stats['livres'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow">
      <div class="text-sm uppercase text-gray-500">Échoué</div>
      <div class="text-3xl font-semibold">{{ $stats['echoues'] }}</div>
    </div>
  </div>

  <div class="mb-4 bg-white p-4 rounded shadow">
    <form method="GET" class="grid gap-2 lg:grid-cols-5">
      <input name="q" value="{{ request('q') }}" placeholder="Réf / transaction / nom client / id" class="border p-2 rounded" />
      <select name="status" class="border p-2 rounded">
        <option value="">Tous statuts</option>
        <option value="Préparé" {{ request('status')=='Préparé' ? 'selected' : '' }}>Préparé</option>
        <option value="En livraison" {{ request('status')=='En livraison' ? 'selected' : '' }}>En livraison</option>
        <option value="Livré" {{ request('status')=='Livré' ? 'selected' : '' }}>Livré</option>
        <option value="Échoué" {{ request('status')=='Échoué' ? 'selected' : '' }}>Échoué</option>
      </select>
      <input type="date" name="from" value="{{ request('from') }}" class="border p-2 rounded" />
      <input type="date" name="to" value="{{ request('to') }}" class="border p-2 rounded" />
      <div class="lg:col-span-5">
        <button class="rounded-3xl bg-blue-600 text-white px-4 py-2">Filtrer</button>
      </div>
    </form>
  </div>

  <div class="overflow-x-auto bg-white rounded shadow p-4">
    <table class="w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left px-3 py-2">ID</th>
          <th class="text-left px-3 py-2">Commande</th>
          <th class="text-left px-3 py-2">Client</th>
          <th class="text-left px-3 py-2">Produit</th>
          <th class="text-left px-3 py-2">Status</th>
          <th class="text-left px-3 py-2">Localisation</th>
          <th class="text-left px-3 py-2">Créé</th>
          <th class="text-left px-3 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($trackings as $t)
          <tr class="border-t hover:bg-gray-50">
            <td class="px-3 py-2 text-xs text-gray-600">{{ $t->id }}</td>
            <td class="px-3 py-2">
              <div class="font-semibold">#{{ $t->order_id }}</div>
              <div class="text-xs text-gray-500">{{ $t->order->reference ?? $t->order->transaction_id ?? 'N/A' }}</div>
            </td>
            <td class="px-3 py-2">
              <div>{{ optional($t->order->user)->prenom }} {{ optional($t->order->user)->nom }}</div>
              <div class="text-xs text-gray-500">{{ optional($t->order->user)->email }}</div>
            </td>
            <td class="px-3 py-2">
              <div>{{ optional($t->order->product)->title }}</div>
              <div class="text-xs text-gray-500">{{ optional($t->order->product)->description }}</div>
            </td>
            <td class="px-3 py-2">
              <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                {{ $t->status === 'Préparé' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $t->status === 'En livraison' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $t->status === 'Livré' ? 'bg-green-100 text-green-800' : '' }}
                {{ $t->status === 'Échoué' ? 'bg-red-100 text-red-800' : '' }}
              ">{{ $t->status }}</span>
            </td>
            <td class="px-3 py-2">{{ $t->location ?: 'N/A' }}</td>
            <td class="px-3 py-2 text-xs text-gray-500">
              {{ $t->created_at->format('d/m/Y H:i') }}<br>
              {{ $t->created_at->diffForHumans() }}
            </td>
            <td class="px-3 py-2">
              <a href="{{ route('admin.trackings.edit', $t->id) }}" class="text-blue-600 mr-2">Éditer</a>
              <form action="{{ route('admin.trackings.destroy', $t->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="text-red-600" onclick="return confirm('Supprimer ce suivi ?')">Supprimer</button></form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $trackings->links() }}</div>
</div>
@endsection
