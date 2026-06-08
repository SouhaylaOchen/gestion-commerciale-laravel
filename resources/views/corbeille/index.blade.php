@extends('layouts.app')

@section('title', 'Corbeille')
@section('breadcrumb', 'Corbeille')

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       COMPONENTS & TYPOGRAPHY COGEMOR
    ══════════════════════════════════════════════ */
    .title-syne {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--txt);
    }

    .tech-mono {
        font-family: 'DM Mono', monospace;
        font-size: 0.78rem;
        background: var(--bg-card2);
        border: 1px solid var(--border);
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        color: var(--txt);
    }

    /* كروت السلة الاحترافية وعناوين الأقسام */
    .corbeille-section-title {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .badge-count {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        background: rgba(108, 117, 125, 0.1);
        border: 1px solid rgba(108, 117, 125, 0.15);
        color: var(--txt-m);
    }

    /* تأثيرات أزرار التحكم الصغيرة والتفاعلية */
    .btn-action-circle {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s ease;
        background: transparent;
        border: 1px solid var(--border);
    }

    .btn-action-restore {
        color: var(--g400);
    }
    .btn-action-restore:hover {
        background: rgba(82, 183, 136, 0.12);
        border-color: var(--g400);
        color: var(--g600);
        transform: translateY(-1px);
    }

    .btn-action-force {
        color: #ef4444;
    }
    .btn-action-force:hover {
        background: rgba(239, 68, 68, 0.1);
        border-color: #ef4444;
        color: #dc2626;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 title-syne">
            <i class="bi bi-trash3 me-2 text-danger"></i>Corbeille
        </h4>
        <small class="text-muted">Éléments archivés temporairement — Restauration ou suppression définitive</small>
    </div>
    <div>
        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 fs-6 px-3 py-2 fw-bold rounded-pill">
            <i class="bi bi-layers-fill me-1"></i> {{ $products->count() + $clients->count() }} éléments au total
        </span>
    </div>
</div>

{{-- الرسائل التنبيهية --}}
@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="background: rgba(82, 183, 136, 0.15); color: var(--g400);">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

{{-- ==================== SECTION 1: PRODUITS SUPPRIMÉS ==================== --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-transparent border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
        <span class="corbeille-section-title text-dark">
            <i class="bi bi-box-seam me-2 text-success"></i> Produits archivés
        </span>
        <span class="badge-count">{{ $products->count() }} produit(s)</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nom du produit</th>
                    <th>Référence</th>
                    <th>Catégorie</th>
                    <th>Prix de vente</th>
                    <th>Archivé le</th>
                    <th class="pe-4 text-end" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-archive text-muted"></i>
                            <strong class="text-dark">{{ $product->name }}</strong>
                        </div>
                    </td>
                    <td><code class="tech-mono text-secondary">{{ $product->reference }}</code></td>
                    <td>
                        <span class="badge bg-light text-secondary border border-light-subtle px-2 py-1">
                            {{ $product->category->name ?? '—' }}
                        </span>
                    </td>
                    <td>
                        <span class="fw-bold text-dark">{{ number_format($product->price, 2) }}</span> 
                        <small class="text-muted fw-normal" style="font-size: 0.72rem;">MAD</small>
                    </td>
                    <td>
                        <div class="text-nowrap text-muted" style="font-size: 0.8rem;">
                            <div><i class="bi bi-calendar3 me-1"></i>{{ $product->deleted_at ? $product->deleted_at->format('d/m/Y') : '—' }}</div>
                            <div class="fw-light small" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i>{{ $product->deleted_at ? $product->deleted_at->format('H:i') : '—' }}</div>
                        </div>
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-2">
                            {{-- Restaurer le produit --}}
                            <form action="{{ route('corbeille.products.restore', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-action-circle btn-action-restore" title="Restaurer l'article">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                            
                            {{-- Supprimer définitivement le produit --}}
                            <form action="{{ route('corbeille.products.force', $product->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce produit ? Cette action est irréversible.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action-circle btn-action-force" title="Supprimer définitivement">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <div class="py-3">
                            <i class="bi bi-check2-circle text-success opacity-50 mb-2" style="font-size: 2.5rem;"></i>
                            <p class="mb-0 fw-medium">Aucun produit en saine gestion de suppression.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ==================== SECTION 2: CLIENTS SUPPRIMÉS ==================== --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-transparent border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
        <span class="corbeille-section-title text-dark">
            <i class="bi bi-people me-2 text-primary"></i> Clients archivés
        </span>
        <span class="badge-count">{{ $clients->count() }} client(s)</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nom du client</th>
                    <th>Adresse Email</th>
                    <th>Téléphone</th>
                    <th>Ville</th>
                    <th>Archivé le</th>
                    <th class="pe-4 text-end" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-secondary fw-bold" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                {{ strtoupper(substr($client->name, 0, 1)) }}
                            </div>
                            <strong class="text-dark">{{ $client->name }}</strong>
                        </div>
                    </td>
                    <td>
                        @if($client->email)
                            <span class="text-muted">{{ $client->email }}</span>
                        @else
                            <span class="text-muted opacity-50">—</span>
                        @endif
                    </td>
                    <td>
                        @if($client->phone)
                            <span class="tech-mono text-dark">{{ $client->phone }}</span>
                        @else
                            <span class="text-muted opacity-50">—</span>
                        @endif
                    </td>
                    <td>
                        @if($client->city)
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 px-2 py-1">{{ $client->city }}</span>
                        @else
                            <span class="text-muted opacity-50">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="text-nowrap text-muted" style="font-size: 0.8rem;">
                            <div><i class="bi bi-calendar3 me-1"></i>{{ $client->deleted_at ? $client->deleted_at->format('d/m/Y') : '—' }}</div>
                            <div class="fw-light small" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i>{{ $client->deleted_at ? $client->deleted_at->format('H:i') : '—' }}</div>
                        </div>
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-2">
                            {{-- Restaurer le client --}}
                            <form action="{{ route('corbeille.clients.restore', $client->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-action-circle btn-action-restore" title="Restaurer le client">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                            
                            {{-- Supprimer définitivement le client --}}
                            <form action="{{ route('corbeille.clients.force', $client->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce client ? Cette action est irréversible.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action-circle btn-action-force" title="Supprimer définitivement">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <div class="py-3">
                            <i class="bi bi-check2-circle text-success opacity-50 mb-2" style="font-size: 2.5rem;"></i>
                            <p class="mb-0 fw-medium">Aucun client en saine gestion de suppression.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection