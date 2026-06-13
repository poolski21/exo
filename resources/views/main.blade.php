<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sport+ - Boutique de vêtements sportifs</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

  <!-- HEADER -->
  <header class="bg-black text-white py-6 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <h1 class="text-2xl md:text-3xl font-bold">
        Poolski_Sport+ 🏃‍♂️
      </h1>

      <nav class="space-x-4 hidden md:block">
        <a href="#" class="hover:text-gray-300">Accueil</a>
        <a href="#" class="hover:text-gray-300">Boutique</a>
        <a href="#" class="hover:text-gray-300">Contact</a>
      </nav>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section class="text-center py-20 px-6 bg-gradient-to-r from-black to-gray-800 text-white">
    <h2 class="text-4xl md:text-5xl font-bold mb-4">Bienvenue sur Sport+</h2>
    <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto">Page principale personnalisée pour le contenu du site. Ici, les clients peuvent retrouver leurs commandes et les vendeurs peuvent suivre leurs produits.</p>
    <div class="mt-8">
      <a href="{{ route('accueil') }}" class="inline-block bg-white text-black px-6 py-3 rounded-full font-semibold hover:bg-gray-200 transition">Retour à l'accueil</a>
    </div>
  </section>

  <!-- SECTION AVANTAGES -->
  <section class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-8 text-center">
    <div class="bg-white p-6 rounded-3xl shadow-lg">
      <h3 class="font-bold text-xl mb-2">Page générique</h3>
      <p>Utilisez cette page pour afficher vos contenus principaux.</p>
    </div>
    <div class="bg-white p-6 rounded-3xl shadow-lg">
      <h3 class="font-bold text-xl mb-2">Navigation</h3>
      <p>Accédez à votre profil, à vos commandes ou à vos ventes.</p>
    </div>
    <div class="bg-white p-6 rounded-3xl shadow-lg">
      <h3 class="font-bold text-xl mb-2">Une expérience claire</h3>
      <p>Chaque rôle dispose d’une page différente.</p>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-black text-white text-center py-6">
    <p>© 2026 Sport+ - Tous droits réservés</p>
  </footer>

</body>
</html>