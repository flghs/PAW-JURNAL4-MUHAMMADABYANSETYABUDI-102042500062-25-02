<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // 6. TODO 8: Mahasiswa tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'siti@celoe.test'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 7. TODO 8: Dua mata kuliah tambahan (semester dan SKS berbeda)
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF302'],
            [
                'nama_mk' => 'Basis Data Lanjut',
                'deskripsi' => 'Membahas normalisasi, optimasi query, indexing, transaksi, dan perancangan basis data relasional untuk aplikasi skala menengah.',
                'sks' => 3,
                'semester' => 'Genap 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF303'],
            [
                'nama_mk' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Membahas siklus hidup pengembangan perangkat lunak, analisis kebutuhan, perancangan UML, pengujian, dan manajemen proyek.',
                'sks' => 2,
                'semester' => 'Ganjil 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        // 8. Pendaftaran mahasiswa (campuran status approved & pending)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);
        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'pending'],
        ]);
        $course3->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        // 9. TODO 8: Dua tugas (satu masih terbuka, satu sudah lewat deadline)
        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Tugas 1: Implementasi CRUD Laravel'],
            [
                'deskripsi' => 'Buat fitur CRUD sederhana menggunakan Laravel dan jelaskan alur MVC yang Anda gunakan.',
                'deadline' => now()->addDays(14),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Tugas 1: Normalisasi Basis Data'],
            [
                'deskripsi' => 'Lakukan normalisasi dari 1NF hingga 3NF pada studi kasus yang diberikan dan jelaskan setiap tahapnya.',
                'deadline' => now()->subDays(3),
            ]
        );

        // 10. TODO 8: Contoh data submission
        // Sudah dinilai (Lulus)
        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Saya membuat CRUD data produk menggunakan Laravel. Alur MVC: request masuk ke route, diteruskan ke controller, controller memanggil model Eloquent, lalu hasilnya dikirim ke view Blade.',
                'submitted_at' => now()->subDays(2),
                'nilai' => 85,
                'catatan_dosen' => 'Penjelasan alur MVC sudah jelas. Tambahkan validasi input pada bagian store.',
            ]
        );

        // Belum dinilai
        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Implementasi CRUD data buku dengan Eloquent ORM, form request validation, dan pagination pada halaman daftar.',
                'submitted_at' => now()->subDay(),
                'nilai' => null,
                'catatan_dosen' => null,
            ]
        );

        // Tugas yang sudah lewat deadline, sudah dinilai
        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Tabel awal dipecah menjadi tabel pelanggan, pesanan, dan detail pesanan. 2NF menghilangkan ketergantungan parsial, 3NF menghilangkan ketergantungan transitif.',
                'submitted_at' => now()->subDays(5),
                'nilai' => 90,
                'catatan_dosen' => 'Sangat baik, tahapan normalisasi runtut.',
            ]
        );
    }
}