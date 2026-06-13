<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class WavePaymentService
{
    private string $apiKey;
    private string $apiSecret;
    private string $merchantId;
    private string $apiEndpoint;
    private string $environment;

    public function __construct()
    {
        $this->apiKey = config('services.wave.api_key');
        $this->apiSecret = config('services.wave.api_secret');
        $this->merchantId = config('services.wave.merchant_id');
        $this->apiEndpoint = config('services.wave.api_endpoint');
        $this->environment = config('services.wave.environment', 'sandbox');

        if (!$this->apiKey) {
            Log::error('Wave API Key non configurée');
            throw new Exception('Wave API Key non configurée');
        }
    }

    /**
     * Traiter un paiement Wave
     *
     * @param array $paymentData Données du paiement
     * @return array Réponse du traitement
     */
    public function processPayment(array $paymentData): array
    {
        // If mock mode is enabled, return a fake successful response for local development
        if (env('WAVE_USE_MOCK', false)) {
            $mockStatus = env('WAVE_MOCK_STATUS', 'completed');
            $mockTransactionId = 'MOCK-' . strtoupper(uniqid());
            $mockReference = $paymentData['reference'] ?? 'MOCK-REF-' . strtoupper(uniqid());

            Log::info('WavePaymentService mock mode active', ['status' => $mockStatus, 'transaction_id' => $mockTransactionId]);

            return [
                'success' => $mockStatus === 'completed' || $mockStatus === 'success',
                'transaction_id' => $mockTransactionId,
                'reference' => $mockReference,
                'status' => $mockStatus === 'completed' ? 'completed' : ($mockStatus === 'pending' ? 'pending' : 'failed'),
            ];
        }

        try {
            $payload = $this->buildPayloadFromData($paymentData);
            
            Log::info('Wave Payment Request', [
                'endpoint' => $this->apiEndpoint,
                'merchant_id' => $this->merchantId,
                'phone_number' => $paymentData['phone_number'] ?? 'N/A',
                'amount' => $paymentData['amount'] ?? 'N/A',
            ]);

            $response = Http::withToken($this->apiKey)
                ->acceptJson()
                ->timeout(30)
                ->post($this->apiEndpoint, $payload);

            // If DNS resolution failed or cannot reach sandbox, try public API host as fallback
            if (!$response->successful()) {
                $statusCode = $response->status();
                $body = $response->body();
                // Log non-success for debugging
                Log::warning('Wave primary endpoint non-success', ['status' => $statusCode, 'body' => $body]);
            }

            Log::info('Wave Payment Response', [
                'status_code' => $response->status(),
                'response' => $response->json(),
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'transaction_id' => $response->json('transaction_id') ?? $response->json('id'),
                    'reference' => $response->json('reference'),
                    'status' => $response->json('status', 'pending'),
                ];
            }

            return [
                'success' => false,
                'error' => $response->json('message', 'Erreur de paiement'),
                'status_code' => $response->status(),
            ];
        } catch (Exception $e) {
            Log::error('Wave Payment Error', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);

            // Si l'erreur concerne la résolution DNS, tenter un hôte alternatif
            $message = $e->getMessage();
            if (stripos($message, 'Could not resolve host') !== false || stripos($message, 'Name or service not known') !== false) {
                try {
                    $alternate = 'https://api.wave.com/v1/payments';
                    Log::info('WavePaymentService trying alternate endpoint', ['alternate' => $alternate]);
                    $response = Http::withToken($this->apiKey)
                        ->acceptJson()
                        ->timeout(30)
                        ->post($alternate, $payload ?? $this->buildPayloadFromData($paymentData));

                    if ($response->successful()) {
                        return [
                            'success' => true,
                            'transaction_id' => $response->json('transaction_id') ?? $response->json('id'),
                            'reference' => $response->json('reference'),
                            'status' => $response->json('status', 'pending'),
                        ];
                    }

                    Log::warning('Alternate Wave endpoint returned non-success', ['status' => $response->status(), 'body' => $response->body()]);
                    return [
                        'success' => false,
                        'error' => $response->json('message', 'Erreur de paiement via endpoint alternatif'),
                    ];
                } catch (Exception $e2) {
                    Log::error('Wave Payment Error on alternate endpoint', [
                        'message' => $e2->getMessage(),
                        'code' => $e2->getCode(),
                    ]);
                    return [
                        'success' => false,
                        'error' => 'Erreur de connexion à Wave (fallback): ' . $e2->getMessage(),
                    ];
                }
            }

            return [
                'success' => false,
                'error' => 'Erreur de connexion à Wave: ' . $message,
            ];
        }
    }

    /**
     * Vérifier le statut d'une transaction
     *
     * @param string $transactionId ID de la transaction
     * @return array Statut de la transaction
     */
    public function checkTransactionStatus(string $transactionId): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->acceptJson()
                ->timeout(30)
                ->get("{$this->apiEndpoint}/{$transactionId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'status' => $response->json('status'),
                    'transaction_id' => $transactionId,
                ];
            }

            return [
                'success' => false,
                'error' => $response->json('message', 'Impossible de récupérer le statut'),
            ];
        } catch (Exception $e) {
            Log::error('Wave Status Check Error', [
                'transaction_id' => $transactionId,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Erreur lors de la vérification du statut',
            ];
        }
    }

    /**
     * Construire le payload de paiement
     *
     * @param array $data Données du paiement
     * @return array Payload formaté
     */
    private function buildPayloadFromData(array $data): array
    {
        return [
            'amount' => round($data['amount'] ?? 0, 2),
            'currency' => $data['currency'] ?? 'XOF',
            'phone_number' => $this->normalizePhoneNumber($data['phone_number'] ?? ''),
            'description' => $data['description'] ?? 'Paiement Sport+',
            'reference' => $data['reference'] ?? 'ORDER-' . time(),
            'merchant_id' => $this->merchantId,
            'callback_url' => $data['callback_url'] ?? route('wave.callback'),
            'return_url' => $data['return_url'] ?? route('wave.return'),
        ];
    }

    /**
     * Normaliser le numéro de téléphone
     *
     * @param string $phoneNumber Numéro de téléphone
     * @return string Numéro normalisé
     */
    private function normalizePhoneNumber(string $phoneNumber): string
    {
        // Supprimer tous les espaces et caractères spéciaux
        $phone = preg_replace('/[^\d+]/', '', $phoneNumber);

        // Si le numéro commence par 0, remplacer par +225 (Côte d'Ivoire)
        if (substr($phone, 0, 1) === '0') {
            $phone = '225' . substr($phone, 1);
        }

        // S'assurer que le numéro a le format international
        if (substr($phone, 0, 1) !== '+') {
            $phone = '+' . $phone;
        }

        return $phone;
    }

    /**
     * Valider les données de paiement
     *
     * @param array $data Données du paiement
     * @return array Résultat de la validation
     */
    public function validatePaymentData(array $data): array
    {
        $errors = [];

        if (empty($data['phone_number'])) {
            $errors[] = 'Numéro de téléphone requis';
        }

        if (empty($data['amount']) || $data['amount'] <= 0) {
            $errors[] = 'Montant invalide';
        }

        if (empty($data['description'])) {
            $errors[] = 'Description requise';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Obtenir les informations de configuration Wave
     *
     * @return array Informations de configuration
     */
    public function getConfig(): array
    {
        return [
            'environment' => $this->environment,
            'merchant_id' => $this->merchantId,
            'api_endpoint' => $this->apiEndpoint,
            'has_api_key' => !empty($this->apiKey),
            'has_api_secret' => !empty($this->apiSecret),
        ];
    }
}
