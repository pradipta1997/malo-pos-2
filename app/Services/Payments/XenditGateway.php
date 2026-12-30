<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Exceptions\PaymentGatewayException;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;

class XenditGateway
{
    public function createInvoice(Transaction $transaction, array $config, ?int $amount = null, ?string $externalId = null): array
    {
        return $this->createInvoiceRequest($transaction, $config, null, $amount, $externalId);
    }

    /**
     * Dynamic QRIS code via Xendit QR Codes API (returns qr_string).
     */
    public function createQrisInvoice(Transaction $transaction, array $config, ?int $amount = null, ?string $externalId = null): array
    {
        if (! ($config['enabled'] ?? false)) {
            throw new PaymentGatewayException('Xendit tidak aktif atau belum dikonfigurasi.');
        }

        $response = Http::withBasicAuth($config['secret_key'], '')
            ->withHeaders(['api-version' => '2022-07-31'])
            ->post('https://api.xendit.co/qr_codes', [
                'reference_id' => $externalId ?? $transaction->invoice,
                'type' => 'DYNAMIC',
                'currency' => 'IDR',
                'amount' => $amount ?? (int) $transaction->grand_total,
            ]);

        if ($response->failed()) {
            throw new PaymentGatewayException(
                'Xendit QRIS error: '.$response->json('message', $response->body())
            );
        }

        return [
            'reference' => $response->json('id'),
            'payment_url' => null,
            'qr_string' => $response->json('qr_string'),
            'raw' => $response->json(),
        ];
    }

    /**
     * Simulate a QRIS payment against Xendit's sandbox API and mark the transaction paid.
     */
    public function simulateQrisPayment(Transaction $transaction, array $config): array
    {
        if (app()->isProduction() || ($config['is_production'] ?? false)) {
            throw new PaymentGatewayException('Simulasi pembayaran hanya tersedia di mode sandbox/non-produksi.');
        }

        if (! ($config['enabled'] ?? false)) {
            throw new PaymentGatewayException('Xendit tidak aktif atau belum dikonfigurasi.');
        }

        if (blank($transaction->payment_reference) || ! str_starts_with($transaction->payment_reference, 'qr_')) {
            throw new PaymentGatewayException('Transaksi ini tidak memiliki QR ID Xendit.');
        }

        $response = Http::withBasicAuth($config['secret_key'], '')
            ->withHeaders(['api-version' => '2022-07-31'])
            ->post("https://api.xendit.co/qr_codes/{$transaction->payment_reference}/payments/simulate", [
                'amount' => (int) $transaction->grand_total,
            ]);

        if ($response->failed()) {
            throw new PaymentGatewayException(
                'Gagal simulasi ke Xendit: '.$response->json('message', $response->body())
            );
        }

        $paymentId = $response->json('id') ?: $transaction->payment_reference;
        $transaction->update([
            'payment_status' => PaymentStatus::Paid,
            'payment_reference' => $paymentId,
        ]);

        return [
            'payment_id' => $paymentId,
            'raw' => $response->json(),
        ];
    }

    private function createInvoiceRequest(Transaction $transaction, array $config, ?array $channels = null, ?int $amount = null, ?string $externalId = null): array
    {
        if (! ($config['enabled'] ?? false)) {
            throw new PaymentGatewayException('Xendit tidak aktif atau belum dikonfigurasi.');
        }

        $customer = $transaction->customer;
        $mobile = filled(optional($customer)->no_telp) ? (string) $customer->no_telp : null;

        $payload = [
            'external_id' => $externalId ?? $transaction->invoice,
            'amount' => $amount ?? (int) $transaction->grand_total,
            'description' => 'Pembayaran transaksi #'.$transaction->invoice,
            'customer' => array_filter([
                'given_names' => optional($customer)->name ?? 'Customer',
                'email' => optional($customer)->email ?? config('mail.from.address'),
                'mobile_number' => $mobile,
            ], fn ($value) => $value !== null && $value !== ''),
            'success_redirect_url' => route('transactions.print', $transaction->invoice),
        ];

        if ($channels !== null) {
            $payload['payment_methods'] = $channels;
        }

        $response = Http::withBasicAuth($config['secret_key'], '')
            ->post('https://api.xendit.co/v2/invoices', $payload);

        if ($response->failed()) {
            throw new PaymentGatewayException(
                'Xendit error: '.$response->json('message', $response->body())
            );
        }

        return [
            'reference' => $response->json('id'),
            'payment_url' => $response->json('invoice_url'),
            'raw' => $response->json(),
        ];
    }
}
