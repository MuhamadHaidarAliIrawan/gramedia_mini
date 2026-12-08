<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Checkout;
use App\Models\CheckoutBook;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageUser;
use App\Models\User;
use App\Services\Midtrans\CheckoutStatusSynchronizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_profile(): void
    {
        $response = $this->get(route('profile'));

        $response->assertRedirect(route('login'));
    }

    public function test_logged_in_user_can_view_profile_page(): void
    {
        $user = User::factory()->create([
            'name' => 'Fema',
            'email' => 'fema@example.com',
        ]);

        $package = SubscriptionPackage::create([
            'name_package' => 'Fiksi',
            'description' => 'Paket novel fiksi',
            'color' => '#ff0000',
            'price' => 50000,
        ]);

        SubscriptionPackageUser::create([
            'user_id' => $user->id,
            'subscription_package_id' => $package->id,
            'expired_date' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $response = $this->actingAs($user)->get(route('profile'));

        $response->assertStatus(200);
        $response->assertSee('Fema');
        $response->assertSee('FE');
        $response->assertSee('Profil Summary');
        $response->assertSee('Koleksi Buku');
        $response->assertSee('Langganan');
        $response->assertSee('Transaksi');
        $response->assertSee('Paket Langganan');
        $response->assertSee('Checkout');
        $response->assertSee('Fiksi');
        $response->assertSee('Rp 50.000');
        $response->assertSee('Transaksi Sukses');
        $response->assertSee('Berlaku sd :');
    }

    public function test_checkout_filter_displays_book_purchases_and_collection_count(): void
    {
        $user = User::factory()->create();

        $checkout = Checkout::create([
            'user_id' => $user->id,
            'total_book' => 2,
            'total_book_price' => 70000,
            'total_price' => 70000,
            'status' => 'paid',
            'payment_method' => 'qris',
            'order_code' => 'ORD-1',
        ]);

        $book = Book::create([
            'book_category_id' => BookCategory::create(['name' => 'Fiksi'])->id,
            'cover' => 'covers/contoh.jpg',
            'title' => 'Buku Contoh',
            'price' => 35000,
            'description' => 'Deskripsi buku contoh.',
            'language' => 'Indonesia',
            'publisher' => 'Gramedia',
            'writer' => 'Penulis Contoh',
            'release_date' => now()->format('Y-m-d'),
            'page_of_book' => 200,
        ]);

        foreach (range(1, 2) as $index) {
            CheckoutBook::create([
                'checkout_id' => $checkout->id,
                'book_id' => $book->id,
                'price' => 35000,
            ]);
        }

        $response = $this->actingAs($user)->get(route('profile', ['filter' => 'checkout']));

        $response->assertStatus(200);
        $response->assertSee('Checkout');
        $response->assertSee('ORD-1');
        $response->assertSee('PAID');
        $response->assertSee('Metode: qris');
        $response->assertSee('Pembelian Buku (2 Buku)');
        $response->assertSee('Buku Contoh');
        $response->assertSee('Rp 35.000');
        $response->assertSee('Rp 70.000');
        $response->assertSee('Download PDF');
        $response->assertSee(route('checkout.pdf', $checkout->id), false);
        $response->assertViewHas('checkoutCount', 2);
    }

    public function test_pending_checkout_is_listed_without_download_pdf_button(): void
    {
        $user = User::factory()->create();

        Checkout::create([
            'user_id' => $user->id,
            'total_book' => 1,
            'total_book_price' => 35000,
            'total_price' => 35000,
            'status' => 'pending',
            'order_code' => 'ORD-2',
        ]);

        $response = $this->actingAs($user)->get(route('profile', ['filter' => 'checkout']));

        $response->assertStatus(200);
        $response->assertSee('ORD-2');
        $response->assertSee('PENDING');
        $response->assertDontSee('Download PDF');
    }

    public function test_profile_synchronizes_pending_checkout_with_midtrans_status(): void
    {
        config(['midtrans.auto_sync' => true]);

        $user = User::factory()->create();

        $checkout = Checkout::create([
            'user_id' => $user->id,
            'total_book' => 1,
            'total_book_price' => 95000,
            'total_price' => 95000,
            'status' => 'pending',
            'order_code' => 'ORD-4',
        ]);

        $this->mock(CheckoutStatusSynchronizer::class, function ($mock) use ($checkout, $user) {
            $mock->shouldReceive('syncPendingForUser')
                ->once()
                ->with($user->id)
                ->andReturnUsing(fn () => $checkout->update([
                    'status' => 'paid',
                    'payment_method' => 'bank_transfer',
                    'paid_date' => now(),
                ]));
        });

        $response = $this->actingAs($user)->get(route('profile', ['filter' => 'checkout']));

        $response->assertOk();
        $response->assertSee('ORD-4');
        $response->assertSee('PAID');
        $response->assertSee('Metode: bank_transfer');
        $response->assertSee('Download PDF');
    }

    public function test_user_can_download_pdf_receipt_only_for_their_own_checkout(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $checkout = Checkout::create([
            'user_id' => $user->id,
            'total_book' => 1,
            'total_book_price' => 35000,
            'total_price' => 35000,
            'status' => 'paid',
            'payment_method' => 'qris',
            'order_code' => 'ORD-3',
            'paid_date' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('checkout.pdf', $checkout->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');

        $this->actingAs($otherUser)
            ->get(route('checkout.pdf', $checkout->id))
            ->assertNotFound();
    }

    public function test_navbar_displays_profile_button_beside_logout(): void
    {
        $user = User::factory()->create([
            'name' => 'Fema',
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('profile'));
        $response->assertSee('FE');
        $response->assertSee(route('logout'));
    }
}
