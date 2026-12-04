<div class="card border-0 shadow-sm" id="forum">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Forum Diskusi Kelas</h2>
    </div>
    <div class="card-body">
        @if ($isLecturer)
            <form method="POST" action="{{ route('forum.threads.store', $classroom) }}" class="border rounded-3 p-3 bg-light mb-4">
                @csrf
                <div class="fw-semibold small mb-2">Buat Topik Diskusi Baru</div>
                <div class="mb-2">
                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Judul topik diskusi" required>
                </div>
                <div class="mb-2">
                    <textarea name="content" rows="2" class="form-control form-control-sm" placeholder="Tulis pertanyaan atau pemantik diskusi..." required></textarea>
                </div>
                <button type="submit" class="btn btn-sinau-primary btn-sm">Terbitkan Topik</button>
            </form>
        @endif

        @forelse ($classroom->forumThreads as $thread)
            <div class="border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <h3 class="h6 fw-bold mb-0">{{ $thread->title }}</h3>
                    <small class="text-muted">{{ $thread->created_at?->format('d M Y, H:i') }}</small>
                </div>
                <div class="small text-muted mb-2">Oleh: {{ $thread->author->name }} ({{ strtoupper($thread->author->role) }})</div>
                <p class="small mb-3">{{ $thread->content }}</p>

                <div class="ps-3 border-start border-2">
                    @foreach ($thread->comments as $comment)
                        <div class="mb-2 pb-2 border-bottom">
                            <div class="small fw-semibold">
                                {{ $comment->user->name }}
                                <span class="badge text-bg-light border text-uppercase ms-1">{{ $comment->user->role }}</span>
                                <span class="text-muted fw-normal ms-1">{{ $comment->created_at?->diffForHumans() }}</span>
                            </div>
                            <div class="small text-secondary">{{ $comment->comment }}</div>
                        </div>
                    @endforeach

                    <form method="POST" action="{{ route('forum.comments.store', $thread) }}" class="d-flex gap-2 mt-2">
                        @csrf
                        <input type="text" name="comment" class="form-control form-control-sm" placeholder="Tulis balasan komentar..." required>
                        <button type="submit" class="btn btn-outline-primary btn-sm text-nowrap">Kirim</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-muted small py-3">Belum ada topik diskusi di kelas ini.</div>
        @endforelse
    </div>
</div>
