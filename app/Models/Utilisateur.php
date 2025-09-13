<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relations
    public function rendezvousPatient()
    {
        return $this->hasMany(Rendezvous::class, 'patient_id');
    }

    public function rendezvousMedecin()
    {
        return $this->hasMany(Rendezvous::class, 'medecin_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function messagesIA()
    {
        return $this->hasMany(MessageIA::class);
    }
}
