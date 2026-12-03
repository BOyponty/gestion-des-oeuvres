<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cartel extends Model
{
    use HasFactory;

    // On autorise l'enregistrement de ces champs
    protected $fillable = [
        'artwork_id',
        'status',
        'generated_at'
    ];

    // Un cartel appartient à une seule œuvre
    public function artwork()
    {
        return $this->belongsTo(Artwork::class);
    }
}
