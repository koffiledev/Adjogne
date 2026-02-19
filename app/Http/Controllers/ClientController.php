<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        // Récupérer tous les clients des utilisateurs de la même boutique
        $query = Client::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        });

        // Recherche par nom ou numéro
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('client_number', 'like', "%{$search}%");
            });
        }

        return response()->json($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        // Récupérer les IDs des utilisateurs de la même boutique pour la validation du client_number
        $shopUserIds = User::where('shop_name', $shopName)->pluck('id')->toArray();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'client_number' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($shopUserIds) {
                    if ($value && Client::whereIn('user_id', $shopUserIds)
                        ->where('client_number', $value)
                        ->exists()) {
                        $fail('Ce numéro de client est déjà utilisé dans votre boutique.');
                    }
                },
            ],
        ]);

        $client = Client::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Client créé avec succès',
            'client' => $client,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $client = Client::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        })->findOrFail($id);
        return response()->json($client);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $client = Client::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        })->findOrFail($id);

        // Récupérer les IDs des utilisateurs de la même boutique pour la validation du client_number
        $shopUserIds = User::where('shop_name', $shopName)->pluck('id')->toArray();
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'client_number' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($shopUserIds, $id) {
                    if ($value && Client::whereIn('user_id', $shopUserIds)
                        ->where('client_number', $value)
                        ->where('id', '!=', $id)
                        ->exists()) {
                        $fail('Ce numéro de client est déjà utilisé dans votre boutique.');
                    }
                },
            ],
        ]);

        $client->update($validated);

        return response()->json([
            'message' => 'Client mis à jour avec succès',
            'client' => $client,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $client = Client::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        })->findOrFail($id);
        $client->delete();

        return response()->json([
            'message' => 'Client supprimé avec succès',
        ]);
    }
}
