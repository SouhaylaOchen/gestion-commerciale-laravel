@extends('layouts.app')

@section('title', $conversation->subject)
@section('breadcrumb', 'Messagerie')

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       COGEMOR HIGH-END MESSAGING INTERFACE (LIGHT STYLE)
    ══════════════════════════════════════════════ */
    .messaging-main-card {
        background: #ffffff;
        border: 1px solid #e3e8e5;
        border-radius: 16px;
        overflow: hidden;
        height: calc(100vh - 160px);
        min-height: 600px;
    }

    /* القائمة الجانبية للمحادثات */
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

    .search-input-wrapper {
        position: relative;
    }

    .search-input-custom {
        background: #f1f5f2;
        border: 1px solid transparent;
        border-radius: 30px;
        padding: 10px 16px 10px 42px;
        font-size: 0.88rem;
        transition: all 0.2s ease;
    }

    .search-input-custom:focus {
        background: #ffffff;
        border-color: #52b788;
        box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.12);
        outline: none;
    }

    .btn-create-conv-premium {
        background: #1b4332;
        color: #ffffff;
        border-radius: 12px;
        padding: 11px;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(27, 67, 50, 0.15);
    }

    .btn-create-conv-premium:hover {
        background: #2d6a4f;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .conversations-scroll-area {
        overflow-y: auto;
        flex-grow: 1;
    }

    .conv-item-anchor {
        display: flex;
        align-items: center;
        padding: 15px 18px;
        border-bottom: 1px solid #f4f7f5;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
    }

    .conv-item-anchor:hover {
        background: rgba(82, 183, 136, 0.04);
    }

    .conv-item-anchor.active-premium-chat {
        background: rgba(82, 183, 136, 0.08) !important;
        border-left: 4px solid #2d6a4f;
    }

    /* هيدر الدردشة الرئيسي */
    .chat-window-area {
        background: #f8faf9;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .chat-window-header {
        background: #ffffff;
        padding: 15px 24px;
        border-bottom: 1px solid #e3e8e5;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-messages-body-stream {
        flex-grow: 1;
        overflow-y: auto;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    /* فقاعات المحادثة الاحترافية الفخمة */
    .chat-message-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
    }

    .chat-message-row.received-style {
        justify-content: flex-start;
    }

    .chat-message-row.sent-style {
        justify-content: flex-end;
        flex-direction: row-reverse;
    }

    .avatar-container-premium {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        border: 2px solid #ffffff;
    }

    .avatar-container-premium img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-placeholder-premium {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.95rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .bubble-wrapper-premium {
        max-width: 65%;
    }

    .msg-content-bubble {
        padding: 12px 18px;
        border-radius: 16px;
        font-size: 0.92rem;
        line-height: 1.5;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .received-style .msg-content-bubble {
        background: #ffffff;
        color: #212529;
        border: 1px solid #e3e8e5;
        border-top-left-radius: 3px;
    }

    .sent-style .msg-content-bubble {
        background: #52b788;
        color: #ffffff;
        border-top-right-radius: 3px;
    }

    .msg-file-attachment {
        background: rgba(0, 0, 0, 0.04);
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
    }

    .meta-time-indicators {
        font-size: 0.72rem;
        color: #8a948f;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .sent-style .meta-time-indicators {
        justify-content: flex-end;
    }

    /* صندوق المدخلات السفلي والـ Tools */
    .chat-bottom-footer-bar {
        background: #ffffff;
        padding: 16px 24px;
        border-top: 1px solid #e3e8e5;
        position: relative;
    }

    .input-composite-box {
        background: #f1f5f2;
        border-radius: 30px;
        padding: 6px 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .input-composite-box textarea {
        flex-grow: 1;
        background: transparent;
        border: none;
        resize: none;
        padding: 8px 4px;
        font-size: 0.92rem;
        max-height: 90px;
    }

    .input-composite-box textarea:focus {
        outline: none;
    }

    .btn-action-trigger-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: #495057;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .btn-action-trigger-circle:hover {
        background: rgba(82, 183, 136, 0.15);
        color: #1b4332;
    }

    .btn-send-message-action {
        background: #2d6a4f;
        color: #ffffff;
        border: none;
        border-radius: 24px;
        padding: 8px 22px;
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-send-message-action:hover {
        background: #1b4332;
        transform: scale(1.02);
    }

    /* منبثق الأيموجي المطور والمثبت */
    .emoji-popover-panel {
        position: absolute;
        bottom: 75px;
        left: 24px;
        background: #ffffff;
        border: 1px solid #e3e8e5;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        width: 280px;
        z-index: 1000;
        padding: 10px;
    }

    .emoji-grid-layout {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 6px;
        max-height: 180px;
        overflow-y: auto;
    }

    .emoji-item-span {
        font-size: 1.3rem;
        cursor: pointer;
        text-align: center;
        border-radius: 6px;
        transition: background 0.15s;
    }

    .emoji-item-span:hover {
        background: #f0f3f1;
    }
</style>
@endpush

@section('content')

<div class="row g-0 messaging-main-card shadow-sm">

    {{-- القائمة الجانبية الفاخرة --}}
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

            <div class="search-input-wrapper">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" id="sidebarSearch" class="form-control search-input-custom" placeholder="Rechercher un collègue...">
            </div>
        </div>

        <div class="conversations-scroll-area" id="convListArea">
            @foreach($conversations as $conv)
                @php
                    $isCurrent = ($conv->id == $conversation->id);
                    $latest = $conv->latestMessage;
                    $displayUser = $conv->participants->where('id', '!=', Auth::id())->first() ?? $conv->creator;
                @endphp
                <a href="{{ route('messages.show', $conv) }}" class="conv-item-anchor {{ $isCurrent ? 'active-premium-chat' : '' }}" data-name="{{ strtolower($displayUser->name ?? '') }}">
                    
                    @if($displayUser && $displayUser->avatar)
                        <div class="avatar-container-premium me-3">
                            <img src="{{ asset('storage/' . $displayUser->avatar) }}" alt="Avatar">
                        </div>
                    @else
                        <div class="avatar-placeholder-premium me-3" style="background: #2d6a4f;">
                            {{ strtoupper(substr($displayUser->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif

                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark text-truncate" style="font-size:0.92rem;">
                                {{ $displayUser->name ?? 'Collaborateur' }}
                            </strong>
                            <small class="text-muted" style="font-size:0.75rem;">
                                {{ $conv->updated_at->format('H:i') }}
                            </small>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-muted small mb-0 text-truncate pe-2">
                                {{ $latest ? $latest->body : 'Aucun message envoyé' }}
                            </p>
                            @if($conv->unread > 0)
                                <span class="badge bg-danger rounded-pill px-1.5 py-0.5" style="font-size:0.68rem;">
                                    {{ $conv->unread }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- نافذة عرض الرسائل النشطة والـ Tools الحية --}}
    <div class="col-lg-8 col-md-7 chat-window-area">
        @php
            $activeRecipient = $conversation->participants->where('id', '!=', Auth::id())->first() ?? $conversation->creator;
        @endphp
        
        <div class="chat-window-header shadow-sm">
            <div class="d-flex align-items-center gap-3">
                @if($activeRecipient && $activeRecipient->avatar)
                    <div class="avatar-container-premium" style="width:44px; height:44px;">
                        <img src="{{ asset('storage/' . $activeRecipient->avatar) }}" alt="Avatar">
                    </div>
                @else
                    <div class="avatar-placeholder-premium" style="width:44px; height:44px; background:#1b4332;">
                        {{ strtoupper(substr($activeRecipient->name ?? 'C', 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h6 class="fw-bold mb-0 text-dark">{{ $activeRecipient->name ?? 'Discussion' }}</h6>
                    <small class="text-success d-flex align-items-center gap-1" style="font-size:0.75rem;">
                        <span class="d-inline-block bg-success rounded-circle" style="width:6px;height:6px;"></span> Actif au sein du système
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if($conversation->created_by === Auth::id() || Auth::user()->hasRole('admin'))
                    <button class="btn btn-action-trigger-circle text-danger" onclick="confirmDeleteMaster('{{ route('messages.destroy', $conversation) }}')" title="Supprimer la conversation">
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                @endif
            </div>
        </div>

        <div class="chat-messages-body-stream" id="chatBodyContainer">
            @foreach($conversation->messages->sortBy('created_at') as $msg)
                @php $isMe = ($msg->sender_id === Auth::id()); @endphp
                
                <div class="chat-message-row {{ $isMe ? 'sent-style' : 'received-style' }}">
                    
                    @if($msg->sender && $msg->sender->avatar)
                        <div class="avatar-container-premium">
                            <img src="{{ asset('storage/' . $msg->sender->avatar) }}" alt="User Image">
                        </div>
                    @else
                        <div class="avatar-placeholder-premium" style="background: {{ $isMe ? '#1b4332' : '#5c6760' }};">
                            {{ strtoupper(substr($msg->sender->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif

                    <div class="bubble-wrapper-premium">
                        <div class="msg-content-bubble shadow-sm">
                            <div id="text-node-{{ $msg->id }}">{!! nl2br(e($msg->body)) !!}</div>
                            
                            @if($isMe)
                                <form action="{{ route('messages.updateMessage', $msg) }}" method="POST" id="edit-form-node-{{ $msg->id }}" class="d-none mt-2">
                                    @csrf @method('PUT')
                                    <textarea name="body" class="form-control form-control-sm mb-1" rows="2" required></textarea>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <button type="button" class="btn btn-xs btn-light border py-0 px-2" onclick="cancelEditNode({{ $msg->id }})" style="font-size:0.72rem;">Annuler</button>
                                        <button type="submit" class="btn btn-xs btn-success text-white py-0 px-2" style="font-size:0.72rem;">Enregistrer</button>
                                    </div>
                                </form>
                            @endif
                        </div>

                        <div class="meta-time-indicators">
                            <span>{{ $msg->created_at->format('H:i') }}</span>
                            @if($isMe)
                                <span>·</span>
                                <a href="javascript:void(0);" class="text-muted text-decoration-none" onclick="startEditNode({{ $msg->id }}, {{ json_encode($msg->body) }})">Modifier</a>
                                <span>·</span>
                                <a href="javascript:void(0);" class="text-danger text-decoration-none" onclick="triggerDeleteMsgNode('{{ route('messages.destroyMessage', $msg) }}')">Supprimer</a>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- البار السفلي المدمج بالأيموجي والمرفقات والـ File Input المخفي المجهز للربط --}}
        <div class="chat-bottom-footer-bar">
            
            {{-- لوحة الأيموجي التفاعلية الشغالة --}}
            <div class="emoji-popover-panel d-none" id="emojiPanelContainer">
                <div class="small fw-bold text-muted mb-2 border-bottom pb-1">Emojis COGEMOR</div>
                <div class="emoji-grid-layout">
                    <span class="emoji-item-span">👍</span><span class="emoji-item-span">❤️</span><span class="emoji-item-span">😂</span><span class="emoji-item-span">😮</span><span class="emoji-item-span">😢</span><span class="emoji-item-span">🙏</span><span class="emoji-item-span">👏</span>
                    <span class="emoji-item-span">😊</span><span class="emoji-item-span">🔥</span><span class="emoji-item-span">✨</span><span class="emoji-item-span">✔️</span><span class="emoji-item-span">❌</span><span class="emoji-item-span">🚀</span><span class="emoji-item-span">💡</span>
                    <span class="emoji-item-span">🤝</span><span class="emoji-item-span">📦</span><span class="emoji-item-span">💵</span><span class="emoji-item-span">📝</span><span class="emoji-item-span">📅</span><span class="emoji-item-span">📁</span><span class="emoji-item-span">⭐</span>
                </div>
            </div>

            <form action="{{ route('messages.reply', $conversation) }}" method="POST" id="mainReplyForm" enctype="multipart/form-data">
                @csrf
                <div class="input-composite-box shadow-sm">
                    <button type="button" class="btn btn-action-trigger-circle" id="toggleEmojiPanel" title="Emojis">
                        <i class="bi bi-emoji-smile-fill text-warning fs-5"></i>
                    </button>
                    
                    {{-- تشغيل زر رفع المرفق عبر توجيهه لمدخل فايل مخفي --}}
                    <button type="button" class="btn btn-action-trigger-circle" onclick="document.getElementById('hiddenFileInput').click()" title="Joindre un document">
                        <i class="bi bi-paperclip text-success fs-5"></i>
                    </button>
                    <input type="file" name="attachment" id="hiddenFileInput" class="d-none" onchange="alert('Fichier sélectionné prêt à l\'envoi !')">
                    
                    <textarea name="body" id="mainReplyInput" rows="1" placeholder="Tapez votre message ici..." autocomplete="off" required></textarea>
                    
                    <button type="submit" class="btn btn-send-message-action">
                        <span>Send</span> <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

{{-- مودال حذف محادثة كاملة --}}
<div class="modal fade" id="deleteMasterModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:12px;">
            <div class="modal-body p-4 text-center">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-2 mb-2 d-block"></i>
                <h6 class="fw-bold text-dark">Supprimer la discussion ?</h6>
                <p class="text-muted small mb-4">Cette opération effacera l'historique complet.</p>
                <form id="deleteMasterForm" method="POST" class="d-flex gap-2 justify-content-center">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-sm btn-danger px-3">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- مودال حذف رسالة منفردة --}}
<div class="modal fade" id="deleteMsgNodeModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:12px;">
            <div class="modal-body p-4 text-center">
                <i class="bi bi-trash3 text-danger fs-2 mb-2 d-block"></i>
                <h6 class="fw-bold text-dark">Supprimer ce message ?</h6>
                <form id="deleteMsgNodeForm" method="POST" class="d-flex gap-2 justify-content-center">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-sm btn-danger px-3">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // تمرير لأسفل المحادثة تلقائياً
        var chatBox = document.getElementById('chatBodyContainer');
        if(chatBox) { chatBox.scrollTop = chatBox.scrollHeight; }

        // فلترة القائمة الجانبية بالبحث المباشر الفوري
        document.getElementById('sidebarSearch')?.addEventListener('input', function(e) {
            var val = e.target.value.toLowerCase().trim();
            document.querySelectorAll('#convListArea .conv-item-anchor').forEach(function(item) {
                var name = item.getAttribute('data-name');
                if(name.includes(val)) {
                    item.style.setProperty('display', 'flex', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        });

        // تشغيل ميزة الإرسال عبر Enter
        var replyInput = document.getElementById('mainReplyInput');
        var replyForm = document.getElementById('mainReplyForm');
        if(replyInput && replyForm) {
            replyInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if(replyInput.value.trim() !== "") { replyForm.submit(); }
                }
            });
        }

        // لوحة الأيموجي والشغالة بنجاح وبشكل احترافي
        var emojiBtn = document.getElementById('toggleEmojiPanel');
        var emojiPanel = document.getElementById('emojiPanelContainer');
        emojiBtn?.addEventListener('click', function(e) {
            e.stopPropagation();
            emojiPanel.classList.toggle('d-none');
        });

        document.addEventListener('click', function() {
            emojiPanel?.classList.add('d-none');
        });

        emojiPanel?.addEventListener('click', function(e) { e.stopPropagation(); });

        document.querySelectorAll('.emoji-item-span').forEach(function(em) {
            em.addEventListener('click', function() {
                if(replyInput) {
                    replyInput.value += em.textContent;
                    emojiPanel.classList.add('d-none');
                    replyInput.focus();
                }
            });
        });
    });

    function startEditNode(id, body) {
        document.getElementById('text-node-' + id).classList.add('d-none');
        const form = document.getElementById('edit-form-node-' + id);
        form.classList.remove('d-none');
        form.querySelector('textarea').value = body;
        form.querySelector('textarea').focus();
    }

    function cancelEditNode(id) {
        document.getElementById('text-node-' + id).classList.remove('d-none');
        document.getElementById('edit-form-node-' + id).classList.add('d-none');
    }

    function confirmDeleteMaster(url) {
        document.getElementById('deleteMasterForm').action = url;
        new bootstrap.Modal(document.getElementById('deleteMasterModal')).show();
    }

    function triggerDeleteMsgNode(url) {
        document.getElementById('deleteMsgNodeForm').action = url;
        new bootstrap.Modal(document.getElementById('deleteMsgNodeModal')).show();
    }
</script>
@endpush
@endsection