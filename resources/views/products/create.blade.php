@extends('layouts.app')

@section('title', 'Nouveau produit')
@section('breadcrumb', 'Produits / Nouveau produit')

@push('styles')
<style>
    /* ══════════════════════════
       PAGE LAYOUT
    ══════════════════════════ */
    .create-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.5rem;
        align-items: start;
    }

    @media (max-width: 900px) {
        .create-layout { grid-template-columns: 1fr; }
        .sidebar-panel { order: -1; }
    }

    /* ══════════════════════════
       BACK LINK
    ══════════════════════════ */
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
        background: linear-gradient(135deg, var(--g700), var(--g500));
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.9);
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
    .form-section {
        margin-bottom: 1.75rem;
    }

    .form-section:last-child { margin-bottom: 0; }

    .section-label {
        font-size: .65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
        color: var(--g600);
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

    .grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 640px) {
        .grid-2, .grid-3 { grid-template-columns: 1fr; }
    }

    .field { margin-bottom: 0; }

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
        border-color: var(--g600);
        box-shadow: 0 0 0 3px var(--glow);
    }

    .field input.is-invalid,
    .field select.is-invalid {
        border-color: #e53935;
    }

    .field .invalid-feedback {
        font-size: .75rem;
        color: #e53935;
        margin-top: .3rem;
    }

    .field textarea { resize: vertical; min-height: 90px; }

    /* ── Input with prefix ── */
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
        white-space: nowrap;
    }

    .input-group input {
        border-radius: 0 12px 12px 0;
        flex: 1;
    }

    /* ── Stock visual indicator ── */
    .stock-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .stock-hint {
        font-size: .72rem;
        color: var(--txt-m);
        margin-top: .4rem;
        display: flex;
        align-items: center;
        gap: .3rem;
    }

    /* ══════════════════════════
       FORM ACTIONS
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

    .btn-cancel:hover {
        border-color: var(--g600);
        color: var(--g600);
    }

    .btn-submit {
        padding: .65rem 1.5rem;
        border-radius: 10px;
        font-family: 'Syne', sans-serif;
        font-size: .85rem;
        font-weight: 700;
        border: none;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: #fff;
        cursor: pointer;
        transition: filter .2s, transform .2s;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        box-shadow: 0 4px 14px rgba(45,106,79,.3);
    }

    .btn-submit:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }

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

    /* Tips list */
    .tip-item {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
        padding: .5rem 0;
        border-bottom: 1px solid var(--border);
    }

    .tip-item:last-child { border-bottom: none; padding-bottom: 0; }

    .tip-item i {
        font-size: .85rem;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .tip-item p {
        font-size: .78rem;
        color: var(--txt-m);
        margin: 0;
        line-height: 1.5;
    }

    .tip-item strong { color: var(--txt); font-weight: 600; }

    /* Preview card */
    .preview-empty {
        text-align: center;
        padding: 1.5rem 1rem;
        color: var(--txt-m);
    }

    .preview-empty i { font-size: 2rem; display: block; margin-bottom: .5rem; opacity: .4; }
    .preview-empty p { font-size: .78rem; margin: 0; }

    .preview-product {
        display: none;
    }

    .preview-product.visible { display: block; }

    .preview-avatar {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--g700), var(--g500));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-family: 'Syne', sans-serif;
        font-weight: 800;
        font-size: .9rem;
        margin: 0 auto .75rem;
    }

    .preview-name {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: .95rem;
        text-align: center;
        color: var(--txt);
        margin-bottom: .3rem;
    }

    .preview-ref {
        text-align: center;
        font-size: .72rem;
        color: var(--txt-m);
        font-family: monospace;
        letter-spacing: .05em;
        margin-bottom: .75rem;
    }

    .preview-price {
        text-align: center;
        font-family: 'Syne', sans-serif;
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--g600);
        margin-bottom: .3rem;
    }

    .preview-price span {
        font-size: .75rem;
        color: var(--txt-m);
        font-weight: 400;
        font-family: 'DM Sans', sans-serif;
    }

    .preview-badges {
        display: flex;
        justify-content: center;
        gap: .4rem;
        flex-wrap: wrap;
    }

    .preview-badge {
        font-size: .7rem;
        padding: 3px 8px;
        border-radius: 20px;
        font-weight: 600;
    }

    .pb-green { background: rgba(45,106,79,.1); color: var(--g600); }
    .pb-blue  { background: rgba(25,118,210,.1); color: #1976d2; }
</style>
@endpush

@section('content')

<a href="{{ route('products.index') }}" class="back-link">
    <i class="bi bi-arrow-left"></i> Retour aux produits
</a>

<div class="create-layout">

    {{-- ══════ MAIN FORM ══════ --}}
    <div>
        <form action="{{ route('products.store') }}" method="POST" id="createForm" novalidate>
            @csrf

            <div class="form-card">
                {{-- Header --}}
                <div class="form-card-header">
                    <div class="form-card-header-icon">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <h5>Nouveau produit</h5>
                        <p>Remplissez les informations du produit à ajouter au catalogue</p>
                    </div>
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
                                       value="{{ old('name') }}"
                                       placeholder="Ex : Engrais NPK 15-15-15"
                                       required autofocus>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label>Référence <span class="req">*</span></label>
                                <input type="text" name="reference" id="inp_ref"
                                       class="@error('reference') is-invalid @enderror"
                                       value="{{ old('reference') }}"
                                       placeholder="Ex : PRD-001"
                                       required>
                                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Catégorie & Statut --}}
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
                                    <option value="">— Sélectionner une catégorie —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label>Statut <span class="req">*</span></label>
                                <select name="status">
                                    <option value="active"   {{ old('status','active') == 'active'   ? 'selected' : '' }}>✓ Actif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>✕ Inactif</option>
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
                                           value="{{ old('price') }}"
                                           step="0.01" min="0"
                                           placeholder="0.00" required>
                                </div>
                                @error('price')<div class="invalid-feedback" style="display:block">{{ $message }}</div>@enderror
                            </div>
                            <div class="field">
                                <label>Unité de mesure <span class="req">*</span></label>
                                <select name="unit">
                                    @foreach(['unité','kg','g','litre','ml','boîte','sac','tonne'] as $u)
                                        <option value="{{ $u }}" {{ old('unit') == $u ? 'selected' : '' }}>{{ $u }}</option>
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
                                <label>Stock initial <span class="req">*</span></label>
                                <input type="number" name="stock_quantity"
                                       value="{{ old('stock_quantity', 0) }}"
                                       min="0" required>
                                <div class="stock-hint">
                                    <i class="bi bi-info-circle" style="color:var(--g600)"></i>
                                    Quantité disponible actuellement
                                </div>
                            </div>
                            <div class="field">
                                <label>Seuil d'alerte <span class="req">*</span></label>
                                <input type="number" name="stock_min"
                                       value="{{ old('stock_min', 5) }}"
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
                            <textarea name="description" rows="3"
                                      placeholder="Caractéristiques, utilisation, notes importantes...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="form-actions">
                        <a href="{{ route('products.index') }}" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Annuler
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-lg"></i> Créer le produit
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ══════ SIDEBAR ══════ --}}
    <div class="sidebar-panel">

        {{-- Live preview --}}
        <div class="side-card">
            <div class="side-card-head">
                <i class="bi bi-eye-fill" style="color:var(--g600)"></i>
                Aperçu en temps réel
            </div>
            <div class="side-card-body">
                <div class="preview-empty" id="previewEmpty">
                    <i class="bi bi-box-seam"></i>
                    <p>Commencez à saisir pour voir l'aperçu</p>
                </div>
                <div class="preview-product" id="previewProduct">
                    <div class="preview-avatar" id="prevAvatar">??</div>
                    <div class="preview-name" id="prevName">—</div>
                    <div class="preview-ref" id="prevRef"></div>
                    <div class="preview-price" id="prevPrice">0.00 <span>MAD</span></div>
                    <div class="preview-badges">
                        <span class="preview-badge pb-green" id="prevStatus">Actif</span>
                        <span class="preview-badge pb-blue" id="prevCat"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tips --}}
        <div class="side-card">
            <div class="side-card-head">
                <i class="bi bi-lightbulb-fill" style="color:#f57c00"></i>
                Conseils de saisie
            </div>
            <div class="side-card-body">
                <div class="tip-item">
                    <i class="bi bi-asterisk" style="color:#e53935"></i>
                    <p>Les champs marqués <strong>*</strong> sont obligatoires</p>
                </div>
                <div class="tip-item">
                    <i class="bi bi-upc-scan" style="color:var(--g600)"></i>
                    <p>La <strong>référence</strong> doit être unique dans tout le catalogue</p>
                </div>
                <div class="tip-item">
                    <i class="bi bi-graph-down-arrow" style="color:#f57c00"></i>
                    <p>Définissez un <strong>seuil d'alerte</strong> pour être notifié quand le stock est faible</p>
                </div>
                <div class="tip-item">
                    <i class="bi bi-tag" style="color:#1976d2"></i>
                    <p>Associez une <strong>catégorie</strong> pour faciliter la recherche</p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
