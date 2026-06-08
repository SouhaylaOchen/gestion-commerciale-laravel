<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with('product', 'user');

        if ($request->search) {
            $query->whereHas('product', fn($q) =>
                $q->where('name', 'like', '%' . $request->search . '%')
            );
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->latest()->paginate(15)->withQueryString();
        $products  = Product::where('status', 'active')->get();

        return view('stock.index', compact('movements', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->type === 'out' && $product->stock_quantity < $request->quantity) {
            return back()->with('error',
                'Stock insuffisant. Disponible: ' . $product->stock_quantity);
        }

        StockMovement::create([
            'product_id' => $request->product_id,
            'user_id'    => auth()->id(),
            'type'       => $request->type,
            'quantity'   => $request->quantity,
            'reason'     => $request->reason,
        ]);

        if ($request->type === 'in') {
            $product->increment('stock_quantity', $request->quantity);
        } else {
            $product->decrement('stock_quantity', $request->quantity);
        }

        return back()->with('success', 'Mouvement enregistré avec succès.');
    }
}