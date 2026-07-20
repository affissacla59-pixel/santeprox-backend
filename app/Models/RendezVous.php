<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';

    protected $fillable = [
        'user_id', 'centre_sante_id', 'medecin_id', 'date_rdv', 'heure_rdv',
        'motif', 'statut', 'notes_pro',
    ];

    protected function casts(): array
    {
        return [
            'date_rdv' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function centreSante()
    {
        return $this->belongsTo(CentreSante::class);
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}