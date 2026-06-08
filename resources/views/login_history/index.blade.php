@extends('layouts.app')

@section('title', 'Historique des connexions')
@section('breadcrumb', 'Historique connexions')

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       COMPONENTS COMPATIBLES COGEMOR
    ══════════════════════════════════════════════ */
    
    /* بادجات الحالة الاحترافية المتناسقة مع النظام */
    .badge-status {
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
    
    .status-success {
        background: rgba(82, 183, 136, 0.15);
        color: var(--g400);
        border: 1px solid rgba(82, 183, 136, 0.25);
    }
    
    .status-failed {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }
    
    .status-blocked {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    /* مظهر النصوص التقنية للمتصفحات والـ IP */
    .tech-mono {
        font-family: 'DM Mono', monospace;
        font-size: 0.75rem;
        background: var(--bg-card2);
        border: 1px solid var(--border);
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        color: var(--txt);
    }
    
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
            <i class="bi bi-shield-lock me-2 text-success"></i>Historique des connexions
        </h4>
        <small class="text-muted">Suivi et traçabilité des accès au système</small>
    </div>
</div>

{{-- Zone des Filtres COGEMOR --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Rechercher par utilisateur..."
                           value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Succès</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échec</option>
                    <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Bloqué</option>
                </select>
            </div>
            
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn-gradient w-100 justify-content-center py-2">
                    <i class="bi bi-funnel"></i> Filtrer
                </button>
                <a href="{{ route('login-history.index') }}" class="btn-back w-100 justify-content-center py-2">
                    <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                </a>
            </div>
        </form>
    </div>
</div>

{{-- الجدول --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    {{-- تمت إزالة علامة # من الهيدر ليبقى الحقل نظيفاً --}}
                    <th style="width: 80px;">ID</th>
                    <th>Utilisateur</th>
                    <th>Adresse IP</th>
                    <th>Navigateur / Appareil</th>
                    <th>Statut</th>
                    <th>Date & Heure</th>
                </tr>
            </thead>
            <tbody>
                @forelse($histories as $h)
                <tr>
                    <td>
                        {{-- الرقم فقط بدون أي إضافات جرافيكية --}}
                        <span class="text-muted fw-semibold">{{ $h->id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-circle text-muted fs-5"></i>
                            <span class="fw-semibold">{{ $h->user->name ?? '—' }}</span>
                        </div>
                    </td>
                    <td>
                        <code class="tech-mono text-danger">{{ $h->ip_address ?? '0.0.0.0' }}</code>
                    </td>
                    <td>
                        <span class="tech-mono text-dark">
                            <i class="bi bi-browser-edge me-1 text-primary"></i>{{ $h->browser ?? 'Navigateur Inconnu' }}
                        </span>
                    </td>
                    <td>
                        @if($h->status === 'success')
                            <span class="badge-status status-success">
                                <i class="bi bi-check-circle-fill"></i> Succès
                            </span>
                        @elseif($h->status === 'failed')
                            <span class="badge-status status-failed">
                                <i class="bi bi-exclamation-triangle-fill"></i> Échec
                            </span>
                        @else
                            <span class="badge-status status-blocked">
                                <i class="bi bi-shield-slash-fill"></i> Bloqué
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="text-nowrap text-muted" style="font-size: 0.8rem;">
                            <div><i class="bi bi-calendar3 me-1"></i>{{ $h->created_at ? $h->created_at->format('d/m/Y') : '—' }}</div>
                            <div class="fw-light" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i>{{ $h->created_at ? $h->created_at->format('H:i:s') : '—' }}</div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-shield-x d-block mb-3 text-muted opacity-50" style="font-size: 2.5rem;"></i>
                        <span class="fw-medium">Aucun historique de connexion disponible.</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- الكود المخصص لإظهار الترقيم الاحترافي الصغير المتناسق --}}
    @if($histories->hasPages())
    <div class="custom-pagination-container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
            Affichage de <strong>{{ $histories->firstItem() }}</strong> à <strong>{{ $histories->lastItem() }}</strong> sur <strong>{{ $histories->total() }}</strong> entrées
        </div>
        
        <nav aria-label="Page navigation">
            <ul class="custom-pagination">
                {{-- زر الصفحة السابقة --}}
                @if ($histories->onFirstPage())
                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $histories->previousPageUrl() }}" rel="prev"><i class="bi bi-chevron-left"></i></a></li>
                @endif

                {{-- أرقام الصفحات الديناميكية --}}
                @foreach ($histories->getUrlRange(max(1, $histories->currentPage() - 2), min($histories->lastPage(), $histories->currentPage() + 2)) as $page => $url)
                    <li class="page-item {{ $page == $histories->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- زر الصفحة التالية --}}
                @if ($histories->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $histories->nextPageUrl() }}" rel="next"><i class="bi bi-chevron-right"></i></a></li>
                @else
                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
                @endif
            </ul>
        </nav>
    </div>
    @endif
</div>

@endsection