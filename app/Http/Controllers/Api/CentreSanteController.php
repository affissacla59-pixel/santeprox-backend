<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CentreSante;
use Illuminate\Http\Request;

class CentreSanteController extends Controller
{
    public function index(Request $request)
    {
        $query = CentreSante::query()->with('medecins');

        if ($request->filled('ville')) {
            $query->where('ville', 'like', "%{$request->ville}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->orderBy('nom')->paginate(20));
    }

    public function show(CentreSante $centreSante)
    {
        return response()->json($centreSante->load('medecins'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:hopital,clinique,centre_sante,cabinet_medical',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'commune' => 'required|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $data['user_id'] = $request->user()->id;

        return response()->json(CentreSante::create($data), 201);
    }

    public function update(Request $request, CentreSante $centreSante)
    {
        $this->authorizeOwner($request, $centreSante);

        $data = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'adresse' => 'sometimes|string|max:255',
            'ville' => 'sometimes|string|max:100',
            'commune' => 'sometimes|string|max:100',
            'telephone' => 'nullable|string|max:30',
        ]);

        $centreSante->update($data);

        return response()->json($centreSante);
    }

    public function addMedecin(Request $request, CentreSante $centreSante)
    {
        $this->authorizeOwner($request, $centreSante);

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:30',
            'disponibilites' => 'nullable|array',
        ]);

        $medecin = $centreSante->medecins()->create($data);

        return response()->json($medecin, 201);
    }

    private function authorizeOwner(Request $request, CentreSante $centreSante): void
    {
        if ($centreSante->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, "Vous n'êtes pas autorisé à modifier ce centre de santé.");
        }
    }
}