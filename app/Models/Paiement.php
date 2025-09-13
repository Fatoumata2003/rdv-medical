<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = [
        'rendezvous_id',
        'montant',
        'methode',
        'statut',
        'transaction_id',
    ];

    public function rendezvous()
    {
        return $this->belongsTo(Rendezvous::class);
    }
}
