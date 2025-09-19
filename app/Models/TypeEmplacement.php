<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class TypeEmplacement extends Model
{
    use HasFactory;

    protected $fillable = ['libelle'];

    public function emplacements(): HasMany
    {
        return $this->hasMany(Emplacement::class);
    }
}
