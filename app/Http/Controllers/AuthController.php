<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Follow;
use App\Models\Message;
use App\Models\Notification;
use App\Models\PaymentSetting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;
use App\Services\WavePaymentService;


class AuthController extends Controller
{
    public function showInscription()
    {
        return view('inscription');
    }

    public function inscription(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'required|string|max:20',
            'ville' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'role' => 'required|in:client,vendeur',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'ville' => $request->ville,
            'adresse' => $request->adresse,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        $success = $this->sendVerificationCode($user);

        return redirect()->route('verification.notice', ['email' => $user->email])
            ->with('success', $success ? 'Un code de vérification a été envoyé à votre email.' : 'Votre compte a été créé, mais l’envoi du code a échoué.');
    }

    public function showVerificationNotice(Request $request)
    {
        $email = $request->query('email') ?? session('email');

        if (!$email) {
            return redirect()->route('inscription')->with('error', 'Aucun email de vérification trouvé.');
        }

        session(['email' => $email]);

        return view('verification_notice', ['email' => $email]);
    }

    public function showVerificationForm(Request $request)
    {
        $email = $request->query('email') ?? session('email');

        if (!$email) {
            return redirect()->route('verification.notice')->with('error', 'Veuillez demander un code de vérification.');
        }

        return view('verification', ['email' => $email]);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->verification_code) {
            return back()->with('error', 'Code de vérification invalide ou expiré.')->withInput();
        }

        if ($user->verification_code !== $request->code) {
            return back()->with('error', 'Code de vérification incorrect.')->withInput();
        }

        $user->update([
            'email_verified_at' => now(),
            'verification_code' => null,
        ]);