// Live preview
const nameInp   = document.getElementById('inp_name');
const refInp    = document.getElementById('inp_ref');
const priceInp  = document.getElementById('inp_price');
const statusSel = document.querySelector('select[name="status"]');
const catSel    = document.querySelector('select[name="category_id"]');

const prevEmpty   = document.getElementById('previewEmpty');
const prevProduct = document.getElementById('previewProduct');
const prevAvatar  = document.getElementById('prevAvatar');
const prevName    = document.getElementById('prevName');
const prevRef     = document.getElementById('prevRef');
const prevPrice   = document.getElementById('prevPrice');
const prevStatus  = document.getElementById('prevStatus');
const prevCat     = document.getElementById('prevCat');

function updatePreview() {
    const name  = nameInp?.value || '';
    const ref   = refInp?.value || '';
    const price = parseFloat(priceInp?.value) || 0;

    if (!name && !ref) {
        prevEmpty.style.display   = 'block';
        prevProduct.style.display = 'none';
        return;
    }

    prevEmpty.style.display   = 'none';
    prevProduct.style.display = 'block';

    // Avatar initials
    const initials = name.trim().split(/\s+/).map(w => w[0]).join('').toUpperCase().slice(0,2) || '??';
    prevAvatar.textContent = initials;

    prevName.textContent = name || '—';
    prevRef.textContent  = ref  ? '#' + ref : '';
    prevPrice.innerHTML  = price.toFixed(2) + ' <span>MAD</span>';

    // Status
    const statusVal = statusSel?.value || 'active';
    prevStatus.textContent = statusVal === 'active' ? 'Actif' : 'Inactif';
    prevStatus.className = 'preview-badge ' + (statusVal === 'active' ? 'pb-green' : 'pb-blue');

    // Category
    const catOpt = catSel?.options[catSel.selectedIndex];
    if (catOpt && catOpt.value) {
        prevCat.textContent = catOpt.text;
        prevCat.style.display = '';
    } else {
        prevCat.style.display = 'none';
    }
}

[nameInp, refInp, priceInp].forEach(el => el?.addEventListener('input', updatePreview));
[statusSel, catSel].forEach(el => el?.addEventListener('change', updatePreview));
</script>
@endpush