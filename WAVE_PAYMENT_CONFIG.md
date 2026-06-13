# Configuration Wave Payment - Guide Complet

## 📋 Vue d'ensemble

Ce guide explique comment configurer Wave Payment dans votre application Laravel Sport+.

Wave est une plateforme de paiement mobile qui permet d'accepter des paiements via portefeuille mobile en Afrique de l'Ouest (Côte d'Ivoire, Sénégal, Mali, Burkina Faso, Guinée, Bénin, Togo).

## 🚀 Installation et Configuration

### 1. Obtenir les identifiants Wave

#### Créer un compte Wave Developer

1. Allez sur [Wave Developer Portal](https://developer.wave.com)
2. Créez un compte développeur
3. Accédez à votre tableau de bord
4. Dans la section **API Keys**, créez une nouvelle clé API

#### Récupérer vos identifiants

- **API Key** : Clé d'authentification pour vos requêtes API
- **API Secret** : Secret pour signer vos requêtes (en option selon votre plan)
- **Merchant ID** : Identifiant unique de votre commerce
- **Environment** : `sandbox` (test) ou `production` (réel)

### 2. Configurer les variables d'environnement

Modifiez votre fichier `.env` :

```env
# Wave Payment Configuration
WAVE_ENVIRONMENT=sandbox
WAVE_API_KEY=your_wave_api_key_here
WAVE_API_SECRET=your_wave_api_secret_here
WAVE_MERCHANT_ID=your_merchant_id_here
WAVE_API_ENDPOINT=https://api.sandbox.wave.com/v1/payments
```

#### En production

```env
WAVE_ENVIRONMENT=production
WAVE_API_KEY=your_production_api_key
WAVE_API_ENDPOINT=https://api.wave.com/v1/payments
```

### 3. Exécuter la migration

Exécutez la migration pour ajouter les champs de transaction à la table des commandes :

```bash
php artisan migrate
```

Cela ajoute les colonnes suivantes à la table `orders` :
- `transaction_id` : ID unique de la transaction Wave
- `reference` : Référence interne de la commande
- `payment_provider` : Fournisseur de paiement utilisé

## 📱 Flux de Paiement Wave

### Flux Utilisateur

```
1. Client sélectionne "Wave" comme méthode de paiement
   ↓
2. Client entre son numéro de téléphone (ex: +225 07XXXXXXXX)
   ↓
3. Formulaire soumis → Backend traite la demande
   ↓
4. Requête envoyée à Wave API
   ↓
5. Wave initie un USSD/SMS ou notification mobile
   ↓
6. Client confirme le paiement sur son téléphone
   ↓
7. Wave envoie un webhook de confirmation
   ↓
8. Commande marquée comme "payée"
   ↓
9. Notification envoyée au client et au vendeur
```

### Endpoints Utilisés

#### 1. **POST /webhooks/wave/callback**
- Reçoit les confirmations de paiement de Wave
- Met à jour le statut de la commande
- Non authentifié (accessible depuis les serveurs Wave)

#### 2. **GET /webhooks/wave/return**
- Redirection après paiement
- Détermine le message de succès/erreur
- Redirige vers la page client appropriée

#### 3. **GET /webhooks/wave/error**
- Gère les erreurs de paiement
- Affiche le message d'erreur à l'utilisateur

#### 4. **GET /webhooks/wave/status/{transactionId}**
- Vérifier l'état d'une transaction
- Peut être appelé via AJAX

## 🔧 Code Principal

### Service Wave

Le service `WavePaymentService` dans `app/Services/WavePaymentService.php` gère :

- **Traitement des paiements** : `processPayment(array $data)`
- **Vérification du statut** : `checkTransactionStatus(string $id)`
- **Normalisation des numéros** : Formate les numéros de téléphone
- **Validation des données** : Vérifie les champs requis

#### Exemple d'utilisation

```php
use App\Services\WavePaymentService;

$waveService = new WavePaymentService();

// Traiter un paiement
$result = $waveService->processPayment([
    'phone_number' => '+225 07 12 34 56 78',
    'amount' => 5000,
    'currency' => 'XOF',
    'description' => 'Achat de produit Sport+',
    'reference' => 'ORDER-123456',
]);

if ($result['success']) {
    echo 'Transaction ID: ' . $result['transaction_id'];
} else {
    echo 'Erreur: ' . $result['error'];
}
```

### Contrôleur de Paiement

Le `PaymentWebhookController` traite les réponses de Wave :

```php
// Exemple de réponse webhook
POST /webhooks/wave/callback

{
    "transaction_id": "WAVE_TXN_12345",
    "status": "completed",
    "reference": "ORDER-123456",
    "amount": 5000,
    "currency": "XOF"
}
```

## 📊 Configuration Admin

### Ajouter une clé API Wave

1. Connectez-vous en tant qu'administrateur
2. Accédez à `/admin/paiements`
3. Cliquez sur "Ajouter une clé API"
4. Remplissez les champs :
   - **Provider** : `wave`
   - **API Key** : Votre clé API Wave
   - **API Secret** : Votre secret API (optionnel)
   - **Merchant ID** : Votre ID marchand
   - **API Endpoint** : URL de l'API Wave
   - **Actif** : Cochez pour activer

### Données stockées

Les données sont stockées dans la table `payment_settings` :

```php
[
    'provider' => 'wave',
    'api_key' => 'your_key',
    'api_secret' => 'your_secret',
    'merchant_id' => 'your_merchant_id',
    'is_active' => true,
    'metadata' => [
        'api_endpoint' => 'https://api.wave.com/v1/payments'
    ]
]
```

## 📞 Format des Numéros de Téléphone

Le service normalise automatiquement les numéros :

| Format Entrée | Format Normalisé |
|---|---|
| `07 12 34 56 78` | `+225712345678` |
| `0712345678` | `+225712345678` |
| `+225 712345678` | `+225712345678` |
| `712345678` | `+225712345678` |

## ✅ Tests et Débogage

### Logs

Les opérations Wave sont loggées dans `storage/logs/laravel.log` :

```bash
# Voir les logs en temps réel
tail -f storage/logs/laravel.log | grep -i wave
```

### Test en Sandbox

```bash
# Vérifier la configuration
php artisan tinker
> config('services.wave')
```

### Test API

```bash
# Tester la connexion à Wave
curl -X POST https://api.sandbox.wave.com/v1/payments \
  -H "Authorization: Bearer YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"amount": 1000, "currency": "XOF", "phone_number": "+225712345678"}'
```

## 🛡️ Sécurité

### Points Importants

1. **Ne jamais committer les clés API** dans Git
2. **Utiliser des variables d'environnement** uniquement
3. **Activer HTTPS** en production
4. **Valider tous les webhooks** de Wave
5. **Chiffrer les données sensibles** en base de données

### Validation de Webhook

```php
// Dans PaymentWebhookController
if (!$this->validateWaveWebhook($request)) {
    return response()->json(['error' => 'Invalid signature'], 401);
}
```

## 📈 Statuts de Transaction

| Statut Wave | Statut Commande | Description |
|---|---|---|
| `pending` | `en attente` | Paiement en attente de confirmation |
| `success` / `completed` | `payé` | Paiement confirmé |
| `failed` / `error` | `échoué` | Paiement échoué |
| `cancelled` | `annulée` | Paiement annulé par l'utilisateur |

## 🐛 Dépannage

### Erreur : "Wave API Key non configurée"

**Solution** : Vérifiez que `WAVE_API_KEY` est défini dans `.env` et relancez l'application :

```bash
php artisan config:cache
php artisan config:clear
php artisan serve
```

### Erreur : "Timeout de connexion à Wave"

**Solution** : Vérifiez votre connexion Internet et l'URL de l'API :

```bash
curl -I https://api.sandbox.wave.com/v1/payments
```

### Webhook non reçu

**Solution** : 

1. Vérifiez que l'URL webhook est correcte dans Wave Dashboard
2. Vérifiez les logs : `storage/logs/laravel.log`
3. Assurez-vous que le serveur est accessible de l'extérieur
4. En local, utilisez Ngrok pour tunneler vers le serveur

```bash
ngrok http 8000
# Utilisez l'URL Ngrok dans Wave Dashboard
```

### Transaction échouée

**Possible causes** :

- Solde insuffisant sur le portefeuille
- Numéro de téléphone incorrect ou non enregistré
- Limite de transaction dépassée
- Compte suspendu ou non activé

Vérifiez les logs Wave pour plus de détails.

## 📚 Ressources

- [Documentation Wave API](https://developer.wave.com/docs)
- [Guide d'Intégration Wave](https://developer.wave.com/guides/integration)
- [Codes d'Erreur Wave](https://developer.wave.com/errors)
- [Dashboard Wave Merchant](https://merchant.wave.com)

## 📞 Support

Pour toute question :

1. Consultez les logs d'application
2. Vérifiez la documentation Wave
3. Contactez le support Wave : support@wave.com
4. Vérifiez votre configuration dans `/admin/paiements`

---

**Dernière mise à jour** : 20 Mai 2026
