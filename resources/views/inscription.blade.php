<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Sport+</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-xl">

    <h1 class="text-2xl font-bold text-center mb-6">
      Créer un compte Sport+ 🏃‍♂️
    </h1>

    @if(session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
          {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
          {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
          <strong>Erreurs :</strong>
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
    @endif

    <form action="{{ route('inscription.post')}}" method="POST" class="space-y-4">
      @csrf

      <!-- NOM -->
      <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Nom utilisateur"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- PRENOM -->
      <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Prénom utilisateur"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- EMAIL -->
      <input type="email" name="email" value="{{ old('email') }}" placeholder="Adresse email"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- TELEPHONE -->
      <input type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="Numéro de téléphone"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- ADRESSE -->
      <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse de livraison"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- VILLE -->
      <select name="ville"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

        <option value="">Choisir une ville</option>

        <option value="Abobo" {{ old('ville') == 'Abobo' ? 'selected' : '' }}>Abobo</option>
        <option value="Adjamé" {{ old('ville') == 'Adjamé' ? 'selected' : '' }}>Adjamé</option>
        <option value="Attécoubé" {{ old('ville') == 'Attécoubé' ? 'selected' : '' }}>Attécoubé</option>
        <option value="Cocody" {{ old('ville') == 'Cocody' ? 'selected' : '' }}>Cocody</option>
        <option value="Koumassi" {{ old('ville') == 'Koumassi' ? 'selected' : '' }}>Koumassi</option>
        <option value="Marcory" {{ old('ville') == 'Marcory' ? 'selected' : '' }}>Marcory</option>
        <option value="Plateau" {{ old('ville') == 'Plateau' ? 'selected' : '' }}>Plateau</option>
        <option value="Port-Bouët" {{ old('ville') == 'Port-Bouët' ? 'selected' : '' }}>Port-Bouët</option>
        <option value="Treichville" {{ old('ville') == 'Treichville' ? 'selected' : '' }}>Treichville</option>
        <option value="Yopougon" {{ old('ville') == 'Yopougon' ? 'selected' : '' }}>Yopougon</option>
        <option value="Angré" {{ old('ville') == 'Angré' ? 'selected' : '' }}>Angré</option>
        <option value="Bingerville" {{ old('ville') == 'Bingerville' ? 'selected' : '' }}>Bingerville</option>
        <option value="Anyama" {{ old('ville') == 'Anyama' ? 'selected' : '' }}>Anyama</option>
        <option value="Grand-Bassam" {{ old('ville') == 'Grand-Bassam' ? 'selected' : '' }}>Grand-Bassam</option>
        <option value="Jacqueville" {{ old('ville') == 'Jacqueville' ? 'selected' : '' }}>Jacqueville</option>
        <option value="Songon" {{ old('ville') == 'Songon' ? 'selected' : '' }}>Songon</option>
        <option value="Yamoussoukro" {{ old('ville') == 'Yamoussoukro' ? 'selected' : '' }}>Yamoussoukro</option>
        <option value="Bouaké" {{ old('ville') == 'Bouaké' ? 'selected' : '' }}>Bouaké</option>
        <option value="San Pedro" {{ old('ville') == 'San Pedro' ? 'selected' : '' }}>San Pedro</option>

      </select>

      <!-- ROLE -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Vous êtes :</label>
        <select name="role" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>
          <option value="">Sélectionnez votre rôle</option>
          <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client</option>
          <option value="vendeur" {{ old('role') == 'vendeur' ? 'selected' : '' }}>Vendeur</option>
        </select>
      </div>

      <!-- PASSWORD -->
      <input type="password" name="password" placeholder="Mot de passe"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- CONFIRM PASSWORD -->
      <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <!-- BUTTON -->
      <button type="submit"
        class="w-full bg-black text-white py-3 rounded-lg hover:bg-gray-800 transition">
        S'inscrire
      </button>

      <p class="text-sm text-gray-500 text-center">Un code MFA sera envoyé à votre email pour confirmer que l'adresse vous appartient.</p>
      
      <h3 class="text-center mt-4">
        <span>j'ai déjà un compte ? 
            <a href="{{ route('connexion') }}" class="text-blue-500 hover:underline">Se connecter</a>
        </span>
      </h3>
</form>

  </div>

</body>
</html>