@extends('layouts.app')

@section('title', $invoice->number)
@section('breadcrumb', 'Détail document')

@section('content')

@php
    $statusBadges = [
        'draft' => ['bg' => 'secondary', 'label' => 'Brouillon'],
        'sent'  => ['bg' => 'primary',   'label' => 'Envoyée'],
        'paid'  => ['bg' => 'success',   'label' => 'Payée'],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">
            <i class="bi bi-receipt me-2 text-success"></i>
            {{ $invoice->type === 'invoice' ? 'Facture' : 'Bon de livraison' }}
            <code>{{ $invoice->number }}</code>
        </h4>
        <small class="text-muted">Émise le {{ $invoice->issued_at?->format('d/m/Y') }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('invoices.download', $invoice) }}"
           class="btn btn-primary btn-sm">
            <i class="bi bi-file-pdf me-1"></i>Télécharger PDF
        </a>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row g-3">

    <div class="col-lg-4">

        {{-- Infos document --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Informations</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5">Numéro</dt>
                    <dd class="col-7"><code>{{ $invoice->number }}</code></dd>

                    <dt class="col-5">Type</dt>
                    <dd class="col-7">
                        {{ $invoice->type === 'invoice' ? 'Facture' : 'Bon de livraison' }}
                    </dd>

                    <dt class="col-5">Client</dt>
                    <dd class="col-7">{{ $invoice->client->name ?? '—' }}</dd>

                    <dt class="col-5">Montant</dt>
                    <dd class="col-7 fw-bold text-success">
                        {{ number_format($invoice->amount, 2) }} MAD
                    </dd>

                    <dt class="col-5">Statut</dt>
                    <dd class="col-7">
                        <span class="badge bg-{{ $statusBadges[$invoice->status]['bg'] }}">
                            {{ $statusBadges[$invoice->status]['label'] }}
                        </span>
                    </dd>
                </dl>
            </div>
        </div>

        {{-- Changer statut --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Changer le statut</div>
            <div class="card-body">
                <form action="{{ route('invoices.status', $invoice) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-2">
                        <option value="draft" {{ $invoice->status == 'draft' ? 'selected' : '' }}>Brouillon</option>
                        <option value="sent"  {{ $invoice->status == 'sent'  ? 'selected' : '' }}>Envoyée</option>
                        <option value="paid"  {{ $invoice->status == 'paid'  ? 'selected' : '' }}>Payée</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100 btn-sm">
                        <i class="bi bi-check-lg me-1"></i>Mettre à jour
                    </button>
                </form>
            </div>
        </div>

    </div>

    {{-- Articles --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-box-seam me-2 text-success"></i>
                Articles de la commande {{ $invoice->order->reference ?? '' }}
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->order->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product->name ?? '—' }}</strong><br>
                                <small class="text-muted">{{ $item->product->reference ?? '' }}</small>
                            </td>
                            <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="fw-bold text-success">
                                {{ number_format($item->total_price, 2) }} MAD
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total :</td>
                            <td class="fw-bold text-success fs-5">
                                {{ number_format($invoice->amount, 2) }} MAD
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection