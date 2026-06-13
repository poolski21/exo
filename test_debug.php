<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Vendeurs dans la DB:\n";
$users = App\Models\User::where('role', 'vendeur')->get();
foreach($users as $u) {
    echo $u->nom . ' ' . $u->prenom . ' (ID: ' . $u->id . ') - Email: ' . $u->email . "\n";
}

echo "\nProduits dans la DB:\n";
$products = App\Models\Product::all();
echo 'Nombre total de produits: ' . $products->count() . "\n";
foreach($products as $product) {
    echo 'ID: ' . $product->id . ' - Titre: ' . $product->title . ' - Vendeur: ' . $product->vendor->nom . "\n";
}