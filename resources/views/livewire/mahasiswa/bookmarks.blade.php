<div class="bookmark-container">
    <h3 class="bookmark-title">📌 Bookmark Saya</h3>

    @if($bookmarks->isEmpty())
        <div class="bookmark-empty">
            ℹ️ Anda belum memiliki bookmark apa pun. Mulai simpan materi, tugas, atau forum favorit Anda!
        </div>
    @else
        @foreach($bookmarks as $bm)
            <div class="bookmark-card">
                <div class="bookmark-content">
                    <span class="bookmark-badge">{{ class_basename($bm->bookmarkable_type) }}</span>

                    <div class="bookmark-title-text">
                        @if($bm->bookmarkable)
                            @php
                                switch($bm->bookmarkable_type){
                                    case 'App\\Models\\Assignment':
                                        $link = route('mahasiswa.assignments.show', $bm->bookmarkable->id);
                                        $title = $bm->bookmarkable->title;
                                        break;
                                    case 'App\\Models\\Material':
                                        $link = route('mahasiswa.materials.show', $bm->bookmarkable->id);
                                        $title = $bm->bookmarkable->title;
                                        break;
                                    case 'App\\Models\\Course':
                                        $link = route('mahasiswa.courses.show', $bm->bookmarkable->id);
                                        $title = $bm->bookmarkable->name;
                                        break;
                                    case 'App\\Models\\Forum':
                                        $link = route('mahasiswa.forum.detail', [
                                            'course' => $bm->bookmarkable->course_id,
                                            'thread' => $bm->bookmarkable->id
                                        ]);
                                        $title = $bm->bookmarkable->title;
                                        break;
                                    default:
                                        $link = '#';
                                        $title = 'Konten';
                                }
                            @endphp
                            <a href="{{ $link }}">{{ $title }}</a>
                        @else
                            <span class="text-muted">Konten sudah dihapus</span>
                        @endif
                    </div>

                    <small class="bookmark-time">
                        📅 Dibookmark {{ $bm->created_at->diffForHumans() }}
                    </small>
                </div>

                <div class="bookmark-action">
                    <button class="bookmark-btn"
                            wire:click="toggleBookmark({{ $bm->bookmarkable_id }}, '{{ addslashes($bm->bookmarkable_type) }}')"
                            title="Hapus Bookmark">
                        {{ isset($bookmarked[$bm->bookmarkable_id]) && $bookmarked[$bm->bookmarkable_id] ? '★' : '☆' }}
                    </button>
                </div>
            </div>
        @endforeach
    @endif
</div>
