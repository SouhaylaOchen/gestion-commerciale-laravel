@extends('layouts.app')

@section('title', 'Modifier l\'utilisateur')
@section('breadcrumb', 'Modifier utilisateur')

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
        <h4 class="mb-0 title-syne"><i class="bi bi-pencil-square me-2 text-success"></i>Modifier Profil</h4>
        <small class="text-muted">Mise à jour des privilèges et informations de : <strong>{{ $user->name }}</strong></small>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card shadow-sm border-0">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                            <ul class="mb-0 ps-3 small fw-semibold">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Section 1: Informations Personnelles --}}
                    <div class="form-section-title"><i class="bi bi-person-badge me-2"></i> Informations Personnelles</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom Complet <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Genre</label>
                            <select name="gender" class="form-select">
                                <option value="">Non spécifié</option>
                                <option value="M" {{ old('gender', $user->gender) == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('gender', $user->gender) == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+212 600-000000">
                        </div>
                    </div>

                    {{-- Section 2: Droits et Statuts --}}
                    <div class="form-section-title"><i class="bi bi-gear-fill me-2"></i> Droits d'Accès & Statut</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Adresse Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Rôle Système <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Statut du Compte <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="pending" {{ old('status', $user->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="rejected" {{ old('status', $user->status) == 'rejected' ? 'selected' : '' }}>Refusé</option>
                            </select>
                        </div>
                    </div>

                    {{-- Section 3: Modification de Mot de passe --}}
                    <div class="form-section-title"><i class="bi bi-key me-2"></i> Sécurité (Changement de mot de passe)</div>
                    <p class="text-muted small mb-3"><i class="bi bi-info-circle me-1"></i> Laissez les champs suivants vides si vous ne souhaitez pas modifier le mot de passe actuel.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 caractères">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter le nouveau mot de passe">
                        </div>
                    </div>

                    {{-- Section 4: Notes Internes --}}
                    <div class="form-section-title"><i class="bi bi-chat-left-text me-2"></i> Notes internes</div>
                    <div class="row g-3">
                        <div class="col-12">
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes additionnelles... (Optionnel)">{{ old('notes', $user->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 d-flex gap-2 justify-content-end pb-4 px-4">
                    <a href="{{ route('users.index') }}" class="btn-back px-4 py-2 text-decoration-none">
                        <i class="bi bi-x-lg me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn-gradient px-4 py-2">
                        <i class="bi bi-cloud-arrow-up me-1"></i> Sauvegarder les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection