<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    /**
     * Gérer les webhooks Wave Payment
     */
    public function waveCallback(Request $request)
    {
        Log::info('Wave Webhook Callback Reçu', $request->all());

        try {
            $transactionId = $request->input('transaction_id');
            $status = $request->input('status');
            $reference = $request->input('reference');

            if (!$transactionId) {
                Log::error('Webhook Wave: Transaction ID manquant');
                return response()->json(['error' => 'Transaction ID missing'], 400);
            }

            // Trouver la commande correspondante
            $order = Order::where('reference', $reference)->first();

            if (!$order) {
                Log::warning('Wave Callback: Commande non trouvée', ['reference' => $reference]);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Mettre à jour le statut de la commande basé sur la réponse Wave
            switch ($status) {
                case 'completed':
                case 'success':
                    $order->update([
                        'status' => 'payé',
                        'transaction_id' => $transactionId,
                    ]);
                    Log::info('Paiement Wave confirmé', ['order_id' => $order->id, 'transaction_id' => $transactionId]);
                    break;

                case 'failed':
                case 'error':
                    $order->update([
                        'status' => 'échoué',
                        'transaction_id' => $transactionId,
                    ]);
                    Log::warning('Paiement Wave échoué', ['order_id' => $order->id]);
                    break;

                case 'pending':
                    $order->update([
                        'status' => 'en attente',
                        'transaction_id' => $transactionId,
                    ]);
                    break;
            }

            return response()->json(['message' => 'Webhook processed successfully'], 200);
        } catch (\Exception $e) {
            Log::error('Erreur traitement Wave webhook', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Page de retour après paiement Wave (redirect depuis Wave)
     */
    public function waveReturn(Request $request)
    {
        Log::info('Wave Return URL visitée', [
            'transaction_id' => $request->input('transaction_id'),
            'status' => $request->input('status'),
        ]);

        $transactionId = $request->input('transaction_id');
        $status = $request->input('status');

        if ($status === 'success' || $status === 'completed') {
            return redirect()->route('client')->with('success', 'Paiement Wave confirmé avec succès!');
        } else {
            return redirect()->route('paiement')->with('error', 'Paiement Wave échoué ou annulé.');
        }
    }

    /**
     * Vérifier le statut d'une transaction Wave
     */
    public function checkWaveStatus($transactionId)
    {
        // Cette méthode peut être appelée via AJAX pour vérifier le statut
        try {
            $order = Order::where('transaction_id', $transactionId)->first();

            if (!$order) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            return response()->json([
                'status' => $order->status,
                'transaction_id' => $transactionId,
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur vérification statut Wave', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Error checking status'], 500);
        }
    }

    /**
     * Gérer les erreurs de paiement Wave
     */
    public function waveError(Request $request)
    {
        Log::warning('Wave Payment Error', [
            'error_code' => $request->input('error_code'),
            'error_message' => $request->input('error_message'),
            'transaction_id' => $request->input('transaction_id'),
        ]);

        return redirect()->route('paiement')->with('error', 
            'Erreur Wave: ' . ($request->input('error_message') ?? 'Paiement non complété')
        );
    }
}
