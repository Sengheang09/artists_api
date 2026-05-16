<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'stage_name',
        'gender',
        'date_of_birth',
        'nationality',
        'bio',
        'profile_image',
    ];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function songs()
    {
        return $this->hasMany(Song::class);
    }

    public function awards()
    {
        return $this->hasMany(Award::class);
    }

    public function concerts()
    {
        return $this->hasMany(Concert::class);
    }
}