<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\ProductMovement;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sale::where('user_id', Auth::id())
            ->with(['client', 'items.product', 'user'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->has('client_id') && $request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->get();

        return response()->json($sales);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ], [
            'client_id.required' => 'Le client est requis.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',
            'items.required' => 'Au moins un produit est requis.',
            'items.min' => 'Au moins un produit est requis.',
            'items.*.product_id.required' => 'Le produit est requis.',
            'items.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'items.*.quantity.required' => 'La quantité est requise.',
            'items.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'items.*.quantity.min' => 'La quantité doit être supérieure à 0.',
            'items.*.unit_price.required' => 'Le prix unitaire est requis.',
            'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'items.*.unit_price.min' => 'Le prix unitaire doit être supérieur ou égal à 0.',
        ]);

        // Vérifier que le client appartient à l'utilisateur
        $client = Client::where('user_id', Auth::id())
            ->findOrFail($validated['client_id']);

        // Calculer le total
        $total = 0;
        foreach ($validated['items'] as $item) {
            $total += $item['quantity'] * $item['unit_price'];
        }

        // Générer une référence si non fournie
        $reference = $validated['reference'] ?? 'VENTE-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        DB::beginTransaction();
        try {
            // Créer la vente
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'client_id' => $validated['client_id'],
                'total' => $total,
                'reference' => $reference,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Créer les items de la vente et les mouvements de produits
            foreach ($validated['items'] as $itemData) {
                // Vérifier que le produit appartient à l'utilisateur
                $product = Product::where('user_id', Auth::id())
                    ->findOrFail($itemData['product_id']);

                // Vérifier le stock
                if ($product->stock < $itemData['quantity']) {
                    throw new \Exception('Stock insuffisant pour le produit: ' . $product->name . '. Stock disponible: ' . $product->stock);
                }

                $stockBefore = $product->stock;
                $stockAfter = $stockBefore - $itemData['quantity'];

                // Créer l'item de vente
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'subtotal' => $itemData['quantity'] * $itemData['unit_price'],
                ]);

                // Créer le mouvement de produit
                ProductMovement::create([
                    'user_id' => Auth::id(),
                    'product_id' => $itemData['product_id'],
                    'client_id' => $validated['client_id'],
                    'type' => 'sortie',
                    'mouvement_type' => 'vente_client',
                    'quantity' => $itemData['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference' => $reference,
                ]);

                // Mettre à jour le stock du produit
                $product->stock = $stockAfter;
                $product->save();
            }

            DB::commit();

            $sale->load(['client', 'items.product', 'user']);

            return response()->json([
                'message' => 'Vente créée avec succès',
                'sale' => $sale,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de la création de la vente',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sale::where('user_id', Auth::id())
            ->with(['client', 'items.product', 'user'])
            ->findOrFail($id);

        return response()->json($sale);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sale = Sale::where('user_id', Auth::id())
            ->with('items.product')
            ->findOrFail($id);

        DB::beginTransaction();
        try {
            // Restaurer les stocks et supprimer les mouvements
            foreach ($sale->items as $item) {
                // Charger le produit si ce n'est pas déjà fait
                if (!$item->relationLoaded('product')) {
                    $item->load('product');
                }

                $product = $item->product;
                if ($product) {
                    // Vérifier que le produit appartient toujours à l'utilisateur
                    if ($product->user_id === Auth::id()) {
                        // Restaurer le stock
                        $product->stock += $item->quantity;
                        $product->save();
                    }

                    // Supprimer le mouvement de produit associé
                    // Utiliser whereIn pour être sûr de supprimer tous les mouvements liés
                    ProductMovement::where('user_id', Auth::id())
                        ->where('reference', $sale->reference)
                        ->where('product_id', $item->product_id)
                        ->where('mouvement_type', 'vente_client')
                        ->delete();
                }
            }

            // Supprimer la vente (les items seront supprimés en cascade grâce à la contrainte)
            $sale->delete();

            DB::commit();

            return response()->json([
                'message' => 'Vente supprimée avec succès',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Erreur lors de la suppression de la vente', [
                'sale_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Erreur lors de la suppression de la vente',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
