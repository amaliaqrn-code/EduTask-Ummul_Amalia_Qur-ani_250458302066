<div>
    <div class="dashboard-title text-center mb-4">
        <h2>Tambah Mata Kuliah</h2>
    </div>

    <div class="dashboard-card">
        <div class="table-wrapper">
            <table class="table table-sm table-bordered table-striped table-purple">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Dosen Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($availableCourses as $course)
                        <tr>
                            <td>{{ $course->code }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->dosen->user->name ?? '-' }}</td>
                            <td>
                                <button class="btn btn-primary btn-sm"
                                        wire:click="addCourse({{ $course->id }})">
                                    + Tambah
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada mata kuliah tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-center">
            {{ $availableCourses->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
