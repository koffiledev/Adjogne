<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPermissionController extends Controller
{
    /**
     * Get permissions for a specific user.
     */
    public function show($userId)
    {
        $authUser = Auth::user();
        $user = User::findOrFail($userId);

        // Seul l'admin peut voir les permissions des autres utilisateurs
        if ($authUser->role !== 'admin') {
            return response()->json([
                'message' => 'Seul l\'administrateur peut consulter les permissions.',
            ], 403);
        }

        // Vérifier que l'utilisateur appartient à la même boutique
        if ($user->shop_name !== $authUser->shop_name) {
            return response()->json([
                'message' => 'Vous ne pouvez pas consulter les permissions d\'un utilisateur d\'une autre boutique.',
            ], 403);
        }

        $permission = $user->userPermission;
        $permissions = $permission ? $permission->permissions : UserPermission::getDefaultPermissions();

        return response()->json([
            'user_id' => $user->id,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Update permissions for a specific user.
     */
    public function update(Request $request, $userId)
    {
        $authUser = Auth::user();
        $user = User::findOrFail($userId);

        // Seul l'admin peut modifier les permissions
        if ($authUser->role !== 'admin') {
            return response()->json([
                'message' => 'Seul l\'administrateur peut modifier les permissions.',
            ], 403);
        }

        // L'admin ne peut pas modifier ses propres permissions
        if ((int) $userId === (int) $authUser->id) {
            return response()->json([
                'message' => 'Vous ne pouvez pas modifier vos propres permissions.',
            ], 403);
        }

        // Vérifier que l'utilisateur appartient à la même boutique
        if ($user->shop_name !== $authUser->shop_name) {
            return response()->json([
                'message' => 'Vous ne pouvez pas modifier les permissions d\'un utilisateur d\'une autre boutique.',
            ], 403);
        }

        $request->validate([
            'permissions' => 'required|array',
            'permissions.view_stock' => 'sometimes|boolean',
            'permissions.modify_stock' => 'sometimes|boolean',
            'permissions.view_products' => 'sometimes|boolean',
            'permissions.modify_products' => 'sometimes|boolean',
            'permissions.view_clients' => 'sometimes|boolean',
            'permissions.modify_clients' => 'sometimes|boolean',
            'permissions.view_sales' => 'sometimes|boolean',
            'permissions.modify_sales' => 'sometimes|boolean',
            'permissions.view_categories' => 'sometimes|boolean',
            'permissions.modify_categories' => 'sometimes|boolean',
            'permissions.view_reports' => 'sometimes|boolean',
        ]);

        // Fusionner avec les permissions par défaut pour s'assurer que toutes les permissions sont présentes
        $defaultPermissions = UserPermission::getDefaultPermissions();
        $permissions = array_merge($defaultPermissions, $request->permissions);

        // Créer ou mettre à jour les permissions
        $userPermission = UserPermission::updateOrCreate(
            ['user_id' => $userId],
            ['permissions' => $permissions]
        );

        return response()->json([
            'message' => 'Permissions mises à jour avec succès',
            'user_id' => $user->id,
            'permissions' => $userPermission->permissions,
        ]);
    }
}
