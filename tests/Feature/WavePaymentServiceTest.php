<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\WavePaymentService;

class WavePaymentServiceTest extends TestCase
{
    public function test_mock_mode_returns_successful_response()
    {
        config(['services.wave.api_key' => 'DUMMY']);
        putenv('WAVE_USE_MOCK=true');
        putenv('WAVE_MOCK_STATUS=completed');

        $service = new WavePaymentService();

        $payload = [
            'amount' => 1000,
            'currency' => 'XOF',
            'phone_number' => '+2250700000000',
            'description' => 'Test paiement mock',
            'reference' => 'UNIT-TEST-1',
        ];

        $result = $service->processPayment($payload);

        $this->assertIsArray($result);
        $this->assertTrue($result['success']);
        $this->assertEquals('completed', $result['status']);
        $this->assertNotEmpty($result['transaction_id']);
    }

    public function test_mock_mode_pending_response()
    {
        config(['services.wave.api_key' => 'DUMMY']);
        putenv('WAVE_USE_MOCK=true');
        putenv('WAVE_MOCK_STATUS=pending');

        $service = new WavePaymentService();

        $payload = [
            'amount' => 500,
            'reference' => 'UNIT-TEST-2',
        ];

        $result = $service->processPayment($payload);

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
        $this->assertEquals('pending', $result['status']);
    }
}
