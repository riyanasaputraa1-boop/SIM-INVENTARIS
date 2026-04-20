<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = ['name', 'category_id', 'sku', 'unit', 'price', 'quantity', 'image'];
    /**
     * Get the category that owns the item.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the stocks for the item.
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }
}
