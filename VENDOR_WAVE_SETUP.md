# Configuration du Versement Wave pour les Vendeurs

## 📋 Vue d'ensemble

Cette documentation explique comment les vendeurs configurent leur numéro de versement Wave pour recevoir les paiements.

## 🔄 Flux de Configuration

### 1. À l'Inscription du Vendeur

Quand un vendeur s'inscrit, il entre son numéro de téléphone principal qui sera ensuite utilisé par défaut comme numéro de versement Wave.

```
Inscription → Numéro de téléphone → Stocké dans users.telephone
```

### 2. Modification du Numéro Wave

Le vendeur peut à tout moment modifier son numéro de versement Wave depuis son profil (`/vendeur#profil`).

**Champs modifiables:**
- 👤 **Prénom** - Peut être changé à tout moment
- 📞 **Téléphone Principal** - Numéro de contact principal
- 🌊 **Numéro Wave (Versement)** - Numéro pour les versements (peut être différent du téléphone principal)
- 📍 **Commune** - Localité de résidence

### 3. Publication d'Articles

Lorsqu'un vendeur publie un article:

```
Publication → Numéro Wave capturé → Stocké dans products.vendor_phone
```

**Le système:**
1. Récupère le `vendor_phone` du vendeur
2. Si `vendor_phone` est vide, utilise `telephone` comme fallback
3. Stocke ce numéro dans la table `products` pour chaque article
4. Utilise ce numéro pour les versements Wave

## 🗄️ Structure de la Base de Données

### Table `users`

```sql
users
├── id
├── nom
├── prenom
├── email
├── telephone (numéro principal)
├── vendor_phone ✨ NEW (numéro Wave de versement)
├── payment_account (futur: compte bancaire)
├── ville
├── adresse
└── ... autres champs
```

### Table `products`

```sql
products
├── id
├── vendor_id
├── title
├── description
├── price
├── stock
├── image
└── vendor_phone ✨ NEW (numéro Wave au moment de la publication)
```

## 🛠️ Modifications du Code

### Routes Ajoutées

```php
POST /profil/vendeur  →  updateProfileVendor()  // Modifier le profil vendeur
```

### Contrôleur - AuthController

**Nouvelles méthodes:**

```php
public function updateProfileVendor(Request $request)
// Met à jour: prénom, téléphone, vendor_phone, ville du vendeur

public function updateLocation(Request $request)
// Met à jour: adresse et ville (existant, amélioré)
```

**Fonction modifiée:**

```php
public function publishProduct(Request $request)
// Maintenant sauvegarde aussi: vendor_phone
```

### Modèles Mis à Jour

**User.php:**
- Ajoute `vendor_phone` et `payment_account` dans `fillable`

**Product.php:**
- Ajoute `vendor_phone` dans `fillable`

### Migrations

**2026_05_20_000001_add_vendor_payment_fields.php:**
```php
- Ajoute users.vendor_phone
- Ajoute users.payment_account
- Ajoute products.vendor_phone
```

## 📝 Vue Vendeur - Section Modification

La vue `vendeur.blade.php` a été mise à jour avec une nouvelle section:

**Section "Modifier Mes Informations"** qui affiche:

```html
[Prénom]           [Téléphone Principal]
[Numéro Wave]      [Commune]
[Bouton: Sauvegarder]
```

**Validations:**
- Tous les champs sont requis
- Les numéros sont validés comme strings avec max 20 caractères
- Les anciens `old()` values sont restituées en cas d'erreur

## 💾 Comment Ça Marche - Exemple Complet

### Étape 1: Vendeur s'inscrit
```
Nom: Dupont
Prénom: Jean
Téléphone: +225 07 12 34 56 78
Ville: Abidjan
```

**Résultat:** 
- `users.telephone = "+225 07 12 34 56 78"`
- `users.vendor_phone = null` (vide par défaut)

### Étape 2: Vendeur modifie son profil
```
Prénom: Jean (pas changé)
Téléphone: +225 07 12 34 56 78 (toujours le même)
Numéro Wave: +225 07 99 88 77 66 (nouveau!)
Commune: Cocody (changé)
```

**Résultat:**
- `users.vendor_phone = "+225 07 99 88 77 66"` ✅
- `users.ville = "Cocody"` ✅

### Étape 3: Vendeur publie un article

**Formulaire:**
```
Titre: "Ballon de football"
Description: "Ballon neuf"
Prix: 5000 FCFA
Stock: 10
```

