@extends('layouts.app')

@section('title', 'Rapports')
@section('breadcrumb', 'Rapports & Statistiques')

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       ANALYTICS COMPONENTS & TYPOGRAPHY COGEMOR
    ══════════════════════════════════════════════ */
    .title-syne {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--txt);
    }

    .analytics-section-title {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .tech-mono {
        font-family: 'DM Mono', monospace;
        font-size: 0.82rem;
    }

    /* كروت المؤشرات المتقدمة */
    .kpi-card-custom {
        border: 1px solid var(--border) !important;
        border-radius: 14px;
        transition: all 0.25s ease;
        background: #ffffff;
    }
    
    .kpi-card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.04) !important;
    }

    /* تخصيص البادجات والملصقات التوضيحية */
    .badge-analytics {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
    }

    /* كروت التوزيع الدائري المصغرة */
    .status-box {
        background: var(--bg-card2);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.25rem 1rem;
        transition: all 0.2s ease;
    }

    .status-box:hover {
        border-color: var(--g400);
        background: #ffffff;
    }

    /* أزرار الإجراءات المجمعة */
    .btn-export-group {
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.5rem 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s ease;
    }
</style>
@endpush

@section('content')

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="mb-0 title-syne">
            <i class="bi bi-bar-chart me-2 text-success"></i>Rapports & Statistiques
        </h4>
        <small class="text-muted">Vue d'ensemble analytique des performances commerciales de l'entreprise</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        {{-- Export PDF --}}
        <a href="{{ route('reports.orders') }}" class="btn btn-outline-danger btn-export-group">
            <i class="bi bi-file-pdf-fill text-danger"></i> Commandes PDF
        </a>
        <a href="{{ route('reports.stock') }}" class="btn btn-outline-danger btn-export-group">
            <i class="bi bi-file-pdf-fill text-danger"></i> Stock PDF
        </a>
        {{-- Export Excel --}}
        <a href="{{ route('reports.orders.excel') }}" class="btn btn-outline-success btn-export-group">
            <i class="bi bi-file-earmark-excel-fill text-success"></i> Commandes Excel
        </a>
        <a href="{{ route('reports.products.excel') }}" class="btn btn-outline-success btn-export-group">
            <i class="bi bi-file-earmark-excel-fill text-success"></i> Produits Excel
        </a>
        <a href="{{ route('reports.clients.excel') }}" class="btn btn-outline-success btn-export-group">
            <i class="bi bi-file-earmark-excel-fill text-success"></i> Clients Excel
        </a>
    </div>
</div>

{{-- ==================== SECTION 1: KPI CARDS ==================== --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card-custom h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium text-uppercase tracking-wider mb-1" style="font-size: 0.72rem;">Chiffre d'affaires</div>
                    <div class="fs-4 fw-bold text-success title-syne">
                        {{ number_format($stats['total_revenue'], 2) }} <span style="font-size: 0.8rem; font-family: sans-serif;" class="fw-normal text-muted">MAD</span>
                    </div>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(45, 106, 79, 0.08);">
                    <i class="bi bi-cash-stack text-success fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card-custom h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium text-uppercase tracking-wider mb-1" style="font-size: 0.72rem;">Total commandes</div>
                    <div class="fs-4 fw-bold text-dark tech-mono">{{ $stats['total_orders'] }}</div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                        <i class="bi bi-truck me-1"></i>{{ $stats['delivered'] }} livrées
                    </span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(0, 119, 182, 0.08);">
                    <i class="bi bi-cart3 text-primary fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card-custom h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium text-uppercase tracking-wider mb-1" style="font-size: 0.72rem;">Catalogue Produits</div>
                    <div class="fs-4 fw-bold text-dark tech-mono">{{ $stats['total_products'] }}</div>
                    @if($stats['low_stock'] > 0)
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $stats['low_stock'] }} alerte stock
                        </span>
                    @else
                        <span class="badge bg-light text-secondary rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">Stock optimal</span>
                    @endif
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(244, 162, 97, 0.08);">
                    <i class="bi bi-box-seam text-warning fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card-custom h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium text-uppercase tracking-wider mb-1" style="font-size: 0.72rem;">Factures Émises</div>
                    <div class="fs-4 fw-bold text-dark tech-mono">{{ $stats['total_invoices'] }}</div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                        <i class="bi bi-check-all me-1"></i>{{ $stats['paid_invoices'] }} payées
                    </span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(230, 57, 70, 0.08);">
                    <i class="bi bi-receipt text-danger fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== SECTION 2: TOP PERFORMANCE TABLES ==================== --}}
