<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    protected $fillable = [
        'artist_id',
        'title',
        'year',
        'description',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}