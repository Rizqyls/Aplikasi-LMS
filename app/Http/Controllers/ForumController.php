<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function storeThread(Request $request, Classroom $classroom): RedirectResponse
    {
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
        ]);

        ForumThread::create([
            'class_id' => $classroom->id,
            'author_id' => $request->user()->id,
            'title' => trim($validated['title']),
            'content' => trim($validated['content']),
            'created_at' => now(),
        ]);

        ActivityLogger::record($request, $request->user()->id, "Membuat topik diskusi di {$classroom->class_code}");

        return back()->with('success', 'Topik diskusi berhasil dibuat.');
    }

    public function storeComment(Request $request, ForumThread $thread): RedirectResponse
    {
        $user = $request->user();
        abort_unless($thread->classroom->canBeAccessedBy($user), 403);

        $validated = $request->validate([
            'comment' => ['required', 'string'],
        ]);

        ForumComment::create([
            'thread_id' => $thread->id,
            'user_id' => $user->id,
            'comment' => trim($validated['comment']),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Komentar diskusi berhasil dikirim.');
    }
}
