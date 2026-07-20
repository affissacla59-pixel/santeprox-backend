<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pharmacie extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nom', 'adresse', 'ville', 'commune', 'telephone',
        'latitude', 'longitude', 'de_garde', 'garde_debut', 'garde_fin',
    ];

    protected function casts(): array
    {
        return [
            'de_garde' => 'boolean',
            'garde_debut' => 'datetime',
            'garde_fin' => 'datetime',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medicaments()
    {
        return $this->belongsToMany(Medicament::class, 'pharmacie_medicament')
            ->withPivot(['quantite', 'disponible', 'prix', 'derniere_maj'])
            ->withTimestamps();
    }

    public function scopeDeGarde($query)
    {
        return $query->where('de_garde', true);
    }

    public function scopeParVille($query, $ville)
    {
        return $query->where('ville', 'like', "%{$ville}%");
    }
}