<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Bandung Menjelang Pagi',
                'category' => 'fiksi',
                'cover' => '/storage/covers/1794455648_images (1).jpeg',
                'price' => 89000,
                'description' => <<<'HTML'
<p><span style="background-color: rgb(255, 255, 255); color: rgba(0, 0, 0, 0.8);">Karya terbaru Brian Khrisna, yang sudah dikenal ciamik merangkai cerita berbumbu comedy romance.Di dalam </span><strong style="background-color: rgb(255, 255, 255); color: rgba(0, 0, 0, 0.8);">buku</strong><span style="background-color: rgb(255, 255, 255); color: rgba(0, 0, 0, 0.8);"> ini, Brian Khrisna mengajak pembaca mengikuti kisah romansa sambil menjelajah spot-spot terkenal di Kota </span><strong style="background-color: rgb(255, 255, 255); color: rgba(0, 0, 0, 0.8);">Bandung</strong><span style="background-color: rgb(255, 255, 255); color: rgba(0, 0, 0, 0.8);">, seperti Jalan Asia Afrika, Jalan ABC, Dago, dan jembatan laying Pasupati.</span></p>
HTML,
                'language' => 'Indonesia',
                'publisher' => 'Gramedia',
                'writer' => 'Brian Khrisna',
                'release_date' => '2026-10-26',
                'page_of_book' => 225,
            ],
            [
                'title' => 'Rain',
                'category' => 'fiksi',
                'cover' => '/storage/covers/1793236334_OIP.webp',
                'price' => 98000,
                'description' => <<<'HTML'
<p><span style="color: rgb(102, 102, 102); background-color: initial;">Buku </span><strong style="color: rgb(102, 102, 102); background-color: initial;"><em>Rain</em></strong><span style="color: rgb(102, 102, 102); background-color: initial;"> menjadi pilihan bacaan yang tepat bagi Grameds yang menyukai novel dengan cerita yang hangat, emosional, dan sarat akan makna kehidupan. Perpaduan antara drama, romansa, dan sentuhan </span><a href="https://www.gramedia.com/best-seller/review-buku-rain-karya-tere-liye/#" rel="noopener noreferrer" target="_blank" style="color: revert-layer; background-color: initial;"> </a><a href="https://www.gramedia.com/best-seller/review-buku-rain-karya-tere-liye/#" rel="noopener noreferrer" target="_blank" style="color: inherit; background-color: initial;">fiksi</a><span style="color: rgb(102, 102, 102); background-color: initial;"> ilmiah membuat novel ini mampu menghadirkan pengalaman membaca yang menghibur serta mengajak kita untuk berhenti sejenak merenungkan berbagai hal yang sering luput dari perhatian kita.</span></p><p><br></p>
HTML,
                'language' => 'Indonesia',
                'publisher' => 'Sabak Grip Nusantara',
                'writer' => 'Tere Liye',
                'release_date' => '2026-10-27',
                'page_of_book' => 318,
            ],
            [
                'title' => 'Islam ala prabowo',
                'category' => 'Non Fiksi',
                'cover' => '/storage/covers/1793236348_download (1)',
                'price' => 0,
                'description' => '<p>buku tentang islam menurut prabroro</p>',
                'language' => 'English',
                'publisher' => 'Atmosphere Publishing House',
                'writer' => 'Abdur Rahim Hasan',
                'release_date' => '2026-10-27',
                'page_of_book' => 256,
            ],
            [
                'title' => 'Rindu',
                'category' => 'fiksi',
                'cover' => '/storage/covers/1793172169_novel_indonesia_TERE_LIYE___RINDU-684x1024.jpg',
                'price' => 80000,
                'description' => <<<'HTML'
<p><span style="background-color: rgb(255, 255, 255); color: rgba(0, 0, 0, 0.8);">Akan menceritakan tentang** perjalanan yang panjang dengan sebuah kerinduan**, akan bertemakan zaman penjajahan belanda di tanggal 1 desember 1938 dimana dalam sejarah kita Makassar yang untuk pertama kalinya dimunculkan oleh kedatangan kapal uap yang sangat besar pada zamannya.</span></p>
HTML,
                'language' => 'Indonesia',
                'publisher' => 'Risky Amelia',
                'writer' => 'Tere Liye',
                'release_date' => '2026-10-28',
                'page_of_book' => 300,
            ],
            [
                'title' => 'Pendidikan Pancasila',
                'category' => 'Pendidikan',
                'cover' => '/storage/covers/1794189906_OIP (1).webp',
                'price' => 65000,
                'description' => <<<'HTML'
<p><span style="background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);">Pendidikan Pancasila merupakan proses pembelajaran untuk menginternalisasikan nilai dasar negara—Pancasila—dalam kehidupan berbangsa dan bernegara. Mata pelajaran ini diajarkan mulai dari SD hingga perguruan tinggi dan menjadi bagian dari pembentukan karakter bangsa</span></p>
HTML,
                'language' => 'Indonesia',
                'publisher' => 'Merdeka',
                'writer' => 'Abdur Rahim Hasan',
                'release_date' => '2020-08-07',
                'page_of_book' => 215,
            ],
            [
                'title' => 'Hiburan orang-orang saleh',
                'category' => 'Hiburan',
                'cover' => '/storage/covers/1794190838_OIP (2).webp',
                'price' => 56000,
                'description' => '<p>buku yg bagus</p>',
                'language' => 'Arabic',
                'publisher' => 'Islam Book',
                'writer' => 'K.H. Husein Muhammad',
                'release_date' => '2022-06-24',
                'page_of_book' => 230,
            ],
        ];

        foreach ($books as $book) {
            $category = BookCategory::firstOrCreate(['name' => $book['category']]);

            Book::updateOrCreate(
                ['title' => $book['title']],
                [
                    'cover' => $book['cover'],
                    'price' => $book['price'],
                    'description' => $book['description'],
                    'language' => $book['language'],
                    'publisher' => $book['publisher'],
                    'writer' => $book['writer'],
                    'release_date' => $book['release_date'],
                    'page_of_book' => $book['page_of_book'],
                    'book_category_id' => $category->id,
                ]
            );
        }
    }
}
