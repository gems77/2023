<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Marche extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_marche', 
        'description', 
        'capacite', 
        'adresse', 
        'telephone', 
        'image', 
        'ville_id'
    ];

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class);
    }

    public function emplacements(): HasMany
    {
        return $this->hasMany(Emplacement::class);
    }
}
