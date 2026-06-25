<?php

namespace Database\Seeders;

use App\Models\CampusEvent;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        CampusEvent::upsert([
            [
                'id' => 1,
                'title' => 'Quiz Dadakan!',
                'description' => 'Dosen mengumumkan quiz besok pagi. Teman sekelas mulai panik di grup chat.',
                'option_a' => 'Belajar semalaman',
                'option_b' => 'Santai saja',
                'effect_a' => json_encode(['gpa' => 0.10, 'energy' => -20, 'stress' => 8]),
                'effect_b' => json_encode(['gpa' => -0.10, 'stress' => -3]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'title' => 'Laptop Rusak',
                'description' => 'Laptop tiba-tiba mati saat kamu membuka file tugas. Deadline tetap jalan.',
                'option_a' => 'Servis laptop',
                'option_b' => 'Pinjam teman',
                'effect_a' => json_encode(['money' => -500000, 'stress' => -5]),
                'effect_b' => json_encode(['relation' => -10, 'stress' => 8]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'title' => 'Teman Mengajak Nongkrong',
                'description' => 'Satu angkatan mau makan malam setelah kelas berat. Ini bisa jadi recharge sosial.',
                'option_a' => 'Ikut nongkrong',
                'option_b' => 'Tolak dulu',
                'effect_a' => json_encode(['relation' => 15, 'money' => -100000, 'stress' => -8]),
                'effect_b' => json_encode(['relation' => -5, 'energy' => 5]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'title' => 'Info Beasiswa Fakultas',
                'description' => 'Ada seleksi beasiswa singkat. Butuh energi, tapi peluangnya lumayan besar.',
                'option_a' => 'Daftar beasiswa',
                'option_b' => 'Lewatkan',
                'effect_a' => json_encode(['money' => 400000, 'energy' => -15, 'stress' => 6]),
                'effect_b' => json_encode(['stress' => -5]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'title' => 'Kepanitiaan Besar',
                'description' => 'Organisasi kampus butuh panitia inti. Sertifikatnya bagus untuk CV.',
                'option_a' => 'Ambil tanggung jawab',
                'option_b' => 'Bantu ringan saja',
                'effect_a' => json_encode(['relation' => 20, 'stress' => 15, 'energy' => -15]),
                'effect_b' => json_encode(['relation' => 5, 'stress' => 3]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['id'], [
            'title',
            'description',
            'option_a',
            'option_b',
            'effect_a',
            'effect_b',
            'updated_at',
        ]);
    }
}
