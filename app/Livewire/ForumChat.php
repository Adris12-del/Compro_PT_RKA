<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ForumMessage;
use Illuminate\Support\Facades\Auth;

class ForumChat extends Component
{
    use WithFileUploads;

    public $messageText;
    public $attachment;
    public $replyTo;

    protected $rules = [
        'messageText' => 'nullable|string|max:2000',
        'attachment' => 'nullable|file|max:5120', // 5MB
    ];

    public function sendMessage()
    {
        $this->validate();

        $path = null;
        if ($this->attachment) {
            $path = $this->attachment->store('forum', 'public');
        }

        ForumMessage::create([
            'user_id' => Auth::id(),
            'message' => $this->messageText,
            'attachment' => $path,
            'reply_to_id' => $this->replyTo,
        ]);

        $this->reset(['messageText', 'attachment', 'replyTo']);
    }

    public function setReply($id)
    {
        $this->replyTo = $id;
    }

    public function render()
    {
        return view('livewire.forum-chat', [
            'messages' => ForumMessage::with('user', 'replyTo')->latest()->take(30)->get()->reverse(),
        ]);
    }
}
