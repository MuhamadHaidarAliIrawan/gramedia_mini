<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageBook;
use Illuminate\Database\Seeder;

class SubscriptionPackageBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = SubscriptionPackage::orderBy('id')->get();
        $bookIds = Book::orderBy('id')->pluck('id')->all();

        if ($packages->isEmpty() || count($bookIds) < 3) {
            return;
        }

        $totalBooks = count($bookIds);

        foreach ($packages as $index => $package) {
            for ($offset = 0; $offset < 3; $offset++) {
                SubscriptionPackageBook::firstOrCreate([
                    'subscription_package_id' => $package->id,
                    'book_id' => $bookIds[($index + $offset) % $totalBooks],
                ]);
            }
        }
    }
}
