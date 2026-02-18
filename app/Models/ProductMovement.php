<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMovement extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'client_id',
        'type',
        'mouvement_type',
        'quantity',
        'stock_before',
        'stock_after',
        'notes',
        'reference',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
    ];

    /**
     * Get the user that owns the movement.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that owns the movement.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the client associated with the movement.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
