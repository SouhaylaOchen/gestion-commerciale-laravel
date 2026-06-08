@extends('layouts.app')

@section('title', 'Commandes')
@section('breadcrumb', 'Commandes')

@push('styles')
<style>
    /* ========== GLASSMORPHISM HEADER ========== */
    .glass-header {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .glass-header:hover {
        box-shadow: 0 8px 32px var(--glow);
    }
    
    .header-title h2 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 1.5rem;
        margin: 0;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .header-title p {
        color: var(--txt-m);
        margin: 0;
        font-size: 0.8rem;
    }

    /* ========== CUSTOM PILLS ========== */
    .status-pill {
        padding: 0.35rem 0.85rem;
        border-radius: 40px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- رسائل النجاح العامة لضمان ظهور التنبيه عند إعادة التوجيه بعد الحفظ --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- رأس الصفحة الزجاجي الهيكل --}}
    <div class="glass-header">
        <div class="header-title">
            <h2>Gestion des Commandes</h2>
            <p>Suivez, modifiez et gérez les commandes de vos clients</p>
        </div>
        <div>
            <a href="{{ route('orders.create') }}" class="btn-gradient">
                <i class="bi bi-plus-lg"></i> Nouvelle commande
            </a>
        </div>
    </div>

    {{-- الفلاتر والبحث --}}
    <div class="card p-3 mb-4">
        <form action="{{ route('orders.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Rechercher par référence, client..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-gradient w-100 justify-content-center">Filtrer</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-back m-0 align-items-center">Effacer</a>
                @endif
            </div>
        </form>
    </div>

    {{-- جدول عرض الطلبات المبرمج --}}
    <div class="card overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Montant Total</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><code class="fw-bold text-dark">{{ $order->reference }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $order->client->name ?? 'Client inconnu' }}</div>
                        <small class="text-muted">{{ $order->client->company ?? '' }}</small>
                    </td>
                    <td><small>{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                    <td class="fw-bold text-success">{{ number_format($order->total_amount, 2) }} MAD</td>
                    <td>
                        @if($order->status == 'pending')
                            <span class="status-pill bg-warning-subtle text-warning"><i class="bi bi-clock-history"></i> En attente</span>
                        @elseif($order->status == 'confirmed')
                            <span class="status-pill bg-primary-subtle text-primary"><i class="bi bi-check-circle"></i> Confirmée</span>
                        @elseif($order->status == 'delivered')
                            <span class="status-pill bg-success-subtle text-success"><i class="bi bi-truck"></i> Livrée</span>
                        @else
                            <span class="status-pill bg-danger-subtle text-danger"><i class="bi bi-x-circle"></i> Annulée</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('orders.show', $order) }}" class="icon-circle icon-view" title="Voir les détails">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button type="button" class="icon-circle icon-delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $order->id }}" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                {{-- نافذة التأكيد قبل الحذف الفعلي للطلب لضمان سلامة العمليات --}}
                <div class="modal fade" id="deleteModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-content-wrapper modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title font-syne fw-bold"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Supprimer la commande</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p>Êtes-vous sûr de vouloir supprimer la commande <code>{{ $order->reference }}</code> ?</p>
                                <p class="small text-muted mb-0">Note : Si la commande n'est pas annulée, le stock des articles sera automatiquement restitué.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-back" data-bs-dismiss="modal">Annuler</button>
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger-gradient py-1.5 px-3 fs-7">
                                        <i class="bi bi-trash me-1"></i>Supprimer définitivement
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="mt-2 text-muted">Aucune commande trouvée</p>
                        <a href="{{ route('orders.create') }}" class="btn-gradient">
                            <i class="bi bi-plus-lg"></i> Créer une commande
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection