<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $authUser = Auth::user();
        
        // Filtrer les utilisateurs pour ne retourner que ceux de la même boutique
        $users = User::where('shop_name', $authUser->shop_name)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($users);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $authUser = Auth::user();

        // Seul l'admin peut modifier les infos de la boutique, le rôle ou un autre utilisateur (sauf subscription_plan que l'utilisateur peut définir pour lui-même)
        $shopFields = ['shop_name', 'saas_usage', 'business_type', 'sector', 'company_size'];
        $isUpdatingShop = $request->hasAny($shopFields);
        $isUpdatingRole = $request->has('role');
        $isUpdatingOtherUser = (int) $id !== (int) $authUser->id;

        // Seul l'admin peut modifier le rôle d'un utilisateur
        if ($isUpdatingRole && $authUser->role !== 'admin') {
            return response()->json([
                'message' => 'Seul l\'administrateur peut modifier le rôle d\'un utilisateur.',
            ], 403);
        }

        // Seul l'admin peut modifier les infos de la boutique ou un autre utilisateur
        if (($isUpdatingShop || $isUpdatingOtherUser) && $authUser->role !== 'admin') {
            return response()->json([
                'message' => 'Seul l\'administrateur peut modifier les paramètres de la boutique ou un autre utilisateur.',
            ], 403);
        }

        // L'admin ne peut pas changer son propre rôle
        if ($isUpdatingRole && (int) $id === (int) $authUser->id) {
            return response()->json([
                'message' => 'Vous ne pouvez pas modifier votre propre rôle.',
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20|unique:users,phone,' . $id,
            'password' => 'sometimes|nullable|string|min:8',
            'role' => 'sometimes|nullable|string|in:admin,manager,facturier',
            'shop_name' => 'sometimes|nullable|string|max:255',
            'saas_usage' => 'sometimes|nullable|string|in:boutique,entrepot,magasin,depot,showroom,autre',
            'subscription_plan' => 'sometimes|nullable|string|in:beginner,standard,premium',
            'business_type' => 'sometimes|nullable|string|in:retail,ecommerce,wholesale,service,restaurant,other',
            'sector' => 'sometimes|nullable|string|in:fashion,electronics,food,beauty,sports,home,automotive,other',
            'company_size' => 'sometimes|nullable|string|in:solo,small,medium,large',
        ], [
            'name.required' => 'Le nom est requis.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role.in' => 'Le rôle choisi n\'est pas valide.',
            'subscription_plan.in' => 'Le plan choisi n\'est pas valide.',
        ]);

        $data = $request->only([
            'name',
            'phone',
            'role',
            'shop_name',
            'saas_usage',
            'subscription_plan',
            'business_type',
            'sector',
            'company_size'
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Utilisateur mis à jour avec succès',
            'user' => $user,
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if (Auth::id() === (int) $id) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 403);
        }
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Seul l\'administrateur peut supprimer un utilisateur.'], 403);
        }
        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès',
        ]);
    }
}
