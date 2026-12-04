<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        $classrooms = $request->user()
            ->enrolledClassrooms()
            ->with('lecturer')
            ->withCount(['materials', 'assignments'])
            ->get();

        return view('mahasiswa.classrooms.index', [
            'classrooms' => $classrooms,
        ]);
    }

    public function join(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'token' => ['required', 'string', 'max:10'],
            ],
            [
                'token.required' => 'Token kelas wajib diisi.',
            ]
        );

        $token = strtoupper(trim($validated['token']));
        $classroom = Classroom::where('token', $token)->first();

        if (! $classroom) {
            return back()->with('error', 'Token kelas tidak valid.');
        }

        $student = $request->user();
        $alreadyEnrolled = ClassEnrollment::where('class_id', $classroom->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($alreadyEnrolled) {
            return back()->with('warning', "Anda sudah terdaftar di kelas {$classroom->name}.");
        }

        ClassEnrollment::create([
            'class_id' => $classroom->id,
            'student_id' => $student->id,
            'enrolled_at' => now(),
        ]);

        ActivityLogger::record($request, $student->id, "Bergabung ke kelas {$classroom->name} ({$classroom->token})");

        return redirect()
            ->route('mahasiswa.classrooms.show', $classroom)
            ->with('success', "Berhasil bergabung ke kelas {$classroom->name}.");
    }

    public function show(Request $request, Classroom $classroom): View
    {
        $student = $request->user();
        abort_unless($classroom->canBeAccessedBy($student), 403);

        $classroom->load([
            'lecturer',
            'materials',
            'announcements',
            'assignments.submissions' => fn ($q) => $q->where('student_id', $student->id),
            'forumThreads.author',
            'forumThreads.comments.user',
        ]);

        return view('mahasiswa.classrooms.show', [
            'classroom' => $classroom,
        ]);
    }
}
