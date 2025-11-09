<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PractitionerDocument extends Model
{
    protected $fillable = [
        'practitioner_id',
        'document_type',
        'file_path',
        'uploaded_at'
    ];

    public function practitioner(): BelongsTo
    {
        return $this->belongsTo(Practitioner::class);
    }
}
