@forelse($products as $product)
  <article class="rounded-3xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    @if($product->image)
      <div class="h-56 overflow-hidden bg-gray-100">
        <img src="{{ asset('storage/product_images/' . $product->image) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
      </div>
    @endif
    <div class="p-6">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <h3 class="text-2xl font-bold text-black">{{ $product->title }}</h3>
          <p class="mt-2 text-gray-600 leading-7">{{ $product->description }}</p>
        </div>
        <div class="text-right">
          <p class="text-3xl font-bold text-black">{{ number_format($product->price, 2, ',', ' ') }} FCFA</p>
          <p class="mt-2 text-sm text-gray-500">Par {{ $product->vendor->prenom }} {{ $product->vendor->nom }}</p>
        </div>
      </div>

      <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-4">
          <p class="text-sm text-gray-500">Stock disponible</p>
          <p class="mt-2 text-xl font-semibold {{ $product->stock === 0 ? 'text-red-600' : ($product->stock < 5 ? 'text-orange-600' : 'text-green-600') }}">{{ $product->stock }}</p>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-4">
          <p class="text-sm text-gray-500">Vendeur</p>
          <p class="mt-2 text-lg font-semibold">{{ $product->vendor->prenom }} {{ $product->vendor->nom }}</p>
          <p class="text-sm text-gray-500">{{ $product->vendor->ville }}</p>
        </div>
      </div>

      <div class="mt-6 rounded-3xl border border-gray-200 bg-gray-50 p-6">
        <h4 class="text-lg font-semibold text-gray-900">Commander ce produit</h4>
        <form action="{{ route('acheter') }}" method="POST" class="mt-4 space-y-4">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">

          <div>
            <label class="text-sm font-semibold text-gray-700">Quantité</label>
            <input name="quantity" type="number" min="1" max="{{ max(1, $product->stock) }}" value="1" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" {{ $product->stock === 0 ? 'disabled' : '' }}>
          </div>

          <div>
            <label class="text-sm font-semibold text-gray-700">Mode de paiement</label>
            <select name="payment_method" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" {{ $product->stock === 0 ? 'disabled' : '' }}>
              <option value="wave">Wave</option>
              <option value="orange">Orange Money</option>
            </select>
          </div>

          <div>
            <label class="text-sm font-semibold text-gray-700">Numéro de téléphone</label>
            <input name="phone_number" type="text" placeholder="Ex : 77 123 45 67" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" {{ $product->stock === 0 ? 'disabled' : '' }} required>
          </div>

          <button type="submit" class="w-full rounded-3xl bg-black px-5 py-3 text-white font-semibold hover:bg-gray-900 transition {{ $product->stock === 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $product->stock === 0 ? 'disabled' : '' }}>
            {{ $product->stock === 0 ? 'Rupture de stock' : 'Commander maintenant' }}
          </button>
        </form>
      </div>

      <div class="mt-4 flex flex-wrap items-center gap-3">
        @if($user->isFollowing($product->vendor))
          <form action="{{ route('unfollow.vendor', $product->vendor) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-red-300 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100 transition">Ne plus suivre</button>
          </form>
        @else
          <form action="{{ route('follow.vendor', $product->vendor) }}" method="POST">
            @csrf
            <button type="submit" class="rounded-full border border-blue-300 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition">Suivre ce vendeur</button>
          </form>
        @endif
        <span class="rounded-full bg-gray-100 px-4 py-2 text-sm text-gray-600">{{ $product->vendor->followers()->count() }} followers</span>
      </div>
    </div>
  </article>
@empty
  <div class="lg:col-span-2 rounded-3xl border border-gray-200 p-8 text-center text-gray-600">
    Aucun produit disponible pour le moment. Les vendeurs peuvent publier leurs articles depuis leur espace vendeur.
  </div>
@endforelse
