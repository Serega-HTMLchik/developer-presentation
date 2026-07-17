<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'comment',
        'sentiment',
        'category',
        'auto_reply',
        'ai_available',
        'ai_error',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'ai_available' => 'boolean',
        ];
    }
}
