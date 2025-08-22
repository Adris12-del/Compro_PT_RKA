<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumReplyEdit extends Model
{
    protected $fillable = ['reply_id', 'editor_id', 'old_content'];

    public function reply()
    {
        return $this->belongsTo(ForumReply::class, 'reply_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
