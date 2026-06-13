<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-4xl mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
      <div class="bg-black text-white px-8 py-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
          <h1 class="text-3xl font-bold">Mon profil</h1>
          <p class="text-gray-300 mt-2">Bienvenue {{ $user->prenom }} {{ $user->nom }}.</p>
        </div>
        <div class="space-x-3">
          <a href="{{ route('accueil') }}" class="inline-block bg-white text-black font-semibold px-5 py-3 rounded-full hover:bg-gray-100 transition">Accueil</a>
          <form action="{{ route('logout') }}" method="POST" class="inline-block">
            @csrf
            <button type="submit" class="inline-block bg-red-600 text-white font-semibold px-5 py-3 rounded-full hover:bg-red-700 transition">Déconnexion</button>
          </form>
        </div>
      </div>

      <div class="p-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-3xl border border-gray-200 p-6 bg-gray-50">
          <h2 class="text-xl font-semibold mb-4">Informations du compte</h2>
          <div class="space-y-3 text-gray-700">
            <div>
              <div class="text-sm uppercase tracking-wide text-gray-500">Nom</div>
              <div class="text-lg font-medium">{{ $user->nom }}</div>
            </div>
            <div>
              <div class="text-sm uppercase tracking-wide text-gray-500">Prénom</div>
              <div class="text-lg font-medium">{{ $user->prenom }}</div>
            </div>
            <div>
              <div class="text-sm uppercase tracking-wide text-gray-500">Email</div>
              <div class="text-lg font-medium">{{ $user->email }}</div>
            </div>
            <div>
              <div class="text-sm uppercase tracking-wide text-gray-500">Téléphone</div>
              <div class="text-lg font-medium">{{ $user->telephone }}</div>
            </div>
            <div>
              <div class="text-sm uppercase tracking-wide text-gray-500">Ville</div>
              <div class="text-lg font-medium">{{ $user->ville }}</div>
            </div>
            <div>
              <div class="text-sm uppercase tracking-wide text-gray-500">Adresse de livraison</div>
              <div class="text-lg font-medium">{{ $user->adresse ?? 'Non définie' }}</div>
            </div>
          </div>
        </div>

        <div class="rounded-3xl border border-gray-200 p-6 bg-white">
          <h2 class="text-xl font-semibold mb-4">Modifier la localisation</h2>
          <form action="{{ route('profil.location') }}" method="POST" class="space-y-4">
            @csrf
            <div>
              <label class="text-sm font-medium text-gray-600 block mb-2">Adresse</label>
              <input type="text" name="adresse" value="{{ old('adresse', $user->adresse) }}" placeholder="Adresse complète"
                class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-600 block mb-2">Ville</label>
              <select name="ville" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>
                <option value="">Choisir une ville</option>
                <option value="Abobo" {{ old('ville', $user->ville) == 'Abobo' ? 'selected' : '' }}>Abobo</option>
                <option value="Adjamé" {{ old('ville', $user->ville) == 'Adjamé' ? 'selected' : '' }}>Adjamé</option>
                <option value="Attécoubé" {{ old('ville', $user->ville) == 'Attécoubé' ? 'selected' : '' }}>Attécoubé</option>
                <option value="Cocody" {{ old('ville', $user->ville) == 'Cocody' ? 'selected' : '' }}>Cocody</option>
                <option value="Koumassi" {{ old('ville', $user->ville) == 'Koumassi' ? 'selected' : '' }}>Koumassi</option>
                <option value="Marcory" {{ old('ville', $user->ville) == 'Marcory' ? 'selected' : '' }}>Marcory</option>
                <option value="Plateau" {{ old('ville', $user->ville) == 'Plateau' ? 'selected' : '' }}>Plateau</option>
                <option value="Port-Bouët" {{ old('ville', $user->ville) == 'Port-Bouët' ? 'selected' : '' }}>Port-Bouët</option>
                <option value="Treichville" {{ old('ville', $user->ville) == 'Treichville' ? 'selected' : '' }}>Treichville</option>
                <option value="Yopougon" {{ old('ville', $user->ville) == 'Yopougon' ? 'selected' : '' }}>Yopougon</option>
                <option value="Angré" {{ old('ville', $user->ville) == 'Angré' ? 'selected' : '' }}>Angré</option>
                <option value="Bingerville" {{ old('ville', $user->ville) == 'Bingerville' ? 'selected' : '' }}>Bingerville</option>
                <option value="Anyama" {{ old('ville', $user->ville) == 'Anyama' ? 'selected' : '' }}>Anyama</option>
                <option value="Grand-Bassam" {{ old('ville', $user->ville) == 'Grand-Bassam' ? 'selected' : '' }}>Grand-Bassam</option>
                <option value="Jacqueville" {{ old('ville', $user->ville) == 'Jacqueville' ? 'selected' : '' }}>Jacqueville</option>
                <option value="Songon" {{ old('ville', $user->ville) == 'Songon' ? 'selected' : '' }}>Songon</option>
                <option value="Yamoussoukro" {{ old('ville', $user->ville) == 'Yamoussoukro' ? 'selected' : '' }}>Yamoussoukro</option>
                <option value="Bouaké" {{ old('ville', $user->ville) == 'Bouaké' ? 'selected' : '' }}>Bouaké</option>
                <option value="San Pedro" {{ old('ville', $user->ville) == 'San Pedro' ? 'selected' : '' }}>San Pedro</option>
              </select>
            </div>
            <button type="submit" class="w-full rounded-3xl bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700 transition">Enregistrer la localisation</button>
          </form>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white p-6">
          <h2 class="text-xl font-semibold mb-4">Résumé</h2>
          <p class="text-gray-700 leading-relaxed">
            Vous êtes connecté à Sport+ et vous pouvez accéder à votre espace personnel ici.
            Consultez votre profil, et revenez à l'accueil pour découvrir nos dernières offres.
          </p>
          <div class="mt-8 bg-black text-white rounded-3xl p-6">
            <p class="font-semibold">Cette page est réservée aux utilisateurs authentifiés.</p>
            <p class="mt-3 text-sm text-gray-200">Pour des raisons de sécurité, vous pouvez vous déconnecter et revenir à l'accueil à tout moment.</p>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
