@extends('layouts.app')

@section('title', 'Catégories')
@section('breadcrumb', 'Catégories')

@push('styles')
<style>
    /* Header Glass */
    .glass-header {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        transition: all .2s ease;
    }
    
    .glass-header:hover {
        box-shadow: 0 4px 16px var(--glow);
    }
    
    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all .2s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px var(--glow);
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    
    .stat-icon.green {
        background: linear-gradient(135deg, rgba(45,106,79,.12), rgba(82,183,136,.08));
        color: var(--g600);
    }
    
    .stat-icon.blue {
        background: linear-gradient(135deg, rgba(25,118,210,.12), rgba(25,118,210,.08));
        color: #1976d2;
    }
    
    .stat-icon.amber {
        background: linear-gradient(135deg, rgba(245,158,11,.12), rgba(245,158,11,.08));
        color: #f59e0b;
    }
    
    .stat-body {
        flex: 1;
    }
    
    .stat-value {
        font-family: 'Syne', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1;
        color: var(--txt);
    }
    
    .stat-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--txt-m);
        margin-top: 4px;
    }
    
    /* Category Card */
    .category-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }
    
    .category-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        transition: all .2s ease;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    
    .category-item:last-child {
        border-bottom: none;
    }
    
    .category-item:hover {
        background: var(--t-hover);
    }
    
    .category-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 2;
        min-width: 200px;
    }
    
    .category-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .category-icon i {
        font-size: 1.2rem;
        color: white;
    }
    
    .category-details {
        flex: 1;
    }
    
    .category-name {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--txt);
        margin-bottom: 0.25rem;
    }
    
    .category-desc {
        font-size: 0.7rem;
        color: var(--txt-m);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .category-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .products-count {
        background: var(--bg-card2);
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--g600);
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .category-date {
        font-size: 0.7rem;
        color: var(--txt-m);
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }
    
    .icon-btn-sm {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        cursor: pointer;
        border: none;
    }
    
    .btn-edit-cat {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.12), rgba(245, 158, 11, 0.05));
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }
    
    .btn-edit-cat:hover {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    
    .btn-delete-cat {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.05));
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    .btn-delete-cat:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
    
    /* Modal Glass */
    .modal-glass .modal-content {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 24px;
        backdrop-filter: blur(10px);
    }
    
    .modal-glass .modal-header {
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, rgba(45,106,79,.03), rgba(82,183,136,.03));
        border-radius: 24px 24px 0 0;
        padding: 1.25rem 1.5rem;
    }
    
    .modal-glass .modal-header h5 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .modal-glass .modal-footer {
        border-top: 1px solid var(--border);
        padding: 1rem 1.5rem 1.5rem;
        gap: 0.75rem;
    }
    
    .modal-glass .modal-body {
        padding: 1.5rem;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
    }
    
    .empty-icon {
        font-size: 3rem;
        opacity: 0.3;
        margin-bottom: 1rem;
        display: block;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .category-info {
            flex: 1 1 100%;
        }
        
        .category-meta {
            flex: 1;
        }
        
        .action-buttons {
            flex: 0;
        }
        
        .glass-header {
            flex-direction: column;
            text-align: center;
        }
    }
    
    @media (max-width: 480px) {
        .category-item {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .action-buttons {
            align-self: flex-end;
        }
    }
</style>
@endpush

@section('content')

{{-- Header Glass --}}
<div class="glass-header">
    <div>
        <h4 class="mb-0" style="font-family: 'Syne', sans-serif; font-weight: 700;">
            <i class="bi bi-tags-fill me-2" style="color: var(--g600);"></i>
            Catégories
        </h4>
        <p class="text-muted small mt-1 mb-0">Gérer les catégories de produits</p>
    </div>
    <button class="btn-gradient" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg"></i> Nouvelle catégorie
    </button>
</div>

{{-- Stats Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="bi bi-tags-fill"></i>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ $categories->total() }}</div>
            <div class="stat-label">Total catégories</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="bi bi-box-seam-fill"></i>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ $categories->sum('products_count') }}</div>
            <div class="stat-label">Total produits</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">
            <i class="bi bi-calendar-range-fill"></i>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ $categories->first()?->created_at?->format('d/m/Y') ?? '—' }}</div>
            <div class="stat-label">Dernière création</div>
        </div>
    </div>
</div>

{{-- Categories List --}}
<div class="category-card">
    @forelse($categories as $category)
    <div class="category-item">
        <div class="category-info">
            <div class="category-icon">
                <i class="bi bi-tag-fill"></i>
            </div>
            <div class="category-details">
                <div class="category-name">{{ $category->name }}</div>
                @if($category->description)
                    <div class="category-desc">
                        <i class="bi bi-card-text"></i>
                        {{ Str::limit($category->description, 50) }}
                    </div>
                @endif
            </div>
        </div>
        <div class="category-meta">
            <span class="products-count">
                <i class="bi bi-box-seam"></i> {{ $category->products_count }} produit(s)
            </span>
            <span class="category-date">
                <i class="bi bi-calendar3"></i> {{ $category->created_at->format('d/m/Y') }}
            </span>
        </div>
        <div class="action-buttons">
            <button class="icon-btn-sm btn-edit-cat"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal{{ $category->id }}"
                    title="Modifier">
                <i class="bi bi-pencil-fill"></i>
            </button>
            <button class="icon-btn-sm btn-delete-cat"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteModal{{ $category->id }}"
                    title="Supprimer">
                <i class="bi bi-trash-fill"></i>
            </button>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade modal-glass" id="editModal{{ $category->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>
                        <i class="bi bi-pencil-square" style="color: var(--g600);"></i>
                        Modifier la catégorie
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nom <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control"
                                   value="{{ $category->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-outline-gradient" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn-gradient">
                            <i class="bi bi-check-lg"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade modal-glass" id="deleteModal{{ $category->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div style="width: 56px; height: 56px; background: linear-gradient(135deg, rgba(239,68,68,.15), rgba(239,68,68,.05)); border-radius: 28px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        <i class="bi bi-trash3-fill" style="font-size: 1.75rem; color: #ef4444;"></i>
                    </div>
                    <p class="mb-0 fw-bold">Supprimer la catégorie</p>
                    <code style="color: var(--g600);">{{ $category->name }}</code>
                    @if($category->products_count > 0)
                        <p class="text-danger small mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Attention: {{ $category->products_count }} produit(s) lui sont associés
                        </p>
                    @else
                        <p class="text-muted small mt-2 mb-0">Cette action est irréversible</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-gradient" data-bs-dismiss="modal">Annuler</button>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-gradient" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @empty
    <div class="empty-state">
        <i class="bi bi-tags empty-icon"></i>
        <p class="text-muted">Aucune catégorie trouvée</p>
        <button class="btn-gradient mt-2" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-lg"></i> Créer une catégorie
        </button>
    </div>
    @endforelse
</div>

@if($categories->hasPages())
<div class="mt-4 d-flex justify-content-center">
    {{ $categories->links() }}
</div>
@endif

{{-- Add Modal --}}
<div class="modal fade modal-glass" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>
                    <i class="bi bi-plus-circle" style="color: var(--g600);"></i>
                    Nouvelle catégorie
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger py-2 mb-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nom <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Description de la catégorie...">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-gradient" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn-gradient">
                        <i class="bi bi-check-lg"></i> Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
@if($errors->any())
    var addModal = new bootstrap.Modal(document.getElementById('addModal'));
    addModal.show();
@endif
</script>
@endpush

@endsection