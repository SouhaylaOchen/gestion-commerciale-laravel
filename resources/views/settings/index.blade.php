@extends('layouts.app')

@section('title', 'Paramètres')
@section('breadcrumb', 'Paramètres de l\'entreprise')

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       COMPONENTS, TYPOGRAPHY & INTERFACES COGEMOR
    ══════════════════════════════════════════════ */
    .title-syne {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--txt);
    }

    .settings-section-title {
        font-size: 0.88rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--txt);
    }

    .tech-mono {
        font-family: 'DM Mono', monospace;
        font-size: 0.85rem;
    }

    /* كرت الشعار المطور والتفاعلي */
    .logo-upload-box {
        position: relative;
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 2rem 1.5rem;
        background: var(--bg-card2);
        transition: all 0.25s ease;
        overflow: hidden;
    }

    .logo-upload-box:hover {
        border-color: var(--g400);
        background: rgba(82, 183, 136, 0.03);
    }

    .logo-preview-img {
        max-width: 100%;
        max-height: 140px;
        object-fit: contain;
        filter: drop-shadow(0px 4px 10px rgba(0,0,0,0.05));
        transition: transform 0.2s ease;
    }

    .logo-upload-box:hover .logo-preview-img {
        transform: scale(1.02);
    }

    /* تخصيص مظهر حقول المدخلات */
    .form-label-custom {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--txt-m);
        margin-bottom: 0.4rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .form-control-custom {
        border-radius: 10px;
        padding: 0.6rem 0.9rem;
        border: 1px solid var(--border);
        background-color: #ffffff;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .form-control-custom:focus {
        border-color: var(--g400);
        box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.1);
        background-color: #ffffff;
    }

    /* كرت إجراءات الحفظ السفلي */
    .sticky-submit-card {
        border: 1px solid var(--border);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 12px;
    }

    .btn-save-custom {
        background: var(--g500);
        color: #ffffff;
        font-weight: 600;
        border-radius: 10px;
        padding: 0.7rem 2rem;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-save-custom:hover {
        background: var(--g600);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(82, 183, 136, 0.25);
    }
</style>
@endpush

@section('content')

<div class="page-header mb-4">
    <h4 class="mb-0 title-syne">
        <i class="bi bi-gear me-2 text-success"></i>Paramètres de l'entreprise
    </h4>
    <small class="text-muted">Configurez l'identité visuelle et les mentions fiscales globales pour les documents et rapports PDF</small>
</div>

{{-- التنبيهات والرسائل --}}
@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="background: rgba(82, 183, 136, 0.15); color: var(--g400);">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row g-4">

        {{-- 1. SECTION LOGO DE L'ENTREPRISE --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-transparent border-0 pt-3 px-4">
                    <span class="settings-section-title">
                        <i class="bi bi-image me-2 text-success"></i>Identité visuelle
                    </span>
                </div>
                <div class="card-body px-4 pb-4 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted small mb-3">Ce logo sera automatiquement intégré dans l'en-tête de vos factures et devis officiels.</p>
                        
                        <div class="logo-upload-box text-center mb-3">
                            @if($setting->company_logo)
                                <img src="{{ Storage::url($setting->company_logo) }}" class="logo-preview-img mb-3 rounded">
                            @else
                                <div class="mb-3 d-flex align-items-center justify-content-center rounded-circle bg-light mx-auto" style="width: 80px; height: 80px;">
                                    <i class="bi bi-building fs-2 text-muted opacity-70"></i>
                                </div>
                                <div class="small fw-semibold text-dark mb-1">Aucun logo configuré</div>
                            @endif
                            
                            <div class="text-muted small">Cliquez ou glissez un fichier pour le remplacer</div>
                        </div>
                    </div>

                    <div>
                        <input type="file" name="logo" class="form-control form-control-sm @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo')
                            <div class="invalid-feedback mt-2">{{ $message }}</div>
                        @enderror
                        <div class="text-muted text-center mt-2" style="font-size: 0.72rem;">Formats autorisés : PNG, JPG — Max 2Mo</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. SECTION INFORMATIONS GÉNÉRALES --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-transparent border-0 pt-3 px-4">
                    <span class="settings-section-title">
                        <i class="bi bi-building me-2 text-success"></i>Informations administratives
                    </span>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Nom de l'entreprise <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control form-control-custom fw-semibold" value="{{ old('company_name', $setting->company_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Slogan ou Activité</label>
                            <input type="text" name="company_slogan" class="form-control form-control-custom" value="{{ old('company_slogan', $setting->company_slogan) }}" placeholder="Ex: Spécialiste en gestion et distribution agricole">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Adresse Email de contact</label>
                            <input type="email" name="company_email" class="form-control form-control-custom" value="{{ old('company_email', $setting->company_email) }}" placeholder="contact@entreprise.ma">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Ligne Téléphonique Principale</label>
                            <input type="text" name="company_phone" class="form-control form-control-custom tech-mono" value="{{ old('company_phone', $setting->company_phone) }}" placeholder="+212 5XX XX XX XX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Ligne Téléphonique Secondaire</label>
                            <input type="text" name="company_phone2" class="form-control form-control-custom tech-mono" value="{{ old('company_phone2', $setting->company_phone2) }}" placeholder="+212 6XX XX XX XX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Ville du siège</label>
                            <input type="text" name="company_city" class="form-control form-control-custom" value="{{ old('company_city', $setting->company_city) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label form-label-custom">Adresse physique complète</label>
                            <textarea name="company_address" class="form-control form-control-custom" rows="2" placeholder="Zone Industrielle, Boulevard Mohamed V... Layout Maroc">{{ old('company_address', $setting->company_address) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. SECTION REGISTRES ET DONNÉES FISCALES --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-transparent border-0 pt-3 px-4">
                    <span class="settings-section-title">
                        <i class="bi bi-file-text me-2 text-success"></i>Immatriculation & Fiscalité
                    </span>
                </div>
                <div class="card-body px-4 pb-4">
                    <p class="text-muted small mb-3">Identifiants obligatoires requis par la réglementation commerciale marocaine.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">ICE</label>
                            <input type="text" name="company_ice" class="form-control form-control-custom tech-mono" value="{{ old('company_ice', $setting->company_ice) }}" placeholder="00XXXXXXXXXXXXX">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Registre Com. (RC)</label>
                            <input type="text" name="company_rc" class="form-control form-control-custom tech-mono" value="{{ old('company_rc', $setting->company_rc) }}" placeholder="RC-XXXXX">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Identifiant Fisc. (IF)</label>
                            <input type="text" name="company_if" class="form-control form-control-custom tech-mono" value="{{ old('company_if', $setting->company_if) }}" placeholder="IF-XXXXX">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. SECTION PARAMÈTRES DE FACTURATION --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-transparent border-0 pt-3 px-4">
                    <span class="settings-section-title">
                        <i class="bi bi-receipt me-2 text-success"></i>Configuration de facturation
                    </span>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Devise monétaire du système</label>
                            <input type="text" name="currency" class="form-control form-control-custom fw-bold" value="{{ old('currency', $setting->currency) }}" placeholder="MAD">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Préfixe de numérotation</label>
                            <input type="text" name="invoice_prefix" class="form-control form-control-custom tech-mono text-uppercase" value="{{ old('invoice_prefix', $setting->invoice_prefix) }}" placeholder="FAC">
                        </div>
                        <div class="col-12">
                            <label class="form-label form-label-custom">Mentions légales de bas de page (Footer)</label>
                            <textarea name="invoice_footer" class="form-control form-control-custom" rows="2" placeholder="Ex: Merci pour votre confiance. Capital social de... S.A.R.L">{{ old('invoice_footer', $setting->invoice_footer) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. FOOTER DE SOUMISSION ACTIONNELLE --}}
        <div class="col-12 mb-5">
            <div class="card sticky-submit-card shadow-sm border-0">
                <div class="card-body d-flex justify-content-end align-items-center py-3 px-4">
                    <span class="text-muted small me-4 d-none d-md-inline">
                        <i class="bi bi-info-circle me-1 text-secondary"></i> Vérifiez l'exactitude des informations fiscales avant l'impression.
                    </span>
                    <button type="submit" class="btn btn-save-custom px-4 shadow-sm">
                        <i class="bi bi-check-lg me-2"></i>Enregistrer les paramètres
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

@endsection