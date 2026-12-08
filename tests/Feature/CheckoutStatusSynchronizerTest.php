<?php

namespace Tests\Feature;

use App\Models\Checkout;
use App\Models\User;
use App\Services\Midtrans\CheckoutStatusSynchronizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutStatusSynchronizerTest extends TestCase
{
    use RefreshDatabase;

    public function test_settlement_transaction_marks_checkout_as_paid(): void
    {
        $checkout = $this->createCheckout();

        $result = $this->synchronizer()->applyStatus($checkout, (object) [
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'bank_transfer',
        ]);

        $this->assertSame('paid', $result->status);
        $this->assertSame('bank_transfer', $result->payment_method);
        $this->assertNotNull($result->paid_date);
    }

    public function test_capture_transaction_with_challenge_fraud_status_is_not_marked_as_paid(): void
    {
        $checkout = $this->createCheckout();

        $result = $this->synchronizer()->applyStatus($checkout, (object) [
            'transaction_status' => 'capture',
            'fraud_status' => 'challenge',
            'payment_type' => 'credit_card',
        ]);

        $this->assertSame('pending', $result->status);
    }

    public function test_expired_transaction_marks_checkout_as_expired(): void
    {
        $checkout = $this->createCheckout();

        $result = $this->synchronizer()->applyStatus($checkout, (object) [
            'transaction_status' => 'expire',
        ]);

        $this->assertSame('expired', $result->status);
    }

    public function test_cancelled_transaction_marks_checkout_as_failed(): void
    {
        $checkout = $this->createCheckout();

        $result = $this->synchronizer()->applyStatus($checkout, (object) [
            'transaction_status' => 'cancel',
        ]);

        $this->assertSame('failed', $result->status);
    }

    public function test_non_pending_checkout_is_not_updated(): void
    {
        $checkout = $this->createCheckout(['status' => 'paid', 'payment_method' => 'qris']);

        $result = $this->synchronizer()->applyStatus($checkout, (object) [
            'transaction_status' => 'expire',
        ]);

        $this->assertSame('paid', $result->status);
        $this->assertSame('qris', $result->payment_method);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createCheckout(array $attributes = []): Checkout
    {
        $user = User::factory()->create();

        return Checkout::create(array_merge([
            'user_id' => $user->id,
            'total_book' => 1,
            'total_book_price' => 95000,
            'total_price' => 95000,
            'status' => 'pending',
            'order_code' => 'ORD-'.fake()->unique()->numerify('####'),
        ], $attributes));
    }

    private function synchronizer(): CheckoutStatusSynchronizer
    {
        return $this->app->make(CheckoutStatusSynchronizer::class);
    }
}
