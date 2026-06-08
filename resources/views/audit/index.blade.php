@extends('layouts.app')

@section('title', 'Journal d\'activité')
@section('breadcrumb', 'Journal activité')

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       COMPONENTS COMPATIBLES COGEMOR
    ══════════════════════════════════════════════ */
    
    /* Badges d'actions harmonisés aux couleurs système */
    .badge-action {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.8rem;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    
    .badge-create {
        background: rgba(82, 183, 136, 0.15);
        color: var(--g400);
        border: 1px solid rgba(82, 183, 136, 0.25);
    }
    
    .badge-update {
        background: rgba(59, 130, 246, 0.12);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }
    
    .badge-delete {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    .badge-login {
        background: rgba(139, 92, 246, 0.12);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.2);
    }
    
    .badge-other {
        background: var(--bg-card2);
        color: var(--txt-m);
        border: 1px solid var(--border);
    }
    
    /* Tech pills pour les adresses IP et Modèles */
    .tech-mono {
        font-family: 'DM Mono', monospace;
        font-size: 0.75rem;
        background: var(--bg-card2);
        border: 1px solid var(--border);
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        color: var(--txt);
    }
    
    /* Avatar utilisateur minimaliste */
    .user-avatar-rect {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, var(--g600), var(--g400));
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    /* Titres typographie Syne */
    .title-syne {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--txt);
    }

    /* ══════════════════════════════════════════════
       PAGINATION PROFESSIONNELLE & COMPACTE
    ══════════════════════════════════════════════ */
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
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .custom-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--g600), var(--g400)) !important;
        border-color: transparent !important;
        color: #ffffff !important;
        box-shadow: 0 3px 8px var(--glow);
    }

    .custom-pagination .page-item:hover:not(.active):not(.disabled) .page-link {
        background: var(--t-hover);
        border-color: var(--g500);
        color: var(--g600);
    }

    .custom-pagination .page-item.disabled .page-link {
        opacity: 0.4;
        background: var(--bg-card2);
        border-color: var(--border);
        color: var(--txt-m);
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h4 class="mb-0 title-syne">
            <i class="bi bi-journal-text me-2 text-success"></i>Journal d'activité
        </h4>
        <small class="text-muted">Historique complet de l'audit système et de la traçabilité</small>
    </div>
</div>

{{-- Zone des Filtres --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Rechercher un utilisateur, une description..."
                           value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="col-md-3">
                <select name="action" class="form-select">
                    <option value="">Toutes les actions</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                            {{ $action }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn-gradient w-100 justify-content-center py-2">
                    <i class="bi bi-funnel"></i> Filtrer
                </button>
                <a href="{{ route('audit.index') }}" class="btn-back w-100 justify-content-center py-2">
                    <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tableau des opérations --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Modèle / Entité</th>
                    <th>Description de l'opération</th>
                    <th>Adresse IP</th>
                    <th>Date d'exécution</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $actionClasses = [
                        'CREATE' => 'badge-create',
                        'UPDATE' => 'badge-update',
                        'DELETE' => 'badge-delete',
                        'LOGIN'  => 'badge-login',
                    ];
                    $actionIcons = [
                        'CREATE' => 'bi-plus-circle-fill',
                        'UPDATE' => 'bi-pencil-square',
                        'DELETE' => 'bi-trash3-fill',
                        'LOGIN'  => 'bi-box-arrow-in-right',
                    ];
                @endphp

                @forelse($logs as $log)
                <tr>
                    <td>
                        {{-- تم حذف علامة # ليبقى الرقم فقط --}}
                        <span class="text-muted fw-semibold">{{ $log->id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar-rect">
                                {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <span class="d-block fw-semibold text-dark">{{ $log->user->name ?? 'Système' }}</span>
                                @if($log->user)
                                    <small class="text-muted" style="font-size: 0.75rem;">ID: {{ $log->user_id }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge-action {{ $actionClasses[$log->action] ?? 'badge-other' }}">
                            <i class="bi {{ $actionIcons[$log->action] ?? 'bi-activity' }}"></i>
                            {{ $log->action }}
                        </span>
                    </td>
                    <td>
                        @if($log->model)
                            <code class="tech-mono text-success">{{ class_basename($log->model) }}</code>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-wrap d-inline-block" style="max-width: 300px;">
                            {{ $log->description ?? 'Aucun détail fourni' }}
                        </span>
                    </td>
                    <td>
                        <code class="tech-mono">{{ $log->ip_address ?? '0.0.0.0' }}</code>
                    </td>
                    <td>
                        <div class="text-nowrap text-muted" style="font-size: 0.8rem;">
                            <div><i class="bi bi-calendar3 me-1"></i>{{ $log->created_at ? $log->created_at->format('d/m/Y') : '—' }}</div>
                            <div class="fw-light" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i>{{ $log->created_at ? $log->created_at->format('H:i:s') : '—' }}</div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-journal-x d-block mb-3 text-muted opacity-50" style="font-size: 2.5rem;"></i>
                        <span class="fw-medium">Aucun enregistrement trouvé dans le journal d'activité.</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- نظام الترقيم الجديد المخصص والاحترافي المصمم خصيصاً لـ COGEMOR --}}
    @if($logs->hasPages())
    <div class="custom-pagination-container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
            Affichage de <strong>{{ $logs->firstItem() }}</strong> à <strong>{{ $logs->lastItem() }}</strong> sur <strong>{{ $logs->total() }}</strong> entrées
        </div>
        
        <nav aria-label="Page navigation">
            <ul class="custom-pagination">
                {{-- زر الصفحة السابقة --}}
                @if ($logs->onFirstPage())
                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $logs->previousPageUrl() }}" rel="prev"><i class="bi bi-chevron-left"></i></a></li>
                @endif

                {{-- أرقام الصفحات الذكية --}}
                @foreach ($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $logs->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- زر الصفحة التالية --}}
                @if ($logs->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $logs->nextPageUrl() }}" rel="next"><i class="bi bi-chevron-right"></i></a></li>
                @else
                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
                @endif
            </ul>
        </nav>
    </div>
    @endif
</div>

@endsection