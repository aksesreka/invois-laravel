<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    // Allow all columns (message, type, is_active) to be filled
    protected $guarded = [];

    // Optional: Cast 'is_active' to a boolean automatically
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
