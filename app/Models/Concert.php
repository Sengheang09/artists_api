<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    protected $fillable = [
        'artist_id',
        'title',
        'location',
        'concert_date',
        'description',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}