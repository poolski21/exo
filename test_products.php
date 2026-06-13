<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$products = App\Models\Product::all();
echo 'Nombre total de produits: ' . $products->count() . PHP_EOL;
foreach ($products as $product) {
    echo 'ID: ' . $product->id . ' - Titre: ' . $product->title . ' - Vendeur: ' . ($product->vendor->nom ?? 'N/A') . PHP_EOL;
}
