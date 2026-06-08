@extends('layouts.app')

@section('title', 'Clients')
@section('breadcrumb', 'Clients')

@push('styles')
<style>
    /* ── Styles spécifiques aux clients ── */
    .client-avatar {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        transition: transform .2s ease;
    }
    
    .client-row:hover .client-avatar {
        transform: scale(1.05);
    }
    
    .client-stats {
        font-size: .75rem;
        color: var(--txt-m);
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .action-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .2s ease;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--txt);
        cursor: pointer;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    .action-btn.edit:hover {
        background: var(--g600);
        border-color: var(--g600);
        color: white;
    }
    
    .action-btn.delete:hover {
        background: #e53935;
        border-color: #e53935;
        color: white;
    }
    
    /* ── Badges personnalisés ── */
    .badge-custom {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .02em;
    }
    
    .badge-active {
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: white;
    }
    
    .badge-inactive {
        background: var(--border);
        color: var(--txt-m);
    }
    
    /* ── Filtres améliorés ── */
    .filters-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 16px;
        margin-bottom: 24px;
        transition: box-shadow .2s;
    }
    
    .filters-card:hover {
        box-shadow: 0 4px 12px var(--glow);
    }
    
    /* ── Modal styles pour le delete (élégant) ── */
    .delete-modal .modal-content {
        border-radius: 24px;
        overflow: hidden;
    }
    
    .delete-modal .modal-header {
        background: linear-gradient(135deg, #e53935, #c62828);
        color: white;
        border-bottom: none;
        padding: 1.5rem;
    }
    
    .delete-modal .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    
    .delete-modal .modal-body {
        padding: 2rem;
        text-align: center;
    }
    
    .delete-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, rgba(229,57,53,.1), rgba(198,40,40,.1));
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
    
    .delete-icon i {
        font-size: 2.5rem;
        color: #e53935;
    }
    
    .delete-modal .modal-footer {
        border-top: none;
        padding: 1.5rem;
        gap: 1rem;
    }
    
    /* ── Floating Action Button (Mobile) ── */
    .fab-add {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: white;
        border: none;
        display: none;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,.3);
        cursor: pointer;
        transition: all .3s ease;
        z-index: 1000;
    }
    
    .fab-add:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(45,106,79,.5);
    }
    
    .fab-add i {
        font-size: 1.5rem;
    }
    
    /* ── Table enhancements ── */
    .table-clients {
        margin-bottom: 0;
    }
    
    .table-clients tbody tr {
        transition: background .2s ease;
    }
    
    .table-clients tbody tr:hover {
        background: var(--t-hover);
    }
    
    .orders-badge {
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: white;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
        display: inline-block;
        min-width: 32px;
        text-align: center;
    }
    
    /* ── Pagination ── */
    .pagination {
        margin-bottom: 0;
    }
    
    .page-link {
        background: var(--bg-card);
        color: var(--txt);
        border-color: var(--border);
        transition: all .2s;
    }
    
    .page-link:hover {
        background: var(--g600);
        color: white;
        border-color: var(--g600);
    }
    
    .page-item.active .page-link {
        background: linear-gradient(135deg, var(--g600), var(--g400));
        border-color: var(--g600);
        color: white;
    }
    
    /* ── Animations ── */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .table tbody tr {
        animation: slideIn .3s ease both;
    }
    
    /* ── Responsive ── */
    @media (max-width: 767px) {
        .client-avatar {
            width: 32px;
            height: 32px;
            font-size: .85rem;
        }
        
        .action-buttons {
            gap: 4px;
        }
        
        .action-btn {
            width: 28px;
            height: 28px;
        }
        
        .table-clients td,
        .table-clients th {
            padding: 10px 8px !important;
        }
        
        /* Afficher le FAB sur mobile */
        .fab-add {
            display: flex;
        }
        
        /* Cacher le bouton "Nouveau client" normal sur mobile */
        .btn-add-desktop {
            display: none !important;
        }
    }
    
    @media (min-width: 768px) {
        .btn-add-desktop {
            display: inline-flex !important;
        }
        
        .fab-add {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')

{{-- Floating Action Button (Mobile uniquement) --}}
<a href="{{ route('clients.create') }}" class="fab-add" title="Ajouter un client">
    <i class="bi bi-plus-lg"></i>
</a>

{{-- Header avec style COGEMOR --}}
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h4 class="mb-0" style="font-family: 'Syne', sans-serif; font-weight: 700;">
            <i class="bi bi-people-fill me-2" style="color: var(--g600);"></i>
            Clients
        </h4>
        <div class="client-stats mt-1">
            <i class="bi bi-database"></i>
            <span>{{ $clients->total() }} clients au total</span>
            @if(request('search') || request('status'))
                <span class="mx-1">•</span>
                <span>Filtrés</span>
            @endif
        </div>
    </div>
    
    {{-- Bouton Nouveau client (Desktop uniquement) --}}
    <a href="{{ route('clients.create') }}" class="btn btn-primary btn-add-desktop">
        <i class="bi bi-plus-lg me-2"></i> Nouveau client
    </a>
</div>

{{-- Filtres --}}
<div class="filters-card">
    <div class="card-body p-3">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label mb-1 small text-muted">
                    <i class="bi bi-search"></i> Recherche
                </label>
                <input type="text" name="search" class="form-control"
                       placeholder="Nom, email ou téléphone..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">
                    <i class="bi bi-funnel"></i> Statut
                </label>
                <select name="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                    <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-repeat"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Table principale --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-clients table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>Localisation</th>
                        <th class="text-center">Commandes</th>
                        <th class="text-center">Statut</th>
                        <th style="width: 100px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $index => $client)
                    <tr style="animation-delay: {{ $index * 0.02 }}s">
                        <td class="align-middle text-muted">
                            <small>#{{ $client->id }}</small>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center gap-3">
                                <div class="client-avatar">
                                    {{ strtoupper(substr($client->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $client->name }}</strong>
                                    @if($client->orders_count > 5)
                                        <span class="badge bg-warning text-dark ms-2" style="font-size: .6rem;">
                                            <i class="bi bi-star-fill"></i> Fidèle
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            <div class="small">
                                @if($client->email)
                                    <div class="mb-1">
                                        <i class="bi bi-envelope me-1" style="font-size: .75rem;"></i>
                                        <span style="font-size: .8rem;">{{ $client->email }}</span>
                                    </div>
                                @endif
                                @if($client->phone)
                                    <div>
                                        <i class="bi bi-telephone me-1" style="font-size: .75rem;"></i>
                                        <span style="font-size: .8rem;">{{ $client->phone }}</span>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="align-middle">
                            @if($client->city || $client->address)
                                <div class="small">
                                    @if($client->city)
                                        <div class="mb-1">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $client->city }}
                                        </div>
                                    @endif
                                    @if($client->address)
                                        <div class="text-muted" style="font-size: .7rem;">
                                            {{ Str::limit($client->address, 40) }}
                                        </div>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="align-middle text-center">
                            <span class="orders-badge">
                                {{ $client->orders_count }}
                            </span>
                        </td>
                        <td class="align-middle text-center">
                            @if($client->status === 'active')
                                <span class="badge-custom badge-active">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: .6rem;"></i>
                                    Actif
                                </span>
                            @else
                                <span class="badge-custom badge-inactive">
                                    <i class="bi bi-circle me-1" style="font-size: .6rem;"></i>
                                    Inactif
                                </span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <div class="action-buttons">
                                <button class="action-btn edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $client->id }}"
                                        title="Modifier">
                                    <i class="bi bi-pencil" style="font-size: .85rem;"></i>
                                </button>
                                
                                <button class="action-btn delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $client->id }}"
                                        title="Supprimer">
                                    <i class="bi bi-trash" style="font-size: .85rem;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    {{-- Delete Modal ÉLÉGANT --}}
                    <div class="modal fade delete-modal" id="deleteModal{{ $client->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-trash3 me-2"></i>
                                        Confirmer la suppression
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="delete-icon">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                    </div>
                                    <h6 style="font-weight: 700; margin-bottom: 0.5rem;">
                                        Supprimer "{{ $client->name }}" ?
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        Cette action est irréversible. Toutes les données associées à ce client seront définitivement supprimées.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg me-1"></i> Annuler
                                    </button>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash me-1"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Edit Modal (gardé comme avant) --}}
                    <div class="modal fade" id="editModal{{ $client->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-pencil-square me-2" style="color: var(--g600);"></i>
                                        Modifier le client
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('clients.update', $client) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">
                                                    Nom <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="name" class="form-control" 
                                                       value="{{ $client->name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" name="email" class="form-control" 
                                                       value="{{ $client->email }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Téléphone</label>
                                                <input type="text" name="phone" class="form-control" 
                                                       value="{{ $client->phone }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Ville</label>
                                                <input type="text" name="city" class="form-control" 
                                                       value="{{ $client->city }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Statut</label>
                                                <select name="status" class="form-select">
                                                    <option value="active" {{ $client->status == 'active' ? 'selected' : '' }}>Actif</option>
                                                    <option value="inactive" {{ $client->status == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Adresse complète</label>
                                                <textarea name="address" class="form-control" rows="2">{{ $client->address }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: .5;"></i>
                                <p class="mt-2 mb-0">Aucun client trouvé</p>
                                <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary mt-3">
                                    <i class="bi bi-plus-lg me-1"></i> Ajouter un client
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($clients->hasPages())
    <div class="card-footer bg-transparent">
        <div class="d-flex justify-content-center">
            {{ $clients->links() }}
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Animation au chargement
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page clients chargée');
    });
</script>
@endpush