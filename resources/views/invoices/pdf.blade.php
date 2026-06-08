<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }

        .header { background-color: #1a5c38; color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 22px; margin-bottom: 4px; }
        .header p { font-size: 11px; }

        .doc-title { text-align: center; font-size: 18px; font-weight: bold;
                     color: #1a5c38; margin: 15px 0;
                     border-bottom: 2px solid #1a5c38; padding-bottom: 8px; }

        table.info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.info-table td { width: 50%; vertical-align: top; padding: 10px;
                              border: 1px solid #ddd; background-color: #f9f9f9; }
        table.info-table td h3 { font-size: 11px; color: #1a5c38; margin-bottom: 8px; }
        table.info-table td p { margin-bottom: 3px; font-size: 11px; }

        table.items { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.items th { background-color: #1a5c38; color: white; padding: 8px;
                         text-align: left; font-size: 11px; }
        table.items td { padding: 7px 8px; border-bottom: 1px solid #eee; font-size: 11px; }
        table.items tr.even td { background-color: #f5f5f5; }

        table.total-table { width: 40%; margin-left: 60%; border-collapse: collapse; }
        table.total-table td { padding: 5px 12px; font-size: 12px; border: 1px solid #ddd; }
        table.total-table tr.grand td { background-color: #1a5c38; color: white;
                                        font-size: 14px; font-weight: bold; }

        .footer { margin-top: 30px; text-align: center; font-size: 10px;
                  color: #888; border-top: 1px solid #ddd; padding-top: 10px; }

        .meta { margin-bottom: 15px; font-size: 11px; }
        .meta span { margin-right: 20px; }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header">
    <h1>COGEMOR</h1>
    <p>Société des produits agricoles — A9 Kissaria, Rue Khattabi Al Arouit, Nador</p>
    <p>Tél: 05.36.36.38.35 &nbsp;|&nbsp; 06.61.74.61.97</p>
</div>

{{-- TITRE --}}
<div class="doc-title">
    {{ $invoice->type === 'invoice' ? 'FACTURE' : 'BON DE LIVRAISON' }}
    &nbsp; N° {{ $invoice->number }}
</div>

{{-- META --}}
<div class="meta">
    <span>Date : {{ $invoice->issued_at?->format('d/m/Y') ?? now()->format('d/m/Y') }}</span>
    <span>Commande : {{ $invoice->order->reference ?? '—' }}</span>
    <span>Statut :
        @if($invoice->status === 'paid') Payée
        @elseif($invoice->status === 'sent') Envoyée
        @else Brouillon
        @endif
    </span>
</div>

{{-- ÉMETTEUR / CLIENT --}}
<table class="info-table">
    <tr>
        <td>
            <h3>ÉMETTEUR</h3>
            <p><strong>COGEMOR CHAMLALI</strong></p>
            <p>A9 Kissaria, Rue Khattabi Al Arouit</p>
            <p>Nador, Maroc</p>
            <p>Tél: 05.36.36.38.35</p>
        </td>
        <td>
            <h3>CLIENT</h3>
            <p><strong>{{ $invoice->client->name ?? '—' }}</strong></p>
            @if(!empty($invoice->client->address))
                <p>{{ $invoice->client->address }}</p>
            @endif
            @if(!empty($invoice->client->city))
                <p>{{ $invoice->client->city }}</p>
            @endif
            @if(!empty($invoice->client->phone))
                <p>Tél: {{ $invoice->client->phone }}</p>
            @endif
            @if(!empty($invoice->client->email))
                <p>{{ $invoice->client->email }}</p>
            @endif
        </td>
    </tr>
</table>

{{-- ARTICLES --}}
<table class="items">
    <thead>
        <tr>
            <th width="5%">#</th>
            <th width="35%">Produit</th>
            <th width="20%">Référence</th>
            <th width="10%">Qté</th>
            <th width="15%">Prix unitaire</th>
            <th width="15%">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->order->items as $i => $item)
        <tr class="{{ $i % 2 === 1 ? 'even' : '' }}">
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->product->name ?? '—' }}</td>
            <td>{{ $item->product->reference ?? '—' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->unit_price, 2) }} MAD</td>
            <td>{{ number_format($item->total_price, 2) }} MAD</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- TOTAL --}}
<table class="total-table">
    <tr>
        <td>Sous-total HT</td>
        <td>{{ number_format($invoice->amount, 2) }} MAD</td>
    </tr>
    <tr>
        <td>TVA (0%)</td>
        <td>0.00 MAD</td>
    </tr>
    <tr class="grand">
        <td>TOTAL TTC</td>
        <td>{{ number_format($invoice->amount, 2) }} MAD</td>
    </tr>
</table>

{{-- FOOTER --}}
<div class="footer">
    <p>Document généré le {{ now()->format('d/m/Y à H:i') }} — COGEMOR CHAMLALI</p>
    <p>Merci pour votre confiance</p>
</div>

</body>
</html>