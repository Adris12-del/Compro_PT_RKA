<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PollOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'teks_opsi',
        'urutan'
    ];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }
}
