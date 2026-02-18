<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockEntry extends Model
{
    protected $table = 'stock_entries';

    protected $fillable = [
        'user_id',
        'product_id',
        'entry_type',
        'quantity',
        'stock_before',
        'stock_after',
        'reference',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
    ];

    /**
     * Get the user that owns the stock entry.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product associated with the stock entry.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the entry type label.
     */
    public function getEntryTypeLabelAttribute(): string
    {
        $labels = [
            'reception_fournisseur' => 'Réception fournisseur',
            'retour_client' => 'Retour client',
            'inventaire_positif' => 'Inventaire positif',
            'transfert_entrant' => 'Transfert entrant',
        ];

        return $labels[$this->entry_type] ?? $this->entry_type;
    }
}
