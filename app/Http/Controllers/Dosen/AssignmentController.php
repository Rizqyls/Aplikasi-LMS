<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Submission;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $assignments = Assignment::with('classroom')
            ->withCount('submissions')
            ->whereHas('classroom', fn ($q) => $q->where('lecturer_id', $request->user()->id))
            ->latest()
            ->get();

        return view('dosen.assignments.index', [
            'assignments' => $assignments,
        ]);
    }

    public function create(Request $request): View
    {
        $classrooms = Classroom::where('lecturer_id', $request->user()->id)->get();

        return view('dosen.assignments.create', [
            'classrooms' => $classrooms,
            'selectedClassId' => $request->query('class_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'class_id' => ['required', 'exists:classrooms,id'],
                'title' => ['required', 'string', 'max:200'],
                'instructions' => ['required', 'string'],
                'deadline' => ['required', 'date'],
                'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:10240'],
            ],
            [
                'class_id.required' => 'Pilih kelas terlebih dahulu.',
                'title.required' => 'Judul tugas wajib diisi.',
                'instructions.required' => 'Instruksi tugas wajib diisi.',
                'deadline.required' => 'Batas waktu (deadline) wajib diisi.',
            ]
        );

        $classroom = Classroom::findOrFail($validated['class_id']);
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->storeAs('assignments', Str::uuid().'.'.$file->getClientOriginalExtension());
        }

        $assignment = Assignment::create([
            'class_id' => $classroom->id,
            'title' => trim($validated['title']),
            'instructions' => trim($validated['instructions']),
            'deadline' => $validated['deadline'],
            'attachment_path' => $attachmentPath,
        ]);

        ActivityLogger::record($request, $request->user()->id, "Membuat tugas '{$assignment->title}' di {$classroom->class_code}");

        return redirect()
            ->route('dosen.assignments.submissions', $assignment)
            ->with('success', 'Tugas berhasil dipublikasikan.');
    }

    public function submissions(Request $request, Assignment $assignment): View
    {
        $classroom = $assignment->classroom;
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $students = $classroom->students()->orderBy('name')->get();
        $submissionsByStudent = $assignment->submissions()->get()->keyBy('student_id');

        return view('dosen.assignments.submissions', [
            'assignment' => $assignment,
            'classroom' => $classroom,
            'students' => $students,
            'submissionsByStudent' => $submissionsByStudent,
        ]);
    }

    public function downloadSubmission(Request $request, Submission $submission): StreamedResponse|RedirectResponse
    {
        $classroom = $submission->assignment->classroom;
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        if (! Storage::exists($submission->file_path)) {
            return back()->with('error', 'Berkas jawaban mahasiswa tidak ditemukan.');
        }

        $filename = Str::slug($submission->student->identity_number.'-'.$submission->assignment->title).'.'.pathinfo($submission->file_path, PATHINFO_EXTENSION);

        return Storage::download($submission->file_path, $filename);
    }

    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $classroom = $submission->assignment->classroom;
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $validated = $request->validate(
            [
                'score' => ['required', 'numeric', 'min:0', 'max:100'],
                'feedback' => ['nullable', 'string'],
            ],
            [
                'score.required' => 'Nilai wajib diisi.',
                'score.numeric' => 'Nilai harus berupa angka numerik antara 0 sampai 100.',
                'score.min' => 'Nilai harus berupa angka numerik antara 0 sampai 100.',
                'score.max' => 'Nilai harus berupa angka numerik antara 0 sampai 100.',
            ]
        );

        $submission->update([
            'score' => $validated['score'],
            'feedback' => ! empty($validated['feedback']) ? trim($validated['feedback']) : null,
            'status' => 'Graded',
            'graded_at' => now(),
        ]);

        ActivityLogger::record($request, $request->user()->id, "Menilai tugas '{$submission->assignment->title}' untuk {$submission->student->name} (Skor: {$validated['score']})");

        return back()->with('success', 'Nilai dan umpan balik berhasil disimpan.');
    }
}