        return redirect()->route('connexion')->with('success', 'Votre adresse email a été vérifiée. Vous pouvez maintenant vous connecter.');
    }

    public function resendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->email_verified_at) {
            return redirect()->route('connexion')->with('success', 'Votre adresse email est déjà vérifiée.');
        }

        $success = $this->sendVerificationCode($user);

        return back()->with('success', $success ? 'Un nouveau code a été envoyé.' : 'Impossible de renvoyer le code pour le moment.');
    }

    private function generateVerificationCode(): string
    {
        return (string) random_int(100000, 999999);
    }

    private function sendVerificationCode(User $user): bool
    {
        $code = $this->generateVerificationCode();
        $user->verification_code = $code;
        $user->save();

        try {
            Mail::to($user->email)->send(new VerificationCodeMail($code));
            return true;
        } catch (\Exception $e) {
            Log::error('Erreur envoi email de vérification', [
                'email' => $user->email,
                'exception' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function showConnexion()
    {
        return view('connexion');
    }

    public function connexion(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();
            return redirect()->intended($user->role === 'vendeur' ? route('vendeur') : route('client'));
        }

        return back()->withErrors([
            'email' => 'Mauvaise information, essayez à nouveau.',
        ])->onlyInput('email');
    }

    public function showShop()
    {
        $products = Product::with('vendor')->get();

        return view('welcome', ['products' => $products]);
    }

    public function showMain()
    {
        return view('main');
    }

    public function main(Request $request)
    {
        return redirect()->route('main')->with('success', 'Votre message a bien été reçu.');
    }

    public function acheter(Request $request)
    {
        $rules = [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:wave,orange,usa',
        ];

        if (in_array($request->payment_method, ['wave', 'orange'], true)) {
            $rules['phone_number'] = 'required|string|max:20';
        } else {
            $rules['card_name'] = 'required|string|max:255';
            $rules['card_number'] = 'required|string|min:12|max:19';
            $rules['expiry'] = 'required|string|max:7';
            $rules['cvc'] = 'required|string|min:3|max:4';
        }

        $request->validate($rules);

        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour finaliser votre paiement.');
        }

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity;
        $total = $product->price * $quantity;

        $providerName = [
            'wave' => 'Wave',
            'orange' => 'Orange Money',
            'usa' => 'Carte bancaire / USA',
        ][$request->payment_method] ?? 'Non défini';

        $setting = $this->getPaymentSetting($request->payment_method);
        if (!$setting) {
            return back()->with('error', "La configuration de paiement pour {$providerName} n'est pas disponible.");
        }

        $paymentResult = $this->processPayment($request->payment_method, $request, $total, $product, $setting);
        if (!$paymentResult['success']) {
            return back()->with('error', "Paiement {$providerName} échoué. " . ($paymentResult['message'] ?? 'Veuillez réessayer.'));
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $quantity,
            'total' => $total,
            'payment_method' => $providerName,
            'status' => $paymentResult['status'] ?? 'payé',
            'transaction_id' => $paymentResult['transaction_id'] ?? null,
            'reference' => $paymentResult['reference'] ?? null,
            'payment_provider' => $request->payment_method,
        ]);

        // Créer une notification pour le vendeur
        Notification::create([
            'user_id' => $product->vendor_id,
            'type' => 'new_order',
            'title' => 'Nouvelle commande',
            'message' => 'Vous avez reçu une nouvelle commande pour "' . $product->title . '" de ' . Auth::user()->prenom . ' ' . Auth::user()->nom . '.',
            'data' => ['order_id' => $order->id],
        ]);

        $message = "Commande initiée pour {$quantity} × {$product->title} via {$providerName}.";
        if ($request->payment_method === 'wave' && ($paymentResult['status'] ?? '') === 'en attente') {
            $message = "Paiement Wave initié. Vérifiez votre téléphone et suivez les instructions de Wave pour finaliser le paiement.";
        }

        return back()->with('success', $message);
    }

    private function getPaymentSetting(string $provider): ?PaymentSetting
    {
        $setting = PaymentSetting::where('provider', $provider)
            ->where('is_active', true)
            ->first();

        if ($setting) {
            return $setting;
        }

        $config = config("services.{$provider}", []);
        if (empty($config['api_key']) || empty($config['merchant_id'])) {
            return null;
        }

        return new PaymentSetting([
            'provider' => $provider,
            'api_key' => $config['api_key'],
            'api_secret' => $config['api_secret'] ?? null,
            'merchant_id' => $config['merchant_id'],
            'metadata' => [
                'api_endpoint' => $config['api_endpoint'] ?? null,
            ],
            'is_active' => true,
        ]);
    }

    private function processPayment(string $method, Request $request, float $total, Product $product, PaymentSetting $setting): array
    {
        if (in_array($method, ['wave', 'orange'], true)) {
            return $this->processMobilePayment($method, $request, $total, $product, $setting);
        }

        if ($method === 'usa') {
            return [
                'success' => $this->simulateCardPayment($request),
                'status' => 'payé',
                'transaction_id' => null,
                'reference' => null,
            ];
        }

        return [
            'success' => false,
            'message' => 'Méthode de paiement inconnue.',
        ];
    }

    private function simulateCardPayment(Request $request): bool
    {
        return !empty($request->card_number) && !empty($request->card_name);
    }

    private function processMobilePayment(string $method, Request $request, float $total, Product $product, PaymentSetting $setting): array
    {
        if (empty($request->phone_number)) {
            return [
                'success' => false,
                'message' => 'Le numéro de téléphone est requis.',
            ];
        }

        $reference = $this->generatePaymentReference();
        $endpoint = data_get($setting->metadata, 'api_endpoint') ?: $this->getDefaultMobileEndpoint($method);
        if (!$endpoint) {
            Log::error('Aucun endpoint API de paiement défini pour ' . $method);
            return [
                'success' => false,
                'message' => 'Endpoint de paiement introuvable.',
            ];
        }

        $payload = [
            'amount' => round($total, 2),
            'currency' => 'XOF',
            'phone_number' => $request->phone_number,
            'description' => 'Achat de ' . $product->title . ' sur Sport+',
            'merchant_id' => $setting->merchant_id,
            'reference' => $reference,
            'callback_url' => route('wave.callback'),
            'return_url' => route('wave.return'),
        ];

        if ($method === 'wave') {
            $waveService = new WavePaymentService();
            $response = $waveService->processPayment($payload);
        } else {
            $response = Http::withToken($setting->api_key)
                ->acceptJson()
                ->timeout(30)
                ->post($endpoint, $payload);

            $response = [
                'success' => $response->successful(),
                'status' => $response->json('status', $response->successful() ? 'pending' : 'failed'),
                'transaction_id' => $response->json('transaction_id') ?? $response->json('id'),
                'reference' => $response->json('reference') ?? $reference,
                'error' => $response->json('message', 'Erreur de paiement'),
            ];
        }

        if (!$response['success']) {
            return [
                'success' => false,
                'message' => $response['error'] ?? 'Erreur de paiement.',
            ];
        }

        $status = $response['status'] ?? 'en attente';
        $finalStatus = in_array($status, ['success', 'completed'], true) ? 'payé' : 'en attente';

        return [
            'success' => true,
            'status' => $finalStatus,
            'transaction_id' => $response['transaction_id'] ?? null,
            'reference' => $response['reference'] ?? $reference,
        ];
    }

    private function generatePaymentReference(): string
    {
        return 'ORDER-' . strtoupper(uniqid());
    }

    private function getDefaultMobileEndpoint(string $method): ?string
    {
        return match ($method) {
            'wave' => 'https://api.wave.com/v1/payments',
            'orange' => 'https://api.orange.com/v1/payments',
            default => null,
        };
    }

    public function showProfil(Request $request)
{
    if (!Auth::check()) {
        return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour accéder à votre profil.');
    }

    $user = Auth::user();

    if ($user->role === 'vendeur') {
        return redirect()->route('vendeur');
    }

    // Pour les clients : récupérer les produits et les commandes avec filtres
    $query = Product::with('vendor');

    if ($request->filled('category') && $request->category !== 'all') {
        $query->where('category', $request->category);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($request->filled('sort')) {
        if ($request->sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($request->sort === 'recent') {
            $query->orderBy('created_at', 'desc');
        }
    } else {
        $query->orderBy('created_at', 'desc');
    }

    $products = $query->get();
    $categories = Product::select('category')->distinct()->whereNotNull('category')->get();
    $orders = $user->orders()->with('product.vendor')->get();

    return view('client', [
        'user' => $user,
        'products' => $products,
        'orders' => $orders,
        'categories' => $categories,
    ]);
}
    public function showClient(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'client') {
            return redirect()->route('connexion')->with('error', 'Accès réservé aux clients.');
        }

        $user = Auth::user();
        $query = Product::with('vendor');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort === 'recent') {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();
        $categories = Product::select('category')->distinct()->whereNotNull('category')->get();
        $orders = $user->orders()->with('product.vendor')->get();

        return view('client', [
            'user' => $user,
            'products' => $products,
            'orders' => $orders,
            'categories' => $categories,
        ]);
    }

    public function refreshClientProducts(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'client') {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $query = Product::with('vendor');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort === 'recent') {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();
        $html = view('partials.client_products', ['products' => $products, 'user' => Auth::user()])->render();

        return response()->json(['html' => $html]);
    }

    public function showVendeur()
    {
        if (!Auth::check() || Auth::user()->role !== 'vendeur') {
            return redirect()->route('connexion')->with('error', 'Accès réservé aux vendeurs.');
        }

        $user = Auth::user();
        $products = $user->products()->with('orders.user')->get();
        $orders = Order::whereHas('product', function ($query) use ($user) {
            $query->where('vendor_id', $user->id);
        })->with('product', 'user')->get();

        // Récupérer les clients uniques qui ont passé commande
        $clients = User::whereHas('orders.product', function ($query) use ($user) {
            $query->where('vendor_id', $user->id);
        })->with(['orders' => function ($query) use ($user) {
            $query->whereHas('product', function ($subQuery) use ($user) {
                $subQuery->where('vendor_id', $user->id);
            });
        }])->distinct()->get();

        $totalMois = Order::whereHas('product', function ($query) use ($user) {
            $query->where('vendor_id', $user->id);
        })->where('vendor_status', 'accepted')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $acceptedOrdersCount = $orders->where('vendor_status', 'accepted')->count();
        $pendingOrdersCount = $orders->where('vendor_status', 'pending')->count();
        $rejectedOrdersCount = $orders->where('vendor_status', 'rejected')->count();

        return view('vendeur', [
            'user' => $user,
            'products' => $products,
            'orders' => $orders,
            'clients' => $clients,
            'totalMois' => $totalMois,
            'acceptedOrdersCount' => $acceptedOrdersCount,
            'pendingOrdersCount' => $pendingOrdersCount,
            'rejectedOrdersCount' => $rejectedOrdersCount,
        ]);
    }

    public function updateProfilePhoto(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter.');
        }

        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_photo')) {
            // Créer le dossier de stockage si nécessaire
            if (!file_exists(public_path('storage/profile_photos'))) {
                mkdir(public_path('storage/profile_photos'), 0755, true);
            }

            // Supprimer l'ancienne photo si elle existe
            if ($user->profile_photo && file_exists(public_path('storage/profile_photos/' . $user->profile_photo))) {
                unlink(public_path('storage/profile_photos/' . $user->profile_photo));
            }

            // Générer un nom unique pour la nouvelle photo
            $fileName = time() . '_' . $user->id . '.' . $request->profile_photo->extension();

            // Déplacer le fichier vers le dossier de stockage
            $request->profile_photo->move(public_path('storage/profile_photos'), $fileName);

            // Mettre à jour la base de données
            $user->update(['profile_photo' => $fileName]);
        }

        return back()->with('success', 'Photo de profil mise à jour avec succès.');
    }

    public function publishProduct(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'vendeur') {
            return redirect()->route('connexion')->with('error', 'Accès réservé aux vendeurs.');
        }

        // Log pour déboguer
        \Log::info('Tentative de publication de produit', [
            'user_id' => Auth::id(),
            'request_data' => $request->all(),
            'has_file' => $request->hasFile('image')
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $uploadPath = public_path('storage/product_images');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $fileName = time() . '_' . Auth::id() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move($uploadPath, $fileName);
            $imagePath = $fileName;
            Log::info('Image uploadée', ['filename' => $fileName]);
        }

        $product = Product::create([
            'vendor_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'vendor_phone' => Auth::user()->vendor_phone ?? Auth::user()->telephone,
        ]);

        Log::info('Produit créé', [
            'product_id' => $product->id,
            'vendor_phone' => Auth::user()->vendor_phone ?? Auth::user()->telephone,
        ]);

        return redirect()->route('vendeur')->with('success', 'Produit publié avec succès.');
    }

    public function acceptOrder($orderId)
    {
        if (!Auth::check() || Auth::user()->role !== 'vendeur') {
            return redirect()->route('connexion')->with('error', 'Accès réservé aux vendeurs.');
        }

        $order = Order::findOrFail($orderId);
        $product = $order->product;

        if ($product->vendor_id !== Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas gérer cette commande.');
        }

        $order->update(['vendor_status' => 'accepted']);

        // Créer une notification pour le client
        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order_accepted',
            'title' => 'Commande acceptée',
            'message' => 'Votre commande pour "' . $order->product->title . '" a été acceptée par le vendeur.',
            'data' => ['order_id' => $order->id],
        ]);

        return back()->with('success', 'Commande acceptée.');
    }

    public function rejectOrder($orderId)
    {
        if (!Auth::check() || Auth::user()->role !== 'vendeur') {
            return redirect()->route('connexion')->with('error', 'Accès réservé aux vendeurs.');
        }

        $order = Order::findOrFail($orderId);
        $product = $order->product;

        if ($product->vendor_id !== Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas gérer cette commande.');
        }

        $order->update(['vendor_status' => 'rejected']);

        // Créer une notification pour le client
        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order_rejected',
            'title' => 'Commande rejetée',
            'message' => 'Votre commande pour "' . $order->product->title . '" a été rejetée par le vendeur.',
            'data' => ['order_id' => $order->id],
        ]);

        return back()->with('success', 'Commande refusée.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil');
    }

    public function followVendor(Request $request, User $vendor)
    {
        \Log::info('followVendor called', [
            'user_id' => Auth::id(),
            'vendor_id' => $vendor->id,
            'user_role' => Auth::user()->role ?? 'null',
            'vendor_role' => $vendor->role,
        ]);

        if (!Auth::check() || Auth::user()->role !== 'client') {
            \Log::info('Access denied: not a client');
            return redirect()->route('connexion')->with('error', 'Accès réservé aux clients.');
        }

        if ($vendor->role !== 'vendeur') {
            \Log::info('Invalid vendor role');
            return back()->with('error', 'Utilisateur invalide.');
        }

        $user = Auth::user();

        if ($user->id === $vendor->id) {
            \Log::info('Cannot follow self');
            return back()->with('error', 'Vous ne pouvez pas vous suivre vous-même.');
        }

        if ($user->isFollowing($vendor)) {
            \Log::info('Already following');
            return back()->with('error', 'Vous suivez déjà ce vendeur.');
        }

        \Log::info('Creating follow record');
        Follow::create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->id,
        ]);

        // Créer une notification pour le vendeur
        Notification::create([
            'user_id' => $vendor->id,
            'type' => 'new_follower',
            'title' => 'Nouveau follower',
            'message' => $user->prenom . ' ' . $user->nom . ' vous suit maintenant.',
            'data' => ['follower_id' => $user->id],
        ]);

        \Log::info('Follow record created successfully');
        return back()->with('success', 'Vous suivez maintenant ' . $vendor->prenom . ' ' . $vendor->nom . ' !');
    }

    public function unfollowVendor(Request $request, User $vendor)
    {
        if (!Auth::check() || Auth::user()->role !== 'client') {
            return redirect()->route('connexion')->with('error', 'Accès réservé aux clients.');
        }

        $user = Auth::user();

        $follow = Follow::where('user_id', $user->id)
                        ->where('vendor_id', $vendor->id)
                        ->first();

        if (!$follow) {
            return back()->with('error', 'Vous ne suivez pas ce vendeur.');
        }

        $follow->delete();

        return back()->with('success', 'Vous ne suivez plus ' . $vendor->prenom . ' ' . $vendor->nom . '.');
    }

    public function showMessages(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour accéder à vos messages.');
        }

        $user = Auth::user();
        $messages = $user->receivedMessages()
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('messages', [
            'user' => $user,
            'messages' => $messages,
        ]);
    }

    public function showNotifications(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour accéder à vos notifications.');
        }

        $user = Auth::user();
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications', [
            'user' => $user,
            'notifications' => $notifications,
        ]);
    }

    public function sendMessage(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour envoyer un message.');
        }

        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|max:1000',
        ]);

        $receiver = User::findOrFail($request->receiver_id);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject' => $request->subject,
            'content' => $request->content,
        ]);

        // Créer une notification pour le destinataire
        Notification::create([
            'user_id' => $request->receiver_id,
            'type' => 'new_message',
            'title' => 'Nouveau message',
            'message' => 'Vous avez reçu un nouveau message de ' . Auth::user()->prenom . ' ' . Auth::user()->nom,
            'data' => ['sender_id' => Auth::id()],
        ]);

        return back()->with('success', 'Message envoyé avec succès.');
    }

    public function getConversationMessages($userId)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Non autorisé'], 401);
        }

        $messages = Message::where(function($query) use ($userId) {
            $query->where('sender_id', Auth::id())
                  ->where('receiver_id', $userId);
        })->orWhere(function($query) use ($userId) {
            $query->where('sender_id', $userId)
                  ->where('receiver_id', Auth::id());
        })->with(['sender', 'receiver'])
          ->orderBy('created_at', 'asc')
          ->get();

        // Marquer les messages comme lus
        Message::where('sender_id', $userId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'messages' => $messages->map(function($message) {
                return [
                    'id' => $message->id,
                    'content' => $message->content,
                    'is_sent' => $message->sender_id === Auth::id(),
                    'created_at' => $message->created_at->format('H:i'),
                    'date' => $message->created_at->format('d/m/Y'),
                    'sender' => [
                        'id' => $message->sender->id,
                        'name' => $message->sender->prenom . ' ' . $message->sender->nom,
                        'initials' => substr($message->sender->prenom, 0, 1) . substr($message->sender->nom, 0, 1)
                    ]
                ];
            })
        ]);
    }

    public function markMessageAsRead($messageId)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion');
        }

        $message = Message::where('receiver_id', Auth::id())
            ->findOrFail($messageId);

        $message->markAsRead();

        return back();
    }

    public function markNotificationAsRead($notificationId)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion');
        }

        $notification = Auth::user()->notifications()
            ->findOrFail($notificationId);

        $notification->markAsRead();

        return back();
    }

    public function updateProfileVendor(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'vendeur') {
            return back()->with('error', 'Seuls les vendeurs peuvent accéder à cette fonction.');
        }

        $request->validate([
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'vendor_phone' => 'required|string|max:20',
            'whatsapp_phone' => 'nullable|string|max:20',
            'ville' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->update([
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'vendor_phone' => $request->vendor_phone,
            'whatsapp_phone' => $request->whatsapp_phone,
            'ville' => $request->ville,
        ]);

        Log::info('Profil vendeur mis à jour', [
            'user_id' => $user->id,
            'vendor_phone' => $request->vendor_phone,
        ]);

        return back()->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    public function updateLocation(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter.');
        }

        $request->validate([
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->update([
            'adresse' => $request->adresse,
            'ville' => $request->ville,
        ]);

        Log::info('Localisation mise à jour', ['user_id' => $user->id]);

        return back()->with('success', 'Localisation mise à jour avec succès.');
    }

    public function markAllNotificationsAsRead()
    {
        if (!Auth::check()) {
            return redirect()->route('connexion');
        }

        Auth::user()->unreadNotifications()->update(['is_read' => true]);

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}



