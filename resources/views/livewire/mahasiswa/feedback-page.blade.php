<div class="container mt-4">
    <h3 class="text-white mb-4">Feedback & Penilaian Dosen</h3>

    @if($feedbacks->isEmpty())
        <div class="alert alert-info">
            Anda belum memiliki feedback dari dosen.
        </div>
    @else
        @foreach($feedbacks as $fb)
            <div class="dashboard-card mb-3">
                <h5 class="fw-bold text-white mb-3">
                    @if($fb->assignment)
                        {{ $fb->assignment->title }}
                    @else
                        Penilaian Dosen
                    @endif
                </h5>

                @if($fb->assignment && $fb->assignment->course)
                    <div class="mb-3 text-white">
                        <strong>Mata Kuliah:</strong> {{ $fb->assignment->course->name }}
                    </div>
                @endif

                <p class="mb-3 text-white">
                    <strong>Feedback Dosen:</strong><br>
                    {{ $fb->comment }}
                </p>

                <p class="mb-3 text-white">
                    <strong>Nilai:</strong>
                    @if($fb->score !== null)
                        <span class="badge bg-primary">{{ $fb->score }}</span>
                    @else
                        <span class="text-muted">Belum ada nilai</span>
                    @endif
                </p>

                @if($fb->dosen)
                    <small class="text-white opacity-75">
                        Diberikan oleh: {{ $fb->dosen->user->name ?? 'Dosen' }} |
                        {{ $fb->created_at->diffForHumans() }}
                    </small>
                @endif
            </div>
        @endforeach
    @endif
</div>
