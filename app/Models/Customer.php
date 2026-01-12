<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Allow all fields to be filled (mass assignment)
    protected $guarded = [];

    // Relationship: A Customer belongs to ONE Business
    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    // Relationship: A Customer has MANY Invoices
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
