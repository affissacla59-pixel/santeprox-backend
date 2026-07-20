<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentreSante extends Model
{
    use HasFactory;

    protected $table = 'centres_sante';

    protected $fillable = [
        'user_id', 'nom', 'type', 'adresse', 'ville', 'commune',
        'telephone', 'latitude', 'longitude',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medecins()
    {
        return $this->hasMany(Medecin::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}