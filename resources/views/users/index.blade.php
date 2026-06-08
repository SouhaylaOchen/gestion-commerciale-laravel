@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('breadcrumb', 'Utilisateurs')

@push('styles')
<style>
    .title-syne {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--txt);
    }

    /* إصلاح البادجات لضمان ظهور النص بالكامل وبمظهر جمالي راقٍ */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: .02em;
    }
    
    .status-active {
        background: rgba(82, 183, 136, 0.15);
        color: var(--g400);
        border: 1px solid rgba(82, 183, 136, 0.25);
    }
    
    .status-pending {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }
    
    .status-rejected {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* نظام الترقيم الاحترافي */
    .custom-pagination-container {
        border-top: 1px solid var(--border);
        padding: 1rem 1.25rem;
        background: var(--bg-card2);
        border-radius: 0 0 16px 16px;
    }

    .custom-pagination {
        display: flex;
        gap: 6px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .custom-pagination .page-item .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--txt);
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 8px !important;
        transition: all 0.2s ease;
    }

    .custom-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--g600), var(--g400)) !important;
        border-color: transparent !important;
        color: #ffffff !important;
        box-shadow: 0 3px 8px var(--glow);
    }
</style>
@endpush

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0 title-syne"><i class="bi bi-people me-2 text-success"></i>Utilisateurs</h4>
        <small class="text-muted">Gérer les comptes et les rôles du système</small>
    </div>
    <a href="{{ route('users.create') }}" class="btn-gradient py-2 px-3 text-decoration-none">
        <i class="bi bi-person-plus-fill me-1"></i> Nouvel utilisateur
    </a>
</div>

{{-- ===== DEMANDES EN ATTENTE ===== --}}
@if($pendingCount > 0)
<div class="card border-warning shadow-sm mb-4">
    <div class="card-header bg-warning bg-opacity-10 d-flex align-items-center gap-2">
        <i class="bi bi-clock-history text-warning fs-5"></i>
        <strong class="text-warning">Demandes en attente</strong>
        <span class="badge bg-warning text-dark ms-1">{{ $pendingCount }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date d'inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users->where('status', 'pending') as $user)
                <tr>
                    <td>
                        @if($user->avatar && file_exists(public_path('storage/' . $user->avatar)))
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover shadow-sm" style="width: 38px; height: 38px;">
                        @else
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white" style="width:38px;height:38px;background:var(--primary);">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td><small class="text-muted">{{ $user->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light border">
                                <i class="bi bi-eye-fill text-secondary"></i> Traiter
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">Tous les rôles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Refusé</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn-gradient w-100 justify-content-center py-2"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('users.index') }}" class="btn-back w-100 justify-content-center py-2"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="background: rgba(82, 183, 136, 0.15); color: var(--g400);">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

{{-- Table Principale --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Créé le</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users->whereIn('status', ['active', 'rejected']) as $user)
                <tr>
                    <td><span class="text-muted fw-semibold">{{ $user->id }}</span></td>
                    <td>
                        {{-- تفعيل فحص الصورة الشخصية داخل الجدول الرئيسي --}}
                        @if($user->avatar && file_exists(public_path('storage/' . $user->avatar)))
                            <img src="{{ asset('storage/' . $user->avatar) }}" 
                                 alt="{{ $user->name }}" 
                                 class="rounded-circle object-fit-cover shadow-sm" 
                                 style="width:40px; height:40px; border: 1px solid var(--border);">
                        @else
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;background:linear-gradient(135deg, var(--g600), var(--g400));color:white;font-weight:700;font-size:1rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span class="fw-semibold text-dark">{{ $user->name }}</span>
                        @if($user->id === auth()->id())
                            <span class="badge bg-success bg-opacity-10 text-success ms-1" style="font-size: 0.7rem; padding: 0.2rem 0.5rem;">Vous</span>
                        @endif
                    </td>
                    <td><span class="text-muted">{{ $user->email }}</span></td>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 py-1 px-2">
                                {{ ucfirst($role->name) }}
                            </span>
                        @endforeach
                    </td>
                    <td>
                        {{-- إصلاح العرض لظهور النص الاحترافي بشكل سليم وواضح داخل البادج --}}
                        @if($user->status === 'active')
                            <span class="badge-status status-active"><i class="bi bi-check-circle-fill"></i> Actif</span>
                        @else
                            <span class="badge-status status-rejected"><i class="bi bi-x-circle-fill"></i> Refusé</span>
                        @endif
                    </td>
                    <td><small class="text-muted">{{ $user->created_at->format('d/m/Y') }}</small></td>
                    <td>
                        <div class="d-flex gap-2">
                            {{-- تحويل زر التعديل ليوجه برابط مباشر إلى الصفحة المستقلة --}}
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>Aucun utilisateur trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="custom-pagination-container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">Affichage de <strong>{{ $users->firstItem() }}</strong> à <strong>{{ $users->lastItem() }}</strong> sur <strong>{{ $users->total() }}</strong> entrées</div>
        <nav aria-label="Page navigation">
            <ul class="custom-pagination">
                @if ($users->onFirstPage())
                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
                @endif
                @foreach ($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endforeach
                @if ($users->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
                @else
                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
                @endif
            </ul>
        </nav>
    </div>
    @endif
</div>

@endsection