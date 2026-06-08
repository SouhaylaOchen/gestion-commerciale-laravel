<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;

class CorbeilleController extends Controller
{
    public function index()
    {
        $products = Product::onlyTrashed()->with('category')->latest('deleted_at')->get();
        $clients  = Client::onlyTrashed()->latest('deleted_at')->get();

        return view('corbeille.index', compact('products', 'clients'));
    }

    // ===== Products =====

    public function restoreProduct($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return back()->with('success', 'Produit "' . $product->name . '" restauré avec succès.');
    }

    public function forceDeleteProduct($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->forceDelete();

        return back()->with('success', 'Produit supprimé définitivement.');
    }

    // ===== Clients =====

    public function restoreClient($id)
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        $client->restore();

        return back()->with('success', 'Client "' . $client->name . '" restauré avec succès.');
    }

    public function forceDeleteClient($id)
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        $client->forceDelete();

        return back()->with('success', 'Client supprimé définitivement.');
    }
}