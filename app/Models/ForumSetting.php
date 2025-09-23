<?php
// app/Models/ForumSetting.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumSetting extends Model
{
    protected $fillable = [
        'is_open',
        'max_users',
        'allow_attachments',
        'allow_polls'
    ];

    protected $casts = [
        'is_open' => 'boolean',
        'allow_attachments' => 'boolean',
        'allow_polls' => 'boolean'
    ];

    public static function current()
    {
        return static::first() ?? static::create([
            'is_open' => true,
            'max_users' => 100,
            'allow_attachments' => true,
            'allow_polls' => true
        ]);
    }
}