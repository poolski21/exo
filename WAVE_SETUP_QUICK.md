# Wave Payment - Checklist de Configuration Rapide ⚡

## ✅ Étapes d'Installation (5-10 minutes)

### 1. Obtenir les Credentials Wave (2 min)
- [ ] Créer un compte sur [Wave Developer Portal](https://developer.wave.com)
- [ ] Accéder aux **API Keys**
- [ ] Copier : **API Key**, **Merchant ID**, **Environment**

### 2. Configurer les Variables d'Environnement (1 min)

```bash
# Fichier: .env
WAVE_ENVIRONMENT=sandbox
WAVE_API_KEY=paste_your_api_key_here
WAVE_API_SECRET=paste_your_secret_here
WAVE_MERCHANT_ID=paste_your_merchant_id_here
WAVE_API_ENDPOINT=https://api.sandbox.wave.com/v1/payments
```

### 3. Exécuter la Migration (2 min)

```bash
php artisan migrate
```

### 4. Tester la Configuration (1 min)

```bash
# Vérifier dans Tinker
php artisan tinker
> config('services.wave')
> (Devrait afficher votre configuration)
```

### 5. Ajouter en Admin Dashboard (optional, 2 min)

- [ ] Aller à `/admin/paiements`
- [ ] Ajouter une nouvelle configuration Wave
- [ ] Remplir les champs (même que .env)
- [ ] Cocher "Actif"
- [ ] Sauvegarder

---

## 📁 Fichiers Créés/Modifiés

```
✅ app/Services/WavePaymentService.php      (créé)
✅ app/Http/Controllers/PaymentWebhookController.php (créé)
✅ app/Models/Order.php                     (modifié)
✅ config/services.php                      (modifié)
✅ .env                                     (modifié)
✅ routes/web.php                           (modifié)
✅ database/migrations/2026_05_20_000000_*  (créé)
✅ WAVE_PAYMENT_CONFIG.md                   (guide complet)
```

---

## 🧪 Test Rapide

### Test 1: Configuration correcte?

```bash
php artisan tinker
> app('App\Services\WavePaymentService')->getConfig()
```

Devrait montrer votre config avec `has_api_key: true`

### Test 2: Validation des données?

```bash
php artisan tinker
> $service = app('App\Services\WavePaymentService')
> $service->validatePaymentData(['phone_number' => '+225712345678', 'amount' => 1000, 'description' => 'Test'])
```

### Test 3: Routes disponibles?

```bash
php artisan route:list | grep -i wave
```

Devrait montrer 4 routes :
- `POST /webhooks/wave/callback`
- `GET /webhooks/wave/return`
- `GET /webhooks/wave/error`
- `GET /webhooks/wave/status/{id}`

---

## 🔐 Sécurité - À Faire Avant Production

- [ ] Changer `WAVE_ENVIRONMENT` à `production`
- [ ] Générer une nouvelle API Key de production
- [ ] Activer HTTPS sur votre serveur
- [ ] Configurer les URLs de webhook en production
- [ ] Sauvegarder vos credentials de manière sécurisée
- [ ] Tester le flux complet une fois

---

## 🎯 URLs à Configurer dans Wave Dashboard

Allez dans Wave Developer Dashboard → API Keys → Configure Webhooks :

```
Callback URL: https://votresite.com/webhooks/wave/callback
Return URL: https://votresite.com/webhooks/wave/return
Error URL: https://votresite.com/webhooks/wave/error
```

Pour le **local testing avec Ngrok** :

```bash
# Terminal 1: Démarrer Ngrok
ngrok http 8000

# Terminal 2: Démarrer Laravel
php artisan serve

# Dans Wave Dashboard, utiliser:
# https://votre-ngrok-url.ngrok.io/webhooks/wave/callback
```

---

## 📱 Test du Flux Utilisateur

1. Connectez-vous comme client sur `/connexion`
2. Allez sur `/paiement`
3. Sélectionnez un produit
4. Choisissez "Wave" comme méthode
5. Entrez un numéro de test: `+225 07 12 34 56 78`
6. Cliquez "Confirmer le paiement"
7. Vérifiez les logs : `tail -f storage/logs/laravel.log`

---

## 🆘 Troubleshooting Rapide

| Problème | Solution |
|---|---|
| "Wave API Key non configurée" | Vérifiez `.env` et relancez avec `php artisan config:clear` |
| "Webhook non reçu" | Utilisez Ngrok en local ou vérifiez votre URL publique |
| "Erreur de connexion à Wave" | Vérifiez l'API Endpoint URL et votre connexion Internet |
| "Numéro invalide" | Format doit être `+225 7XX XXX XXX` ou `07XX XXX XXX` |

---

## 📞 Commandes Utiles

```bash
# Voir la configuration de Wave
php artisan tinker
> config('services.wave')

# Voir les logs de paiement
tail -f storage/logs/laravel.log | grep -i wave

# Lister les routes de paiement
php artisan route:list | grep payment

# Vérifier la migration
php artisan migrate:status

# Réinitialiser les variables de cache
php artisan config:cache
php artisan config:clear
```

---

## ✨ C'est Prêt!

Votre système Wave est configuré! 🎉

**Prochaines étapes:**
1. Tester en sandbox
2. Vérifier les logs
3. Configurer la production
4. Déployer

Consultez [WAVE_PAYMENT_CONFIG.md](WAVE_PAYMENT_CONFIG.md) pour plus de détails.
