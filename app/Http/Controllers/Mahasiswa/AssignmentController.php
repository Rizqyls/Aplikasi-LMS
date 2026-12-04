<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $classIds = $student->enrolledClassrooms()->pluck('classrooms.id');

        $assignments = Assignment::with([
            'classroom',
            'submissions' => fn ($q) => $q->where('student_id', $student->id),
        ])
            ->whereIn('class_id', $classIds)
            ->orderBy('deadline')
            ->get();

        return view('mahasiswa.assignments.index', [
            'assignments' => $assignments,
        ]);
    }

    public function show(Request $request, Assignment $assignment): View
    {
        $student = $request->user();
        abort_unless($assignment->classroom->canBeAccessedBy($student), 403);

        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        return view('mahasiswa.assignments.show', [
            'assignment' => $assignment,
            'classroom' => $assignment->classroom,
            'submission' => $submission,
        ]);
    }

    public function submit(Request $request, Assignment $assignment): RedirectResponse
    {
        $student = $request->user();
        abort_unless($assignment->classroom->canBeAccessedBy($student), 403);

        if ($assignment->isClosed()) {
            return back()->with('error', 'Batas waktu pengumpulan telah berakhir. Formulir ditutup.');
        }

        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing && $existing->status === 'Graded') {
            return back()->with('error', 'Tugas sudah dinilai oleh dosen dan tidak dapat diubah lagi.');
        }

        $validated = $request->validate(
            [
                'file' => ['required', 'file', 'mimes:pdf,zip', 'max:10240'],
            ],
            [
                'file.required' => 'Pilih berkas jawaban terlebih dahulu.',
                'file.mimes' => 'Format berkas jawaban harus PDF atau ZIP.',
                'file.max' => 'Ukuran file terlalu besar. Maksimal 10 MB.',
            ]
        );

        $uploaded = $validated['file'];
        $filename = Str::uuid().'.'.strtolower($uploaded->getClientOriginalExtension());
        $path = $uploaded->storeAs('submissions', $filename);

        if ($existing && $existing->file_path && Storage::exists($existing->file_path)) {
            Storage::delete($existing->file_path);
        }

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'file_path' => $path,
                'submitted_at' => now(),
                'status' => 'Submitted',
            ]
        );

        ActivityLogger::record($request, $student->id, "Mengumpulkan tugas '{$assignment->title}'");

        return back()->with('success', 'Tugas berhasil dikumpulkan tepat waktu.');
    }

    public function grades(Request $request): View
    {
        $submissions = Submission::with(['assignment.classroom'])
            ->where('student_id', $request->user()->id)
            ->latest('submitted_at')
            ->get();

        return view('mahasiswa.grades.index', [
            'submissions' => $submissions,
        ]);
    }
}
