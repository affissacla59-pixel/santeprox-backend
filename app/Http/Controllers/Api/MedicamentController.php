<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Models\Pharmacie;
use Illuminate\Http\Request;

class MedicamentController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicament::query();

        if ($request->filled('q')) {
            $query->where('nom', 'like', "%{$request->q}%")
                ->orWhere('dci', 'like', "%{$request->q}%");
        }

        return response()->json($query->orderBy('nom')->paginate(30));
    }

    public function disponibilite(Request $request)
    {
        $request->validate([
            'medicament' => 'required|string',
        ]);

        $medicament = Medicament::where('nom', 'like', "%{$request->medicament}%")->first();

        if (! $medicament) {
            return response()->json(['message' => 'Médicament introuvable', 'pharmacies' => []]);
        }

        $pharmaciesQuery = $medicament->pharmacies()
            ->wherePivot('disponible', true)
            ->wherePivot('quantite', '>', 0);

        if ($request->filled('ville')) {
            $pharmaciesQuery->where('ville', 'like', "%{$request->ville}%");
        }

        return response()->json([
            'medicament' => $medicament,
            'pharmacies' => $pharmaciesQuery->get([
                'pharmacies.id', 'pharmacies.nom', 'pharmacies.adresse',
                'pharmacies.ville', 'pharmacies.commune', 'pharmacies.telephone',
                'pharmacies.latitude', 'pharmacies.longitude',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'dci' => 'nullable|string|max:255',
            'forme' => 'nullable|string|max:100',
            'dosage' => 'nullable|string|max:100',
            'categorie' => 'nullable|string|max:100',
            'necessite_ordonnance' => 'boolean',
        ]);

        return response()->json(Medicament::create($data), 201);
    }

    public function updateStock(Request $request, Pharmacie $pharmacie)
    {
        if ($pharmacie->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, "Vous n'êtes pas autorisé à gérer le stock de cette pharmacie.");
        }

        $data = $request->validate([
            'medicament_id' => 'required|exists:medicaments,id',
            'quantite' => 'required|integer|min:0',
            'prix' => 'nullable|numeric|min:0',
        ]);

        $pharmacie->medicaments()->syncWithoutDetaching([
            $data['medicament_id'] => [
                'quantite' => $data['quantite'],
                'disponible' => $data['quantite'] > 0,
                'prix' => $data['prix'] ?? null,
                'derniere_maj' => now(),
            ],
        ]);

        return response()->json([
            'message' => 'Stock mis à jour',
            'stock' => $pharmacie->medicaments()->where('medicament_id', $data['medicament_id'])->get(),
        ]);
    }
}