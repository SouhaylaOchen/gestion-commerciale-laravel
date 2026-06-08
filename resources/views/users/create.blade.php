@extends('layouts.app')

@section('title', 'Créer un utilisateur')
@section('breadcrumb', 'Créer utilisateur')

@push('styles')
<style>
    .title-syne {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--txt);
    }
    .form-section-title {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--g400);
        font-weight: 700;
        border-bottom: 1px dashed var(--border);
        padding-bottom: 0.5rem;
        margin-bottom: 1.25rem;
    }
</style>
@endpush

@section('content')

<div class="page-header mb-4">
    <div>
        <h4 class="mb-0 title-syne"><i class="bi bi-person-plus-fill me-2 text-success"></i>Nouvel utilisateur</h4>
        <small class="text-muted">Renseignez les détails pour configurer un accès sécurisé au système</small>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                            <ul class="mb-0 ps-3 small fw-semibold">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Section 1: Identité --}}
                    <div class="form-section-title"><i class="bi bi-person-badge me-2"></i> Informations Personnelles</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom Complet <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ex: Souhayla Ouchen" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Genre</label>
                            <select name="gender" class="form-select">
                                <option value="">Non spécifié</option>
                                <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+212 600-000000">
                        </div>
                    </div>

                    {{-- Section 2: Sécurité et Rôle --}}
                    <div class="form-section-title"><i class="bi bi-shield-lock me-2"></i> Paramètres d'Accès & Sécurité</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Adresse Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="username@cogemor.ma" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Rôle Système <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="">Attribuer un rôle de privilège...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mot de passe <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 caractères" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirmer le mot de passe <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter le mot de passe" required>
                        </div>
                    </div>

                    {{-- Section 3: Notes --}}
                    <div class="form-section-title"><i class="bi bi-chat-left-text me-2"></i> Notes internes</div>
                    <div class="row g-3">
                        <div class="col-12">
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes additionnelles sur l'utilisateur ou ses responsabilités... (Optionnel)">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 d-flex gap-2 justify-content-end pb-4 px-4">
                    <a href="{{ route('users.index') }}" class="btn-back px-4 py-2 text-decoration-none">
                        <i class="bi bi-x-lg me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn-gradient px-4 py-2">
                        <i class="bi bi-check-lg me-1"></i> Créer l'utilisateur
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection