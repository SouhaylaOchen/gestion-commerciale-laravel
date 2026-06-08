<?php

namespace App\Observers;

use App\Models\Product;
use App\Helpers\Audit;

class ProductObserver
{
    public function created(Product $product): void
    {
        Audit::log('CREATE', 'Product', $product->id,
            'Produit créé: ' . $product->name . ' (Réf: ' . $product->reference . ')');
    }

    public function updated(Product $product): void
    {
        $changed = collect($product->getDirty())
            ->keys()
            ->implode(', ');

        Audit::log('UPDATE', 'Product', $product->id,
            'Produit modifié: ' . $product->name . ' — Champs: ' . $changed);
    }

    public function deleted(Product $product): void
    {
        Audit::log('DELETE', 'Product', $product->id,
            'Produit supprimé: ' . $product->name);
    }
}