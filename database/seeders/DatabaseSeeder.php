<?php

namespace Database\Seeders;

use App\Models\CentreSante;
use App\Models\Medecin;
use App\Models\Medicament;
use App\Models\Pharmacie;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. UTILISATEURS DE BASE (admin + client démo)
        // ============================================================
        User::create([
            'nom' => 'Admin', 'email' => 'admin@santeprox.bj',
            'password' => Hash::make('password'), 'role' => 'admin', 'valide' => true,
        ]);

        $client = User::create([
            'nom' => 'Doe', 'prenom' => 'Jean', 'email' => 'client@santeprox.bj',
            'password' => Hash::make('password'), 'role' => 'client', 'valide' => true,
        ]);

        // ============================================================
        // 2. CATALOGUE DE MÉDICAMENTS
        // ============================================================
        $medicaments = collect([
            ['nom' => 'Paracétamol', 'dci' => 'Paracétamol', 'forme' => 'Comprimé', 'dosage' => '500mg', 'categorie' => 'Antalgique', 'necessite_ordonnance' => false],
            ['nom' => 'Ibuprofène', 'dci' => 'Ibuprofène', 'forme' => 'Comprimé', 'dosage' => '400mg', 'categorie' => 'Anti-inflammatoire', 'necessite_ordonnance' => false],
            ['nom' => 'Amoxicilline', 'dci' => 'Amoxicilline', 'forme' => 'Gélule', 'dosage' => '500mg', 'categorie' => 'Antibiotique', 'necessite_ordonnance' => true],
            ['nom' => 'Metformine', 'dci' => 'Metformine', 'forme' => 'Comprimé', 'dosage' => '850mg', 'categorie' => 'Antidiabétique', 'necessite_ordonnance' => true],
            ['nom' => 'Amlodipine', 'dci' => 'Amlodipine', 'forme' => 'Comprimé', 'dosage' => '5mg', 'categorie' => 'Antihypertenseur', 'necessite_ordonnance' => true],
            ['nom' => 'Artéméther-Luméfantrine', 'dci' => 'Artéméther/Luméfantrine', 'forme' => 'Comprimé', 'dosage' => '20mg/120mg', 'categorie' => 'Antipaludéen', 'necessite_ordonnance' => false],
            ['nom' => 'Oméprazole', 'dci' => 'Oméprazole', 'forme' => 'Gélule', 'dosage' => '20mg', 'categorie' => 'Antiacide', 'necessite_ordonnance' => false],
            ['nom' => 'Sels de réhydratation orale', 'dci' => 'SRO', 'forme' => 'Sachet', 'dosage' => 'Standard OMS', 'categorie' => 'Réhydratation', 'necessite_ordonnance' => false],
            ['nom' => 'Vitamine C', 'dci' => 'Acide ascorbique', 'forme' => 'Comprimé effervescent', 'dosage' => '1000mg', 'categorie' => 'Complément', 'necessite_ordonnance' => false],
            ['nom' => 'Amoxicilline + Acide clavulanique', 'dci' => 'Co-amoxiclav', 'forme' => 'Comprimé', 'dosage' => '1g', 'categorie' => 'Antibiotique', 'necessite_ordonnance' => true],
            ['nom' => 'Salbutamol', 'dci' => 'Salbutamol', 'forme' => 'Aérosol', 'dosage' => '100µg/dose', 'categorie' => 'Bronchodilatateur', 'necessite_ordonnance' => true],
            ['nom' => 'Diclofénac', 'dci' => 'Diclofénac', 'forme' => 'Gel', 'dosage' => '1%', 'categorie' => 'Anti-inflammatoire', 'necessite_ordonnance' => false],
        ])->map(fn ($m) => Medicament::create($m));

        // ============================================================
        // 3. PHARMACIES (Cotonou + communes voisines)
        // ============================================================
        $pharmaciesData = [
            [
                'nom' => 'Pharmacie du Port', 'adresse' => 'Boulevard de la Marina',
                'ville' => 'Cotonou', 'commune' => 'Cotonou 1er arrondissement',
                'telephone' => '+229 21 30 00 00', 'latitude' => 6.3654, 'longitude' => 2.4183,
                'de_garde' => true,
            ],
            [
                'nom' => 'Pharmacie Akpakpa', 'adresse' => 'Rue 240, Akpakpa',
                'ville' => 'Cotonou', 'commune' => 'Akpakpa',
                'telephone' => '+229 21 33 12 45', 'latitude' => 6.3703, 'longitude' => 2.4412,
                'de_garde' => true,
            ],
            [
                'nom' => 'Pharmacie Cadjehoun', 'adresse' => 'Carrefour Cadjehoun',
                'ville' => 'Cotonou', 'commune' => 'Cadjehoun',
                'telephone' => '+229 21 30 56 78', 'latitude' => 6.3572, 'longitude' => 2.3906,
                'de_garde' => false,
            ],
            [
                'nom' => 'Pharmacie Fidjrossè', 'adresse' => 'Route de Fidjrossè',
                'ville' => 'Cotonou', 'commune' => 'Fidjrossè',
                'telephone' => '+229 21 30 89 10', 'latitude' => 6.3521, 'longitude' => 2.3745,
                'de_garde' => true,
            ],
            [
                'nom' => 'Pharmacie Dantokpa', 'adresse' => 'Avenue du Marché Dantokpa',
                'ville' => 'Cotonou', 'commune' => 'Cotonou 2e arrondissement',
                'telephone' => '+229 21 31 22 33', 'latitude' => 6.3629, 'longitude' => 2.4310,
                'de_garde' => false,
            ],
            [
                'nom' => 'Pharmacie Gbégamey', 'adresse' => 'Carrefour Gbégamey',
                'ville' => 'Cotonou', 'commune' => 'Gbégamey',
                'telephone' => '+229 21 33 44 55', 'latitude' => 6.3819, 'longitude' => 2.4177,
                'de_garde' => true,
            ],
            [
                'nom' => 'Pharmacie Godomey Centre', 'adresse' => 'Carrefour Godomey',
                'ville' => 'Abomey-Calavi', 'commune' => 'Godomey',
                'telephone' => '+229 21 03 67 89', 'latitude' => 6.3833, 'longitude' => 2.3167,
                'de_garde' => false,
            ],
            [
                'nom' => 'Pharmacie Sainte Rita', 'adresse' => 'Rue des Cheminots',
                'ville' => 'Cotonou', 'commune' => 'Cotonou 3e arrondissement',
                'telephone' => '+229 21 31 90 12', 'latitude' => 6.3675, 'longitude' => 2.4258,
                'de_garde' => true,
            ],
        ];

        $pharmacies = collect();
        foreach ($pharmaciesData as $i => $data) {
            $pro = User::create([
                'nom' => $data['nom'],
                'email' => 'pharmacie'.($i + 1).'@santeprox.bj',
                'telephone' => $data['telephone'],
                'password' => Hash::make('password'),
                'role' => 'pro',
                'valide' => true,
            ]);

            $pharmacie = Pharmacie::create([
                'user_id' => $pro->id,
                'nom' => $data['nom'],
                'adresse' => $data['adresse'],
                'ville' => $data['ville'],
                'commune' => $data['commune'],
                'telephone' => $data['telephone'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'de_garde' => $data['de_garde'],
                'garde_debut' => $data['de_garde'] ? now()->subHours(2) : null,
                'garde_fin' => $data['de_garde'] ? now()->addHours(22) : null,
            ]);

            $pharmacies->push($pharmacie);
        }

        // ============================================================
        // 4. STOCK : chaque pharmacie reçoit un stock aléatoire réaliste
        // ============================================================
        foreach ($pharmacies as $pharmacie) {
            foreach ($medicaments as $medicament) {
                // ~80% de chance qu'un médicament soit en stock
                $enStock = rand(1, 100) <= 80;
                $quantite = $enStock ? rand(5, 200) : 0;

                $pharmacie->medicaments()->attach($medicament->id, [
                    'quantite' => $quantite,
                    'disponible' => $quantite > 0,
                    'prix' => rand(300, 3000),
                    'derniere_maj' => now()->subDays(rand(0, 10)),
                ]);
            }
        }

        // ============================================================
        // 5. CENTRES DE SANTÉ + MÉDECINS
        // ============================================================
        $centresData = [
            [
                'nom' => 'Centre de Santé Akpakpa', 'type' => 'centre_sante',
                'adresse' => 'Rue 240, Akpakpa', 'ville' => 'Cotonou', 'commune' => 'Akpakpa',
                'telephone' => '+229 21 33 00 00', 'latitude' => 6.3703, 'longitude' => 2.4412,
                'medecins' => [
                    ['nom' => 'Dr. Amadou Koffi', 'specialite' => 'Médecine générale', 'telephone' => '+229 97 00 00 00'],
                    ['nom' => 'Dr. Fatima Bello', 'specialite' => 'Pédiatrie', 'telephone' => '+229 97 00 00 01'],
                ],
            ],
            [
                'nom' => 'Clinique Louis Pasteur', 'type' => 'clinique',
                'adresse' => 'Avenue Steinmetz', 'ville' => 'Cotonou', 'commune' => 'Cotonou 1er arrondissement',
                'telephone' => '+229 21 30 11 22', 'latitude' => 6.3639, 'longitude' => 2.4256,
                'medecins' => [
                    ['nom' => 'Dr. Éric Houngbédji', 'specialite' => 'Cardiologie', 'telephone' => '+229 97 11 22 33'],
                    ['nom' => 'Dr. Sandrine Adjovi', 'specialite' => 'Gynécologie', 'telephone' => '+229 97 11 22 34'],
                ],
            ],
            [
                'nom' => 'Hôpital de Zone Suru-Léré', 'type' => 'hopital',
                'adresse' => 'Suru-Léré', 'ville' => 'Cotonou', 'commune' => 'Suru-Léré',
                'telephone' => '+229 21 33 55 66', 'latitude' => 6.3736, 'longitude' => 2.4325,
                'medecins' => [
                    ['nom' => 'Dr. Paul Dossou-Yovo', 'specialite' => 'Chirurgie générale', 'telephone' => '+229 97 22 33 44'],
                    ['nom' => 'Dr. Bernadette Zinsou', 'specialite' => 'Médecine interne', 'telephone' => '+229 97 22 33 45'],
                ],
            ],
            [
                'nom' => 'Cabinet Médical Fidjrossè', 'type' => 'cabinet_medical',
                'adresse' => 'Route de Fidjrossè', 'ville' => 'Cotonou', 'commune' => 'Fidjrossè',
                'telephone' => '+229 21 30 77 88', 'latitude' => 6.3521, 'longitude' => 2.3745,
                'medecins' => [
                    ['nom' => 'Dr. Rachidi Alassane', 'specialite' => 'Dermatologie', 'telephone' => '+229 97 33 44 55'],
                ],
            ],
        ];

        foreach ($centresData as $data) {
            $pro = User::create([
                'nom' => $data['nom'],
                'email' => strtolower(str_replace([' ', "'"], ['-', ''], $data['nom'])).'@santeprox.bj',
                'telephone' => $data['telephone'],
                'password' => Hash::make('password'),
                'role' => 'pro',
                'valide' => true,
            ]);

            $centre = CentreSante::create([
                'user_id' => $pro->id,
                'nom' => $data['nom'],
                'type' => $data['type'],
                'adresse' => $data['adresse'],
                'ville' => $data['ville'],
                'commune' => $data['commune'],
                'telephone' => $data['telephone'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
            ]);

            foreach ($data['medecins'] as $m) {
                Medecin::create([
                    'centre_sante_id' => $centre->id,
                    'nom' => $m['nom'],
                    'specialite' => $m['specialite'],
                    'telephone' => $m['telephone'],
                    'disponibilites' => [
                        'lundi' => ['08:00-12:00', '14:00-17:00'],
                        'mercredi' => ['08:00-12:00'],
                        'vendredi' => ['08:00-12:00', '14:00-16:00'],
                    ],
                ]);
            }
        }

        // ============================================================
        // 6. RENDEZ-VOUS DE DÉMONSTRATION pour le client test
        // ============================================================
        $premierCentre = CentreSante::first();
        $premierMedecin = Medecin::first();

        RendezVous::create([
            'user_id' => $client->id,
            'centre_sante_id' => $premierCentre->id,
            'medecin_id' => $premierMedecin->id,
            'date_rdv' => now()->addDays(3)->format('Y-m-d'),
            'heure_rdv' => '10:00',
            'motif' => 'Consultation de routine',
            'statut' => 'en_attente',
        ]);

        RendezVous::create([
            'user_id' => $client->id,
            'centre_sante_id' => $premierCentre->id,
            'medecin_id' => $premierMedecin->id,
            'date_rdv' => now()->subDays(10)->format('Y-m-d'),
            'heure_rdv' => '14:30',
            'motif' => 'Suivi tension artérielle',
            'statut' => 'termine',
        ]);

        $this->command->info('✅ Base de données peuplée : '
            .Pharmacie::count().' pharmacies, '
            .CentreSante::count().' centres de santé, '
            .Medecin::count().' médecins, '
            .Medicament::count().' médicaments, '
            .RendezVous::count().' rendez-vous.');
    }
}