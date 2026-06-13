<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StockController extends Controller
{
    public function index(): Response
    {
        $movements = StockMovement::with(['product', 'user'])
            ->latest()
            ->paginate(20);

        $products = Product::orderBy('name')->get(['id', 'name', 'quantity']);

        return Inertia::render('Admin/Stock/Index', [
            'movements' => $movements,
            'products'  => $products,
        ]);
    }

    public function store(StoreStockMovementRequest $request)
    {
        $data    = $request->validated();
        $product = Product::findOrFail($data['product_id']);

        try {
            DB::transaction(function () use ($data, $product) {
                if ($data['type'] === 'out' && $product->quantity < $data['quantity']) {
                    throw new \Exception('Stock insuffisant. Disponible : ' . $product->quantity);
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'type'       => $data['type'],
                    'quantity'   => $data['quantity'],
                    'reason'     => $data['reason'] ?? null,
                ]);

                if ($data['type'] === 'in') {
                    $product->increment('quantity', $data['quantity']);
                } else {
                    $product->decrement('quantity', $data['quantity']);
                }
            });

            return redirect()
                ->route('admin.stock.index')
                ->with('success', 'Mouvement enregistré.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
