<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maison extends Model

{
    protected $fillable = [

        'nom',
        'ville',
        'prix',
        'image'

    ];
}