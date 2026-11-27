<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'status',
        'is_archived',
    ];

    protected $casts = [
        'is_archived' => 'boolean',
    ];
}