<div class="row g-4 mb-4">
    {{-- Top 5 Produits --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-transparent border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
                <span class="analytics-section-title text-dark">
                    <i class="bi bi-trophy me-2 text-warning"></i> Top 5 Produits commandés
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 60px;">Rang</th>
                            <th>Désignation du produit</th>
                            <th class="pe-4 text-end">Volume de commandes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($top_products as $i => $product)
                        <tr>
                            <td class="ps-4 text-center">
                                @if($i === 0) <span style="font-size: 1.2rem;">🥇</span>
                                @elseif($i === 1) <span style="font-size: 1.2rem;">🥈</span>
                                @elseif($i === 2) <span style="font-size: 1.2rem;">🥉</span>
                                @else <span class="text-muted small fw-bold">{{ $i + 1 }}</span>
                                @endif
                            </td>
                            <td><strong class="text-dark">{{ $product->name }}</strong></td>
                            <td class="pe-4 text-end">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-2 py-1 tech-mono">
                                    {{ $product->order_items_count }} ventes
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Aucune donnée disponible</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top 5 Clients --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-transparent border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
                <span class="analytics-section-title text-dark">
                    <i class="bi bi-people me-2 text-primary"></i> Top 5 Clients Partenaires
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 60px;">Rang</th>
                            <th>Raison Sociale / Nom</th>
                            <th class="pe-4 text-end">Nombre de commandes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($top_clients as $i => $client)
                        <tr>
                            <td class="ps-4 text-center">
                                <span class="text-muted small fw-bold">{{ $i + 1 }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-secondary fw-bold" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                        {{ strtoupper(substr($client->name, 0, 1)) }}
                                    </div>
                                    <strong class="text-dark">{{ $client->name }}</strong>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-2 py-1 tech-mono">
                                    {{ $client->orders_count }} achats
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Aucune donnée disponible</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ==================== SECTION 3: RÉPARTITION DES COMMANDES ==================== --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-transparent border-0 pt-3 px-4">
        <span class="analytics-section-title text-dark">
            <i class="bi bi-pie-chart me-2 text-success"></i> Répartition matricielle des commandes
        </span>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="status-box">
                    <div class="fs-2 fw-bold text-warning tech-mono">{{ $stats['pending'] }}</div>
                    <div class="text-muted small fw-medium">En attente</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="status-box">
                    <div class="fs-2 fw-bold text-success tech-mono">{{ $stats['delivered'] }}</div>
                    <div class="text-muted small fw-medium">Livrées</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="status-box">
                    <div class="fs-2 fw-bold text-primary tech-mono">
                        {{ $stats['total_orders'] - $stats['pending'] - $stats['delivered'] - $stats['cancelled'] }}
                    </div>
                    <div class="text-muted small fw-medium">Confirmées</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="status-box">
                    <div class="fs-2 fw-bold text-danger tech-mono">{{ $stats['cancelled'] }}</div>
                    <div class="text-muted small fw-medium">Annulées</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== SECTION 4: RECENT ORDERS ==================== --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-transparent border-0 pt-3 px-4">
        <span class="analytics-section-title text-dark">
            <i class="bi bi-clock-history me-2 text-success"></i> Flux des 10 dernières commandes
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Référence</th>
                    <th>Client</th>
                    <th>Montant Total</th>
                    <th>Statut de livraison</th>
                    <th class="pe-4">Date de commande</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $badges = [
                        'pending'   => ['bg' => 'warning',  'label' => 'En attente'],
                        'confirmed' => ['bg' => 'primary',  'label' => 'Confirmée'],
                        'delivered' => ['bg' => 'success',  'label' => 'Livrée'],
                        'cancelled' => ['bg' => 'danger',   'label' => 'Annulée'],
                    ];
                @endphp
                @forelse($recent_orders as $order)
                <tr>
                    <td class="ps-4"><code class="tech-mono text-dark fw-bold">{{ $order->reference }}</code></td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $order->client->name ?? '—' }}</div>
                    </td>
                    <td>
                        <span class="fw-bold text-dark tech-mono">{{ number_format($order->total_amount, 2) }}</span> 
                        <small class="text-muted" style="font-size: 0.72rem;">MAD</small>
                    </td>
                    <td>
                        <span class="badge bg-{{ $badges[$order->status]['bg'] ?? 'secondary' }} bg-opacity-10 text-{{ $badges[$order->status]['bg'] ?? 'secondary' }} border border-{{ $badges[$order->status]['bg'] ?? 'secondary' }} border-opacity-10 badge-analytics">
                            {{ $badges[$order->status]['label'] ?? $order->status }}
                        </span>
                    </td>
                    <td class="pe-4 text-muted small tech-mono">
                        <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('d/m/Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Aucune commande enregistrée pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection