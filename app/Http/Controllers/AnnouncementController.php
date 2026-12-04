<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Classroom;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function store(Request $request, Classroom $classroom): RedirectResponse
    {
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
        ]);

        Announcement::create([
            'class_id' => $classroom->id,
            'title' => trim($validated['title']),
            'content' => trim($validated['content']),
            'created_at' => now(),
        ]);

        ActivityLogger::record($request, $request->user()->id, "Membuat pengumuman di kelas {$classroom->class_code}");

        return back()->with('success', 'Pengumuman kelas berhasil dipublikasikan.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($announcement->classroom->lecturer_id === $request->user()->id, 403);

        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
