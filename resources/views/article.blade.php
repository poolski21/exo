<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Article Sport+ - Détails</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-5xl mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
      <div class="bg-black text-white px-8 py-8">
        <h1 class="text-4xl font-bold">Article Sport+ : Guide d'achat</h1>
        <p class="text-gray-300 mt-3">Découvrez comment choisir votre matériel sportif pour rester au top.</p>
      </div>
      <div class="p-8 space-y-6">
        <h2 class="text-2xl font-semibold">Pourquoi choisir Sport+ ?</h2>
        <p class="text-gray-700 leading-relaxed">Nos produits sont conçus pour la performance, le confort et le style. Chaque article est testé pour vous offrir le meilleur rapport qualité/prix.</p>
        <h3 class="text-xl font-semibold">Ce que vous trouverez ici :</h3>
        <ul class="list-disc list-inside text-gray-700 space-y-2">
          <li>Conseils pour choisir votre équipement</li>
          <li>Les meilleurs produits du moment</li>
          <li>Comment payer facilement en ligne</li>
        </ul>
        <a href="{{ route('accueil') }}" class="inline-block rounded-full bg-black px-6 py-3 text-white font-semibold hover:bg-gray-900 transition">Retour à la boutique</a>
      </div>
    </div>
  </div>
</body>
</html>
