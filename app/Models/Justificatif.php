<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Justificatif extends Model
{
    protected $fillable = [
        'rendezvous_id',
        'chemin_fichier',
        'envoye_email',
    ];

    public function rendezvous()
    {
        return $this->belongsTo(Rendezvous::class);
    }
}
