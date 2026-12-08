<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Cart;
use App\Models\Checkout;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyNowCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    public function test_buy_now_redirects_user_to_the_existing_checkout_page(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook();

        $response = $this->actingAs($user)->post(route('cart.store'), [
            'action' => 'buy_now',
            'purchase_option' => 'none',
            'book_id' => $book->id,
        ]);

        $checkout = Checkout::where('user_id', $user->id)->first();

        $this->assertNotNull($checkout);
        $this->assertSame('pending', $checkout->status);
        $response->assertRedirect(route('checkout.show', $checkout->id));
        $this->assertDatabaseHas('checkout_books', [
            'checkout_id' => $checkout->id,
            'book_id' => $book->id,
            'price' => $book->price,
        ]);
        $this->assertDatabaseMissing('carts', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }

    public function test_buy_now_keeps_other_cart_items(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook();
        $otherBook = $this->createBook(['title' => 'Buku Lain']);

        Cart::create([
            'user_id' => $user->id,
            'book_id' => $otherBook->id,
        ]);

        $this->actingAs($user)->post(route('cart.store'), [
            'action' => 'buy_now',
            'purchase_option' => 'none',
            'book_id' => $book->id,
        ]);

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'book_id' => $otherBook->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createBook(array $attributes = []): Book
    {
        $category = BookCategory::create(['name' => 'Fiksi '.fake()->unique()->word()]);

        return Book::create(array_merge([
            'book_category_id' => $category->id,
            'cover' => 'covers/contoh.jpg',
            'title' => 'Buku Contoh',
            'price' => 35000,
            'description' => 'Deskripsi buku contoh.',
            'language' => 'Indonesia',
            'publisher' => 'Gramedia',
            'writer' => 'Penulis Contoh',
            'release_date' => now()->format('Y-m-d'),
            'page_of_book' => 200,
        ], $attributes));
    }
}
