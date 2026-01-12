<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    // Allow all fields to be filled
    protected $guarded = [];

    // Relationship: An Item belongs to ONE Invoice
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
