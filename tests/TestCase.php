<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        // Config cache menyimpan koneksi database dari .env (MySQL), sehingga
        // pengaturan DB_CONNECTION=sqlite di phpunit.xml tidak dipakai dan
        // migrate:fresh pada test akan menghapus database development.
        if (file_exists(__DIR__.'/../bootstrap/cache/config.php')) {
            $this->fail('Config cache terdeteksi. Jalankan "php artisan config:clear" (atau "composer test") sebelum menjalankan test.');
        }

        parent::setUp();
    }
}
