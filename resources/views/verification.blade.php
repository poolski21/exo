<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vérification du compte - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold text-center mb-6">Vérifiez votre adresse email</h1>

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

    <form action="{{ route('verification.post') }}" method="POST" class="space-y-4">
      @csrf
      <input type="hidden" name="email" value="{{ old('email', $email ?? session('email')) }}">

      <label class="block text-sm font-semibold text-gray-700">Email</label>
      <input type="email" name="display_email" value="{{ old('email', $email ?? session('email')) }}" disabled class="w-full border p-3 rounded-lg bg-gray-100" />

      <label class="block text-sm font-semibold text-gray-700">Code MFA</label>
      <input type="text" name="code" value="{{ old('code') }}" placeholder="Entrez le code MFA reçu par email"
        class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-black" required>

      <button type="submit" class="w-full bg-black text-white py-3 rounded-lg hover:bg-gray-800 transition">Valider</button>
    </form>

    <form action="{{ route('verification.resend') }}" method="POST" class="mt-4 text-center">
      @csrf
      <input type="hidden" name="email" value="{{ old('email', $email ?? session('email')) }}">
      <button type="submit" class="text-blue-500 hover:underline">Renvoyer le code</button>
    </form>

    <p class="text-sm text-gray-600 mt-4">Vous n'avez pas reçu votre code ? Vérifiez votre dossier spam ou demandez un nouveau code.</p>
  </div>
</body>
</html>
