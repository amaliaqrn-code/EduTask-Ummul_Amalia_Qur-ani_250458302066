<?php
namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use App\Models\Assignment;
use App\Models\Bookmark;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('mahasiswa.layout')]
class Assignments extends Component
{
    public $bookmarked = [];
    public $filterDate;

    public function updatedFilterDate($value) {
        if (empty($value)) {
            $this->filterDate = null;
            return;
        }

        // Format menjadi Y-m-d
        $this->filterDate = \Carbon\Carbon::parse($value)->format('Y-m-d');
    }

    public function render() {
        $mahasiswa = Auth::user()->mahasiswa;

        $query = Assignment::whereIn('course_id', $mahasiswa->courses->pluck('id'));

        // FILTER TANGGAL
        if (!empty($this->filterDate)) {
            $query->whereDate('deadline', $this->filterDate);
        }

        $assignments = $query->orderBy('deadline', 'asc')->get();

        return view('livewire.mahasiswa.assignments', [
            'assignments' => $assignments,
            'submissions' => Submission::where('mahasiswa_id', $mahasiswa->id)
                ->get()->keyBy('assignment_id'),
        ]);
    }

    public function mount()
    {
        $userId = Auth::id();
        $type = \App\Models\Assignment::class;

        $bookmarks = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_type', $type)
            ->pluck('bookmarkable_id')
            ->toArray();

        foreach ($bookmarks as $assignmentId) {
            $this->bookmarked[$assignmentId] = true;
        }
    }

    public function toggleBookmark($assignmentId)
    {
        $userId = Auth::id();
        $type = \App\Models\Assignment::class;

        $bookmark = Bookmark::where([
            'user_id' => $userId,
            'bookmarkable_id' => $assignmentId,
            'bookmarkable_type' => $type,
        ])->first();

        if ($bookmark) {
            $bookmark->delete();
            $this->bookmarked[$assignmentId] = false;
        } else {
            Bookmark::create([
                'user_id' => $userId,
                'bookmarkable_id' => $assignmentId,
                'bookmarkable_type' => $type,
            ]);
            $this->bookmarked[$assignmentId] = true;
        }
    }
}
