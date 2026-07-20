<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isPro() && $user->centreSante) {
            $rdvs = RendezVous::where('centre_sante_id', $user->centreSante->id)
                ->with(['user', 'medecin'])
                ->orderBy('date_rdv')
                ->orderBy('heure_rdv')
                ->get();
        } else {
            $rdvs = RendezVous::where('user_id', $user->id)
                ->with(['centreSante', 'medecin'])
                ->orderBy('date_rdv', 'desc')
                ->get();
        }

        return response()->json($rdvs);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'centre_sante_id' => 'required|exists:centres_sante,id',
            'medecin_id' => 'nullable|exists:medecins,id',
            'date_rdv' => 'required|date|after_or_equal:today',
            'heure_rdv' => 'required',
            'motif' => 'nullable|string|max:500',
        ]);

        if (! empty($data['medecin_id'])) {
            $conflit = RendezVous::where('medecin_id', $data['medecin_id'])
                ->where('date_rdv', $data['date_rdv'])
                ->where('heure_rdv', $data['heure_rdv'])
                ->whereIn('statut', ['en_attente', 'confirme'])
                ->exists();

            if ($conflit) {
                return response()->json(['message' => 'Ce créneau est déjà réservé.'], 409);
            }
        }

        $data['user_id'] = $request->user()->id;
        $data['statut'] = 'en_attente';

        $rdv = RendezVous::create($data);

        return response()->json([
            'message' => 'Rendez-vous demandé avec succès, en attente de confirmation.',
            'rendez_vous' => $rdv->load(['centreSante', 'medecin']),
        ], 201);
    }

    public function updateStatut(Request $request, RendezVous $rendezVous)
    {
        $user = $request->user();

        if (! $user->isAdmin() && (! $user->centreSante || $user->centreSante->id !== $rendezVous->centre_sante_id)) {
            abort(403, "Vous n'êtes pas autorisé à modifier ce rendez-vous.");
        }

        $data = $request->validate([
            'statut' => 'required|in:en_attente,confirme,annule,termine',
            'notes_pro' => 'nullable|string|max:1000',
        ]);

        $rendezVous->update($data);

        return response()->json($rendezVous);
    }

    public function cancel(Request $request, RendezVous $rendezVous)
    {
        if ($rendezVous->user_id !== $request->user()->id) {
            abort(403, "Vous n'êtes pas autorisé à annuler ce rendez-vous.");
        }

        $rendezVous->update(['statut' => 'annule']);

        return response()->json(['message' => 'Rendez-vous annulé']);
    }
}