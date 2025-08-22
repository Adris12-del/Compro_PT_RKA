<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Poll extends Model
{
    use HasFactory;

    /*************  ✨ Windsurf Command 🌟  *************/
    /**
     * The user that created the poll.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    protected $fillable = [
        'pertanyaan',
        'creator_id',
        'multiple_choice',

        /**
         * The options of the poll.
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
        /*******  bec70a9f-3e3d-45b4-92d9-f5bd9ebb4b1f  *******/
        'anonymous_votes',
        'ends_at'
    ];

    protected $casts = [
        'multiple_choice' => 'boolean',
        'anonymous_votes' => 'boolean',
        'ends_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function options()
    {
        return $this->hasMany(PollOption::class);
    }

    public function votes()
    {
        return $this->hasMany(PollVote::class);
    }

    /** Cek apakah user sudah vote */
    public function hasUserVoted($userId)
    {
        return $this->votes()->where('user_id', $userId)->exists();
    }

    /** Cek apakah polling sudah berakhir */
    public function isExpired()
    {
        return $this->ends_at && $this->ends_at->isPast();
    }
    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }

}
