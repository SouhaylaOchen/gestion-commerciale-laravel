@extends('layouts.app')

@section('title', 'Modifier — ' . $product->name)
@section('breadcrumb', 'Produits / Modifier')

@push('styles')
<style>
    /* ══════════════════════════
       PAGE LAYOUT (identical to create)
    ══════════════════════════ */
    .edit-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.5rem;
        align-items: start;
    }

    @media (max-width: 900px) {
        .edit-layout { grid-template-columns: 1fr; }
        .sidebar-panel { order: -1; }
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        color: var(--txt-m);
        font-size: .83rem;
        text-decoration: none;
        margin-bottom: 1.25rem;
        transition: color .2s;
    }

    .back-link:hover { color: var(--g600); }

    /* ══════════════════════════
       FORM CARD
    ══════════════════════════ */
    .form-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--sh-card);
    }

    .form-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: .75rem;
    }

    .form-card-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1976d2, #42a5f5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
    }

    .form-card-header h5 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        margin: 0;
        color: var(--txt);
    }

    .form-card-header p {
        font-size: .75rem;
        color: var(--txt-m);
        margin: 2px 0 0;
    }

    .form-card-body { padding: 1.5rem; }

    /* ══════════════════════════
       SECTION DIVIDERS
    ══════════════════════════ */
    .form-section { margin-bottom: 1.75rem; }
    .form-section:last-child { margin-bottom: 0; }

    .section-label {
        font-size: .65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
        color: #1976d2;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }

    /* ══════════════════════════
       FORM FIELDS
    ══════════════════════════ */
    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .stock-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 640px) {
        .grid-2, .stock-row { grid-template-columns: 1fr; }
    }

    .field label {
        display: block;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--txt-m);
        margin-bottom: .45rem;
    }

    .field label .req { color: #e53935; margin-left: 3px; }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        padding: .7rem 1rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        color: var(--txt);
        font-size: .88rem;
        font-family: 'DM Sans', sans-serif;
        transition: border-color .2s, box-shadow .2s;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: #1976d2;
        box-shadow: 0 0 0 3px rgba(25,118,210,.12);
    }

    .field input.is-invalid { border-color: #e53935; }

    .field .invalid-feedback {
        font-size: .75rem;
        color: #e53935;
        margin-top: .3rem;
    }

    .field textarea { resize: vertical; min-height: 90px; }

    .input-group {
        display: flex;
        align-items: stretch;
    }

    .input-prefix {
        padding: .7rem .9rem;
        background: var(--bg-card2);
        border: 1.5px solid var(--border);
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: var(--txt-m);
        font-size: .78rem;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .input-group input { border-radius: 0 12px 12px 0; flex: 1; }

    .stock-hint {
        font-size: .72rem;
        color: var(--txt-m);
        margin-top: .4rem;
        display: flex;
        align-items: center;
        gap: .3rem;
    }

    /* ══════════════════════════
       ACTIONS
    ══════════════════════════ */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: .75rem;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--border);
    }

    .btn-cancel {
        padding: .65rem 1.25rem;
        border-radius: 10px;
        font-size: .83rem;
        font-weight: 600;
        border: 1.5px solid var(--border);
        background: transparent;
        color: var(--txt);
        cursor: pointer;
        transition: all .2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    .btn-cancel:hover { border-color: var(--g600); color: var(--g600); }

    .btn-submit {
        padding: .65rem 1.5rem;
        border-radius: 10px;
        font-family: 'Syne', sans-serif;
        font-size: .85rem;
        font-weight: 700;
        border: none;
        background: linear-gradient(135deg, #1976d2, #42a5f5);
        color: #fff;
        cursor: pointer;
        transition: filter .2s, transform .2s;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        box-shadow: 0 4px 14px rgba(25,118,210,.3);
    }

    .btn-submit:hover { filter: brightness(1.08); transform: translateY(-1px); }

    /* ══════════════════════════
       SIDEBAR PANEL
    ══════════════════════════ */
    .sidebar-panel { display: flex; flex-direction: column; gap: 1rem; }

    .side-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
    }

    .side-card-head {
        padding: .9rem 1rem;
        border-bottom: 1px solid var(--border);
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--txt-m);
        display: flex;
        align-items: center;
        gap: .4rem;
    }

    .side-card-body { padding: 1rem; }

    /* ── Info du produit actuel ── */
    .meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .55rem 0;
        border-bottom: 1px solid var(--border);
        font-size: .8rem;
    }

    .meta-row:last-child { border-bottom: none; }

    .meta-key { color: var(--txt-m); font-weight: 500; }

    .meta-val {
        font-weight: 600;
        color: var(--txt);
        text-align: right;
        max-width: 55%;
        word-break: break-word;
    }

    /* ── Danger zone ── */
    .danger-zone {
        background: var(--bg-card);
        border: 1px solid rgba(229,57,53,.25);
        border-radius: 16px;
        overflow: hidden;
    }

    .danger-head {
        padding: .9rem 1rem;
        border-bottom: 1px solid rgba(229,57,53,.2);
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #e53935;
        display: flex;
        align-items: center;
        gap: .4rem;
        background: rgba(229,57,53,.04);
    }

    .danger-body { padding: 1rem; }

    .danger-body p {
        font-size: .78rem;
        color: var(--txt-m);
        margin-bottom: .75rem;
        line-height: 1.5;
    }

    .btn-danger {
        width: 100%;
        padding: .65rem;
        border-radius: 10px;
        font-size: .82rem;
        font-weight: 700;
        border: 1.5px solid rgba(229,57,53,.35);
        background: transparent;
        color: #e53935;
        cursor: pointer;
        transition: all .2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
    }

    .btn-danger:hover {
        background: #e53935;
        border-color: #e53935;
        color: #fff;
    }

    /* ── Stock indicator ── */
    .stock-indicator {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .6rem .75rem;
        border-radius: 10px;
        font-size: .8rem;
        font-weight: 600;
        margin-top: .4rem;
    }

    .stock-ok   { background: rgba(45,106,79,.08);  color: var(--g600); }
    .stock-low  { background: rgba(229,57,53,.08);  color: #e53935; }
    .stock-zero { background: rgba(158,158,158,.1); color: var(--txt-m); }

    /* ── Delete modal ── */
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

    /* ── Edit badge on header ── */
    .edit-badge {
        margin-left: auto;
        font-size: .68rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        background: rgba(25,118,210,.1);
        color: #1976d2;
        border: 1px solid rgba(25,118,210,.2);
    }
</style>
@endpush

@section('content')

<a href="{{ route('products.index') }}" class="back-link">
    <i class="bi bi-arrow-left"></i> Retour aux produits
</a>

<div class="edit-layout">

    {{-- ══════ MAIN FORM ══════ --}}
    <div>
        <form action="{{ route('products.update', $product) }}" method="POST" id="editForm" novalidate>
            @csrf @method('PUT')

            <div class="form-card">
                {{-- Header --}}
                <div class="form-card-header">
                    <div class="form-card-header-icon">
                        <i class="bi bi-pencil-fill"></i>
                    </div>
                    <div>
                        <h5>Modifier le produit</h5>
                        <p>{{ $product->name }} — Réf. {{ $product->reference }}</p>
                    </div>
                    <span class="edit-badge">
                        <i class="bi bi-pencil me-1"></i>Édition
                    </span>
                </div>

                {{-- Body --}}
                <div class="form-card-body">

                    @if($errors->any())
                        <div class="alert alert-danger mb-4" style="border-radius:12px;font-size:.85rem;">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Section 1: Identification --}}
                    <div class="form-section">
                        <div class="section-label">
                            <i class="bi bi-tag-fill"></i> Identification
                        </div>
                        <div class="grid-2">
                            <div class="field">
                                <label>Nom du produit <span class="req">*</span></label>
                                <input type="text" name="name" id="inp_name"
                                       class="@error('name') is-invalid @enderror"
                                       value="{{ old('name', $product->name) }}"
                                       required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label>Référence <span class="req">*</span></label>
                                <input type="text" name="reference"
                                       class="@error('reference') is-invalid @enderror"
                                       value="{{ old('reference', $product->reference) }}"
                                       required>
                                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Classification --}}
                    <div class="form-section">
                        <div class="section-label">
                            <i class="bi bi-grid-fill"></i> Classification
                        </div>
                        <div class="grid-2">
                            <div class="field">
                                <label>Catégorie <span class="req">*</span></label>
                                <select name="category_id"
                                        class="@error('category_id') is-invalid @enderror"
                                        required>
                                    <option value="">— Sélectionner —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label>Statut <span class="req">*</span></label>
                                <select name="status">
                                    <option value="active"   {{ old('status', $product->status) == 'active'   ? 'selected' : '' }}>✓ Actif</option>
                                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>✕ Inactif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Section 3: Prix & Unité --}}
                    <div class="form-section">
                        <div class="section-label">
                            <i class="bi bi-cash-stack"></i> Prix & Unité
                        </div>
                        <div class="grid-2">
                            <div class="field">
                                <label>Prix unitaire <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-prefix">MAD</span>
                                    <input type="number" name="price" id="inp_price"
                                           class="@error('price') is-invalid @enderror"
                                           value="{{ old('price', $product->price) }}"
                                           step="0.01" min="0" required>
                                </div>
                                @error('price')<div class="invalid-feedback" style="display:block">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label>Unité de mesure <span class="req">*</span></label>
                                <select name="unit">
                                    @foreach(['unité','kg','g','litre','ml','boîte','sac','tonne'] as $u)
                                        <option value="{{ $u }}"
                                            {{ old('unit', $product->unit) == $u ? 'selected' : '' }}>{{ $u }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Section 4: Stock --}}
                    <div class="form-section">
                        <div class="section-label">
                            <i class="bi bi-archive-fill"></i> Gestion du stock
                        </div>
                        <div class="stock-row">
                            <div class="field">
                                <label>Stock actuel <span class="req">*</span></label>
                                <input type="number" name="stock_quantity" id="inp_stock"
                                       value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                       min="0" required>
                                <div id="stockIndicator" class="stock-indicator
                                    {{ $product->stock_quantity == 0 ? 'stock-zero' : ($product->isLowStock() ? 'stock-low' : 'stock-ok') }}">
                                    @if($product->stock_quantity == 0)
                                        <i class="bi bi-dash-circle-fill"></i> Stock épuisé
                                    @elseif($product->isLowStock())
                                        <i class="bi bi-exclamation-triangle-fill"></i> Stock faible
                                    @else
                                        <i class="bi bi-check-circle-fill"></i> Stock suffisant
                                    @endif
                                </div>
                            </div>
                            <div class="field">
                                <label>Seuil d'alerte <span class="req">*</span></label>
                                <input type="number" name="stock_min" id="inp_stock_min"
                                       value="{{ old('stock_min', $product->stock_min) }}"
                                       min="0" required>
                                <div class="stock-hint">
                                    <i class="bi bi-bell" style="color:#f57c00"></i>
                                    Alerte si stock ≤ cette valeur
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section 5: Description --}}
                    <div class="form-section">
                        <div class="section-label">
                            <i class="bi bi-card-text"></i> Description
                        </div>
                        <div class="field">
                            <label>Description du produit</label>
                            <textarea name="description"
                                      rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="form-actions">
                        <a href="{{ route('products.index') }}" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Annuler
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-floppy-fill"></i> Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ══════ SIDEBAR ══════ --}}
    <div class="sidebar-panel">

        {{-- Infos actuelles --}}
        <div class="side-card">
            <div class="side-card-head">
                <i class="bi bi-info-circle-fill" style="color:#1976d2"></i>
                Informations actuelles
            </div>
            <div class="side-card-body">
                <div class="meta-row">
                    <span class="meta-key">ID</span>
                    <span class="meta-val">#{{ $product->id }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Référence</span>
                    <span class="meta-val" style="font-family:monospace;font-size:.78rem;">{{ $product->reference }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Catégorie</span>
                    <span class="meta-val">{{ $product->category->name ?? '—' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Prix actuel</span>
                    <span class="meta-val" style="color:var(--g600);">{{ number_format($product->price,2) }} MAD</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Stock</span>
                    <span class="meta-val">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Créé le</span>
                    <span class="meta-val">{{ $product->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-key">Modifié le</span>
                    <span class="meta-val">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Zone dangereuse --}}
        <div class="danger-zone">
            <div class="danger-head">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Zone dangereuse
            </div>
            <div class="danger-body">
                <p>La suppression de ce produit est irréversible. Toutes les données liées seront perdues définitivement.</p>
                <button type="button" class="btn-danger" data-bs-toggle="modal" data-bs-target="#delModal">
                    <i class="bi bi-trash3-fill"></i> Supprimer ce produit
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════ DELETE MODAL ══════ --}}
<div class="modal fade del-modal" id="delModal" tabindex="-1">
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
                <p style="font-size:.82rem;color:var(--txt-m);margin:0;">Cette action est définitive et ne peut pas être annulée.</p>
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

@endsection

@push('scripts')
<script>
// Dynamic stock indicator
const stockInp    = document.getElementById('inp_stock');
const stockMinInp = document.getElementById('inp_stock_min');
const indicator   = document.getElementById('stockIndicator');

function updateStockIndicator() {
    const qty = parseInt(stockInp.value) || 0;
    const min = parseInt(stockMinInp.value) || 0;

    indicator.className = 'stock-indicator';

    if (qty === 0) {
        indicator.classList.add('stock-zero');
        indicator.innerHTML = '<i class="bi bi-dash-circle-fill"></i> Stock épuisé';
    } else if (qty <= min) {
        indicator.classList.add('stock-low');
        indicator.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Stock faible (≤ seuil)';
    } else {
        indicator.classList.add('stock-ok');
        indicator.innerHTML = '<i class="bi bi-check-circle-fill"></i> Stock suffisant';
    }
}

stockInp?.addEventListener('input', updateStockIndicator);
stockMinInp?.addEventListener('input', updateStockIndicator);
</script>
@endpush