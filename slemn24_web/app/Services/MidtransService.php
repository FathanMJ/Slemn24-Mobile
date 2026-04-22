<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    private $serverKey;
    private $clientKey;
    private $isProduction;
    private $baseUrl;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->clientKey = config('midtrans.client_key');
        $this->isProduction = config('midtrans.is_production', false);
        $this->baseUrl = $this->isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
        
        // Log configuration status (without exposing actual keys)
        Log::info('MidtransService initialized', [
            'has_server_key' => !empty($this->serverKey),
            'has_client_key' => !empty($this->clientKey),
            'is_production' => $this->isProduction,
            'base_url' => $this->baseUrl,
            'server_key_length' => $this->serverKey ? strlen($this->serverKey) : 0,
        ]);
        
        if (empty($this->serverKey)) {
            Log::warning('Midtrans server key is empty. Check .env file for MIDTRANS_SERVER_KEY');
        }
    }

    /**
     * Create Snap token for payment
     */
    public function createSnapToken($orderData)
    {
        try {
            // Validate server key
            if (empty($this->serverKey)) {
                Log::error('Midtrans: Server key is empty');
                throw new \Exception('Midtrans server key tidak dikonfigurasi. Pastikan MIDTRANS_SERVER_KEY ada di .env');
            }

            // Midtrans Snap API endpoint: /snap/v1/transactions
            $url = $this->baseUrl . '/snap/v1/transactions';
            $authHeader = 'Basic ' . base64_encode($this->serverKey . ':');
            
            // Validate payload structure before sending
            if (!isset($orderData['transaction_details']) || !isset($orderData['item_details'])) {
                Log::error('Midtrans: Invalid payload structure', [
                    'has_transaction_details' => isset($orderData['transaction_details']),
                    'has_item_details' => isset($orderData['item_details']),
                ]);
                throw new \Exception('Payload Midtrans tidak valid: transaction_details atau item_details tidak ditemukan');
            }
            
            // Validate item_details
            $itemDetails = $orderData['item_details'] ?? [];
            $calculatedTotal = 0;
            foreach ($itemDetails as $index => $item) {
                if (!isset($item['id']) || !isset($item['price']) || !isset($item['quantity']) || !isset($item['name'])) {
                    Log::error('Midtrans: Invalid item_details', [
                        'item_index' => $index,
                        'item' => $item,
                    ]);
                    throw new \Exception("Item details tidak valid pada index $index: field id, price, quantity, atau name tidak ditemukan");
                }
                
                // Ensure price and quantity are valid
                $price = (int) $item['price'];
                $quantity = (int) $item['quantity'];
                
                if ($price < 0 && $item['id'] !== 'DISKON') {
                    Log::warning('Midtrans: Negative price for non-discount item', ['item' => $item]);
                }
                
                if ($quantity <= 0) {
                    Log::error('Midtrans: Invalid quantity', ['item' => $item]);
                    throw new \Exception("Quantity tidak valid pada item {$item['id']}: $quantity");
                }
                
                $calculatedTotal += $price * $quantity;
            }
            
            // Validate gross_amount matches calculated total
            $grossAmount = (int) ($orderData['transaction_details']['gross_amount'] ?? 0);
            if (abs($grossAmount - $calculatedTotal) > 1) {
                Log::error('Midtrans: Gross amount mismatch', [
                    'gross_amount' => $grossAmount,
                    'calculated_total' => $calculatedTotal,
                    'difference' => abs($grossAmount - $calculatedTotal),
                ]);
                // Fix gross_amount to match calculated total
                $orderData['transaction_details']['gross_amount'] = (int) round($calculatedTotal);
                Log::warning('Midtrans: Fixed gross_amount', [
                    'old' => $grossAmount,
                    'new' => $orderData['transaction_details']['gross_amount'],
                ]);
            }
            
            // Log payload structure (without sensitive data)
            Log::info('Midtrans: Creating snap token', [
                'url' => $url,
                'base_url' => $this->baseUrl,
                'is_production' => $this->isProduction,
                'server_key_length' => strlen($this->serverKey),
                'has_server_key' => !empty($this->serverKey),
                'payload_structure' => [
                    'order_id' => $orderData['transaction_details']['order_id'] ?? null,
                    'gross_amount' => $orderData['transaction_details']['gross_amount'] ?? null,
                    'calculated_total' => $calculatedTotal,
                    'item_count' => count($itemDetails),
                    'item_details' => array_map(function($item) {
                        return [
                            'id' => $item['id'],
                            'name' => substr($item['name'], 0, 30),
                            'price' => $item['price'],
                            'quantity' => $item['quantity'],
                            'subtotal' => ($item['price'] ?? 0) * ($item['quantity'] ?? 0),
                        ];
                    }, $itemDetails),
                ],
            ]);

            // Log full payload for debugging (mask sensitive data)
            $debugPayload = $orderData;
            if (isset($debugPayload['customer_details']['email'])) {
                $email = $debugPayload['customer_details']['email'];
                $debugPayload['customer_details']['email'] = substr($email, 0, 5) . '***@***' . substr($email, -5);
            }
            if (isset($debugPayload['customer_details']['phone'])) {
                $phone = $debugPayload['customer_details']['phone'];
                $debugPayload['customer_details']['phone'] = substr($phone, 0, 3) . '****' . substr($phone, -3);
            }
            
            Log::info('Midtrans: Sending payload', [
                'payload_size' => strlen(json_encode($orderData)),
                'transaction_details' => $orderData['transaction_details'] ?? null,
                'item_details_count' => count($orderData['item_details'] ?? []),
                'has_customer_details' => isset($orderData['customer_details']),
                'enabled_payments' => $orderData['enabled_payments'] ?? null,
            ]);

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => $authHeader,
            ])->timeout(30)->post($url, $orderData);

            $responseBody = $response->body();
            Log::info('Midtrans: Response received', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body_preview' => substr($responseBody, 0, 1000),
                'full_response' => $response->json(),
            ]);

            if ($response->successful()) {
                $jsonResponse = $response->json();
                Log::info('Midtrans: Snap token created successfully', [
                    'has_token' => isset($jsonResponse['token']),
                    'has_redirect_url' => isset($jsonResponse['redirect_url']),
                    'response_keys' => array_keys($jsonResponse ?? []),
                ]);
                return $jsonResponse;
            }

            // Log full error response for debugging
            $errorBody = $responseBody;
            try {
                $errorJson = $response->json();
                if ($errorJson) {
                    $errorBody = json_encode($errorJson, JSON_PRETTY_PRINT);
                }
            } catch (\Exception $e) {
                // Keep original body if JSON parsing fails
            }

            Log::error('Midtrans Snap token creation failed', [
                'response' => $errorBody,
                'status' => $response->status(),
                'status_text' => $response->reason(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Midtrans service error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'server_key_set' => !empty($this->serverKey),
            ]);

            return null;
        }
    }

    /**
     * Get payment status
     */
    public function getPaymentStatus($orderId)
    {
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
            ])->get($this->baseUrl . '/v2/' . $orderId . '/status');

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Midtrans status check error', [
                'message' => $e->getMessage(),
                'order_id' => $orderId
            ]);

            return null;
        }
    }

    /**
     * Verify notification signature
     */
    public function verifyNotification($orderId, $statusCode, $grossAmount, $signatureKey)
    {
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        
        return hash_equals($expectedSignature, $signatureKey);
    }

    /**
     * Get client key for frontend
     */
    public function getClientKey()
    {
        return $this->clientKey;
    }

    /**
     * Check if production mode
     */
    public function isProduction()
    {
        return $this->isProduction;
    }
}









