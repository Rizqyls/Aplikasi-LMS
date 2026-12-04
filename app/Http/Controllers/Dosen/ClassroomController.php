<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        $classrooms = Classroom::where('lecturer_id', $request->user()->id)
            ->withCount(['students', 'materials', 'assignments'])
            ->latest()
            ->get();

        return view('dosen.classrooms.index', [
            'classrooms' => $classrooms,
        ]);
    }

    public function create(): View
    {
        return view('dosen.classrooms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'class_code' => ['required', 'string', 'max:20', 'unique:classrooms,class_code'],
                'name' => ['required', 'string', 'max:150'],
                'description' => ['nullable', 'string'],
            ],
            [
                'class_code.required' => 'Kode kelas wajib diisi.',
                'class_code.unique' => 'Kode kelas tersebut sudah digunakan.',
                'name.required' => 'Nama kelas wajib diisi.',
            ]
        );

        $classroom = Classroom::create([
            'class_code' => strtoupper(trim($validated['class_code'])),
            'name' => trim($validated['name']),
            'description' => ! empty($validated['description']) ? trim($validated['description']) : null,
            'token' => $this->generateUniqueToken(),
            'lecturer_id' => $request->user()->id,
        ]);

        ActivityLogger::record($request, $request->user()->id, "Membuat kelas baru: {$classroom->name} ({$classroom->token})");

        return redirect()
            ->route('dosen.classrooms.show', $classroom)
            ->with('success', "Kelas berhasil dibuat dengan token: {$classroom->token}");
    }

    public function show(Request $request, Classroom $classroom): View
    {
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $classroom->load([
            'students',
            'materials',
            'assignments.submissions',
            'announcements',
            'forumThreads.author',
            'forumThreads.comments.user',
        ]);

        return view('dosen.classrooms.show', [
            'classroom' => $classroom,
        ]);
    }

    private function generateUniqueToken(): string
    {
        do {
            $token = strtoupper(Str::random(6));
        } while (Classroom::where('token', $token)->exists());

        return $token;
    }
}
