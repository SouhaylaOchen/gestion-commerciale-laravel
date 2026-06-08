<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Commandes</title>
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
        .footer { text-align: center; font-size: 9px; color: #888;
                  border-top: 1px solid #ddd; padding-top: 8px; margin-top: 15px; }
        .badge-pending   { color: #856404; }
        .badge-delivered { color: #155724; }
        .badge-cancelled { color: #721c24; }
        .badge-confirmed { color: #004085; }
    </style>
</head>
<body>
<div class="header">
    <h1>COGEMOR — Rapport des Commandes</h1>
    <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
</div>

<h2>Liste des commandes ({{ $orders->count() }} au total)</h2>

<table>
    <thead>
        <tr>
            <th>Référence</th>
            <th>Client</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $i => $order)
        <tr class="{{ $i % 2 === 1 ? 'even' : '' }}">
            <td>{{ $order->reference }}</td>
            <td>{{ $order->client->name ?? '—' }}</td>
            <td>{{ number_format($order->total_amount, 2) }} MAD</td>
            <td class="badge-{{ $order->status }}">
                @if($order->status === 'pending') En attente
                @elseif($order->status === 'confirmed') Confirmée
                @elseif($order->status === 'delivered') Livrée
                @else Annulée
                @endif
            </td>
            <td>{{ $order->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>COGEMOR CHAMLALI — Rapport généré automatiquement</p>
</div>
</body>
</html>