<div class="forum-container text-white">
    {{-- Back Button --}}
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <a href="{{ route('mahasiswa.forum.index', $course->id) }}"
           class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Forum
        </a>

        {{-- Delete Post Button (Only for Post Owner) --}}
        @if ($thread->user_id == auth()->id())
            <button wire:click="deleteThread"
                    wire:confirm="Yakin ingin menghapus postingan ini?"
                    class="btn btn-danger">
                <i class="bi bi-trash"></i> Hapus Postingan
            </button>
        @endif
    </div>

    {{-- Thread Detail --}}
    <div class="thread-detail-card">

        {{-- Thread Author & Time --}}
        <div class="thread-meta mb-3">
            <div class="thread-author">
                <img src="{{ $thread->user->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($thread->user->name) }}"
                     alt="{{ $thread->user->name }}">
                <span>{{ $thread->user->name }}</span>
            </div>
            <span class="thread-divider">•</span>
            <span class="thread-time">{{ $thread->created_at->diffForHumans() }}</span>
        </div>

        {{-- THREAD CONTENT --}}
        <div class="thread-content">
            {!! $thread->content !!}
        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">

        {{-- COMMENT SECTION --}}
        <div class="comment-section">
            <h4 class="mb-3">
                <i class="bi bi-chat-dots"></i> Komentar
                <span class="badge bg-secondary ms-2">{{ $thread->comments->count() }}</span>
            </h4>

            {{-- ADD COMMENT FORM --}}
            <form wire:submit.prevent="addComment" class="comment-form mb-4">
                <textarea wire:model.defer="commentContent"
                          class="form-control"
                          rows="3"
                          placeholder="Tulis komentar Anda..."></textarea>
                <button class="btn btn-primary mt-2">
                    <i class="bi bi-send"></i> Kirim Komentar
                </button>
            </form>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">

            {{-- COMMENTS LIST --}}
            @forelse ($thread->comments as $comment)
                <div class="comment-card">

                    {{-- Comment Header --}}
                    <div class="comment-header">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $comment->user->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) }}"
                                 alt="{{ $comment->user->name }}"
                                 class="comment-avatar">
                            <div>
                                <strong class="d-block">{{ $comment->user->name }}</strong>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                        </div>

                        {{-- DELETE COMMENT --}}
                        @if ($comment->user_id == auth()->id())
                            <button wire:click="deleteComment({{ $comment->id }})"
                                    class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        @endif
                    </div>

                    {{-- Comment Content --}}
                    <div class="comment-body">
                        <p class="mb-0">{{ $comment->content }}</p>
                    </div>

                    {{-- Comment Actions --}}
                    <div class="comment-actions">
                        <button wire:click="openReply({{ $comment->id }})"
                                class="btn btn-sm btn-outline-light">
                            <i class="bi bi-reply"></i> Balas
                        </button>
                    </div>

                    {{-- REPLY FORM --}}
                    @if ($replyTargetComment == $comment->id)
                        <form wire:submit.prevent="addReply({{ $comment->id }})"
                              class="reply-form mt-3">
                            <textarea wire:model.defer="replyContent.{{ $comment->id }}"
                                      class="form-control"
                                      rows="2"
                                      placeholder="Tulis balasan..."></textarea>
                            <div class="d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-send"></i> Kirim
                                </button>
                                <button type="button"
                                        wire:click="$set('replyTargetComment', null)"
                                        class="btn btn-sm btn-secondary">
                                    Batal
                                </button>
                            </div>
                        </form>
                    @endif

                    {{-- REPLIES --}}
                    @if($comment->replies->count() > 0)
                        <div class="replies-container">
                            @foreach ($comment->replies as $r)
                                <div class="reply-card">

                                    {{-- Reply Header --}}
                                    <div class="reply-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $r->user->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($r->user->name) }}"
                                                 alt="{{ $r->user->name }}"
                                                 class="reply-avatar">
                                            <div>
                                                <strong class="d-block">{{ $r->user->name }}</strong>
                                                <small class="text-muted">{{ $r->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>

                                        {{-- DELETE REPLY --}}
                                        @if ($r->user_id == auth()->id())
                                            <button wire:click="deleteReply({{ $r->id }})"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </div>

                                    {{-- Reply Content --}}
                                    <div class="reply-body">
                                        <p class="mb-0">{{ $r->content }}</p>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-chat-dots" style="font-size: 48px; opacity: 0.3;"></i>
                    <p class="mt-3 text-muted">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
