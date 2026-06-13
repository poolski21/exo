<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - Sport+</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold text-center mb-6">Se connecter � Sport+</h1>

    @if (session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
          <strong>Erreur :</strong>
          <ul class="list-disc list-inside mt-2">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
    @endif

    <form action="{{ route('connexion.post') }}" method="POST" class="space-y-4">
      @csrf

      <input type="email" name="email" value="{{ old('email') }}" placeholder="Adresse email"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <input type="password" name="password" placeholder="Mot de passe"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <button type="submit"
        class="w-full bg-black text-white py-3 rounded-lg hover:bg-gray-800 transition">
        Connexion
      </button>

      <p class="text-center text-sm text-gray-600">
        Pas encore de compte ?
        <a href="{{ route('inscription') }}" class="text-blue-500 hover:underline">S'inscrire</a>
      </p>
    </form>
  </div>

</body>
</html>
