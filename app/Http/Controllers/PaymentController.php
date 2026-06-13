<?php

namespace App\Http\Controllers;

use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function authorizeAdmin()
    {
        if (!auth()->check() || auth()->id() !== 1) {
            abort(403, 'Accès refusé. Vous devez être administrateur.');
        }
    }

    /**
     * Affiche la liste des paramètres de paiement
     */
    public function index()
    {
        $this->authorizeAdmin();

        $paymentSettings = PaymentSetting::all();
        return view('admin.payment-settings', compact('paymentSettings'));
    }

    /**
     * Ajoute une nouvelle clé API
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'provider' => 'required|string|unique:payment_settings',
            'api_key' => 'required|string',
            'api_secret' => 'nullable|string',
            'merchant_id' => 'nullable|string',
            'api_endpoint' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['metadata'] = $request->filled('api_endpoint') ? ['api_endpoint' => $request->input('api_endpoint')] : null;

        PaymentSetting::create($validated);

        return redirect()->route('payment.index')->with('success', 'Clé API ajoutée avec succès.');
    }

    /**
     * Met à jour une clé API existante
     */
    public function update(Request $request, PaymentSetting $paymentSetting)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'api_key' => 'required|string',
            'api_secret' => 'nullable|string',
            'merchant_id' => 'nullable|string',
            'api_endpoint' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $metadata = $paymentSetting->metadata ?? [];
        if ($request->filled('api_endpoint')) {
            $metadata['api_endpoint'] = $request->input('api_endpoint');
        }
        $validated['metadata'] = $metadata ?: null;

        $paymentSetting->update($validated);

        return redirect()->route('payment.index')->with('success', 'Clé API mise à jour avec succès.');
    }

    /**
     * Supprime une clé API
     */
    public function destroy(PaymentSetting $paymentSetting)
    {
        $this->authorizeAdmin();

        $paymentSetting->delete();
        return redirect()->route('payment.index')->with('success', 'Clé API supprimée avec succès.');
    }
}
