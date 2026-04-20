<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('item')->latest()->paginate(15);
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        $items = Item::all();
        return view('stocks.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            if ($request->type === 'out') {
                // Hitung ketersediaan stok saat ini
                $stockIn = Stock::where('item_id', $request->item_id)->where('type', 'in')->sum('quantity');
                $stockOut = Stock::where('item_id', $request->item_id)->where('type', 'out')->sum('quantity');
                $availableStock = $stockIn - $stockOut;

                if ($request->quantity > $availableStock) {
                    DB::rollBack();
                    return back()->withErrors(['quantity' => 'Transaksi ditolak: Stok tidak mencukupi. Sisa stok saat ini adalah ' . $availableStock])->withInput();
                }
            }

            Stock::create($request->only('item_id', 'type', 'quantity', 'note'));

            DB::commit();

            return redirect()->route('stocks.index')->with('success', 'Transaksi stok berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }
}
