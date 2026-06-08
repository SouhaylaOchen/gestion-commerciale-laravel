@extends('layouts.app')

@section('title', 'Nouveau client')
@section('breadcrumb', 'Clients / Nouveau client')

@push('styles')
<style>
    .form-container {
        max-width: 700px;
        margin: 0 auto;
    }
    
    .form-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }
    
    .form-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--bg-card);
    }
    
    .form-header h5 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-body {
        padding: 1.5rem;
    }
    
    .form-group {
        margin-bottom: 1.25rem;
    }
    
    .form-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        color: var(--txt-m);
    }
    
    .form-group label .required {
        color: #e53935;
        margin-left: 4px;
    }
    
    .form-control, .form-select {
        width: 100%;
        padding: 0.7rem 1rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        color: var(--txt);
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }
    
    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: var(--g600);
        box-shadow: 0 0 0 3px var(--glow);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }
    
    /* Tips section */
    .tips-section {
        margin-top: 1.5rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, rgba(45,106,79,.05), rgba(82,183,136,.05));
        border-radius: 14px;
        border-left: 3px solid var(--g600);
    }
    
    .tips-title {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
        color: var(--g600);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .tips-list {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .tip-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--txt-m);
    }
    
    .tip-item i {
        font-size: 0.85rem;
    }
    
    /* Action buttons */
    .action-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--border);
    }
    
    .btn {
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.2s ease;
        border: none;
    }
    
    .btn-outline {
        background: transparent;
        border: 1.5px solid var(--border);
        color: var(--txt);
    }
    
    .btn-outline:hover {
        border-color: var(--g600);
        color: var(--g600);
        transform: translateY(-1px);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--g600), var(--g400));
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-1px);
        filter: brightness(1.05);
    }
    
    /* Row for two columns */
    .row-2cols {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    
    @media (max-width: 640px) {
        .form-body {
            padding: 1rem;
        }
        
        .row-2cols {
            grid-template-columns: 1fr;
            gap: 0;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-buttons .btn {
            width: 100%;
            text-align: center;
        }
        
        .tips-list {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@section('content')

<div class="form-container">
    {{-- Back button --}}
    <div class="mb-4">
        <a href="{{ route('clients.index') }}" class="text-decoration-none" style="color: var(--txt-m); font-size: 0.85rem;">
            <i class="bi bi-arrow-left me-1"></i> Retour aux clients
        </a>
    </div>

    {{-- Formulaire --}}
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <div class="form-card">
            {{-- Header --}}
            <div class="form-header">
                <h5>
                    <i class="bi bi-person-plus-fill" style="color: var(--g600);"></i>
                    Nouveau client
                </h5>
            </div>

            {{-- Body --}}
            <div class="form-body">
                {{-- Nom complet --}}
                <div class="form-group">
                    <label>
                        Nom complet <span class="required">*</span>
                    </label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Jean Dupont"
                           required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Email & Téléphone (2 colonnes) --}}
                <div class="row-2cols">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="client@email.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="phone"
                               class="form-control"
                               value="{{ old('phone') }}"
                               placeholder="06 12 34 56 78">
                    </div>
                </div>

                {{-- Ville & Statut (2 colonnes) --}}
                <div class="row-2cols">
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="city"
                               class="form-control"
                               value="{{ old('city') }}"
                               placeholder="Casablanca">
                    </div>

                    <div class="form-group">
                        <label>Statut</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Actif</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                </div>

                {{-- Adresse complète --}}
                <div class="form-group">
                    <label>Adresse complète</label>
                    <textarea name="address" class="form-control"
                              rows="3"
                              placeholder="Numéro, rue, étage, code postal...">{{ old('address') }}</textarea>
                </div>

                {{-- Tips section (au lieu de colonne latérale) --}}
                <div class="tips-section">
                    <div class="tips-title">
                        <i class="bi bi-info-circle-fill"></i>
                        À savoir
                    </div>
                    <div class="tips-list">
                        <div class="tip-item">
                            <i class="bi bi-asterisk text-danger"></i>
                            <span>Les champs avec <span class="text-danger">*</span> sont obligatoires</span>
                        </div>
                        <div class="tip-item">
                            <i class="bi bi-envelope-fill" style="color: #17a2b8;"></i>
                            <span>L'email sert pour l'envoi des factures</span>
                        </div>
                        <div class="tip-item">
                            <i class="bi bi-phone-fill" style="color: #fd7e14;"></i>
                            <span>Le téléphone est utile pour les livraisons</span>
                        </div>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="action-buttons">
                    <a href="{{ route('clients.index') }}" class="btn btn-outline">
                        <i class="bi bi-x-lg me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Créer le client
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection