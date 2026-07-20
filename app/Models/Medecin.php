<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;

    protected $fillable = [
        'centre_sante_id', 'nom', 'specialite', 'telephone', 'disponibilites',
    ];

    protected function casts(): array
    {
        return [
            'disponibilites' => 'array',
        ];
    }

    public function centreSante()
    {
        return $this->belongsTo(CentreSante::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}