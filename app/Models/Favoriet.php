<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favoriet extends Model
{
    protected $table = 'favorieten';

    protected $fillable = ['bezoeker_id', 'kenteken', 'omschrijving', 'verkoopwaarde', 'inkoopwaarde'];
}
