@extends('layouts.app')

@section('title', 'Messagerie')
@section('breadcrumb', 'Messagerie Interne')

@push('styles')
<style>
    .index-messaging-card {
        background: #ffffff;
        border: 1px solid #e3e8e5;
        border-radius: 16px;
        overflow: hidden;
        height: calc(100vh - 160px);
        min-height: 600px;
    }
    .sidebar-conversations {
        background: #ffffff;
        border-right: 1px solid #e3e8e5;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .sidebar-header-box {
        padding: 20px 18px;
        border-bottom: 1px solid #f0f3f1;
        background: #fafbfa;
    }
    .search-input-custom {
        background: #f1f5f2;
        border: 1px solid transparent;
        border-radius: 30px;
        padding: 10px 16px 10px 42px;
        font-size: 0.88rem;
    }
    .btn-create-conv-premium {
        background: #1b4332;
        color: #ffffff;
        border-radius: 12px;
        padding: 11px;
        font-weight: 600;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .conv-item-anchor {
        display: flex;
        align-items: center;
        padding: 15px 18px;
        border-bottom: 1px solid #f4f7f5;
        text-decoration: none;
        color: inherit;
    }
    .avatar-container-premium {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        border: 2px solid #ffffff;
    }
    .avatar-container-premium img { width: 100%; height: 100%; object-fit: cover; }
    
    /* منطقة واجهة الترحيب الفارغة الفخمة الملونة والمتناسقة */
    .chat-empty-state-placeholder {
        background: #f8faf9;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        text-align: center;
        padding: 40px;
    }
    .cinema-icon-shield {
        width: 100px;
        height: 100px;
        background: rgba(82, 183, 136, 0.12);
        color: #2d6a4f;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        animation: pulseEffect 2s infinite;
    }
    @keyframes pulseEffect {
        0% { transform: scale(1); opacity: 0.9; }
        50% { transform: scale(1.05); opacity: 1; }
        100% { transform: scale(1); opacity: 0.9; }
    }
</style>
@endpush

@section('content')

<div class="row g-0 index-messaging-card shadow-sm">

    {{-- جانب الـ Sidebar الثابت --}}
    <div class="col-lg-4 col-md-5 sidebar-conversations">
        <div class="sidebar-header-box d-flex flex-column gap-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark" style="font-family: 'Syne', sans-serif;">Messages</h5>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 fw-bold">
                    {{ $conversations->count() }} Discs
                </span>
            </div>
            
            <a href="{{ route('messages.create') }}" class="btn btn-create-conv-premium">
                <i class="bi bi-plus-circle-fill"></i> Nouvelle discussion
            </a>

            <div class="search-input-wrapper position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" id="indexSidebarSearch" class="form-control search-input-custom" placeholder="Rechercher un collègue...">
            </div>
        </div>

        <div class="conversations-scroll-area" id="indexConvListArea">
            @foreach($conversations as $conv)
                @php
                    $latest = $conv->latestMessage;
                    $displayUser = $conv->participants->where('id', '!=', Auth::id())->first() ?? $conv->creator;
                @endphp
                <a href="{{ route('messages.show', $conv) }}" class="conv-item-anchor" data-name="{{ strtolower($displayUser->name ?? '') }}">
                    
                    @if($displayUser && $displayUser->avatar)
                        <div class="avatar-container-premium me-3">
                            <img src="{{ asset('storage/' . $displayUser->avatar) }}" alt="Avatar">
                        </div>
                    @else
                        <div class="avatar-placeholder-premium me-3" style="width:42px;height:42px;border-radius:50%;background:#2d6a4f;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">
                            {{ strtoupper(substr($displayUser->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif

                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark text-truncate">{{ $displayUser->name ?? 'Collaborateur' }}</strong>
                            <small class="text-muted">{{ $conv->updated_at->format('H:i') }}</small>
                        </div>
                        <p class="text-muted small mb-0 text-truncate">{{ $latest ? $latest->body : 'Aucun message' }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- الشاشة الترحيبية الاحترافية عند عدم اختيار أي محادثة بعد --}}
    <div class="col-lg-8 col-md-7 d-none d-md-block">
        <div class="chat-empty-state-placeholder">
            <div class="cinema-icon-shield">
                <i class="bi bi-chat-square-quote-fill fs-1"></i>
            </div>
            <h4 class="fw-bold text-dark" style="font-family: 'Syne', sans-serif;">Messagerie Interne COGEMOR</h4>
            <p class="text-muted small max-w-sm px-5">
                Sélectionnez une conversation depuis le panneau de gauche ou lancez une nouvelle discussion pour planifier vos activités commerciales avec l'équipe.
            </p>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.getElementById('indexSidebarSearch')?.addEventListener('input', function(e) {
        var val = e.target.value.toLowerCase().trim();
        document.querySelectorAll('#indexConvListArea .conv-item-anchor').forEach(function(item) {
            var name = item.getAttribute('data-name');
            if(name.includes(val)) { item.style.setProperty('display', 'flex', 'important'); }
            else { item.style.setProperty('display', 'none', 'important'); }
        });
    });
</script>
@endpush
@endsection