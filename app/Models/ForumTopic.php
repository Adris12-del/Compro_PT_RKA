<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumTopic extends Model
{
    protected $table = 'forum_topics';
    protected $fillable = ['judul', 'slug', 'konten', 'kategori_id', 'user_id', 'status'];

    public function category()
    {
        return $this->belongsTo(ForumCategory::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(ForumReply::class, 'topic_id');
    }
}