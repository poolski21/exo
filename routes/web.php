<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\TrackingController;



// Routes publiques
Route::get('/', [AuthController::class, 'showShop'])->name('accueil');

Route::get('/inscription', [AuthController::class, 'showInscription'])->name('inscription');
Route::post('/inscription', [AuthController::class, 'inscription'])->name('inscription.post');

Route::get('/verification/notice', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
Route::get('/verification', [AuthController::class, 'showVerificationForm'])->name('verification.form');
Route::post('/verification', [AuthController::class, 'verifyCode'])->name('verification.post');
Route::post('/verification/resend', [AuthController::class, 'resendVerificationCode'])->name('verification.resend');

// Route vers la page de connection
Route::get('/connexion', [AuthController::class, 'showConnexion'])->name('connexion');
Route::post('/connexion', [AuthController::class, 'connexion'])->name('connexion.post');
Route::get('/login', [AuthController::class, 'showConnexion'])->name('login');

Route::middleware('auth')->group(function () {
    // Routes client/vendeur protégées
    Route::get('/main', [AuthController::class, 'showMain'])->name('main');
    Route::post('/main', [AuthController::class, 'main'])->name('main.post');

    Route::post('/acheter', [AuthController::class, 'acheter'])->name('acheter');

    Route::get('/article', [AuthController::class, 'showArticle'])->name('article');
    Route::post('/article', [AuthController::class, 'article'])->name('article.post');

    Route::get('/paiement', [AuthController::class, 'showPaiement'])->name('paiement');
    Route::post('/paiement', [AuthController::class, 'paiement'])->name('paiement.post');

    Route::get('/historique', [AuthController::class, 'showHistorique'])->name('historique');
    Route::post('/historique', [AuthController::class, 'historique'])->name('historique.post');

    // Note: tracking page is public; moved outside auth group

    // Profil et espace utilisateur
    Route::get('/profil', [AuthController::class, 'showProfil'])->name('profil');
    Route::get('/client', [AuthController::class, 'showClient'])->name('client');
    Route::get('/client/refresh-products', [AuthController::class, 'refreshClientProducts'])->name('client.refresh.products');
    Route::get('/vendeur', [AuthController::class, 'showVendeur'])->name('vendeur');

    Route::post('/profil/photo', [AuthController::class, 'updateProfilePhoto'])->name('profil.photo');
    Route::post('/profil/localisation', [AuthController::class, 'updateLocation'])->name('profil.location');
    Route::post('/profil/vendeur', [AuthController::class, 'updateProfileVendor'])->name('profil.vendor');
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes vendeur
    Route::post('/vendeur/produits', [AuthController::class, 'publishProduct'])->name('vendeur.produit');
    Route::post('/vendeur/commande/{id}/accepter', [AuthController::class, 'acceptOrder'])->name('vendeur.accepter');
    Route::post('/vendeur/commande/{id}/refuser', [AuthController::class, 'rejectOrder'])->name('vendeur.refuser');

    // Routes d'abonnement
    Route::post('/follow/{vendor}', [AuthController::class, 'followVendor'])->name('follow.vendor');
    Route::delete('/unfollow/{vendor}', [AuthController::class, 'unfollowVendor'])->name('unfollow.vendor');

    // Routes messages et notifications
    Route::get('/messages', [AuthController::class, 'showMessages'])->name('messages');
    Route::get('/messages/conversation/{userId}', [AuthController::class, 'getConversationMessages'])->name('messages.conversation');
    Route::get('/notifications', [AuthController::class, 'showNotifications'])->name('notifications');
    Route::post('/messages/send', [AuthController::class, 'sendMessage'])->name('messages.send');
    Route::post('/messages/{id}/read', [AuthController::class, 'markMessageAsRead'])->name('messages.read');
    Route::post('/notifications/{id}/read', [AuthController::class, 'markNotificationAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [AuthController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');

    // Routes d'administration des paiements (auth seulement)
    Route::prefix('admin')->group(function () {
        Route::get('/paiements', [PaymentController::class, 'index'])->name('payment.index');
        Route::post('/paiements', [PaymentController::class, 'store'])->name('payment.store');
        Route::put('/paiements/{paymentSetting}', [PaymentController::class, 'update'])->name('payment.update');
        Route::delete('/paiements/{paymentSetting}', [PaymentController::class, 'destroy'])->name('payment.destroy');
        
        // Admin tracking management
        Route::get('/trackings', [\App\Http\Controllers\Admin\TrackingAdminController::class, 'index'])->name('admin.trackings.index');
        Route::get('/trackings/{tracking}/edit', [\App\Http\Controllers\Admin\TrackingAdminController::class, 'edit'])->name('admin.trackings.edit');
        Route::put('/trackings/{tracking}', [\App\Http\Controllers\Admin\TrackingAdminController::class, 'update'])->name('admin.trackings.update');
        Route::delete('/trackings/{tracking}', [\App\Http\Controllers\Admin\TrackingAdminController::class, 'destroy'])->name('admin.trackings.destroy');
    });
});

// Public tracking page (clients can search by reference or transaction id)
Route::get('/suivi', [TrackingController::class, 'show'])->name('suivi');

// Internal JSON API for tracking
Route::get('/api/suivi', [TrackingController::class, 'apiShow'])->name('api.suivi');
Route::middleware('auth')->post('/api/admin/orders/{order}/tracking', [TrackingController::class, 'apiStore'])->name('api.admin.order.tracking');

// Admin/vendor: add a tracking update to an order (protected by auth middleware)
Route::middleware('auth')->post('/admin/orders/{order}/tracking', [TrackingController::class, 'store'])->name('admin.order.tracking');

// Routes publiques pour les webhooks de paiement (sans authentification)
// Ces routes doivent être accessibles depuis les serveurs de Wave
Route::prefix('webhooks')->group(function () {
    Route::post('/wave/callback', [PaymentWebhookController::class, 'waveCallback'])->name('wave.callback');
    Route::get('/wave/return', [PaymentWebhookController::class, 'waveReturn'])->name('wave.return');
    Route::get('/wave/error', [PaymentWebhookController::class, 'waveError'])->name('wave.error');
    Route::get('/wave/status/{transactionId}', [PaymentWebhookController::class, 'checkWaveStatus'])->name('wave.status');
});
