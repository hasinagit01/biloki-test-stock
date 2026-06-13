<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Product;
use App\Models\StockMovement;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $totalProducts  = Product::count();
        $outOfStock     = Product::where('quantity', '<=', 0)->count();
        $lowStock       = Product::whereColumn('quantity', '<=', 'low_stock_threshold')
                            ->where('quantity', '>', 0)->count();
        $totalValue     = Product::selectRaw('SUM(price * quantity) as total')->value('total') ?? 0;
        $totalClients   = Client::count();
        $totalMovements = StockMovement::count();

        $recentMovements = StockMovement::with(['product:id,name', 'user:id,name'])
            ->latest()
            ->limit(8)
            ->get();

        $alertProducts = Product::whereColumn('quantity', '<=', 'low_stock_threshold')
            ->orderBy('quantity')
            ->limit(5)
            ->get(['id', 'name', 'quantity', 'low_stock_threshold']);

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalProducts'  => $totalProducts,
                'outOfStock'     => $outOfStock,
                'lowStock'       => $lowStock,
                'totalValue'     => round((float) $totalValue, 2),
                'totalClients'   => $totalClients,
                'totalMovements' => $totalMovements,
            ],
            'recentMovements' => $recentMovements,
            'alertProducts'   => $alertProducts,
        ]);
    }
}
