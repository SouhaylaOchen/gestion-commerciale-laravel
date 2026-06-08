@extends('layouts.app')

@section('title', 'Nouvelle discussion')
@section('breadcrumb', 'Nouvelle discussion')

@push('styles')
<style>
    .premium-create-card {
        background: #ffffff;
        border: 1px solid #e3e8e5;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }
    .form-control-premium {
        border: 1px solid #ced4da;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.92rem;
        transition: all 0.2s ease;
    }
    .form-control-premium:focus {
        border-color: #2d6a4f;
        box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.12);
        outline: none;
    }
    
    /* البحث الفوري الفخم عن الأشخاص */
    .smart-search-results-box {
        background: #ffffff;
        border: 1px solid #e3e8e5;
        border-radius: 12px;
        max-height: 220px;
        overflow-y: auto;
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .search-user-row {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        cursor: pointer;
        transition: background 0.15s;
        border-bottom: 1px solid #f8f9fa;
    }
    .search-user-row:hover {
        background: rgba(82, 183, 136, 0.08);
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-xl-7 col-lg-9 col-12">
        
        <div class="card premium-create-card p-4">
            <div class="border-bottom pb-3 mb-4">
                <h4 class="fw-bold mb-1 text-dark" style="font-family: 'Syne', sans-serif;">
                    <i class="bi bi-pencil-square text-success me-2"></i>Lancer une discussion
                </h4>
                <small class="text-muted">Recherchez vos collègues par nom ou e-mail pour initier un échange.</small>
            </div>

            <form action="{{ route('messages.store') }}" method="POST">
                @csrf

                {{-- خانة البحث الذكي الحركي عن الأشخاص المطلوبة حرفياً --}}
                <div class="mb-4 position-relative">
                    <label class="form-label small fw-bold text-uppercase text-secondary">Destinataire <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;"><i class="bi bi-person-search"></i></span>
                        <input type="text" id="userSmartSearchInput" class="form-control form-control-premium border-start-0" placeholder="Tapez la première lettre du nom ou email..." autocomplete="off" required style="border-radius:0 10px 10px 0;">
                    </div>

                    {{-- إدخال مخفي يحمل قيمة الـ ID الفعلي للشخص المختار لإرساله للسيرفر --}}
                    <input type="hidden" name="users[]" id="hiddenFinalUserId" required>

                    {{-- الصندوق المنبثق الفخم لنتائج البحث --}}
                    <div class="smart-search-results-box mt-2 d-none" id="searchResultsContainer">
                        @foreach($users as $u)
                            <div class="search-user-row" data-id="{{ $u->id }}" data-name="{{ strtolower($u->name) }}" data-email="{{ strtolower($u->email) }}">
                                <div class="avatar-placeholder-premium me-3" style="width:34px;height:34px;border-radius:50%;background:#1b4332;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong class="text-dark d-block" style="font-size:0.88rem;">{{ $u->name }}</strong>
                                    <small class="text-muted" style="font-size:0.75rem;">{{ $u->email }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase text-secondary">Objet de la discussion <span class="text-danger">*</span></label>
                    <input type="text" name="subject" class="form-control form-control-premium" placeholder="Ex: Rapprochement de factures - Dossier Chamlali" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase text-secondary">Premier Message <span class="text-danger">*</span></label>
                    <textarea name="body" class="form-control form-control-premium" rows="4" placeholder="Bonjour, je vous contacte au sujet de..." required style="resize: none;"></textarea>
                </div>

                <div class="d-flex gap-2 justify-content-end border-top pt-3">
                    <a href="{{ route('messages.index') }}" class="btn btn-light border px-4" style="border-radius:10px;">Annuler</a>
                    <button type="submit" class="btn btn-success px-4" style="border-radius:10px; background:#2d6a4f; border:none;">
                        <i class="bi bi-send-fill me-1"></i> Démarrer
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('userSmartSearchInput');
        const resultsBox = document.getElementById('searchResultsContainer');
        const hiddenInput = document.getElementById('hiddenFinalUserId');
        const rows = document.querySelectorAll('.search-user-row');

        // الفلترة الذكية والظهور بمجرد كتابة أول حرف
        searchInput?.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            if(query.length === 0) {
                resultsBox.classList.add('d-none');
                return;
            }

            let hasMatches = false;
            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                const email = row.getAttribute('data-email');
                if(name.includes(query) || email.includes(query)) {
                    row.style.setProperty('display', 'flex', 'important');
                    hasMatches = true;
                } else {
                    row.style.setProperty('display', 'none', 'important');
                }
            });

            if(hasMatches) { resultsBox.classList.remove('d-none'); }
            else { resultsBox.classList.add('d-none'); }
        });

        // عند اختيار اسم الشخص من البحث المنبثق
        rows.forEach(row => {
            row.addEventListener('click', function() {
                const userId = this.getAttribute('data-id');
                const userName = this.querySelector('strong').textContent;
                
                searchInput.value = userName;
                hiddenInput.value = userId;
                resultsBox.classList.add('d-none');
            });
        });

        // إغلاق الصندوق عند الضغط خارج النطاق
        document.addEventListener('click', function(e) {
            if(!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                resultsBox.classList.add('d-none');
            }
        });
    });
</script>
@endpush
@endsection