**Système:**
```php
// Publier le produit
$product = Product::create([
    'vendor_id' => Auth::id(),
    'title' => 'Ballon de football',
    // ... autres champs ...
    'vendor_phone' => Auth::user()->vendor_phone ?? Auth::user()->telephone,
    // = "+225 07 99 88 77 66" (du vendor_phone)
]);
```

**Résultat:**
- `products.vendor_phone = "+225 07 99 88 77 66"` ✅
- Le versement Wave utilisera ce numéro

### Étape 4: Client achète l'article

```
Flux d'achat:
1. Client sélectionne le produit
2. Client choisit "Wave" comme paiement
3. Client entre son numéro
4. Wave traite le paiement
5. Commande créée
6. Versement prévu pour le vendeur sur: +225 07 99 88 77 66
```

## 🔗 Intégration avec Wave

### Lors du Traitement du Paiement

Dans `AuthController.acheter()`:

```php
// Récupérer le produit
$product = Product::findOrFail($request->product_id);

// Le numéro de versement du vendeur est dans: $product->vendor_phone
// Il est utilisé pour envoyer le versement au vendeur après le paiement
```

### Webhook Wave

Quand Wave confirme le paiement:

```php
// Dans PaymentWebhookController::waveCallback()
// On peut accéder à: $product->vendor_phone
// Pour tracer qui reçoit le versement
```

## 🚀 Migrations à Exécuter

```bash
php artisan migrate
```

Cela crée/modifie:
- Colonne `users.vendor_phone` (nullable)
- Colonne `users.payment_account` (nullable)
- Colonne `products.vendor_phone` (nullable)

## ✅ Vérification

### Vérifier les champs

```bash
php artisan tinker

# Vérifier un utilisateur vendeur
> $user = User::where('role', 'vendeur')->first()
> $user->vendor_phone    // Doit afficher le numéro Wave

# Vérifier un produit
> $product = $user->products()->first()
> $product->vendor_phone // Doit afficher le numéro Wave du vendeur
```

### Tester la Modification

```bash
# Simuler une requête POST
$request = Request::create('/profil/vendeur', 'POST', [
    'prenom' => 'Jean',
    'telephone' => '+225 07 12 34 56 78',
    'vendor_phone' => '+225 07 99 88 77 66',
    'ville' => 'Cocody',
]);
```

## 📊 Schéma des Relations

```
User (Vendeur)
├── vendor_phone = "+225 07 99 88 77 66"  ← Numéro Wave
└── Products
    ├── Product 1
    │   └── vendor_phone = "+225 07 99 88 77 66" (copie au moment de la publication)
    ├── Product 2
    │   └── vendor_phone = "+225 07 99 88 77 66"
    └── Product 3
        └── vendor_phone = "+225 07 99 88 77 66"
```

**Important:** Chaque produit stocke une **copie** du numéro Wave au moment de la publication. Si le vendeur change ensuite son numéro Wave, les anciens produits garderont l'ancien numéro pour la traçabilité.

## 🔐 Sécurité

- ✅ Validation des numéros de téléphone
- ✅ Authentification requise pour modifier
- ✅ Vendeur ne peut modifier que son propre profil
- ✅ Numéros stockés en plaintext (considérer le chiffrement en production)

## 📞 Format des Numéros

Le système accepte les formats suivants:

```
✅ +225 07 12 34 56 78
✅ +225712345678
✅ 07 12 34 56 78
✅ 0712345678
❌ 12345678 (trop court)
```

Le service Wave normalisera au format international.

## 🐛 Troubleshooting

### Problème: Numéro Wave ne se sauvegarde pas

**Solution:**
```bash
# Vérifier la migration
php artisan migrate:status

# Relancer les migrations
php artisan migrate:refresh
```

### Problème: Erreur lors de la publication d'article

**Vérifier:**
```bash
# Les champs fillable du modèle Product incluent 'vendor_phone'
> Product::$fillable
```

### Problème: Vendeur ne voit pas le formulaire de modification

**Vérifier:**
```bash
# La route est enregistrée
php artisan route:list | grep profil

# L'utilisateur a le rôle 'vendeur'
> Auth::user()->role
```

---

## 📚 Fichiers Modifiés

- ✅ `app/Models/User.php` - Ajout fields fillable
- ✅ `app/Models/Product.php` - Ajout field fillable
- ✅ `app/Http/Controllers/AuthController.php` - Nouvelles méthodes
- ✅ `routes/web.php` - Nouvelle route
- ✅ `resources/views/vendeur.blade.php` - Nouvelle section UI
- ✅ `database/migrations/2026_05_20_000001_add_vendor_payment_fields.php` - Migration

---

**Date:** 20 Mai 2026
**Version:** 1.0
