<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rendezvous extends Model
{
    protected $table = 'rendezvous';

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_heure',
        'motif',
        'statut',
        'mode_paiement',
        'statut_paiement',
        'reference',
    ];

    public function medecin()
    {
        return $this->belongsTo(\App\Models\Utilisateur::class, 'medecin_id');
    }

    public function patient()
    {
        return $this->belongsTo(\App\Models\Utilisateur::class, 'patient_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    public function justificatif()
    {
        return $this->hasOne(Justificatif::class);
    }
}
