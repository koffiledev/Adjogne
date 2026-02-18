<?php

namespace App\Http\Controllers;

use App\Models\ProductMovement;
use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProductMovement::where('user_id', Auth::id())
            ->with(['product', 'client'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        if ($request->has('mouvement_type') && $request->mouvement_type) {
            $query->where('mouvement_type', $request->mouvement_type);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->get();

        return response()->json($movements);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entree,sortie,ajustement',
            'mouvement_type' => 'required|in:reception_fournisseur,retour_client,inventaire_positif,transfert_entrant,vente_client,perte_casse,inventaire_negatif,transfert_sortant,correction_erreur,inventaire',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ], [
            'product_id.required' => 'Le produit est requis.',
            'product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'type.required' => 'Le type de mouvement est requis.',
            'type.in' => 'Le type de mouvement est invalide.',
            'mouvement_type.required' => 'Le type de mouvement détaillé est requis.',
            'mouvement_type.in' => 'Le type de mouvement détaillé est invalide.',
            'quantity.required' => 'La quantité est requise.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité doit être supérieure à 0.',
        ]);

        // Vérifier que le produit appartient à l'utilisateur
        $product = Product::where('user_id', Auth::id())
            ->findOrFail($validated['product_id']);

        // Vérifier que le client appartient à l'utilisateur si client_id est fourni
        if (!empty($validated['client_id'])) {
            $client = Client::where('user_id', Auth::id())
                ->findOrFail($validated['client_id']);
        }

        $stockBefore = $product->stock;
        $quantity = $validated['quantity'];

        // Calculer le nouveau stock selon le type
        if ($validated['type'] === 'entree' || $validated['type'] === 'ajustement') {
            $stockAfter = $stockBefore + $quantity;
        } else { // sortie
            if ($stockBefore < $quantity) {
                return response()->json([
                    'message' => 'Stock insuffisant. Stock actuel: ' . $stockBefore,
                ], 422);
            }
            $stockAfter = $stockBefore - $quantity;
        }

        // Créer le mouvement et mettre à jour le stock dans une transaction
        DB::beginTransaction();
        try {
            $movement = ProductMovement::create([
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id'],
                'client_id' => $validated['client_id'] ?? null,
                'type' => $validated['type'],
                'mouvement_type' => $validated['mouvement_type'],
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'notes' => $validated['notes'] ?? null,
                'reference' => $validated['reference'] ?? null,
            ]);

            // Mettre à jour le stock du produit
            $product->stock = $stockAfter;
            $product->save();

            DB::commit();

            $movement->load(['product', 'client']);

            return response()->json([
                'message' => 'Mouvement créé avec succès',
                'movement' => $movement,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de la création du mouvement',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $movement = ProductMovement::where('user_id', Auth::id())
            ->with(['product', 'client'])
            ->findOrFail($id);

        return response()->json($movement);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movement = ProductMovement::where('user_id', Auth::id())
            ->findOrFail($id);

        // Restaurer le stock du produit
        $product = $movement->product;

        DB::beginTransaction();
        try {
            if ($movement->type === 'entree' || $movement->type === 'ajustement') {
                $product->stock = max(0, $product->stock - $movement->quantity);
            } else { // sortie
                $product->stock = $product->stock + $movement->quantity;
            }
            $product->save();

            $movement->delete();

            DB::commit();

            return response()->json([
                'message' => 'Mouvement supprimé avec succès',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de la suppression du mouvement',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
