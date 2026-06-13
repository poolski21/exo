<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paiement - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <!-- HEADER -->
  <header class="bg-black text-white py-6 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <h1 class="text-2xl md:text-3xl font-bold">
        Paiement 💳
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
      <h2 class="text-3xl font-bold mb-6">Effectuer un paiement</h2>
      
      <form action="{{ route('acheter') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid gap-6 lg:grid-cols-2">
          <div>
            <label class="text-sm font-semibold text-gray-700">Produit à acheter</label>
            <select name="product_id" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required>
              <option value="">-- Sélectionnez un produit --</option>
              @forelse($products ?? [] as $product)
                <option value="{{ $product->id }}">{{ $product->title }} — {{ number_format($product->price, 2, ',', ' ') }}FCFA</option>
              @empty
                <option value="" disabled>Aucun produit disponible</option>
              @endforelse
            </select>
          </div>

          <div>
            <label class="text-sm font-semibold text-gray-700">Quantité</label>
            <input type="number" name="quantity" min="1" value="1" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required>
          </div>
        </div>

        <div>
          <label class="text-sm font-semibold text-gray-700">Méthode de paiement</label>
          <select name="payment_method" id="paymentMethod" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none" required onchange="updatePaymentFields()">
            <option value="">-- Sélectionnez une méthode --</option>
            <option value="wave" {{ old('payment_method') === 'wave' ? 'selected' : '' }}>Wave</option>
            <option value="orange" {{ old('payment_method') === 'orange' ? 'selected' : '' }}>Orange Money</option>
            <option value="usa" {{ old('payment_method') === 'usa' ? 'selected' : '' }}>Carte bancaire (Visa/Mastercard)</option>
          </select>
        </div>

        <div id="paymentHint" class="rounded-3xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700 mt-4" style="display:none;"></div>

        <!-- Mobile Payment Fields -->
        <div id="mobileFields" class="space-y-4" style="display:none;">
          <div>
            <label class="text-sm font-semibold text-gray-700">Numéro de téléphone</label>
            <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="+225 07 XXXX XXXX" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none">
          </div>
        </div>

        <!-- Card Payment Fields -->
        <div id="cardFields" class="space-y-4" style="display:none;">
          <div>
            <label class="text-sm font-semibold text-gray-700">Nom du titulaire</label>
            <input type="text" name="card_name" placeholder="JOHN DOE" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none">
          </div>

          <div class="grid gap-4 lg:grid-cols-2">
            <div>
              <label class="text-sm font-semibold text-gray-700">Numéro de carte</label>
              <input type="text" name="card_number" placeholder="4532 1234 5678 9010" maxlength="19" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none">
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700">Numéro d'expiration</label>
              <input type="text" name="expiry" placeholder="MM/YY" maxlength="5" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none">
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700">CVC</label>
              <input type="text" name="cvc" placeholder="123" maxlength="4" class="mt-2 w-full rounded-3xl border border-gray-300 px-4 py-3 focus:border-black focus:outline-none">
            </div>
          </div>
        </div>

        <button type="submit" class="w-full rounded-3xl bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 transition">
          Confirmer le paiement
        </button>
      </form>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-black text-white text-center py-6 mt-8">
    <p>© 2026 Sport+ - Tous droits réservés</p>
  </footer>

  <script>
    function updatePaymentFields() {
      const method = document.getElementById('paymentMethod').value;
      const mobileFields = document.getElementById('mobileFields');
      const cardFields = document.getElementById('cardFields');
      const hint = document.getElementById('paymentHint');

      mobileFields.style.display = (method === 'wave' || method === 'orange') ? 'block' : 'none';
      cardFields.style.display = (method === 'usa') ? 'block' : 'none';

      if (method === 'wave') {
        hint.style.display = 'block';
        hint.textContent = 'Wave : un SMS ou une notification vous sera envoyé(e) pour confirmer le paiement. Veuillez utiliser le numéro de téléphone lié à votre compte Wave.';
      } else if (method === 'orange') {
        hint.style.display = 'block';
        hint.textContent = 'Orange Money : entrez le numéro mobile lié à votre compte Orange Money. Vous recevrez une confirmation via Orange.';
      } else if (method === 'usa') {
        hint.style.display = 'block';
        hint.textContent = 'Carte bancaire : entrez les détails de votre carte pour finaliser le paiement.';
      } else {
        hint.style.display = 'none';
        hint.textContent = '';
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      updatePaymentFields();
    });
  </script>
</body>
</html>