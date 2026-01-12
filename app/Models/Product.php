<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Allow all fields to be filled
    protected $guarded = [];

    // Relationship: A Product belongs to ONE Business
    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
