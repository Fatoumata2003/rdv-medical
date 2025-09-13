<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageIA extends Model
{
    protected $table = 'messages_ia'; // ← correction ici

    protected $fillable = [
        'user_id',
        'question',
        'reponse',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }
}


