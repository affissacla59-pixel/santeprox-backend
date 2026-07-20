<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'dci', 'forme', 'dosage', 'categorie', 'necessite_ordonnance',
    ];

    protected function casts(): array
    {
        return [
            'necessite_ordonnance' => 'boolean',
        ];
    }

    public function pharmacies()
    {
        return $this->belongsToMany(Pharmacie::class, 'pharmacie_medicament')
            ->withPivot(['quantite', 'disponible', 'prix', 'derniere_maj'])
            ->withTimestamps();
    }
}