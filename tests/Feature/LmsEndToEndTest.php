<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\ForumThread;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LmsEndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_required_accounts_and_sample_classroom(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'tendik@sinau.ac.id', 'role' => 'tendik']);
        $this->assertDatabaseHas('users', ['email' => 'dosen@sinau.ac.id', 'role' => 'dosen']);
        $this->assertDatabaseHas('users', ['email' => 'mhs1@sinau.ac.id', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('users', ['email' => 'mhs2@sinau.ac.id', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('classrooms', ['token' => 'SINAU1']);
    }

    public function test_tc01_and_tc02_tendik_manages_users_and_views_activity_logs(): void
    {
        $this->seed(DatabaseSeeder::class);
        $tendik = User::where('email', 'tendik@sinau.ac.id')->firstOrFail();

        $this->post('/login', [
            'login' => $tendik->email,
            'password' => 'password123',
        ])->assertRedirect(route('tendik.dashboard'));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $tendik->id,
            'activity' => 'Login ke sistem',
        ]);

        // Tambah user baru (FR-01)
        $this->post(route('tendik.users.store'), [
            'identity_number' => '2450089999',
            'name' => 'Mahasiswa Baru',
            'email' => 'mhsbaru@sinau.ac.id',
            'role' => 'mahasiswa',
            'study_program' => 'Teknik Informatika',
            'password' => 'Password123',
            'is_active' => '1',
        ])->assertRedirect(route('tendik.users.index'));

        $newUser = User::where('email', 'mhsbaru@sinau.ac.id')->firstOrFail();

        // Cari & filter (FR-02)
        $this->get(route('tendik.users.index', ['search' => 'Mahasiswa Baru', 'role' => 'mahasiswa']))
            ->assertStatus(200)
            ->assertSee('Mahasiswa Baru');

        // Nonaktifkan akun (FR-03/04)
        $this->put(route('tendik.users.update', $newUser), [
            'identity_number' => '2450089999',
            'name' => 'Mahasiswa Baru',
            'email' => 'mhsbaru@sinau.ac.id',
            'role' => 'mahasiswa',
            'study_program' => 'Teknik Informatika',
        ])->assertRedirect(route('tendik.users.index'));

        $this->assertFalse($newUser->fresh()->is_active);

        // Tendik tidak boleh menonaktifkan dirinya sendiri
        $this->put(route('tendik.users.update', $tendik), [
            'identity_number' => $tendik->identity_number,
            'name' => $tendik->name,
            'email' => $tendik->email,
            'role' => 'tendik',
            'study_program' => $tendik->study_program,
        ])->assertSessionHas('error');

        // Log aktivitas tampil (FR-25)
        $this->get(route('tendik.logs.index'))
            ->assertStatus(200)
            ->assertSee('Login ke sistem');

        // Hanya Tendik yang bisa mereset password user
        $this->put(route('tendik.users.reset-password', $newUser), [
            'password' => 'ResetPass123',
            'password_confirmation' => 'ResetPass123',
        ])->assertRedirect(route('tendik.users.index'));

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('ResetPass123', $newUser->fresh()->password));
    }

    public function test_non_tendik_cannot_reset_password_and_dashboard_has_sidebar_toggle_and_student_profile(): void
    {
        $this->seed(DatabaseSeeder::class);
        $dosen = User::where('email', 'dosen@sinau.ac.id')->firstOrFail();
        $mhs1 = User::where('email', 'mhs1@sinau.ac.id')->firstOrFail();

        // Dosen & Mahasiswa dilarang mereset password user
        $this->actingAs($dosen)
            ->put(route('tendik.users.reset-password', $mhs1), [
                'password' => 'HackPass123',
                'password_confirmation' => 'HackPass123',
            ])->assertStatus(403);

        // Mahasiswa melihat profil lengkap (Nama, NIM, Email, Kelas) di header, toggle sidebar, & logout hanya di sidebar
        $response = $this->actingAs($mhs1)->get(route('mahasiswa.dashboard'));
        $response->assertStatus(200);
        $response->assertSee($mhs1->name);
        $response->assertSee($mhs1->identity_number);
        $response->assertSee($mhs1->email);
        $response->assertSee('IF-IPL-A');
        $response->assertSee('sidebarToggleBtn');
        $response->assertSee('sidebarLogoutBtn');
        $response->assertDontSee('headerLogoutBtn');
        $response->assertDontSee('UNJANI');
    }

    public function test_tc03_tc04_tc05_tc06_tc07_full_learning_flow(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $dosen = User::where('email', 'dosen@sinau.ac.id')->firstOrFail();
        $mhs2 = User::where('email', 'mhs2@sinau.ac.id')->firstOrFail();

        // 1. Dosen buat kelas baru & dapat token 6 karakter (FR-05, FR-06)
        $this->actingAs($dosen);
        $this->post(route('dosen.classrooms.store'), [
            'class_code' => 'IF-WEB-B',
            'name' => 'Pemrograman Web Lanjut',
            'description' => 'Kelas Laravel',
        ])->assertRedirect();

        $classroom = Classroom::where('class_code', 'IF-WEB-B')->firstOrFail();
        $this->assertSame(6, strlen($classroom->token));

        // 2. Mahasiswa 2 gabung kelas via token (FR-07, FR-08)
        $this->actingAs($mhs2);
        $this->post(route('mahasiswa.classrooms.join'), ['token' => 'SALAH1'])
            ->assertSessionHas('error');

        $this->post(route('mahasiswa.classrooms.join'), ['token' => $classroom->token])
            ->assertRedirect(route('mahasiswa.classrooms.show', $classroom));

        // 3. Dosen unggah materi PDF <= 20MB & tolak > 20MB (FR-09, FR-10)
        $this->actingAs($dosen);
        $validMaterial = UploadedFile::fake()->create('modul-1.pdf', 1024, 'application/pdf');
        $this->post(route('dosen.materials.store', $classroom), [
            'title' => 'Modul 1 Arsitektur',
            'source_type' => 'file',
            'file' => $validMaterial,
        ])->assertSessionHas('success');

        $oversizeMaterial = UploadedFile::fake()->create('terlalu-besar.pdf', 21000, 'application/pdf');
        $this->post(route('dosen.materials.store', $classroom), [
            'title' => 'Modul Besar',
            'source_type' => 'file',
            'file' => $oversizeMaterial,
        ])->assertSessionHasErrors(['file']);

        $material = $classroom->materials()->firstOrFail();

        // Mahasiswa anggota kelas dapat mengunduh materi (FR-12)
        $this->actingAs($mhs2)
            ->get(route('materials.download', $material))
            ->assertStatus(200);

        // 4. Pengumuman & Forum Diskusi (FR-21, FR-22, FR-23)
        $this->actingAs($dosen);
        $this->post(route('dosen.announcements.store', $classroom), [
            'title' => 'Info Kuis Minggu Depan',
            'content' => 'Harap pelajari modul 1.',
        ])->assertSessionHas('success');

        $this->post(route('forum.threads.store', $classroom), [
            'title' => 'Tanya Jawab Modul 1',
            'content' => 'Silakan ajukan pertanyaan di sini.',
        ])->assertSessionHas('success');

        $thread = ForumThread::where('class_id', $classroom->id)->firstOrFail();

        $this->actingAs($mhs2);
        $this->post(route('forum.comments.store', $thread), [
            'comment' => 'Apakah deadline tugas minggu depan?',
        ])->assertSessionHas('success');

        $this->get(route('mahasiswa.classrooms.show', $classroom))
            ->assertStatus(200)
            ->assertSee('Info Kuis Minggu Depan')
            ->assertSee('Apakah deadline tugas minggu depan?');

        // 5. Tugas, Pengumpulan & Deadline Lock (FR-13 s/d FR-17)
        $this->actingAs($dosen);
        $this->post(route('dosen.assignments.store'), [
            'class_id' => $classroom->id,
            'title' => 'Tugas Akhir Bab 1',
            'instructions' => 'Kumpulkan PDF',
            'deadline' => now()->addDays(2)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $openAssignment = Assignment::where('title', 'Tugas Akhir Bab 1')->firstOrFail();

        $closedAssignment = Assignment::create([
            'class_id' => $classroom->id,
            'title' => 'Tugas Terlewat',
            'instructions' => 'Sudah ditutup',
            'deadline' => now()->subHour(),
        ]);

        $this->actingAs($mhs2);
        // Tugas melewati deadline wajib ditolak
        $this->post(route('mahasiswa.assignments.submit', $closedAssignment), [
            'file' => UploadedFile::fake()->create('jawaban.pdf', 500, 'application/pdf'),
        ])->assertSessionHas('error');

        // Tugas aktif berhasil dikumpulkan
        $this->post(route('mahasiswa.assignments.submit', $openAssignment), [
            'file' => UploadedFile::fake()->create('jawaban-mhs2.pdf', 500, 'application/pdf'),
        ])->assertSessionHas('success');

        $submission = Submission::where('assignment_id', $openAssignment->id)
            ->where('student_id', $mhs2->id)
            ->firstOrFail();

        // 6. Penilaian 0-100 & Ekspor PDF/XLSX (FR-18, FR-19, FR-24)
        $this->actingAs($dosen);
        $this->put(route('dosen.submissions.grade', $submission), [
            'score' => 150,
            'feedback' => 'Tidak valid',
        ])->assertSessionHasErrors(['score']);

        $this->put(route('dosen.submissions.grade', $submission), [
            'score' => 92.5,
            'feedback' => 'Sangat baik dan terstruktur.',
        ])->assertSessionHas('success');

        $this->assertSame('Graded', $submission->fresh()->status);

        $xlsxResponse = $this->get(route('dosen.reports.export-xlsx', $classroom));
        $xlsxResponse->assertStatus(200);
        $this->assertStringStartsWith('PK', $xlsxResponse->getContent());

        $pdfResponse = $this->get(route('dosen.reports.export-pdf', $classroom));
        $pdfResponse->assertStatus(200);
        $this->assertStringStartsWith('%PDF-1.4', $pdfResponse->getContent());

        // Mahasiswa melihat nilai & feedback
        $this->actingAs($mhs2)
            ->get(route('mahasiswa.grades.index'))
            ->assertStatus(200)
            ->assertSee('92.50')
            ->assertSee('Sangat baik dan terstruktur.');
    }
}
