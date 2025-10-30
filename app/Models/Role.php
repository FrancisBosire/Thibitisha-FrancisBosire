<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory;
    protected $primaryKey = 'id';//defaults
    protected $table= 'roles';
    protected $fillable = ['name', 'description'];
    //created_at and updated_at timestamps are enabled by default

    //relationships
    public function users(): HasMany
    {
        return $this->hasMany(User::class, );
    }
}
