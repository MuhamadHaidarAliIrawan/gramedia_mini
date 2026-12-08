<?php

namespace App\Services\Midtrans;

use App\Models\Checkout;
use Midtrans\Transaction;

class CheckoutStatusSynchronizer extends Midtrans
{
    /**
     * Sinkronkan status checkout yang masih pending dengan status terbaru dari Midtrans.
     */
    public function sync(Checkout $checkout): Checkout
    {
        if ($checkout->status !== 'pending') {
            return $checkout;
        }

        try {
            $transaction = Transaction::status($checkout->order_code);
        } catch (\Throwable) {
            // Transaksi belum dibuat di Midtrans atau API sedang tidak bisa dihubungi.
            return $checkout;
        }

        return $this->applyStatus($checkout, $transaction);
    }

    /**
     * Sinkronkan checkout pending milik pengguna, dibatasi agar tidak terlalu banyak request API.
     */
    public function syncPendingForUser(int $userId, int $limit = 5): void
    {
        Checkout::where('user_id', $userId)
            ->where('status', 'pending')
            ->latest()
            ->limit($limit)
            ->get()
            ->each(fn (Checkout $checkout) => $this->sync($checkout));
    }

    /**
     * Terapkan status transaksi Midtrans ke data checkout.
     */
    public function applyStatus(Checkout $checkout, object $transaction): Checkout
    {
        if ($checkout->status !== 'pending') {
            return $checkout;
        }

        $transactionStatus = $transaction->transaction_status ?? null;
        $fraudStatus = $transaction->fraud_status ?? null;
        $isAccepted = $fraudStatus === null || $fraudStatus === 'accept';

        if ($isAccepted && in_array($transactionStatus, ['capture', 'settlement'], true)) {
            $checkout->update([
                'status' => 'paid',
                'payment_method' => $transaction->payment_type ?? $checkout->payment_method,
                'paid_date' => now(),
            ]);
        } elseif ($transactionStatus === 'expire') {
            $checkout->update([
                'status' => 'expired',
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'failure'], true)) {
            $checkout->update([
                'status' => 'failed',
            ]);
        }

        return $checkout->refresh();
    }
}
