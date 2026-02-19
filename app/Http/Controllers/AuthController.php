<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $isInvited = $request->has('invitation_token');

        // Si c'est une invitation, validation simplifiée
        if ($isInvited) {
            $validated = $request->validate([
                'invitation_token' => ['required', 'string'],
                'name' => ['required', 'string', 'max:255', 'min:2'],
                'phone' => ['required', 'string', 'max:20', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'invitation_token.required' => 'Le token d\'invitation est requis.',
                'name.required' => 'Le nom complet est requis.',
                'name.string' => 'Le nom doit être une chaîne de caractères.',
                'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
                'name.min' => 'Le nom doit contenir au moins 2 caractères.',
                'phone.required' => 'Le numéro de téléphone est requis.',
                'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
                'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
                'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
                'password.required' => 'Le mot de passe est requis.',
                'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            ]);

            // Vérifier l'invitation
            $invitation = \App\Models\Invitation::where('token', $validated['invitation_token'])->first();

            if (!$invitation || !$invitation->isValid()) {
                return response()->json([
                    'message' => 'Invitation invalide ou expirée',
                ], 422);
            }

            // Créer l'utilisateur avec les informations de l'invitation
            $phone = preg_replace('/\s+/', '', $validated['phone']);

            $invitationRole = $invitation->role ?? 'facturier';
            if (!in_array($invitationRole, ['facturier', 'manager'], true)) {
                $invitationRole = 'facturier';
            }

            // Même période d'essai que la boutique (utilisateur invitant)
            $inviter = $invitation->user;
            $trialEndsAt = $inviter && $inviter->trial_ends_at
                ? $inviter->trial_ends_at
                : now()->addDays(config('trial.days', 3));

            $user = User::create([
                'name' => $validated['name'],
                'phone' => $phone,
                'password' => Hash::make($validated['password']),
                'shop_name' => $invitation->shop_name,
                'role' => $invitationRole,
                'saas_usage' => 'autre', // Valeur par défaut
                'business_type' => 'other', // Valeur par défaut
                'sector' => 'other', // Valeur par défaut
                'company_size' => 'small', // Valeur par défaut
                'trial_ends_at' => $trialEndsAt,
            ]);

            // Marquer l'invitation comme acceptée
            $invitation->update(['accepted' => true]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Inscription réussie',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'shop_name' => $user->shop_name,
                    'role' => $user->role,
                    'subscription_plan' => $user->subscription_plan,
                    'trial_ends_at' => $user->trial_ends_at,
                    'created_at' => $user->created_at,
                ],
                'token' => $token,
            ], 201);
        }

        // Validation normale avec messages personnalisés en français
        $validated = $request->validate([
            // Informations de l'entreprise
            'saas_usage' => ['required', 'string', 'in:boutique,entrepot,magasin,depot,showroom,autre'],
            'shop_name' => ['required', 'string', 'max:255', 'min:2'],
            'business_type' => ['required', 'string', 'in:retail,ecommerce,wholesale,service,restaurant,other'],
            'sector' => ['nullable', 'string', 'in:fashion,electronics,food,beauty,sports,home,automotive,other'],
            'company_size' => ['nullable', 'string', 'in:solo,small,medium,large'],
            // Informations personnelles
            'name' => ['required', 'string', 'max:255', 'min:2'],
            'phone' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'saas_usage.required' => 'L\'usage du SaaS est requis.',
            'saas_usage.in' => 'L\'usage du SaaS sélectionné n\'est pas valide.',
            'shop_name.required' => 'Le nom de la boutique est requis.',
            'shop_name.string' => 'Le nom de la boutique doit être une chaîne de caractères.',
            'shop_name.max' => 'Le nom de la boutique ne peut pas dépasser 255 caractères.',
            'shop_name.min' => 'Le nom de la boutique doit contenir au moins 2 caractères.',
            'business_type.required' => 'Le type de business est requis.',
            'business_type.in' => 'Le type de business sélectionné n\'est pas valide.',
            'sector.in' => 'Le secteur d\'activité sélectionné n\'est pas valide.',
            'company_size.in' => 'La taille de l\'entreprise sélectionnée n\'est pas valide.',
            'name.required' => 'Le nom complet est requis.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
            'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
            'password.required' => 'Le mot de passe est requis.',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        try {
            // Nettoyer le numéro de téléphone (supprimer les espaces)
            $phone = preg_replace('/\s+/', '', $validated['phone']);

            $user = User::create([
                'name' => $validated['name'],
                'phone' => $phone,
                'password' => Hash::make($validated['password']),
                'saas_usage' => $validated['saas_usage'],
                'shop_name' => $validated['shop_name'],
                'business_type' => $validated['business_type'],
                'sector' => $validated['sector'] ?? 'other',
                'company_size' => $validated['company_size'] ?? 'small',
                'role' => 'admin', // Le propriétaire (inscription sans invitation) est admin
                'trial_ends_at' => now()->addDays(config('trial.days', 3)),
            ]);

            // Créer un token Sanctum pour l'authentification
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Inscription réussie',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'shop_name' => $user->shop_name,
                    'saas_usage' => $user->saas_usage,
                    'subscription_plan' => $user->subscription_plan,
                    'trial_ends_at' => $user->trial_ends_at,
                    'business_type' => $user->business_type,
                    'sector' => $user->sector,
                    'company_size' => $user->company_size,
                    'role' => $user->role,
                    'created_at' => $user->created_at,
                ],
                'token' => $token,
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'inscription:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->except(['password', 'password_confirmation']),
            ]);
            
            return response()->json([
                'message' => 'Une erreur est survenue lors de l\'inscription.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'password' => 'required',
        ], [
            'phone.required' => 'Le numéro de téléphone est requis.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
            'password.required' => 'Le mot de passe est requis.',
        ]);

        // Nettoyer le numéro de téléphone (supprimer les espaces)
        $phone = preg_replace('/\s+/', '', $request->phone);

        $user = User::where('phone', $phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'phone' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie',
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
