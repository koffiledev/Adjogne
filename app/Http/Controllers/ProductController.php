<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        // Récupérer tous les produits des utilisateurs de la même boutique
        $products = Product::whereHas('user', function($query) use ($shopName) {
            $query->where('shop_name', $shopName);
        })->get();
        
        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        // Récupérer les IDs des utilisateurs de la même boutique pour la validation du SKU
        $shopUserIds = User::where('shop_name', $shopName)->pluck('id')->toArray();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'price_min' => 'nullable|numeric|min:0',
            'price_max' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($shopUserIds) {
                    if ($value && Product::whereIn('user_id', $shopUserIds)
                        ->where('sku', $value)
                        ->exists()) {
                        $fail('Cette référence (SKU) est déjà utilisée dans votre boutique.');
                    }
                },
            ],
            'is_perishable' => 'boolean',
            'expiry_date' => 'nullable|date|after_or_equal:today',
        ], [
            'name.required' => 'Le nom du produit est requis.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format jpeg, png, jpg, gif ou webp.',
            'image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
            'price_min.numeric' => 'Le prix minimum doit être un nombre.',
            'price_min.min' => 'Le prix minimum doit être supérieur ou égal à 0.',
            'price_max.numeric' => 'Le prix maximum doit être un nombre.',
            'price_max.min' => 'Le prix maximum doit être supérieur ou égal à 0.',
            'stock.required' => 'Le stock est requis.',
            'stock.integer' => 'Le stock doit être un nombre entier.',
            'stock.min' => 'Le stock doit être supérieur ou égal à 0.',
            'expiry_date.date' => 'La date de péremption doit être une date valide.',
            'expiry_date.after_or_equal' => 'La date de péremption doit être aujourd\'hui ou dans le futur.',
        ]);

        // Vérifier que price_max >= price_min si les deux sont définis
        if (isset($validated['price_min']) && isset($validated['price_max']) && $validated['price_max'] < $validated['price_min']) {
            return response()->json([
                'message' => 'Le prix maximum doit être supérieur ou égal au prix minimum.',
                'errors' => [
                    'price_max' => ['Le prix maximum doit être supérieur ou égal au prix minimum.']
                ]
            ], 422);
        }

        // Gérer l'upload de l'image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product = Product::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Produit créé avec succès',
            'product' => $product,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $product = Product::whereHas('user', function($query) use ($shopName) {
            $query->where('shop_name', $shopName);
        })
            ->with('category')
            ->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $product = Product::whereHas('user', function($query) use ($shopName) {
            $query->where('shop_name', $shopName);
        })->findOrFail($id);

        // Récupérer les IDs des utilisateurs de la même boutique pour la validation du SKU
        $shopUserIds = User::where('shop_name', $shopName)->pluck('id')->toArray();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'price_min' => 'nullable|numeric|min:0',
            'price_max' => 'nullable|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($shopUserIds, $id) {
                    if ($value && Product::whereIn('user_id', $shopUserIds)
                        ->where('sku', $value)
                        ->where('id', '!=', $id)
                        ->exists()) {
                        $fail('Cette référence (SKU) est déjà utilisée dans votre boutique.');
                    }
                },
            ],
            'is_perishable' => 'boolean',
            'expiry_date' => 'nullable|date|after_or_equal:today',
        ], [
            'name.required' => 'Le nom du produit est requis.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format jpeg, png, jpg, gif ou webp.',
            'image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
            'price_min.numeric' => 'Le prix minimum doit être un nombre.',
            'price_min.min' => 'Le prix minimum doit être supérieur ou égal à 0.',
            'price_max.numeric' => 'Le prix maximum doit être un nombre.',
            'price_max.min' => 'Le prix maximum doit être supérieur ou égal à 0.',
            'stock.required' => 'Le stock est requis.',
            'stock.integer' => 'Le stock doit être un nombre entier.',
            'stock.min' => 'Le stock doit être supérieur ou égal à 0.',
            'expiry_date.date' => 'La date de péremption doit être une date valide.',
            'expiry_date.after_or_equal' => 'La date de péremption doit être aujourd\'hui ou dans le futur.',
        ]);

        // Vérifier que price_max >= price_min si les deux sont définis
        $priceMin = $validated['price_min'] ?? $product->price_min;
        $priceMax = $validated['price_max'] ?? $product->price_max;

        if ($priceMin !== null && $priceMax !== null && $priceMax < $priceMin) {
            return response()->json([
                'message' => 'Le prix maximum doit être supérieur ou égal au prix minimum.',
                'errors' => [
                    'price_max' => ['Le prix maximum doit être supérieur ou égal au prix minimum.']
                ]
            ], 422);
        }

        // Gérer l'upload de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Produit mis à jour avec succès',
            'product' => $product,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $product = Product::whereHas('user', function($query) use ($shopName) {
            $query->where('shop_name', $shopName);
        })->findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Produit supprimé avec succès',
        ]);
    }
}
