<?php
// Migration untuk tabel replies yang mendukung berbagai jenis media
// database/migrations/create_forum_replies_table.php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForumRepliesTable extends Migration
{
    public function up()
    {
        Schema::create('forum_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained('forum_topics')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('content')->nullable(); // Nullable karena bisa reply hanya dengan media

            // Media attachments
            $table->enum('reply_type', ['text', 'image', 'file', 'voice_note', 'location', 'contact', 'poll'])
                ->default('text');

            // JSON untuk menyimpan metadata media
            $table->json('media_data')->nullable();

            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_reported')->default(false);

            // Timestamps
            $table->timestamps();
            $table->softDeletes();

            $table->index(['topic_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('forum_replies');
    }
}

// Migration untuk tabel polling
// database/migrations/create_forum_polls_table.php

class CreateForumPollsTable extends Migration
{
    public function up()
    {
        Schema::create('forum_polls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained('forum_topics')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->string('question');
            $table->json('options'); // Array opsi polling
            $table->boolean('multiple_choice')->default(false);
            $table->boolean('anonymous_votes')->default(false);
            $table->datetime('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('forum_polls');
    }
}

// Migration untuk votes polling
class CreatePollVotesTable extends Migration
{
    public function up()
    {
        Schema::create('poll_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained('forum_polls')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->json('selected_options'); // Array pilihan yang dipilih
            $table->timestamps();

            $table->unique(['poll_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('poll_votes');
    }
}

// Model ForumReply
// app/Models/ForumReply.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumReply extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'topic_id',
        'user_id',
        'content',
        'reply_type',
        'media_data',
        'is_active',
        'is_reported'
    ];

    protected $casts = [
        'media_data' => 'array',
        'is_active' => 'boolean',
        'is_reported' => 'boolean',
    ];

    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope untuk reply aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helper methods untuk jenis media
    public function isImage()
    {
        return $this->reply_type === 'image';
    }

    public function isVoiceNote()
    {
        return $this->reply_type === 'voice_note';
    }

    public function isLocation()
    {
        return $this->reply_type === 'location';
    }

    public function isContact()
    {
        return $this->reply_type === 'contact';
    }

    public function getMediaUrl()
    {
        if (in_array($this->reply_type, ['image', 'file', 'voice_note'])) {
            return $this->media_data['url'] ?? null;
        }
        return null;
    }

    public function getLocationData()
    {
        if ($this->reply_type === 'location') {
            return $this->media_data;
        }
        return null;
    }

    public function getContactData()
    {
        if ($this->reply_type === 'contact') {
            return $this->media_data;
        }
        return null;
    }
}

// Model ForumPoll
// app/Models/ForumPoll.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumPoll extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'created_by',
        'question',
        'options',
        'multiple_choice',
        'anonymous_votes',
        'ends_at',
        'is_active'
    ];

    protected $casts = [
        'options' => 'array',
        'multiple_choice' => 'boolean',
        'anonymous_votes' => 'boolean',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function votes()
    {
        return $this->hasMany(PollVote::class, 'poll_id');
    }

    public function hasUserVoted($userId)
    {
        return $this->votes()->where('user_id', $userId)->exists();
    }

    public function isExpired()
    {
        return $this->ends_at && now()->isAfter($this->ends_at);
    }

    public function getVoteCount($optionIndex)
    {
        return $this->votes()
            ->whereJsonContains('selected_options', $optionIndex)
            ->count();
    }

    public function getTotalVotes()
    {
        return $this->votes()->count();
    }
}

// Model PollVote
// app/Models/PollVote.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PollVote extends Model
{
    protected $fillable = ['poll_id', 'user_id', 'selected_options'];

    protected $casts = [
        'selected_options' => 'array',
    ];

    public function poll()
    {
        return $this->belongsTo(ForumPoll::class, 'poll_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}