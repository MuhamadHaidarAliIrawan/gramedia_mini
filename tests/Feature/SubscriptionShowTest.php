<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageBook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_subscription_packages_with_links(): void
    {
        $package = $this->createPackage(['name_package' => 'premium']);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('subscriptions.show', $package->id));
        $response->assertSee(strtoupper($package->name_package));
    }

    public function test_subscription_detail_page_loads_package_and_linked_books(): void
    {
        $package = $this->createPackage(['name_package' => 'premium']);
        $book = $this->createBook(['title' => 'Rain']);

        SubscriptionPackageBook::create([
            'subscription_package_id' => $package->id,
            'book_id' => $book->id,
        ]);

        $response = $this->get(route('subscriptions.show', $package->id));

        $response->assertStatus(200);
        $response->assertSee(strtoupper($package->name_package));
        $response->assertSee($package->description);
        $response->assertSee(route('home'));
        $response->assertSee($book->title);
    }

    public function test_subscription_page_search_bar_filters_books_by_title(): void
    {
        $package = $this->createPackage(['name_package' => 'premium']);
        $rain = $this->createBook(['title' => 'Rain']);
        $otherBook = $this->createBook(['title' => 'Buku Lain']);

        foreach ([$rain, $otherBook] as $book) {
            SubscriptionPackageBook::create([
                'subscription_package_id' => $package->id,
                'book_id' => $book->id,
            ]);
        }

        $response = $this->get(route('subscriptions.show', [
            'packageId' => $package->id,
            'search' => 'Rain',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Rain');
        $response->assertDontSee('Buku Lain');

        $responseNonExistent = $this->get(route('subscriptions.show', [
            'packageId' => $package->id,
            'search' => 'JudulTidakAda123',
        ]));

        $responseNonExistent->assertStatus(200);
        $responseNonExistent->assertSee('Buku tidak ditemukan');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createPackage(array $attributes = []): SubscriptionPackage
    {
        return SubscriptionPackage::create(array_merge([
            'name_package' => 'premium',
            'description' => 'Paket langganan premium.',
            'color' => '#ff0000',
            'price' => 89000,
        ], $attributes));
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
