<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favoriet extends Model
{
    protected $table = 'favorieten';

    protected $fillable = ['kenteken', 'omschrijving', 'verkoopwaarde', 'inkoopwaarde'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
