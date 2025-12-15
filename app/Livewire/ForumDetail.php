<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Forum;
use App\Models\Course;
use App\Models\Comment;
use App\Models\Reply;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('mahasiswa.layout')]
class ForumDetail extends Component
{
    public $course;
    public $thread;
    public $deleteCommentId;
    public $deleteReplyId;

    public $commentContent = '';
    public $replyContent = [];
    public $replyTargetComment = null;

    public function mount(Course $course, Forum $thread)
    {
        $this->course = $course;
        $this->thread = $thread->load(['comments.replies.user','user']);
    }

    // ================= COMMENT =================
    public function addComment()
    {
        $this->validate([
            'commentContent' => 'required|min:3',
        ]);

        Comment::create([
            'forum_id' => $this->thread->id,
            'user_id'  => Auth::id(),
            'content'  => $this->commentContent,
        ]);

        $this->commentContent = '';
        $this->thread->refresh();
    }

    public function deleteComment($id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id !== Auth::id()) abort(403);

        $comment->delete();
        $this->thread->refresh();
    }

    // ================= REPLY =================
    public function openReply($commentId)
    {
        $this->replyTargetComment = $commentId;
    }

    public function addReply($commentId)
    {
        $this->validate([
            "replyContent.$commentId" => 'required|min:3'
        ]);

        Reply::create([
            'comment_id' => $commentId,
            'user_id' => Auth::id(),
            'content' => $this->replyContent[$commentId],
        ]);

        $this->replyContent[$commentId] = '';
        $this->replyTargetComment = null;

        $this->thread->refresh();
    }

    public function deleteReply($id)
    {
        $reply = Reply::findOrFail($id);

        if ($reply->user_id !== Auth::id()) abort(403);

        $reply->delete();
        $this->thread->refresh();
    }

    // ================= THREAD =================

    public function deleteThread()
    {
        if ($this->thread->user_id !== Auth::id()) abort(403);

        $this->thread->delete();

        return redirect()->route('mahasiswa.forum.index', $this->course->id);
    }

    public function render()
    {
        return view('livewire.forum-detail');
    }
}
