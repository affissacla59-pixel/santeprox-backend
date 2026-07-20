<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CentreSante;
use App\Models\Medicament;
use App\Models\Pharmacie;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function stats()
    {
        return response()->json([
            'utilisateurs' => [
                'total' => User::count(),
                'clients' => User::where('role', 'client')->count(),
                'pros' => User::where('role', 'pro')->count(),
                'pros_en_attente' => User::where('role', 'pro')->where('valide', false)->count(),
                'admins' => User::where('role', 'admin')->count(),
            ],
            'pharmacies' => [
                'total' => Pharmacie::count(),
                'de_garde' => Pharmacie::where('de_garde', true)->count(),
            ],
            'centres_sante' => [
                'total' => CentreSante::count(),
            ],
            'medicaments' => [
                'total' => Medicament::count(),
            ],
            'rendez_vous' => [
                'total' => RendezVous::count(),
                'en_attente' => RendezVous::where('statut', 'en_attente')->count(),
                'confirme' => RendezVous::where('statut', 'confirme')->count(),
                'annule' => RendezVous::where('statut', 'annule')->count(),
                'termine' => RendezVous::where('statut', 'termine')->count(),
            ],
        ]);
    }
    // L'admin peut créer une pharmacie et l'assigner directement à un utilisateur pro
    public function creerPharmacie(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'commune' => 'required|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $pharmacie = Pharmacie::create($data);

        return response()->json($pharmacie, 201);
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        return response()->json($query->orderBy('created_at', 'desc')->paginate(20));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:client,pro,admin',
        ]);

        $user->update($data);

        return response()->json($user);
    }

    public function pharmacies()
    {
        return response()->json(
            Pharmacie::with('user')->orderBy('nom')->paginate(20)
        );
    }

    public function centresSante()
    {
        return response()->json(
            CentreSante::with(['user', 'medecins'])->orderBy('nom')->paginate(20)
        );
    }

    public function rendezVous(Request $request)
    {
        $query = RendezVous::with(['user', 'centreSante', 'medecin']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        return response()->json(
            $query->orderBy('date_rdv', 'desc')->paginate(20)
        );
    }
    // Liste des comptes pro en attente de validation
    public function prosEnAttente()
    {
        return response()->json(
            User::where('role', 'pro')->where('valide', false)->get()
        );
    }

    // Valider un compte pro
    public function validerPro(User $user)
    {
        if ($user->role !== 'pro') {
            return response()->json(['message' => 'Cet utilisateur n\'est pas un compte pro.'], 422);
        }

        $user->update(['valide' => true]);

        return response()->json(['message' => 'Compte pro validé avec succès.', 'user' => $user]);
    }
}