<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = ['artwork_id', 'status', 'generated_at'];

    public function artwork()
    {
        return $this->belongsTo(Artwork::class);
    }
}
