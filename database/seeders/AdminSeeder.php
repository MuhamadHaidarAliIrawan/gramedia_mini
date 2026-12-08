<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Adminstrator',
                'password' => Hash::make('admin123'),
            ]
        );

        // Kolom role tidak termasuk atribut Fillable di model User,
        // jadi harus diisi lewat forceFill agar tidak diabaikan.
        $admin->forceFill(['role' => 'admin'])->save();
    }
}
