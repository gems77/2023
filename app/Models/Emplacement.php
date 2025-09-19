<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Emplacement extends Model
{
    use HasFactory;

    protected $fillable = ['numero', 'marche_id', 'type_emplacement_id'];

    public function marche(): BelongsTo
    {
        return $this->belongsTo(Marche::class);
    }

    public function typeEmplacement(): BelongsTo
    {
        return $this->belongsTo(TypeEmplacement::class);
    }
}
