@extends('layouts.auth')

@section('title', 'Créer un compte')

@section('content')

@if(session('status'))
    <div class="alert alert-success py-2 text-center">
        <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Nom complet</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}"
               required autofocus>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Adresse email</label>
        <input type="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}"
               required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Mot de passe</label>
        <input type="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Min. 8 caractères"
               required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Confirmer le mot de passe</label>
        <input type="password"
               name="password_confirmation"
               class="form-control"
               required>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
        <i class="bi bi-person-plus me-2"></i>Créer mon compte
    </button>

    <div class="text-center mt-3">
        <small class="text-muted">
            Déjà un compte ?
            <a href="{{ route('login') }}" class="text-success fw-semibold">Se connecter</a>
        </small>
    </div>

    <div class="alert alert-info py-2 mt-3 mb-0 text-center small">
        <i class="bi bi-info-circle me-1"></i>
        Votre compte sera activé après validation par l'administrateur.
    </div>

</form>

@endsection