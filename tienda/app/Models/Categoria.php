<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = ['Nombre'];
}