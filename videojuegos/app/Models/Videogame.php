<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Videogame extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'genre_id', 'developer', 'price', 'release_date'];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}