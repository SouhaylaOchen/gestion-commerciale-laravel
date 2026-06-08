@extends('layouts.app')

@section('title', 'Mon profil')
@section('breadcrumb', 'Mon profil')

@push('styles')
<style>
    /* Profile Container */
    .profile-container {
        display: flex;
        gap: 1.5rem;
        align-items: stretch;
    }
    
    /* Left Column - Avatar Card */
    .avatar-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        flex-shrink: 0;
        width: 340px;
        transition: all .2s ease;
    }
    
    .avatar-card:hover {
        box-shadow: 0 8px 24px var(--glow);
    }
    
    .avatar-header {
        padding: 1.25rem;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, rgba(45,106,79,.03), rgba(82,183,136,.03));
    }
    
    .avatar-header h6 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .avatar-body {
        padding: 1.5rem;
        text-align: center;
    }
    
    .avatar-image {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--g600);
        margin-bottom: 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
    }
    
    .avatar-placeholder {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 3.5rem;
        font-weight: 700;
        color: white;
        border: 4px solid var(--g400);
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
    }
    
    .user-name {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
        color: var(--txt);
    }
    
    .user-email {
        font-size: 0.8rem;
        color: var(--txt-m);
        margin-bottom: 0.75rem;
    }
    
    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        padding: 0.3rem 1rem;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        color: white;
        margin-bottom: 1rem;
    }
    
    .member-since {
        font-size: 0.7rem;
        color: var(--txt-m);
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.5rem 0;
        border-top: 1px solid var(--border);
        margin-top: 0.5rem;
    }
    
    /* Upload Section */
    .upload-section {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
    }
    
    .upload-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--txt-m);
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .file-input {
        width: 100%;
        padding: 0.6rem 0.8rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        color: var(--txt);
        font-size: 0.8rem;
        transition: all .2s ease;
    }
    
    .file-input:focus {
        outline: none;
        border-color: var(--g600);
        box-shadow: 0 0 0 3px var(--glow);
    }
    
    /* Preview */
    .preview-container {
        margin: 0.75rem 0;
        text-align: center;
    }
    
    .preview-img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--g600);
    }
    
    /* Right Column */
    .profile-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    
    /* Form Cards */
    .form-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }
    
    .form-card-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, rgba(45,106,79,.03), rgba(82,183,136,.03));
    }
    
    .form-card-header h6 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-card-body {
        padding: 1.25rem;
    }
    
    .form-card-footer {
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
    }
    
    /* Form Fields */
    .form-group {
        margin-bottom: 1rem;
    }
    
    .form-group label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--txt-m);
        margin-bottom: 0.5rem;
    }
    
    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.7rem 1rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        color: var(--txt);
        font-size: 0.85rem;
        transition: all .2s ease;
    }
    
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: var(--g600);
        box-shadow: 0 0 0 3px var(--glow);
    }
    
    .form-group input.is-invalid {
        border-color: #ef4444;
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }
    
    /* Buttons */
    .btn-save {
        background: linear-gradient(135deg, var(--g600), var(--g400));
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all .2s ease;
        cursor: pointer;
    }
    
    .btn-save:hover {
        transform: translateY(-1px);
        filter: brightness(1.05);
        box-shadow: 0 4px 12px var(--glow);
    }
    
    .btn-password {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all .2s ease;
        cursor: pointer;
    }
    
    .btn-password:hover {
        transform: translateY(-1px);
        filter: brightness(1.05);
        box-shadow: 0 4px 12px rgba(245,158,11,.3);
    }
    
    /* Alert */
    .alert-glass {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        margin-bottom: 1rem;
    }
    
    /* Responsive */
    @media (max-width: 900px) {
        .profile-container {
            flex-direction: column;
        }
        
        .avatar-card {
            width: 100%;
        }
    }
    
    @media (max-width: 480px) {
        .form-card-footer {
            flex-direction: column;
        }
        
        .btn-save, .btn-password {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="profile-container">
    
    {{-- Left Column - Avatar Card --}}
    <div class="avatar-card">
        <div class="avatar-header">
            <h6>
                <i class="bi bi-person-circle-fill" style="color: var(--g600);"></i>
                Photo de profil
            </h6>
        </div>
        <div class="avatar-body">
            {{-- Avatar --}}
            @if(auth()->user()->avatar)
                <img src="{{ Storage::url(auth()->user()->avatar) }}"
                     class="avatar-image"
                     alt="Avatar">
            @else
                <div class="avatar-placeholder">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-email">{{ $user->email }}</div>
            
            <div class="role-badge">
                <i class="bi bi-shield-check"></i>
                {{ ucfirst($user->getRoleNames()->first() ?? 'Utilisateur') }}
            </div>
            
            <div class="member-since">
                <i class="bi bi-calendar3"></i>
                Membre depuis {{ $user->created_at->format('d/m/Y') }}
            </div>
            
            {{-- Upload Form --}}
            <div class="upload-section">
                <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="upload-label">
                        <i class="bi bi-camera me-1"></i> Changer la photo
                    </label>
                    
                    <input type="file" name="avatar" id="avatarInput"
                           class="file-input @error('avatar') is-invalid @enderror"
                           accept="image/jpg,image/jpeg,image/png,image/webp">
                    
                    @error('avatar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="text-muted d-block mt-1">JPG, PNG, WEBP — max 2MB</small>
                    
                    {{-- Preview --}}
                    <div id="previewContainer" class="preview-container d-none">
                        <img id="previewImg" src="" class="preview-img">
                    </div>
                    
                    <button type="submit" class="btn-save w-100 mt-2" style="justify-content: center;">
                        <i class="bi bi-upload"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    {{-- Right Column --}}
    <div class="profile-right">
        
        {{-- Personal Info Card --}}
        <div class="form-card">
            <div class="form-card-header">
                <h6>
                    <i class="bi bi-person-fill" style="color: var(--g600);"></i>
                    Informations personnelles
                </h6>
            </div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div class="form-card-body">
                    @if(session('success'))
                        <div class="alert-glass text-success">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="bi bi-person"></i> Nom complet</label>
                                <input type="text" name="name"
                                       class="@error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" 
                                       placeholder="ex: Jean Dupont" required>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="bi bi-envelope"></i> Adresse email</label>
                                <input type="email" name="email"
                                       class="@error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" 
                                       placeholder="ex: jean.dupont@email.com" required>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="bi bi-telephone"></i> Téléphone</label>
                                <input type="tel" name="phone"
                                       class="@error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $user->phone ?? '') }}" 
                                       placeholder="ex: 06 12 34 56 78">
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="bi bi-calendar-date"></i> Date de naissance</label>
                                <input type="date" name="birth_date"
                                       class="@error('birth_date') is-invalid @enderror"
                                       value="{{ old('birth_date', $user->birth_date ?? '') }}" 
                                       placeholder="jj/mm/aaaa">
                                @error('birth_date')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="bi bi-geo-alt"></i> Adresse</label>
                        <textarea name="address" 
                                  class="@error('address') is-invalid @enderror" 
                                  placeholder="ex: 12 Rue Mohammed V, Casablanca, Maroc">{{ old('address', $user->address ?? '') }}</textarea>
                        @error('address')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="bi bi-building"></i> Ville</label>
                                <input type="text" name="city"
                                       class="@error('city') is-invalid @enderror"
                                       value="{{ old('city', $user->city ?? '') }}" 
                                       placeholder="ex: Casablanca">
                                @error('city')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="bi bi-postcard"></i> Code postal</label>
                                <input type="text" name="postal_code"
                                       class="@error('postal_code') is-invalid @enderror"
                                       value="{{ old('postal_code', $user->postal_code ?? '') }}" 
                                       placeholder="ex: 20000">
                                @error('postal_code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="bi bi-globe"></i> Pays</label>
                                <input type="text" name="country"
                                       class="@error('country') is-invalid @enderror"
                                       value="{{ old('country', $user->country ?? 'Maroc') }}" 
                                       placeholder="ex: Maroc">
                                @error('country')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-card-footer">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-lg"></i> Mettre à jour le profil
                    </button>
                </div>
            </form>
        </div>
        
        {{-- Password Card --}}
        <div class="form-card">
            <div class="form-card-header">
                <h6>
                    <i class="bi bi-shield-lock-fill" style="color: #f59e0b;"></i>
                    Changer le mot de passe
                </h6>
            </div>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                <div class="form-card-body">
                    @if(session('password_success'))
                        <div class="alert-glass text-success">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('password_success') }}
                        </div>
                    @endif
                    @if(session('password_error'))
                        <div class="alert-glass text-danger">
                            <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('password_error') }}
                        </div>
                    @endif
                    
                    <div class="form-group">
                        <label><i class="bi bi-key"></i> Mot de passe actuel</label>
                        <input type="password" name="current_password"
                               class="@error('current_password') is-invalid @enderror" 
                               placeholder="••••••••" required>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="bi bi-lock"></i> Nouveau mot de passe</label>
                                <input type="password" name="password"
                                       class="@error('password') is-invalid @enderror" 
                                       placeholder="Min. 8 caractères" required minlength="8">
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="bi bi-check-circle"></i> Confirmer le mot de passe</label>
                                <input type="password" name="password_confirmation" 
                                       placeholder="Retapez le nouveau mot de passe" required>
                                <small class="text-muted mt-1 d-block">Minimum 8 caractères, incluant lettres et chiffres</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-card-footer">
                    <button type="submit" class="btn-password">
                        <i class="bi bi-key"></i> Modifier le mot de passe
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Avatar preview avant upload
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                document.getElementById('previewImg').src = ev.target.result;
                document.getElementById('previewContainer').classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush