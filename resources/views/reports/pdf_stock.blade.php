<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Stock</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { background-color: #1a5c38; color: white; padding: 15px; margin-bottom: 15px; }
        .header h1 { font-size: 18px; margin: 0 0 4px 0; }
        .header p { margin: 0; font-size: 10px; }
        h2 { color: #1a5c38; font-size: 14px; border-bottom: 2px solid #1a5c38;
             padding-bottom: 5px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background-color: #1a5c38; color: white; padding: 7px; text-align: left; font-size: 10px; }
        td { padding: 6px 7px; border-bottom: 1px solid #eee; font-size: 10px; }
        tr.even td { background-color: #f9f9f9; }
        .low { color: #dc3545; font-weight: bold; }
        .ok  { color: #198754; }
        .footer { text-align: center; font-size: 9px; color: #888;
                  border-top: 1px solid #ddd; padding-top: 8px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="header">
    <h1>COGEMOR — Rapport de Stock</h1>
    <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
</div>

<h2>État du stock ({{ $products->count() }} produits)</h2>

<table>
    <thead>
        <tr>
            <th>Référence</th>
            <th>Produit</th>
            <th>Catégorie</th>
            <th>Stock actuel</th>
            <th>Stock min</th>
            <th>Prix</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $i => $product)
        <tr class="{{ $i % 2 === 1 ? 'even' : '' }}">
            <td>{{ $product->reference }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? '—' }}</td>
            <td class="{{ $product->stock_quantity <= $product->stock_min ? 'low' : 'ok' }}">
                {{ $product->stock_quantity }}
            </td>
            <td>{{ $product->stock_min }}</td>
            <td>{{ number_format($product->price, 2) }} MAD</td>
            <td class="{{ $product->stock_quantity <= $product->stock_min ? 'low' : 'ok' }}">
                {{ $product->stock_quantity <= $product->stock_min ? 'Stock faible' : 'OK' }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>COGEMOR CHAMLALI — Rapport généré automatiquement</p>
</div>
</body>
</html>