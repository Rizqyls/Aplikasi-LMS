<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database sesuai PRD Bab II (2.3).
     */
    public function run(): void
    {
        $password = Hash::make('password123');

        $tendik = User::updateOrCreate(
            ['email' => 'tendik@sinau.ac.id'],
            [
                'identity_number' => '1985010101',
                'name' => 'Admin Tendik Sinau',
                'password' => $password,
                'role' => 'tendik',
                'study_program' => 'Teknik Informatika',
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );

        $dosen = User::updateOrCreate(
            ['email' => 'dosen@sinau.ac.id'],
            [
                'identity_number' => '0412058801',
                'name' => 'Dr. Ahmad Fauzi, M.T.',
                'password' => $password,
                'role' => 'dosen',
                'study_program' => 'Teknik Informatika',
                'phone' => '081234567891',
                'is_active' => true,
            ]
        );

        $mhs1 = User::updateOrCreate(
            ['email' => 'mhs1@sinau.ac.id'],
            [
                'identity_number' => '2450081136',
                'name' => 'Raka Budiman',
                'password' => $password,
                'role' => 'mahasiswa',
                'study_program' => 'Teknik Informatika',
                'phone' => '081234567892',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'mhs2@sinau.ac.id'],
            [
                'identity_number' => '2450081124',
                'name' => 'Razan Zaidan Ginanjar',
                'password' => $password,
                'role' => 'mahasiswa',
                'study_program' => 'Teknik Informatika',
                'phone' => '081234567893',
                'is_active' => true,
            ]
        );

        $classroom = Classroom::updateOrCreate(
            ['class_code' => 'IF-IPL-A'],
            [
                'name' => 'Implementasi Perangkat Lunak — Kelas A',
                'description' => 'Mata kuliah perancangan arsitektur, implementasi, dan pengujian perangkat lunak berbasis web.',
                'token' => 'SINAU1',
                'lecturer_id' => $dosen->id,
            ]
        );

        ClassEnrollment::firstOrCreate(
            [
                'class_id' => $classroom->id,
                'student_id' => $mhs1->id,
            ],
            [
                'enrolled_at' => now(),
            ]
        );

        if ($classroom->announcements()->count() === 0) {
            Announcement::create([
                'class_id' => $classroom->id,
                'title' => 'Selamat Datang di Kelas IPL',
                'content' => 'Silakan unduh materi pengantar pada tab Materi dan perhatikan batas waktu pengumpulan tugas.',
                'created_at' => now(),
            ]);
        }

        if ($classroom->materials()->count() === 0) {
            Material::create([
                'class_id' => $classroom->id,
                'title' => 'Video Pengantar Arsitektur 3-Tier Laravel',
                'description' => 'Penjelasan konsep Presentation, Application Logic, dan Data Tier.',
                'file_path' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'file_type' => 'link',
                'file_size' => null,
                'uploaded_at' => now(),
            ]);
        }

        if ($classroom->assignments()->count() === 0) {
            Assignment::create([
                'class_id' => $classroom->id,
                'title' => 'Tugas 01 — Analisis SRS & SDD LMS Sinau',
                'instructions' => 'Susunlah ringkasan keterlacakan kebutuhan fungsional (FR-01 s/d FR-25) dalam format PDF maksimal 10 MB.',
                'deadline' => now()->addDays(7),
            ]);
        }

        if ($classroom->forumThreads()->count() === 0) {
            $thread = ForumThread::create([
                'class_id' => $classroom->id,
                'author_id' => $dosen->id,
                'title' => 'Diskusi Pertemuan 1: Pemilihan Arsitektur MVC',
                'content' => 'Silakan tuliskan pertanyaan atau pendapat Anda terkait penerapan MVC di Laravel.',
                'created_at' => now(),
            ]);

            ForumComment::create([
                'thread_id' => $thread->id,
                'user_id' => $mhs1->id,
                'comment' => 'Baik Pak, apakah pemisahan logic ke Service class juga disarankan?',
                'created_at' => now(),
            ]);
        }
    }
}
