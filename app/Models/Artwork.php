<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist_name',
        'year',
        'technique',
        'dimensions',
        'image_path',
        'series',
        'status',
        'price',
        'acquisition_date'
    ];

    // Relation avec le cartel
    public function cartel()
    {
        return $this->hasOne(Cartel::class);
    }

    // Relation avec le certificat (C'EST CE QUI MANQUAIT)
    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }
}
