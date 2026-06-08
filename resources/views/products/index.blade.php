@extends('layouts.app')

@section('title', 'Produits')
@section('breadcrumb', 'Produits')

@push('styles')
<style>
    /* ══════════════════════════
       STATS CARDS
    ══════════════════════════ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: box-shadow .2s, transform .2s;
    }

    .stat-card:hover {
        box-shadow: var(--sh-card);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .stat-icon.green  { background: rgba(45,106,79,.12);  color: var(--g600); }
    .stat-icon.amber  { background: rgba(251,140,0,.12);   color: #f57c00; }
    .stat-icon.red    { background: rgba(229,57,53,.12);   color: #e53935; }
    .stat-icon.blue   { background: rgba(25,118,210,.12);  color: #1976d2; }

    .stat-body { min-width: 0; }

    .stat-val {
        font-family: 'Syne', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1;
        color: var(--txt);
    }

    .stat-lbl {
        font-size: .72rem;
        color: var(--txt-m);
        margin-top: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ══════════════════════════
       TOOLBAR
    ══════════════════════════ */
    .toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .toolbar-left {
        display: flex;
        align-items: center;
        gap: .6rem;
        flex-wrap: wrap;
        flex: 1;
    }

    .search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
        max-width: 320px;
    }

    .search-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--txt-m);
        font-size: .9rem;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: .55rem .9rem .55rem 2.2rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 10px;
        color: var(--txt);
        font-size: .85rem;
        transition: border-color .2s, box-shadow .2s;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--g600);
        box-shadow: 0 0 0 3px var(--glow);
    }

    .filter-select {
        padding: .55rem .9rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 10px;
        color: var(--txt);
        font-size: .82rem;
        transition: border-color .2s;
        min-width: 150px;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--g600);
        box-shadow: 0 0 0 3px var(--glow);
    }

    .btn-filter {
        padding: .55rem 1rem;
        border-radius: 10px;
        font-size: .82rem;
        font-weight: 600;
        border: 1.5px solid var(--border);
        background: var(--bg-card);
        color: var(--txt);
        cursor: pointer;
        transition: all .2s;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    .btn-filter:hover {
        border-color: var(--g600);
        color: var(--g600);
    }

    .btn-filter.primary {
        background: var(--g600);
        border-color: var(--g600);
        color: #fff;
    }

    .btn-filter.primary:hover {
        background: var(--g700);
        border-color: var(--g700);
    }

    /* ══════════════════════════
       NOUVEAU PRODUIT BUTTON
    ══════════════════════════ */
    .btn-new {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .6rem 1.2rem;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: #fff;
        border: none;
        border-radius: 12px;
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: .85rem;
        text-decoration: none;
        cursor: pointer;
        transition: filter .2s, transform .2s, box-shadow .2s;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(45,106,79,.3);
    }

    .btn-new:hover {
        filter: brightness(1.08);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(45,106,79,.4);
        color: #fff;
    }

    .btn-new i { font-size: 1rem; }

    /* ══════════════════════════
       PRODUCTS TABLE CARD
    ══════════════════════════ */
    .products-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--sh-card);
    }

    .products-card-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .products-card-header h6 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: .9rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .count-pill {
        background: rgba(45,106,79,.12);
        color: var(--g600);
        font-size: .7rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
    }

    /* ══════════════════════════
       TABLE
    ══════════════════════════ */
    .tbl {
        width: 100%;
        border-collapse: collapse;
    }

    .tbl thead tr {
        border-bottom: 1px solid var(--border);
    }

    .tbl thead th {
        padding: .75rem 1rem;
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--txt-m);
        white-space: nowrap;
        background: var(--bg-card2);
    }

    .tbl tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }

    .tbl tbody tr:last-child { border-bottom: none; }

    .tbl tbody tr:hover { background: var(--t-hover); }

    .tbl td {
        padding: .85rem 1rem;
        vertical-align: middle;
        font-size: .85rem;
        color: var(--txt);
    }

    /* ── Product cell ── */
    .product-cell { display: flex; align-items: center; gap: .75rem; }

    .product-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--g700), var(--g500));
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.9);
        font-size: .75rem;
        font-weight: 700;
        flex-shrink: 0;
        font-family: 'Syne', sans-serif;
        transition: transform .2s;
    }

    .tbl tbody tr:hover .product-avatar { transform: scale(1.05); }

    .product-name {
        font-weight: 600;
        font-size: .88rem;
        color: var(--txt);
        line-height: 1.2;
    }

    .product-desc {
        font-size: .72rem;
        color: var(--txt-m);
        margin-top: 2px;
    }

    /* ── Ref badge ── */
    .ref-badge {
        font-family: 'DM Mono', 'Courier New', monospace;
        font-size: .72rem;
        background: var(--bg-card2);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 3px 8px;
        color: var(--txt-m);
        letter-spacing: .04em;
    }

    /* ── Category pill ── */
    .cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: .72rem;
        font-weight: 600;
        background: rgba(45,106,79,.08);
        color: var(--g600);
        border-radius: 20px;
        padding: 3px 10px;
        border: 1px solid rgba(45,106,79,.18);
    }

    /* ── Price ── */
    .price-val {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: .9rem;
        color: var(--txt);
    }

    .price-currency {
        font-size: .7rem;
        color: var(--txt-m);
        margin-left: 2px;
    }

    /* ── Stock badge ── */
    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: .75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .stock-ok   { background: rgba(45,106,79,.12);  color: var(--g600); }
    .stock-low  { background: rgba(229,57,53,.1);   color: #e53935; }
    .stock-zero { background: rgba(158,158,158,.15); color: var(--txt-m); }

    /* ── Status ── */
    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    .status-active   .status-dot { background: var(--g500); }
    .status-inactive .status-dot { background: #9e9e9e; }

    .status-badge {
        display: inline-flex;
        align-items: center;
        font-size: .72rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
    }

    .status-active   { background: rgba(45,106,79,.1);  color: var(--g600); }
    .status-inactive { background: rgba(158,158,158,.12); color: var(--txt-m); }

    /* ── Action buttons ── */
    .act-btns { display: flex; gap: 6px; align-items: center; }

    .act-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--txt-m);
        cursor: pointer;
        transition: all .18s;
        font-size: .85rem;
        text-decoration: none;
    }

    .act-btn:hover { transform: translateY(-2px); }

    .act-btn.edit:hover  { background: var(--g600);  border-color: var(--g600);  color: #fff; }
    .act-btn.trash:hover { background: #e53935; border-color: #e53935; color: #fff; }

    /* ══════════════════════════
       DELETE MODAL
    ══════════════════════════ */
    .del-modal .modal-content {
        border-radius: 24px;
        overflow: hidden;
        border: none;
        background: var(--bg-card);
    }

    .del-modal .modal-header {
        background: linear-gradient(135deg, #e53935, #c62828);
        border: none;
        padding: 1.25rem 1.5rem;
    }

    .del-modal .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .del-modal .modal-body {
        padding: 2rem;
        text-align: center;
        background: var(--bg-card);
    }

    .del-icon {
        width: 70px;
        height: 70px;
        background: rgba(229,57,53,.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
    }

    .del-icon i { font-size: 2.2rem; color: #e53935; }

    .del-modal .modal-footer {
        border-top: 1px solid var(--border);
        background: var(--bg-card);
        padding: 1rem 1.5rem;
        gap: .75rem;
    }

    /* ══════════════════════════
       EMPTY STATE
    ══════════════════════════ */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 3.5rem;
        color: var(--border);
        margin-bottom: 1rem;
        display: block;
    }

    /* ══════════════════════════
       PAGINATION
    ══════════════════════════ */
    .pagination-wrap {
        padding: .85rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: center;
    }

    /* ══════════════════════════
       FAB (MOBILE)
    ══════════════════════════ */
    .fab-new {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: #fff;
        border: none;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 4px 18px rgba(45,106,79,.4);
        cursor: pointer;
        z-index: 999;
        text-decoration: none;
        transition: transform .2s, box-shadow .2s;
    }

    .fab-new:hover { transform: scale(1.1); color: #fff; }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .fab-new { display: flex; }
        .btn-new { display: none; }
        .toolbar { flex-direction: column; align-items: stretch; }
        .search-wrap { max-width: 100%; }
    }

    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr 1fr; gap: .6rem; }
    }
</style>
@endpush

@section('content')

{{-- ══════ STATS ══════ --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-box-seam-fill"></i></div>
        <div class="stat-body">
            <div class="stat-val">{{ $products->total() }}</div>
            <div class="stat-lbl">Total produits</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="stat-body">
            <div class="stat-val">{{ $products->getCollection()->filter(fn($p) => $p->isLowStock())->count() }}</div>
            <div class="stat-lbl">Stock faible</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
        <div class="stat-body">
            <div class="stat-val">{{ $products->getCollection()->where('status','active')->count() }}</div>
            <div class="stat-lbl">Actifs (page)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="bi bi-grid-fill"></i></div>
        <div class="stat-body">
            <div class="stat-val">{{ $categories->count() }}</div>
            <div class="stat-lbl">Catégories</div>
        </div>
    </div>
</div>

{{-- ══════ TOOLBAR ══════ --}}
<div class="toolbar">
    <form method="GET" class="toolbar-left" id="filterForm">
        {{-- Search --}}
        <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="search-input"
                   placeholder="Nom ou référence..."
                   value="{{ request('search') }}">
        </div>

        {{-- Catégorie --}}
        <select name="category_id" class="filter-select" onchange="document.getElementById('filterForm').submit()">
            <option value="">Toutes catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        {{-- Statut --}}
        <select name="status" class="filter-select" onchange="document.getElementById('filterForm').submit()">
            <option value="">Tous statuts</option>
            <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Actif</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
        </select>

        <button type="submit" class="btn-filter primary">
            <i class="bi bi-funnel-fill"></i> Filtrer
        </button>

        @if(request()->hasAny(['search','category_id','status']))
            <a href="{{ route('products.index') }}" class="btn-filter">
                <i class="bi bi-x-lg"></i> Reset
            </a>
        @endif
    </form>

    <a href="{{ route('products.create') }}" class="btn-new">
        <i class="bi bi-plus-lg"></i>
        Nouveau produit
    </a>
</div>

{{-- ══════ TABLE ══════ --}}
<div class="products-card">
    <div class="products-card-header">
        <h6>
            <i class="bi bi-box-seam-fill" style="color:var(--g600)"></i>
            Catalogue produits
            <span class="count-pill">{{ $products->total() }}</span>
        </h6>
        <span style="font-size:.75rem;color:var(--txt-m)">Page {{ $products->currentPage() }} / {{ $products->lastPage() }}</span>
    </div>

    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Référence</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Unité</th>
                    <th>Statut</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    {{-- Produit --}}
                    <td>
                        <div class="product-cell">
                            <div class="product-avatar">
                                {{ strtoupper(substr($product->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="product-name">{{ $product->name }}</div>
                                @if($product->description)
                                    <div class="product-desc">{{ Str::limit($product->description, 35) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Référence --}}
                    <td>
                        <span class="ref-badge">{{ $product->reference }}</span>
                    </td>

                    {{-- Catégorie --}}
                    <td>
                        @if($product->category)
                            <span class="cat-pill">
                                <i class="bi bi-tag-fill" style="font-size:.6rem"></i>
                                {{ $product->category->name }}
                            </span>
                        @else
                            <span style="color:var(--txt-m)">—</span>
                        @endif
                    </td>

                    {{-- Prix --}}
                    <td>
                        <span class="price-val">{{ number_format($product->price, 2) }}</span>
                        <span class="price-currency">MAD</span>
                    </td>

                    {{-- Stock --}}
                    <td>
                        @if($product->stock_quantity == 0)
                            <span class="stock-badge stock-zero">
                                <i class="bi bi-dash-circle" style="font-size:.7rem"></i>
                                0
                            </span>
                        @elseif($product->isLowStock())
                            <span class="stock-badge stock-low">
                                <i class="bi bi-exclamation-triangle-fill" style="font-size:.65rem"></i>
                                {{ $product->stock_quantity }}
                            </span>
                        @else
                            <span class="stock-badge stock-ok">
                                <i class="bi bi-check2" style="font-size:.75rem"></i>
                                {{ $product->stock_quantity }}
                            </span>
                        @endif
                    </td>

                    {{-- Unité --}}
                    <td style="color:var(--txt-m);font-size:.8rem;">{{ $product->unit }}</td>

                    {{-- Statut --}}
                    <td>
                        <span class="status-badge {{ $product->status === 'active' ? 'status-active' : 'status-inactive' }}">
                            <span class="status-dot"></span>
                            {{ $product->status === 'active' ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="act-btns" style="justify-content:flex-end;">
                            <a href="{{ route('products.edit', $product) }}"
                               class="act-btn edit" title="Modifier">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button class="act-btn trash"
                                    data-bs-toggle="modal"
                                    data-bs-target="#delModal{{ $product->id }}"
                                    title="Supprimer">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-box-seam empty-icon"></i>
                            <p style="color:var(--txt-m);margin-bottom:1rem;font-weight:500;">Aucun produit trouvé</p>
                            <a href="{{ route('products.create') }}" class="btn-new" style="display:inline-flex;">
                                <i class="bi bi-plus-lg"></i> Ajouter un produit
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    @endif
</div>

{{-- ══════ FAB Mobile ══════ --}}
<a href="{{ route('products.create') }}" class="fab-new" title="Nouveau produit">
    <i class="bi bi-plus-lg"></i>
</a>

{{-- ══════ DELETE MODALS ══════ --}}
@foreach($products as $product)
<div class="modal fade del-modal" id="delModal{{ $product->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-white fw-bold">
                    <i class="bi bi-trash3 me-2"></i>Confirmer la suppression
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="del-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <p style="font-weight:700;margin-bottom:.4rem;">Supprimer "{{ Str::limit($product->name,28) }}" ?</p>
                <p style="font-size:.82rem;color:var(--txt-m);margin:0;">Cette action est irréversible. Toutes les données associées seront perdues.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Annuler
                </button>
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash me-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection