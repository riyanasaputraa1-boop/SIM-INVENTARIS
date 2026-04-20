<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Item::with('category')->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->get();

        // Menghitung Total Akumulasi Seluruh Nilai Aset
        $grandTotalAsset = $items->sum(function($item) {
            return $item->quantity * $item->price;
        });

        return view('reports.index', compact('items', 'categories', 'grandTotalAsset'));
    }
}
