<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\Stock;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalItems = Item::count();
        $todayStockIn = Stock::where('type', 'in')
                             ->whereDate('created_at', Carbon::today())
                             ->sum('quantity');

        // Low Stock Alert: items with quantity < 5
        $lowStockItems = Item::with('category')
                            ->where('quantity', '<', 5)
                            ->orderBy('quantity', 'asc')
                            ->get();

        // Total Nilai Aset Inventaris (quantity * price per item)
        $totalAssetValue = Item::selectRaw('SUM(quantity * price) as total')
                              ->value('total') ?? 0;

        // Data for Chart (Last 7 Days)
        $chartDates = [];
        $chartDataIn = [];
        $chartDataOut = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->format('M d');
            $chartDataIn[] = Stock::where('type', 'in')->whereDate('created_at', $date)->sum('quantity');
            $chartDataOut[] = Stock::where('type', 'out')->whereDate('created_at', $date)->sum('quantity');
        }

        return view('dashboard', compact(
            'totalCategories', 
            'totalItems', 
            'todayStockIn',
            'lowStockItems',
            'totalAssetValue',
            'chartDates',
            'chartDataIn',
            'chartDataOut'
        ));
    }
}
