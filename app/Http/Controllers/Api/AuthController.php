<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Nettoyage de l'email pour enlever les espaces accidentels au début ou à la fin
        if ($request->has('email')) {
            $request->merge(['email' => trim($request->email)]);
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6', // 💡 Règle '|confirmed' retirée pour simplifier les tests frontend
            'role' => 'nullable|in:client,pro',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $role = $request->role ?? 'client';

        // Restriction de domaine email (optionnelle, configurable via .env)
        if ($role === 'pro') {
            $domainesAutorises = array_filter(explode(',', env('PRO_EMAIL_DOMAINS', '')));
            if (! empty($domainesAutorises)) {
                $domaine = substr(strrchr($request->email, '@'), 1);
                if (! in_array($domaine, $domainesAutorises)) {
                    return response()->json([
                        'message' => "Les comptes professionnels doivent utiliser un email de domaine autorisé.",
                    ], 422);
                }
            }
        }

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'role' => $role,
            'valide' => $role !== 'pro',
        ]);

        // Envoi de l'email de vérification (s'écrira dans storage/logs/laravel.log)
        $user->sendEmailVerificationNotification();

        $token = $user->createToken('santeprox')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => $role === 'pro'
                ? "Compte créé. Vérifiez votre email, et votre compte professionnel sera validé par un administrateur."
                : "Compte créé. Vérifiez votre email pour l'activer complètement.",
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', trim($request->email))->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        $token = $user->createToken('santeprox')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(
            $request->user()->load(['pharmacie', 'centreSante'])
        );
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté avec succès']);
    }

    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email déjà vérifié.']);
        }

        $request->fulfill();

        return response()->json(['message' => 'Email vérifié avec succès.']);
    }

    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email déjà vérifié.']);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Email de vérification renvoyé.']);
    }
}