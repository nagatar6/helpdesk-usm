<?php

namespace Database\Seeders;

use App\Models\{User, Category, Ticket};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LatihanSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriAkademik = Category::firstOrCreate([
            'name' => 'Layanan Akademik Digital',
        ]);

        $alya = User::firstOrCreate(
            ['email' => 'alya@example.test'],
            ['name' => 'Alya', 'password' => Hash::make('Latihan-123!')]
        );
        $bima = User::firstOrCreate(
            ['email' => 'bima@example.test'],
            ['name' => 'Bima', 'password' => Hash::make('Latihan-123!')]
        );

        Ticket::updateOrCreate(
            [
                'title' => 'SIAKAD gagal memuat KRS semester baru',
                'user_id' => $alya->id,
            ],
            [
                'category_id' => $kategoriAkademik->id,
                'description' => 'Halaman pengisian KRS menampilkan galat 504 saat jam sibuk.',
                'priority' => 'high',
                'status' => 'open',
            ]
        );

        Ticket::updateOrCreate(
            [
                'title' => 'Sinkronisasi nilai LMS e-Learning tertunda',
                'user_id' => $bima->id,
            ],
            [
                'category_id' => $kategoriAkademik->id,
                'description' => 'Nilai kuis pada mata kuliah praktikum belum masuk ke rekap.',
                'priority' => 'medium',
                'status' => 'open',
            ]
        );
    }
}