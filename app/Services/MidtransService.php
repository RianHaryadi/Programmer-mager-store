<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected string $merchantId;
    protected bool $isProduction;
    protected string $snapUrl;
    protected string $apiUrl;

    public function __construct()
    {
        $this->serverKey    = config('services.midtrans.server_key', '');
        $this->clientKey    = config('services.midtrans.client_key', '');
        $this->merchantId   = config('services.midtrans.merchant_id', '');
        $this->isProduction = config('services.midtrans.is_production', false);

        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $this->apiUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Create a Snap transaction token and redirect URL.
     *
     * @return array{token: string, redirect_url: string}
     */
    public function createSnapTransaction(Order $order): array
    {
        $order->load(['items.product', 'user']);

        $user      = $order->user;
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? '';

        $itemDetails = $order->items->map(fn($item) => [
            'id'       => (string) $item->id,
            'price'    => (int) $item->price,
            'quantity' => (int) $item->quantity,
            'name'     => mb_substr($item->product_name, 0, 50),
        ])->values()->toArray();

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'item_details'     => $itemDetails,
            'customer_details' => [
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => $user->email,
                'phone'      => $user->phone ?? '08000000000',
            ],
            'callbacks' => [
                'finish'   => route('checkout.midtrans.finish'),
                'error'    => route('checkout.midtrans.error'),
                'pending'  => route('checkout.midtrans.pending'),
            ],
        ];

        $authHeader = 'Basic ' . base64_encode($this->serverKey . ':');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->snapUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: ' . $authHeader,
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($response, true);

        if ($httpCode !== 201 || empty($decoded['token'])) {
            Log::error('Midtrans createSnapTransaction failed', [
                'httpCode' => $httpCode,
                'response' => $decoded,
                'order'    => $order->order_number,
            ]);
            throw new \RuntimeException(
                'Midtrans error: ' . ($decoded['error_messages'][0] ?? 'Unknown error (HTTP ' . $httpCode . ')')
            );
        }

        Log::info('Midtrans Snap token created', [
            'order'       => $order->order_number,
            'token'       => $decoded['token'],
            'redirect_url'=> $decoded['redirect_url'],
        ]);

        return [
            'token'        => $decoded['token'],
            'redirect_url' => $decoded['redirect_url'],
        ];
    }

    /**
     * Get transaction status from Midtrans API.
     */
    public function getTransactionStatus(string $orderId): array
    {
        $authHeader = 'Basic ' . base64_encode($this->serverKey . ':');
        $url        = $this->apiUrl . '/' . $orderId . '/status';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Authorization: ' . $authHeader,
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * Verify Midtrans notification signature.
     * signature_key = SHA512(order_id + status_code + gross_amount + server_key)
     */
    public function verifyNotification(array $data): bool
    {
        $orderId     = $data['order_id'] ?? '';
        $statusCode  = $data['status_code'] ?? '';
        $grossAmount = $data['gross_amount'] ?? '';
        $signature   = $data['signature_key'] ?? '';

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return $signature === $expected;
    }

    /**
     * Determine if a transaction is considered "paid/settled".
     */
    public function isPaid(array $notification): bool
    {
        $transactionStatus = $notification['transaction_status'] ?? '';
        $fraudStatus       = $notification['fraud_status'] ?? 'accept';

        return ($transactionStatus === 'capture' && $fraudStatus === 'accept')
            || $transactionStatus === 'settlement';
    }

    /**
     * Get the client key (for frontend Snap.js).
     */
    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    /**
     * Get the Snap.js URL based on environment.
     */
    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }
}
