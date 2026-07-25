<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pharmacie;
use Illuminate\Http\Request;

class PharmacieController extends Controller
{
    public function index(Request $request)
    {
        $query = Pharmacie::query();

        if ($request->filled('ville')) {
            $query->parVille($request->ville);
        }

        if ($request->filled('commune')) {
            $query->where('commune', 'like', "%{$request->commune}%");
        }

        if ($request->boolean('de_garde')) {
            $query->deGarde();
        }

        return response()->json($query->orderBy('nom')->paginate(20));
    }

    public function deGarde(Request $request)
    {
        $query = Pharmacie::deGarde();

        if ($request->filled('ville')) {
            $query->parVille($request->ville);
        }

        return response()->json($query->get([
            'id', 'nom', 'adresse', 'ville', 'commune', 'telephone',
            'latitude', 'longitude', 'garde_debut', 'garde_fin',
        ]));
    }

    public function show(Pharmacie $pharmacie)
    {
        return response()->json($pharmacie->load('medicaments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'commune' => 'required|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $data['user_id'] = $request->user()->id;

        $pharmacie = Pharmacie::create($data);

        return response()->json($pharmacie, 201);
    }

    public function update(Request $request, Pharmacie $pharmacie)
    {
        $this->authorizeOwner($request, $pharmacie);

        $data = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'adresse' => 'sometimes|string|max:255',
            'ville' => 'sometimes|string|max:100',
            'commune' => 'sometimes|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $pharmacie->update($data);

        return response()->json($pharmacie);
    }

    /**
     * Active ou désactive la garde.
     *
     * Seul "de_garde" est accepté depuis le client : les horodatages
     * garde_debut / garde_fin sont toujours calculés côté serveur avec
     * now(), pour éviter qu'un client envoie une date arbitraire et pour
     * garantir que garde_fin est bien renseigné à la désactivation.
     */
    public function toggleGarde(Request $request, Pharmacie $pharmacie)
    {
        $this->authorizeOwner($request, $pharmacie);

        $data = $request->validate([
            'de_garde' => 'required|boolean',
        ]);

        if ($data['de_garde']) {
            // Activation : on ouvre une nouvelle période de garde
            $pharmacie->de_garde = true;
            $pharmacie->garde_debut = now();
            $pharmacie->garde_fin = null;
        } else {
            // Désactivation : on clôture la période en cours
            $pharmacie->de_garde = false;
            $pharmacie->garde_fin = now();
        }

        $pharmacie->save();

        return response()->json($pharmacie);
    }

    public function destroy(Request $request, Pharmacie $pharmacie)
    {
        $this->authorizeOwner($request, $pharmacie);
        $pharmacie->delete();

        return response()->json(['message' => 'Pharmacie supprimée']);
    }

    private function authorizeOwner(Request $request, Pharmacie $pharmacie): void
    {
        if ($pharmacie->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, "Vous n'êtes pas autorisé à modifier cette pharmacie.");
        }
    }
}