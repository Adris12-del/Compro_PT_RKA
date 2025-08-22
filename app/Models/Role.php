<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['nama'];
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function isAdmin(): bool
    {
        return $this->role?->nama === 'admin';
    }

    public function isModerator(): bool
    {
        return $this->role?->nama === 'moderator';
    }

    public function isUser(): bool
    {
        return $this->role?->nama === 'user';
    }

}
