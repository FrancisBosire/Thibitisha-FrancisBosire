<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class SubSpeciality extends Model
{
    protected $fillable = ['name', 'speciality_id'];

    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }
    public function practitioners(): HasMany
    {
        return $this->hasMany(Practitioner::class);
    }
}
