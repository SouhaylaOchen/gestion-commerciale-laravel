@extends('layouts.app')

@section('title', 'Mouvements de stock')
@section('breadcrumb', 'Mouvements de stock')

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
    
    /* Filters */
    .filters-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    
    /* Table */
    .table-container {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }
    
    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table-custom thead tr {
        border-bottom: 1px solid var(--border);
        background: var(--bg-card2);
    }
    
    .table-custom thead th {
        padding: 0.9rem 1.25rem;
        text-align: left;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--txt-m);
    }
    
    .table-custom tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .2s ease;
    }
    
    .table-custom tbody tr:hover {
        background: var(--t-hover);
    }
    
    .table-custom tbody tr:last-child {
        border-bottom: none;
    }
    
    .table-custom td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        color: var(--txt);
    }
    
    /* Product info */
    .product-name {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--txt);
        margin-bottom: 0.2rem;
    }
    
    .product-ref {
        font-size: 0.7rem;
        color: var(--txt-m);
        font-family: monospace;
    }
    
    /* Type badges */
    .badge-type {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.25rem 0.8rem;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-in {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    
    .badge-out {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
    
    /* Quantity */
    .quantity-in {
        font-weight: 700;
        color: #10b981;
        font-size: 0.9rem;
    }
    
    .quantity-out {
        font-weight: 700;
        color: #ef4444;
        font-size: 0.9rem;
    }
    
    /* Reason */
    .reason-text {
        font-size: 0.8rem;
        color: var(--txt-m);
        max-width: 200px;
    }
    
    /* User */
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    
    .user-avatar-small {
        width: 28px;
        height: 28px;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.65rem;
        font-weight: 700;
    }
    
    /* Date */
    .date-text {
        font-size: 0.75rem;
        color: var(--txt-m);
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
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
    
    /* Modal Glass */
    .modal-glass .modal-content {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 24px;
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
        margin: 0;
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
    
    /* Radio buttons */
    .radio-group {
        display: flex;
        gap: 1.5rem;
        align-items: center;
    }
    
    .radio-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        transition: all .2s ease;
    }
    
    .radio-label:hover {
        background: var(--t-hover);
    }
    
    .radio-label input {
        margin: 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .glass-header {
            flex-direction: column;
            text-align: center;
        }
        
        .table-custom thead {
            display: none;
        }
        
        .table-custom tbody tr {
            display: block;
            padding: 1rem;
        }
        
        .table-custom tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 0;
            border: none;
        }
        
        .table-custom tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: var(--txt-m);
        }
        
        .reason-text {
            max-width: none;
        }
    }
</style>
@endpush

@section('content')

{{-- Header Glass --}}
<div class="glass-header">
    <div>
        <h4 class="mb-0" style="font-family: 'Syne', sans-serif; font-weight: 700;">
            <i class="bi bi-arrow-left-right me-2" style="color: var(--g600);"></i>
            Mouvements de stock
        </h4>
        <p class="text-muted small mt-1 mb-0">Entrées et sorties de produits</p>
    </div>
    <button class="btn-gradient" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg"></i> Nouveau mouvement
    </button>
</div>

{{-- Filters --}}
<div class="filters-card">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">
                <i class="bi bi-box-seam"></i> Produit
            </label>
            <select name="product_id" class="form-select">
                <option value="">Tous les produits</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }} ({{ $p->reference }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">
                <i class="bi bi-funnel"></i> Type
            </label>
            <select name="type" class="form-select">
                <option value="">Tous les types</option>
                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Entrée</option>
                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Sortie</option>
            </select>
        </div>
        <div class="col-md-5">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search"></i> Filtrer
                </button>
                <a href="{{ route('stock.index') }}" class="btn-outline-gradient" style="padding: 0.55rem 1.25rem;">
                    <i class="bi bi-arrow-repeat"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="table-container">
    <table class="table-custom">
        <thead>
            <tr>
                <th>#</th>
                <th>Produit</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Raison</th>
                <th>Effectué par</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $m)
            <tr>
                <td data-label="#">
                    <span style="font-family: monospace; color: var(--txt-m);">#{{ $m->id }}</span>
                </td>
                <td data-label="Produit">
                    <div>
                        <div class="product-name">{{ $m->product->name ?? '—' }}</div>
                        <div class="product-ref">{{ $m->product->reference ?? '' }}</div>
                    </div>
                </td>
                <td data-label="Type">
                    @if($m->type === 'in')
                        <span class="badge-type badge-in">
                            <i class="bi bi-arrow-down-circle"></i> Entrée
                        </span>
                    @else
                        <span class="badge-type badge-out">
                            <i class="bi bi-arrow-up-circle"></i> Sortie
                        </span>
                    @endif
                </td>
                <td data-label="Quantité">
                    <span class="{{ $m->type === 'in' ? 'quantity-in' : 'quantity-out' }}">
                        {{ $m->type === 'in' ? '+' : '-' }}{{ $m->quantity }}
                    </span>
                </td>
                <td data-label="Raison">
                    <span class="reason-text">{{ $m->reason ?? '—' }}</span>
                </td>
                <td data-label="Effectué par">
                    <div class="user-info">
                        <div class="user-avatar-small">
                            {{ strtoupper(substr($m->user->name ?? '?', 0, 1)) }}
                        </div>
                        <span>{{ $m->user->name ?? '—' }}</span>
                    </div>
                </td>
                <td data-label="Date">
                    <span class="date-text">
                        <i class="bi bi-calendar3"></i>
                        {{ $m->created_at->format('d/m/Y H:i') }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <i class="bi bi-arrow-left-right empty-icon"></i>
                        <p class="text-muted">Aucun mouvement trouvé</p>
                        <button class="btn-gradient mt-2" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="bi bi-plus-lg"></i> Ajouter un mouvement
                        </button>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($movements->hasPages())
<div class="mt-4 d-flex justify-content-center">
    {{ $movements->links() }}
</div>
@endif

{{-- Add Modal --}}
<div class="modal fade modal-glass" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>
                    <i class="bi bi-arrow-left-right" style="color: var(--g600);"></i>
                    Nouveau mouvement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stock.store') }}" method="POST">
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
                            Produit <span class="text-danger">*</span>
                        </label>
                        <select name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un produit...</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" 
                                        data-stock="{{ $p->stock_quantity }}"
                                        {{ old('product_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} — Stock: {{ $p->stock_quantity }} {{ $p->unit }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Type <span class="text-danger">*</span>
                        </label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="type" value="in" 
                                       {{ old('type', 'in') == 'in' ? 'checked' : '' }}>
                                <span class="text-success">
                                    <i class="bi bi-arrow-down-circle"></i> Entrée (+)
                                </span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="type" value="out" 
                                       {{ old('type') == 'out' ? 'checked' : '' }}>
                                <span class="text-danger">
                                    <i class="bi bi-arrow-up-circle"></i> Sortie (-)
                                </span>
                            </label>
                        </div>
                        @error('type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Quantité <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="quantity" id="quantityInput"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity', 1) }}" min="1" required>
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Raison</label>
                        <input type="text" name="reason"
                               class="form-control"
                               placeholder="Ex: Réapprovisionnement, Vente directe, Perte..."
                               value="{{ old('reason') }}">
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

@push('scripts')
<script>
@if($errors->any())
    var addModal = new bootstrap.Modal(document.getElementById('addModal'));
    addModal.show();
@endif

// Afficher un avertissement si sortie dépasse le stock
const productSelect = document.querySelector('select[name="product_id"]');
const typeRadios = document.querySelectorAll('input[name="type"]');
const quantityInput = document.getElementById('quantityInput');

function checkStockWarning() {
    const selectedOption = productSelect?.options[productSelect.selectedIndex];
    const currentStock = parseInt(selectedOption?.getAttribute('data-stock') || 0);
    const type = document.querySelector('input[name="type"]:checked')?.value;
    const quantity = parseInt(quantityInput?.value || 0);
    
    if (type === 'out' && quantity > currentStock) {
        quantityInput?.setCustomValidity('Stock insuffisant');
        quantityInput?.classList.add('is-invalid');
        // Afficher message d'erreur
        let errorDiv = quantityInput?.parentNode?.querySelector('.stock-warning');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'text-danger small mt-1 stock-warning';
            quantityInput?.parentNode?.appendChild(errorDiv);
        }
        errorDiv.innerHTML = `<i class="bi bi-exclamation-triangle-fill"></i> Stock disponible: ${currentStock} unités`;
    } else {
        quantityInput?.setCustomValidity('');
        quantityInput?.classList.remove('is-invalid');
        const errorDiv = quantityInput?.parentNode?.querySelector('.stock-warning');
        if (errorDiv) errorDiv.remove();
    }
}

productSelect?.addEventListener('change', checkStockWarning);
typeRadios.forEach(radio => radio.addEventListener('change', checkStockWarning));
quantityInput?.addEventListener('input', checkStockWarning);
</script>
@endpush

@endsection