<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paramètres de Paiement - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-6xl mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
      <div class="bg-black text-white px-8 py-8">
        <h1 class="text-3xl font-bold">Gestion des Clés API de Paiement</h1>
        <p class="text-gray-300 mt-2">Configurez les clés API pour les paiements (Wave, Orange, USA)</p>
      </div>

      <div class="p-8">
        @if ($errors->any())
          <div class="rounded-3xl border border-red-300 bg-red-50 p-5 text-red-900 mb-6">
            <ul class="list-disc pl-5">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (session('success'))
          <div class="rounded-3xl border border-green-300 bg-green-50 p-5 text-green-900 mb-6">
            {{ session('success') }}
          </div>
        @endif

        <!-- Formulaire d'ajout de nouvelle clé API -->
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 mb-8">
          <h2 class="text-2xl font-bold mb-6">Ajouter une Nouvelle Clé API</h2>
          <form action="{{ route('payment.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid gap-4 lg:grid-cols-2">
              <div>
                <label class="text-sm font-semibold text-gray-700 block mb-2">Fournisseur</label>
                <select name="provider" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
                  <option value="">Sélectionner un fournisseur</option>
                  <option value="wave">Wave</option>
                  <option value="orange">Orange Money</option>
                  <option value="usa">USA Money</option>
                </select>
              </div>
              <div>
                <label class="text-sm font-semibold text-gray-700 block mb-2">Clé API</label>
                <input type="password" name="api_key" placeholder="Entrez la clé API" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
              </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
              <div>
                <label class="text-sm font-semibold text-gray-700 block mb-2">Secret API (optionnel)</label>
                <input type="password" name="api_secret" placeholder="Entrez le secret API" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
              </div>
              <div>
                <label class="text-sm font-semibold text-gray-700 block mb-2">ID Marchand (optionnel)</label>
                <input type="text" name="merchant_id" placeholder="Entrez l'ID marchand" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
              </div>
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700 block mb-2">Endpoint API (optionnel)</label>
              <input type="url" name="api_endpoint" placeholder="https://api.wave.com/v1/payments" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
            </div>

            <div class="flex items-center gap-2">
              <input type="checkbox" name="is_active" id="is_active" class="w-4 h-4" checked>
              <label for="is_active" class="text-sm font-semibold text-gray-700">Activer cette clé API</label>
            </div>

            <button type="submit" class="w-full rounded-3xl bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700 transition">Ajouter la Clé API</button>
          </form>
        </div>

        <!-- Liste des clés API existantes -->
        <div>
          <h2 class="text-2xl font-bold mb-6">Clés API Configurées</h2>

          @if ($paymentSettings->isEmpty())
            <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-center text-gray-600">
              Aucune clé API configurée pour le moment.
            </div>
          @else
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead class="bg-gray-50">
                  <tr class="border-b border-gray-200">
                    <th class="text-left px-4 py-3 font-semibold">Fournisseur</th>
                    <th class="text-left px-4 py-3 font-semibold">Clé API</th>
                    <th class="text-center px-4 py-3 font-semibold">Statut</th>
                    <th class="text-center px-4 py-3 font-semibold">Endpoint</th>
                    <th class="text-center px-4 py-3 font-semibold">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($paymentSettings as $setting)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                      <td class="px-4 py-3">
                        <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-blue-800 text-xs font-semibold uppercase">
                          {{ $setting->provider }}
                        </span>
                      </td>
                      <td class="px-4 py-3 font-mono text-gray-600">
                        {{ substr($setting->api_key, 0, 10) }}...{{ substr($setting->api_key, -5) }}
                      </td>
                      <td class="px-4 py-3 text-center">
                        @if ($setting->is_active)
                          <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-green-800 text-xs font-semibold">✓ Actif</span>
                        @else
                          <span class="inline-block rounded-full bg-gray-100 px-3 py-1 text-gray-800 text-xs font-semibold">✗ Inactif</span>
                        @endif
                      </td>
                      <td class="px-4 py-3 text-center text-xs text-gray-600">
                        {{ data_get($setting->metadata, 'api_endpoint', 'Non défini') }}
                      </td>
                      <td class="px-4 py-3 text-center space-x-2">
                        <!-- Bouton d'édition -->
                        <button onclick="openEditModal({{ $setting->id }}, '{{ $setting->provider }}', @json($setting->api_key), @json($setting->api_secret), @json($setting->merchant_id), @json(data_get($setting->metadata, 'api_endpoint')), {{ $setting->is_active ? 'true' : 'false' }})" class="inline-block rounded-full bg-blue-600 px-4 py-2 text-white text-xs font-semibold hover:bg-blue-700 transition">
                          Éditer
                        </button>

                        <!-- Bouton de suppression -->
                        <form action="{{ route('payment.destroy', $setting->id) }}" method="POST" class="inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="rounded-full bg-red-600 px-4 py-2 text-white text-xs font-semibold hover:bg-red-700 transition" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette clé API ?')">
                            Supprimer
                          </button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Modal d'édition -->
  <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold">Éditer la Clé API</h3>
        <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
      </div>

      <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
          <div>
            <label class="text-sm font-semibold text-gray-700 block mb-2">Clé API</label>
            <input type="password" id="editApiKey" name="api_key" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
          </div>

          <div>
            <label class="text-sm font-semibold text-gray-700 block mb-2">Secret API (optionnel)</label>
            <input type="password" id="editApiSecret" name="api_secret" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
          </div>

          <div>
            <label class="text-sm font-semibold text-gray-700 block mb-2">ID Marchand (optionnel)</label>
            <input type="text" id="editMerchantId" name="merchant_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
          </div>

          <div>
            <label class="text-sm font-semibold text-gray-700 block mb-2">Endpoint API (optionnel)</label>
            <input type="url" id="editApiEndpoint" name="api_endpoint" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
          </div>

  <script>
    function openEditModal(id, provider, apiKey, apiSecret, merchantId, apiEndpoint, isActive) {
      document.getElementById('editForm').action = `{{ url('/admin/paiements') }}/${id}`;
      document.getElementById('editApiKey').value = apiKey;
      document.getElementById('editApiSecret').value = apiSecret || '';
      document.getElementById('editMerchantId').value = merchantId || '';
      document.getElementById('editApiEndpoint').value = apiEndpoint || '';
      document.getElementById('editIsActive').checked = isActive;
      document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
      document.getElementById('editModal').classList.add('hidden');
    }

    // Fermer le modal en cliquant en dehors
    document.getElementById('editModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeEditModal();
      }
    });
  </script>
</body>
</html>
