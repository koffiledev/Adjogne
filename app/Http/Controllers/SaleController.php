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
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        // Récupérer toutes les ventes des utilisateurs de la même boutique
        $query = Sale::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        })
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
            'send_whatsapp' => 'nullable|boolean',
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

        // Vérifier que le client appartient à la même boutique
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $client = Client::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        })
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
            $user = Auth::user();
            $shopName = $user->shop_name;
            
            foreach ($validated['items'] as $itemData) {
                // Vérifier que le produit appartient à la même boutique
                $product = Product::whereHas('user', function($q) use ($shopName) {
                    $q->where('shop_name', $shopName);
                })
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

            // Générer le lien WhatsApp si demandé (utiliser le client rechargé)
            $whatsappLink = null;
            if (!empty($validated['send_whatsapp']) && $sale->client && $sale->client->phone) {
                $whatsappLink = $this->generateWhatsAppLink($sale, $sale->client);
            }

            return response()->json([
                'message' => 'Vente créée avec succès',
                'sale' => $sale,
                'whatsapp_link' => $whatsappLink,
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
        $user = Auth::user();
        $shopName = $user->shop_name;
        
        $sale = Sale::whereHas('user', function($q) use ($shopName) {
            $q->where('shop_name', $shopName);
        })
            ->with(['client', 'items.product', 'user'])
            ->findOrFail($id);

        return response()->json($sale);
    }

    /**
     * Génère le lien WhatsApp avec le contenu de la facture.
     */
    private function generateWhatsAppLink($sale, $client)
    {
        $phoneNumber = $client->phone;
        // Formater le numéro pour WhatsApp (enlever le + si présent)
        $phoneFormatted = ltrim($phoneNumber, '+');
        
        // Générer le texte de la facture
        $invoiceText = $this->generateInvoiceText($sale);
        
        // Encoder le message pour l'URL
        $message = urlencode($invoiceText);
        
        return "https://wa.me/{$phoneFormatted}?text={$message}";
    }

    /**
     * Génère le texte de la facture en format texte simple pour WhatsApp.
     */
    private function generateInvoiceText($sale)
    {
        $client = $sale->client;
        $user = $sale->user;
        $reference = $sale->reference ?? 'Vente';
        $date = \Carbon\Carbon::parse($sale->created_at)->locale('fr')->isoFormat('D MMMM YYYY à HH:mm');
        
        $text = "📄 *FACTURE*\n\n";
        
        // Informations de la boutique
        if ($user->shop_name) {
            $text .= "🏪 *{$user->shop_name}*\n\n";
        }
        
        // Informations client
        $text .= "👤 *Client:* {$client->name}\n";
        if ($client->client_number) {
            $text .= "🔢 *N° Client:* {$client->client_number}\n";
        }
        $text .= "\n";
        
        // Informations de la vente
        $text .= "📋 *Référence:* {$reference}\n";
        $text .= "📅 *Date:* {$date}\n\n";
        
        // Articles
        $text .= "━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "*ARTICLES*\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $total = 0;
        foreach ($sale->items as $item) {
            $productName = $item->product->name ?? 'N/A';
            $quantity = $item->quantity;
            $unitPrice = number_format($item->unit_price, 0, ',', ' ') . ' F CFA';
            $subtotal = number_format($item->subtotal ?? ($quantity * $item->unit_price), 0, ',', ' ') . ' F CFA';
            
            $text .= "• {$productName}\n";
            $text .= "  Qté: {$quantity} × {$unitPrice} = {$subtotal}\n\n";
            
            $total += $item->subtotal ?? ($quantity * $item->unit_price);
        }
        
        $text .= "━━━━━━━━━━━━━━━━━━━━\n";
        $totalFormatted = number_format($total, 0, ',', ' ') . ' F CFA';
        $text .= "*TOTAL: {$totalFormatted}*\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $text .= "Merci pour votre achat ! 🙏";
        
        return $text;
    }

    // Méthode destroy supprimée : les ventes ne peuvent jamais être supprimées.
}
