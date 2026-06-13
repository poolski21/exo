<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vérification en cours - Sport+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 min-h-screen flex items-center justify-center">
  <div class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl max-w-xl w-full p-8 text-center">
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-slate-900 mb-3">Merci !</h1>
      <p class="text-slate-600 text-lg">Un code de vérification vient d’être envoyé à :</p>
      <p class="mt-3 text-xl font-semibold text-slate-900">{{ $email }}</p>
    </div>

    <div class="space-y-4 text-left">
      <p class="text-slate-700">Pour finaliser votre inscription, copiez le code MFA reçu et entrez-le dans la page suivante.</p>
      <p class="text-slate-700">Ce code est valable pendant quelques minutes et confirme que cette adresse email vous appartient.</p>
    </div>

    <div class="mt-8 flex flex-col gap-3">
      <a href="{{ route('verification.form') }}" class="inline-flex items-center justify-center w-full rounded-full bg-black text-white py-3 text-sm font-semibold hover:bg-slate-900 transition">Entrer le code de vérification</a>
      <form action="{{ route('verification.resend') }}" method="POST">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit" class="w-full rounded-full border border-slate-300 bg-white py-3 text-sm font-semibold text-slate-900 hover:bg-slate-100 transition">Renvoyer le code</button>
      </form>
    </div>

    @if(session('success'))
      <div class="mt-6 rounded-2xl bg-emerald-100 border border-emerald-200 p-4 text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="mt-6 rounded-2xl bg-red-100 border border-red-200 p-4 text-red-800">
        {{ session('error') }}
      </div>
    @endif
  </div>
</body>
</html>
