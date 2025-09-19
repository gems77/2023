<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Ville extends Model
{
    use HasFactory;

    protected $fillable = ['nom_ville'];

    public function marches(): HasMany
    {
        return $this->hasMany(Marche::class);
    }
}
