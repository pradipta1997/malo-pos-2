<?php

namespace App\Console\Commands;

use App\Exceptions\PaymentGatewayException;
use App\Models\PaymentSetting;
use App\Models\Transaction;
use App\Services\Payments\XenditGateway;
use Illuminate\Console\Command;

class SimulateXenditQrisCommand extends Command
{
    protected $signature = 'xendit:simulate {invoice : Nomor invoice transaksi (mis. TRX-XXXXXXXXXX)}';

    protected $description = 'Simulasikan pembayaran QRIS Xendit (Test Mode) ke API Xendit dan tandai transaksi lunas di lokal.';

    public function handle(XenditGateway $xenditGateway): int
    {
        $invoice = (string) $this->argument('invoice');
        $transaction = Transaction::where('invoice', $invoice)->with('warehouse.outlet')->first();

        if (! $transaction) {
            $this->error("Transaksi {$invoice} tidak ditemukan.");

            return self::FAILURE;
        }

        $setting = PaymentSetting::forOutlet($transaction->warehouse?->outlet);

        try {
            $result = $xenditGateway->simulateQrisPayment($transaction, $setting?->xenditConfig() ?? []);
        } catch (PaymentGatewayException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Pembayaran QRIS Xendit berhasil disimulasikan untuk {$invoice} (Payment ID: {$result['payment_id']}).");

        return self::SUCCESS;
    }
}
