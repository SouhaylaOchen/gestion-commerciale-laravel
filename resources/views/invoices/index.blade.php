@extends('layouts.app')

@section('title', 'Factures')
@section('breadcrumb', 'Factures & Bons de livraison')

@section('content')

{{-- Header --}}
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0"><i class="bi bi-receipt me-2 text-success"></i>Factures & Bons de livraison</h4>
        <small class="text-muted">Gérer les documents commerciaux</small>
    </div>
    <button class="btn-gradient" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg"></i> Nouveau document
    </button>
</div>

{{-- Filtres --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">
                    <i class="bi bi-search"></i> Rechercher
                </label>
                <input type="text" name="search" class="form-control"
                       placeholder="Numéro ou client..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">
                    <i class="bi bi-file-text"></i> Type
                </label>
                <select name="type" class="form-select">
                    <option value="">Tous les types</option>
                    <option value="invoice" {{ request('type') == 'invoice' ? 'selected' : '' }}>Facture</option>
                    <option value="delivery_note" {{ request('type') == 'delivery_note' ? 'selected' : '' }}>Bon de livraison</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">
                    <i class="bi bi-funnel"></i> Statut
                </label>
                <select name="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Envoyée</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Payée</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-repeat"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Type</th>
                    <th>Client</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $statusBadges = [
                        'draft' => ['class' => 'secondary', 'icon' => 'bi-pencil', 'label' => 'Brouillon'],
                        'sent'  => ['class' => 'primary',   'icon' => 'bi-send', 'label' => 'Envoyée'],
                        'paid'  => ['class' => 'success',   'icon' => 'bi-check2-circle', 'label' => 'Payée'],
                    ];
                @endphp

                @forelse($invoices as $invoice)
                <tr>
                    <td>
                        <code style="color: var(--g600); font-weight: 700; background: rgba(45,106,79,.1); padding: 0.3rem 0.7rem; border-radius: 8px;">
                            {{ $invoice->number }}
                        </code>
                    </td>
                    <td>
                        @if($invoice->type === 'invoice')
                            <span class="badge bg-success" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                                <i class="bi bi-receipt"></i> Facture
                            </span>
                        @else
                            <span class="badge bg-info text-dark" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                                <i class="bi bi-truck"></i> Bon de livraison
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 28px; height: 28px; background: linear-gradient(135deg, var(--g600), var(--g400)); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-person-fill" style="color: white; font-size: 0.7rem;"></i>
                            </div>
                            {{ $invoice->client->name ?? '—' }}
                        </div>
                    </td>
                    <td>
                        <span style="font-weight: 700; color: var(--g600);">
                            {{ number_format($invoice->amount, 2) }} MAD
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $statusBadges[$invoice->status]['class'] ?? 'secondary' }}" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                            <i class="bi {{ $statusBadges[$invoice->status]['icon'] ?? 'bi-question' }}"></i>
                            {{ $statusBadges[$invoice->status]['label'] ?? $invoice->status }}
                        </span>
                    </td>
                    <td>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : '—' }}
                        </small>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('invoices.show', $invoice) }}" class="icon-circle icon-view" title="Voir">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="{{ route('invoices.download', $invoice) }}" class="icon-circle" style="background: linear-gradient(135deg, rgba(220,38,38,.1), rgba(220,38,38,.05)); color: #dc2626; border: 1px solid rgba(220,38,38,.2);" title="Télécharger PDF">
                                <i class="bi bi-file-pdf-fill"></i>
                            </a>
                            <button class="icon-circle icon-delete" data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal{{ $invoice->id }}" title="Supprimer">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </div>
                     </nin
                </tr>

                {{-- Modal Suppression --}}
                <div class="modal fade" id="deleteModal{{ $invoice->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirmer la suppression</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <div style="width: 56px; height: 56px; background: linear-gradient(135deg, rgba(239,68,68,.15), rgba(239,68,68,.05)); border-radius: 28px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                    <i class="bi bi-trash3-fill" style="font-size: 1.75rem; color: #ef4444;"></i>
                                </div>
                                <p class="mb-0 fw-bold">Supprimer le document</p>
                                <code style="color: var(--g600);">{{ $invoice->number }}</code>
                                <p class="text-muted small mt-2 mb-0">Cette action est irréversible</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    <i class="bi bi-x-lg"></i> Annuler
                                </button>
                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="mt-2 text-muted">Aucun document trouvé</p>
                        <button class="btn-gradient mt-2" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="bi bi-plus-lg"></i> Créer un document
                        </button>
                     </nin
                 </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="card-footer">
        {{ $invoices->links() }}
    </div>
    @endif
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2" style="color: var(--g600);"></i>
                    Nouveau document
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Commande <span class="text-danger">*</span>
                        </label>
                        <select name="order_id" class="form-select" required>
                            <option value="">Sélectionner une commande...</option>
                            @foreach(\App\Models\Order::whereDoesntHave('invoice')->where('status','!=','cancelled')->with('client')->get() as $order)
                                <option value="{{ $order->id }}">
                                    #{{ $order->reference }} — {{ $order->client->name ?? '—' }}
                                    ({{ number_format($order->total_amount, 2) }} MAD)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Type <span class="text-danger">*</span>
                        </label>
                        <select name="type" class="form-select" required>
                            <option value="invoice">📄 Facture</option>
                            <option value="delivery_note">🚚 Bon de livraison</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-gradient" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn-gradient">
                        <i class="bi bi-check-lg"></i> Générer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection