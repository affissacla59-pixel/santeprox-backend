<?php

namespace Database\Seeders;

use App\Models\CentreSante;
use App\Models\Medecin;
use App\Models\Medicament;
use App\Models\Pharmacie;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nom' => 'Admin', 'email' => 'admin@santeprox.bj',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        $proPharma = User::create([
            'nom' => 'Pharmacie du Port', 'email' => 'pharmacie@santeprox.bj',
            'password' => Hash::make('password'), 'role' => 'pro', 'valide' => true,
        ]);

        $pharmacie = Pharmacie::create([
            'user_id' => $proPharma->id,
            'nom' => 'Pharmacie du Port',
            'adresse' => 'Boulevard de la Marina',
            'ville' => 'Cotonou',
            'commune' => 'Cotonou 1er arrondissement',
            'telephone' => '+229 21 30 00 00',
            'latitude' => 6.3654,
            'longitude' => 2.4183,
            'de_garde' => true,
            'garde_debut' => now(),
            'garde_fin' => now()->addDay(),
        ]);

        $proCentre = User::create([
            'nom' => 'Centre de Santé Akpakpa', 'email' => 'centre@santeprox.bj',
            'password' => Hash::make('password'), 'role' => 'pro',
        ]);

        $centre = CentreSante::create([
            'user_id' => $proCentre->id,
            'nom' => 'Centre de Santé Akpakpa',
            'type' => 'centre_sante',
            'adresse' => 'Rue 240, Akpakpa',
            'ville' => 'Cotonou',
            'commune' => 'Akpakpa',
            'telephone' => '+229 21 33 00 00',
            'latitude' => 6.3703,
            'longitude' => 2.4412,
        ]);

        Medecin::create([
            'centre_sante_id' => $centre->id,
            'nom' => 'Dr. Amadou Koffi',
            'specialite' => 'Médecine générale',
            'telephone' => '+229 97 00 00 00',
            'disponibilites' => [
                'lundi' => ['08:00-12:00', '14:00-17:00'],
                'mercredi' => ['08:00-12:00'],
            ],
        ]);

        User::create([
            'nom' => 'Doe', 'prenom' => 'Jean', 'email' => 'client@santeprox.bj',
            'password' => Hash::make('password'), 'role' => 'client',
        ]);

        $paracetamol = Medicament::create([
            'nom' => 'Paracétamol', 'dci' => 'Paracétamol', 'forme' => 'Comprimé',
            'dosage' => '500mg', 'categorie' => 'Antalgique', 'necessite_ordonnance' => false,
        ]);

        $amoxicilline = Medicament::create([
            'nom' => 'Amoxicilline', 'dci' => 'Amoxicilline', 'forme' => 'Gélule',
            'dosage' => '500mg', 'categorie' => 'Antibiotique', 'necessite_ordonnance' => true,
        ]);

        $pharmacie->medicaments()->attach([
            $paracetamol->id => ['quantite' => 120, 'disponible' => true, 'prix' => 500, 'derniere_maj' => now()],
            $amoxicilline->id => ['quantite' => 0, 'disponible' => false, 'prix' => 1500, 'derniere_maj' => now()],
        ]);
    }
}