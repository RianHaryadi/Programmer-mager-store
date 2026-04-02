<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class DuitkuService
{
    protected string $merchantCode;
    protected string $apiKey;
    protected bool $sandbox;
    protected string $baseUrl;

    public function __construct()
    {
        $this->merchantCode = config('services.duitku.merchant_code') ?? '';
        $this->apiKey       = config('services.duitku.api_key') ?? '';
        $this->sandbox      = config('services.duitku.sandbox', true);
        $this->baseUrl      = $this->sandbox
            ? 'https://sandbox.duitku.com/webapi'
            : 'https://passport.duitku.com/webapi';
    }

    /**
     * Create a payment request and return the Duitku response.
     */
    public function createInvoice(Order $order, string $paymentMethod = 'VC'): array
    {
        $order->load(['items.product', 'user']);

        $merchantOrderId = $order->order_number;
        $paymentAmount   = (int) $order->total;
        $signature       = md5($this->merchantCode . $merchantOrderId . $paymentAmount . $this->apiKey);

        $user      = $order->user;
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? '';
        $email     = $user->email;
        $phone     = $user->phone ?? '08000000000';

        $itemDetails = $order->items->map(fn($item) => [
            'name'     => $item->product_name,
            'price'    => (int) $item->price,
            'quantity' => $item->quantity,
        ])->values()->toArray();

        $address = [
            'firstName'   => $firstName,
            'lastName'    => $lastName,
            'address'     => config('contact.address', 'Indonesia'),
            'city'        => 'Jakarta',
            'postalCode'  => '10000',
            'phone'       => $phone,
            'countryCode' => 'ID',
        ];

        $params = [
            'merchantCode'    => $this->merchantCode,
            'paymentAmount'   => $paymentAmount,
            'paymentMethod'   => $paymentMethod,
            'merchantOrderId' => $merchantOrderId,
            'productDetails'  => 'Pembayaran order ' . $merchantOrderId . ' di Programmer Mager',
            'additionalParam' => '',
            'merchantUserInfo'=> (string) $user->id,
            'customerVaName'  => $user->name,
            'email'           => $email,
            'phoneNumber'     => $phone,
            'itemDetails'     => $itemDetails,
            'customerDetail'  => [
                'firstName'      => $firstName,
                'lastName'       => $lastName,
                'email'          => $email,
                'phoneNumber'    => $phone,
                'billingAddress' => $address,
                'shippingAddress'=> $address,
            ],
            'callbackUrl'     => route('checkout.duitku-callback'),
            'returnUrl'       => route('checkout.success', $order->id),
            'signature'       => $signature,
            'expiryPeriod'    => 60,
        ];

        $url = $this->baseUrl . '/api/merchant/v2/inquiry';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($params)),
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            $decoded = json_decode($response, true);
            $message = $decoded['Message'] ?? 'Duitku error ' . $httpCode;
            Log::error('Duitku createInvoice failed', ['httpCode' => $httpCode, 'response' => $response]);
            throw new \RuntimeException('Payment gateway error: ' . $message);
        }

        return json_decode($response, true);
    }

    /**
     * Verify a callback from Duitku.
     */
    public function verifyCallback(array $data): bool
    {
        $merchantCode    = $data['merchantCode'] ?? '';
        $amount          = $data['amount'] ?? '';
        $merchantOrderId = $data['merchantOrderId'] ?? '';
        $signature       = $data['signature'] ?? '';

        $calcSignature = md5($merchantCode . $amount . $merchantOrderId . $this->apiKey);

        return $signature === $calcSignature;
    }

    /**
     * Check transaction status.
     */
    public function checkTransaction(string $merchantOrderId): array
    {
        $signature = md5($this->merchantCode . $merchantOrderId . $this->apiKey);

        $params = [
            'merchantCode'    => $this->merchantCode,
            'merchantOrderId' => $merchantOrderId,
            'signature'       => $signature,
        ];

        $url = $this->baseUrl . '/api/merchant/transactionStatus';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }
}
