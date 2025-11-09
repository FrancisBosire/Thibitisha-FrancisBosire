<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'license_id',
        'amount',
        'payment_date',
        'method',
        'status'
    ];

    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }
}
