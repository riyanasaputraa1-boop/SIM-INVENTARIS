<?php

namespace App\Observers;

use App\Models\Stock;
use App\Models\Item;

class StockObserver
{
    /**
     * Handle the Stock "created" event.
     */
    public function created(Stock $stock): void
    {
        $item = Item::find($stock->item_id);
        
        if ($item) {
            if ($stock->type === 'in') {
                $item->increment('quantity', $stock->quantity);
            } elseif ($stock->type === 'out') {
                $item->decrement('quantity', $stock->quantity);
            }
        }
    }

    /**
     * Handle the Stock "updated" event.
     */
    public function updated(Stock $stock): void
    {
        //
    }

    /**
     * Handle the Stock "deleted" event.
     */
    public function deleted(Stock $stock): void
    {
        //
    }

    /**
     * Handle the Stock "restored" event.
     */
    public function restored(Stock $stock): void
    {
        //
    }

    /**
     * Handle the Stock "force deleted" event.
     */
    public function forceDeleted(Stock $stock): void
    {
        //
    }
}
