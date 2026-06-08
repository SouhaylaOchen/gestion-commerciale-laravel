<!DOCTYPE html>
<html lang="fr" dir="ltr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'COGEMOR') }} — @yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
    /* ══════════════════════════════════════════════
       TOKENS – Light & Dark
    ══════════════════════════════════════════════ */
    :root {
        --sb-full : 260px;
        --sb-mini : 64px;

        /* brand greens */
        --g900:#071a0e; --g800:#102b1c; --g700:#1b4332;
        --g600:#2d6a4f; --g500:#3a8c65; --g400:#52b788; --g200:#b7e4c7;

        /* ── LIGHT theme ── */
        --bg-body    : #f0f4f2;
        --bg-card    : #ffffff;
        --bg-card2   : #f7faf8;          /* alternate card / table stripe */
        --bg-topbar  : rgba(255,255,255,.95);
        --txt        : #1a2e23;
        --txt-m      : #52a779;
        --border     : #d8e8df;
        --sh-card    : 0 1px 8px rgba(30,80,55,.07), 0 4px 18px rgba(30,80,55,.05);
        --sh-sb      : 4px 0 32px rgba(0,0,0,.14);
        --glow       : rgba(45,106,79,.18);
        --t-hover    : #edf5f0;
        --input-bg   : #ffffff;

        /* sidebar stays dark in both themes */
        --sb-from    : #0a2114f9;
        --sb-to      : #337c54;
    }

    [data-theme="dark"] {
        --bg-body    : #0d1710;
        --bg-card    : rgba(255,255,255,.04);   /* glass card */
        --bg-card2   : rgba(255,255,255,.025);
        --bg-topbar  : rgba(13,23,16,.92);
        --txt        : #cde8d5;
        --txt-m      : #5a8a6a;
        --border     : rgba(82,183,136,.14);
        --sh-card    : 0 1px 8px rgba(0,0,0,.4), 0 0 0 1px rgba(82,183,136,.08);
        --sh-sb      : 4px 0 32px rgba(0,0,0,.4);
        --glow       : rgba(82,183,136,.15);
        --t-hover    : rgba(82,183,136,.07);
        --input-bg   : rgba(255,255,255,.05);

        --sb-from    : #060e09;
        --sb-to      : #0f2018;
    }

    /* ── Reset ── */
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{
        font-family:'DM Sans',sans-serif;font-size:.9rem;
        background:var(--bg-body);color:var(--txt);
        transition:background .3s,color .25s;
    }

    /* ══════════════════════════════════════════════
       SIDEBAR  (always dark-green, both themes)
    ══════════════════════════════════════════════ */
    #sidebar{
        position:fixed;top:0;left:0;
        width:var(--sb-full);height:100vh;
        background:linear-gradient(168deg,var(--sb-from) 0%,var(--sb-to) 100%);
        box-shadow:var(--sh-sb);
        z-index:1050;display:flex;flex-direction:column;overflow:hidden;
        transition:width .3s cubic-bezier(.4,0,.2,1),
                    transform .3s cubic-bezier(.4,0,.2,1);
    }

    /* subtle glow texture */
    #sidebar::before{
        content:'';position:absolute;inset:0;pointer-events:none;z-index:0;
        background:
            radial-gradient(ellipse 60% 40% at 50% 0%,  rgba(82,183,136,.12) 0%,transparent 70%),
            radial-gradient(ellipse 40% 30% at 80% 80%, rgba(82,183,136,.07) 0%,transparent 60%);
    }
    #sidebar>*{position:relative;z-index:1;}

    /* ── COLLAPSED ── */
    body.sb-col #sidebar{width:var(--sb-mini);}
    body.sb-col #main-content{margin-left:var(--sb-mini);}

    body.sb-col .sb-lbl,
    body.sb-col .sb-section,
    body.sb-col .sb-badge{
        opacity:0;width:0;overflow:hidden;pointer-events:none;
        transition:opacity .2s,width .2s;
    }

    body.sb-col .sb-brand{padding:8px 0 10px;}
    body.sb-col .sb-company-label{opacity:0;height:0;pointer-events:none;margin:0;}
    body.sb-col .sb-logo-svg{width:34px;height:34px;}
    body.sb-col .sb-brand-actions{justify-content:center;margin-bottom:3px;}

    body.sb-col .sb-link{
        justify-content:center;padding:10px 0;margin:2px 6px;
        border-left:none!important;
    }
    body.sb-col .sb-link i{margin:0;width:auto;}

    body.sb-col #sb-footer{flex-direction:column;align-items:center;padding:8px 6px;gap:6px;}
    body.sb-col .sf-btn{width:46px;height:46px;padding:0;border-radius:12px;flex:none;}

    /* tooltip on collapsed links */
    body.sb-col .sb-link{position:relative;}
    body.sb-col .sb-link::after{
        content:attr(data-tip);
        position:absolute;left:calc(var(--sb-mini) + 8px);top:50%;
        transform:translateY(-50%);
        background:#1b4332;color:#fff;font-size:.75rem;font-weight:600;
        white-space:nowrap;padding:5px 12px;border-radius:8px;
        box-shadow:0 4px 14px rgba(0,0,0,.3);
        opacity:0;pointer-events:none;transition:opacity .15s;z-index:2000;
    }
    body.sb-col .sb-link:hover::after{opacity:1;}

    /* ── BRAND (logo + company name, vertical) ── */
    .sb-brand{
        display:flex;flex-direction:column;align-items:center;
        padding:8px 10px 12px;
        border-bottom:1px solid rgba(255,255,255,.07);
        flex-shrink:0;transition:padding .3s;
    }

    .sb-brand-actions{
        width:100%;display:flex;justify-content:flex-end;margin-bottom:4px;
    }

    .sb-col-btn{
        background:transparent;border:none;
        color:rgba(255,255,255,.35);cursor:pointer;
        padding:4px 6px;font-size:1rem;border-radius:6px;
        display:flex;align-items:center;transition:color .2s,background .2s;
    }
    .sb-col-btn:hover{color:rgba(255,255,255,.85);background:rgba(255,255,255,.08);}

    .sb-logo-center{display:flex;align-items:center;justify-content:center;margin-bottom:7px;}
    .sb-logo-svg{
        width:48px;height:48px;
        filter:drop-shadow(0 3px 10px rgba(0,0,0,.45));
        transition:width .3s,height .3s;
    }

    .sb-company-label{
        text-align:center;overflow:hidden;
        transition:opacity .2s,height .2s,margin .2s;
    }
    .sb-company-name{
        font-family:'Syne',sans-serif;font-weight:800;
        font-size:1rem;color:#fff;letter-spacing:.09em;line-height:1;
    }
    .sb-company-sub{
        font-size:.59rem;color:rgba(255,255,255,.35);
        letter-spacing:.12em;text-transform:uppercase;margin-top:3px;
    }

    /* ── NAV ── */
    #sb-scroll{flex:1;overflow-y:auto;overflow-x:hidden;padding-bottom:6px;}
    #sb-scroll::-webkit-scrollbar{width:3px;}
    #sb-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.13);border-radius:3px;}

    .sb-section{
        font-size:.59rem;font-weight:700;letter-spacing:.16em;
        text-transform:uppercase;color:rgba(255,255,255,.22);
        padding:14px 16px 4px;white-space:nowrap;transition:opacity .2s;
    }

    .sb-link{
        display:flex;align-items:center;gap:10px;
        margin:1px 8px;padding:9px 11px;border-radius:10px;
        color:rgba(255,255,255,.58);font-size:.83rem;font-weight:500;
        text-decoration:none;white-space:nowrap;
        transition:background .18s,color .18s,padding .3s;
    }
    .sb-link i{font-size:.96rem;width:20px;text-align:center;flex-shrink:0;}
    .sb-link:hover{background:rgba(255,255,255,.09);color:#fff;}
    .sb-link.active{
        background:linear-gradient(90deg,rgba(82,183,136,.25),rgba(82,183,136,.06));
        color:#fff;border-left:3px solid var(--g400);padding-left:8px;
    }
    .sb-link.active i{color:var(--g400);}

    .sb-badge{
        margin-left:auto;background:#e63946;color:#fff;
        font-size:.58rem;font-weight:700;padding:2px 6px;
        border-radius:20px;min-width:18px;text-align:center;flex-shrink:0;
    }

    /* ── FOOTER ── */
    #sb-footer{
        flex-shrink:0;padding:10px;gap:8px;
        border-top:1px solid rgba(255,255,255,.07);
        display:flex;transition:flex-direction .3s,padding .3s;
    }

    .sf-btn{
        flex:1;display:flex;align-items:center;justify-content:center;gap:6px;
        padding:9px 8px;border-radius:10px;
        font-size:.75rem;font-weight:600;cursor:pointer;
        border:1px solid rgba(255,255,255,.12);
        background:rgba(255,255,255,.06);color:rgba(255,255,255,.68);
        font-family:'DM Sans',sans-serif;white-space:nowrap;overflow:hidden;
        transition:all .2s;
    }
    .sf-btn:hover{background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25);}
    .sf-btn.danger{background:rgba(220,53,69,.13);border-color:rgba(220,53,69,.26);color:#ff8fa3;}
    .sf-btn.danger:hover{background:rgba(220,53,69,.28);color:#fff;}

    /* ══════════════════════════════════════════════
       OVERLAY
    ══════════════════════════════════════════════ */
    #sb-overlay{
        display:none;position:fixed;inset:0;
        background:rgba(0,0,0,.55);z-index:1040;backdrop-filter:blur(3px);
    }
    #sb-overlay.show{display:block;}

    /* ══════════════════════════════════════════════
       MAIN CONTENT
    ══════════════════════════════════════════════ */
    #main-content{
        margin-left:var(--sb-full);min-height:100vh;
        display:flex;flex-direction:column;
        transition:margin-left .3s cubic-bezier(.4,0,.2,1);
    }

    /* ══════════════════════════════════════════════
       TOPBAR
    ══════════════════════════════════════════════ */
    #topbar{
        position:sticky;top:0;z-index:999;
        background:var(--bg-topbar);
        backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);
        border-bottom:1px solid var(--border);
        height:60px;padding:0 22px;
        display:flex;align-items:center;justify-content:space-between;gap:10px;
        transition:background .3s,border-color .3s;
    }

    .tb-left{display:flex;align-items:center;gap:10px;}

    .tb-ham{
        display:none;width:38px;height:38px;border-radius:10px;
        border:1px solid var(--border);background:transparent;
        color:var(--txt);align-items:center;justify-content:center;
        cursor:pointer;font-size:1.1rem;transition:background .2s;
    }
    .tb-ham:hover{background:var(--bg-card2);}

    .tb-bread{display:flex;align-items:center;gap:6px;font-size:.79rem;color:var(--txt-m);}
    .tb-bread .bc-home{color:var(--g500);font-size:.9rem;}
    .tb-bread .bc-sep{color:var(--border);}

    .tb-right{display:flex;align-items:center;gap:8px;}

    .tb-bell{
        position:relative;width:38px;height:38px;border-radius:10px;
        border:1px solid var(--border);background:transparent;
        color:var(--txt);display:flex;align-items:center;justify-content:center;
        cursor:pointer;font-size:1rem;text-decoration:none;
        transition:background .2s,border-color .2s,color .2s;
    }
    .tb-bell:hover{background:var(--g600);color:#fff;border-color:var(--g600);}

    .tb-bell-dot{
        position:absolute;top:-4px;right:-4px;
        min-width:17px;height:17px;padding:0 4px;
        background:#e63946;color:#fff;
        font-size:.54rem;font-weight:700;border-radius:20px;
        display:flex;align-items:center;justify-content:center;
        border:2px solid var(--bg-body);
    }

    /* user pill */
    .tb-user{
        display:flex;align-items:center;gap:8px;
        padding:4px 12px 4px 4px;border-radius:40px;
        border:1px solid var(--border);text-decoration:none;
        transition:background .2s,border-color .2s;
    }
    .tb-user:hover{background:var(--bg-card2);border-color:var(--g400);}

    .tb-av{width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid var(--g600);}
    .tb-av-ph{
        width:32px;height:32px;border-radius:50%;
        background:linear-gradient(135deg,var(--g600),var(--g400));
        color:#fff;font-size:.76rem;font-weight:700;
        display:flex;align-items:center;justify-content:center;
    }
    .tb-uname{font-size:.81rem;font-weight:600;color:var(--txt);white-space:nowrap;}

    .tb-role{
        padding:3px 10px;border-radius:20px;font-size:.67rem;font-weight:700;
        background:linear-gradient(135deg,var(--g600),var(--g400));
        color:#fff;letter-spacing:.04em;white-space:nowrap;
    }

    /* ══════════════════════════════════════════════
       CONTENT WRAP
    ══════════════════════════════════════════════ */
    .content-wrap{flex:1;padding:22px 24px;}

    /* ══════════════════════════════════════════════
       CARDS  — glass style in dark mode
    ══════════════════════════════════════════════ */
    .card{
        background:var(--bg-card)!important;
        border:1px solid var(--border)!important;
        border-radius:16px!important;
        color:var(--txt)!important;
        box-shadow:var(--sh-card)!important;
        transition:background .3s,border-color .3s,box-shadow .22s,color .25s;
    }
    /* glass shimmer in dark */
    [data-theme="dark"] .card{
        backdrop-filter:blur(8px);
        -webkit-backdrop-filter:blur(8px);
    }
    .card:hover{box-shadow:0 6px 24px var(--glow)!important;}

    .card-header{
        background:var(--bg-card2)!important;
        border-bottom:1px solid var(--border)!important;
        color:var(--txt)!important;
        border-radius:16px 16px 0 0!important;
        padding:12px 18px!important;
        font-weight:600;font-size:.85rem;
        transition:background .3s,border-color .3s,color .25s;
    }

    .page-header{
        background:var(--bg-card);border-radius:14px;
        border-left:4px solid var(--g500);
        padding:14px 20px;margin-bottom:20px;
        box-shadow:var(--sh-card);
        display:flex;align-items:center;justify-content:space-between;
        flex-wrap:wrap;gap:8px;
        transition:background .3s,border-color .3s;
    }

    /* ══════════════════════════════════════════════
       TABLES  — fully themed
    ══════════════════════════════════════════════ */
    .table{color:var(--txt)!important;border-color:var(--border)!important;}

    .table thead th{
        font-size:.7rem;font-weight:700;letter-spacing:.09em;
        text-transform:uppercase;
        color:var(--txt-m)!important;
        background:var(--bg-card2)!important;
        border-color:var(--border)!important;
        padding:10px 14px!important;
        transition:background .3s,color .25s,border-color .3s;
    }
    .table tbody td{
        padding:10px 14px!important;vertical-align:middle;
        border-color:var(--border)!important;
        background:transparent!important;          /* inherit card bg */
        transition:background .2s,border-color .3s;
    }
    /* force tbody rows to be transparent so card bg shows */
    .table>:not(caption)>*>*{background:transparent!important;}

    .table-hover tbody tr:hover>*{
        background:var(--t-hover)!important;color:var(--txt)!important;
    }

    /* table inside card — remove outer border */
    .card .table{margin-bottom:0;}
    .card .table thead th:first-child{border-radius:0;}
    .card .table thead th:last-child{border-radius:0;}

    /* ══════════════════════════════════════════════
       FORMS / MODALS / ALERTS / BUTTONS
    ══════════════════════════════════════════════ */
    .form-control,.form-select{
        background:var(--input-bg)!important;color:var(--txt)!important;
        border-color:var(--border)!important;border-radius:10px!important;
        transition:background .3s,border-color .2s,color .25s;
    }
    .form-control:focus,.form-select:focus{
        border-color:var(--g500)!important;
        box-shadow:0 0 0 3px var(--glow)!important;
    }
    /* placeholder */
    .form-control::placeholder{color:var(--txt-m)!important;opacity:.7;}

    .modal-content{
        background:var(--bg-card)!important;color:var(--txt)!important;
        border:1px solid var(--border)!important;border-radius:18px!important;
        transition:background .3s,color .25s;
    }
    [data-theme="dark"] .modal-content{backdrop-filter:blur(12px);}
    .modal-header,.modal-footer{border-color:var(--border)!important;}
    .modal-header{background:var(--bg-card2)!important;}

    .alert{border-radius:12px!important;border:none!important;padding:12px 16px!important;font-size:.86rem;}
    .text-muted{color:var(--txt-m)!important;}

    /* dropdown menus */
    .dropdown-menu{
        background:var(--bg-card)!important;border:1px solid var(--border)!important;
        border-radius:12px!important;box-shadow:0 8px 24px rgba(0,0,0,.15)!important;
    }
    .dropdown-item{color:var(--txt)!important;}
    .dropdown-item:hover{background:var(--t-hover)!important;}

    .btn-primary{
        background:linear-gradient(135deg,var(--g600),var(--g400))!important;
        border:none!important;border-radius:10px!important;font-weight:600!important;
    }
    .btn-primary:hover{filter:brightness(1.1);transform:translateY(-1px);box-shadow:0 6px 16px var(--glow)!important;}

    .btn-outline-success{
        border-color:var(--g500)!important;color:var(--g500)!important;
        border-radius:9px!important;font-size:.78rem!important;font-weight:600!important;
    }
    .btn-outline-success:hover{background:var(--g600)!important;color:#fff!important;border-color:var(--g600)!important;}

    /* ══════════════════════════════════════════════
       SCROLLBAR
    ══════════════════════════════════════════════ */
    ::-webkit-scrollbar{width:5px;height:5px;}
    ::-webkit-scrollbar-track{background:transparent;}
    ::-webkit-scrollbar-thumb{background:var(--border);border-radius:4px;}
    ::-webkit-scrollbar-thumb:hover{background:var(--txt-m);}

    /* ══════════════════════════════════════════════
       BADGES overrides for dark
    ══════════════════════════════════════════════ */
    [data-theme="dark"] .badge.bg-light{background:rgba(255,255,255,.12)!important;color:var(--txt)!important;}

    /* ══════════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════════ */
    @media(max-width:991px){
        #sidebar{transform:translateX(-100%)!important;width:var(--sb-full)!important;}
        #sidebar.show{transform:translateX(0)!important;}
        #main-content{margin-left:0!important;}
        body.sb-col #main-content{margin-left:0!important;}
        .tb-ham{display:flex!important;}
        .sb-col-btn.desktop-only{display:none!important;}
    }
    @media(max-width:767px){
        .content-wrap{padding:14px 12px;}
        #topbar{padding:0 14px;height:54px;}
        .tb-role{display:none;}
    }
    @media(max-width:575px){
        .content-wrap{padding:12px 10px;}
        .tb-uname{display:none;}
        .tb-user{padding:4px;border-radius:50%;}
        .tb-bread{font-size:.74rem;}
    }

    /* ══════════════════════════════════════════════
       TRANSITION OVERRIDES (prevent flash)
    ══════════════════════════════════════════════ */
    body,#topbar,.card,.card-header,.page-header,
    .form-control,.form-select,.table,.modal-content,
    .table thead th,.table tbody td,.dropdown-menu{
        transition-property:background,background-color,border-color,color,box-shadow;
        transition-duration:.28s;transition-timing-function:ease;
    }
    /* ========== BOUTONS GLOBAUX ========== */
.btn-gradient {
    background: linear-gradient(135deg, #2d6a4f, #52b788);
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 40px;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(45, 106, 79, 0.25);
}

.btn-gradient:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(45, 106, 79, 0.35);
    filter: brightness(1.05);
    color: white;
}

.btn-gradient:active {
    transform: translateY(0);
}

.btn-outline-gradient {
    background: transparent;
    border: 2px solid var(--g600);
    padding: 0.65rem 1.5rem;
    border-radius: 40px;
    color: var(--g600);
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-outline-gradient:hover {
    background: linear-gradient(135deg, var(--g600), var(--g400));
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px var(--glow);
}

.btn-danger-gradient {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 40px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-danger-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    filter: brightness(1.05);
}

/* ========== BOUTONS ICONES ========== */
.icon-circle {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
}

.icon-view {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(59, 130, 246, 0.05));
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.icon-view:hover {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.icon-edit {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.12), rgba(245, 158, 11, 0.05));
    color: #f59e0b;
    border: 1px solid rgba(245, 158, 11, 0.2);
}

.icon-edit:hover {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.icon-delete {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.05));
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.icon-delete:hover {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}
/* Bouton Retour */
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: transparent;
    border: 1.5px solid var(--border);
    padding: 0.5rem 1.25rem;
    border-radius: 40px;
    color: var(--txt);
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-back:hover {
    border-color: var(--g600);
    color: var(--g600);
    transform: translateX(-3px);
}
    </style>
    @stack('styles')
</head>
<body>

<div id="sb-overlay" onclick="closeSidebar()"></div>

<nav id="sidebar">

    <div class="sb-brand">
        <div class="sb-brand-actions">
            <button class="sb-col-btn desktop-only d-none d-lg-flex" id="collapseBtn" title="Réduire">
                <i class="bi bi-layout-sidebar-reverse" id="collapseIcon"></i>
            </button>
            <button class="sb-col-btn d-lg-none" onclick="closeSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sb-logo-center">
            <svg class="sb-logo-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <polygon points="50,5 95,50 50,95 5,50" fill="#4aab5f"/>
                <path d="M50 20 C44 36 44 58 47 80" stroke="#fff" stroke-width="3.5" stroke-linecap="round" fill="none" opacity=".92"/>
                <path d="M50 20 C50 40 50 60 50 80" stroke="#fff" stroke-width="2.8" stroke-linecap="round" fill="none" opacity=".82"/>
                <path d="M50 20 C56 36 56 58 53 80" stroke="#fff" stroke-width="3.5" stroke-linecap="round" fill="none" opacity=".92"/>
            </svg>
        </div>

        <div class="sb-company-label sb-lbl">
            <div class="sb-company-name">COGEMOR</div>
            <div class="sb-company-sub">Gestion &amp; Stock</div>
        </div>
    </div>

    <div id="sb-scroll" class="pt-1">

        <a href="{{ route('dashboard') }}"
           class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           data-tip="Dashboard">
            <i class="bi bi-speedometer2"></i><span class="sb-lbl">Dashboard</span>
        </a>

        <div class="sb-section">Commercial</div>

        <a href="{{ route('clients.index') }}"
           class="sb-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"
           data-tip="Clients">
            <i class="bi bi-people"></i><span class="sb-lbl">Clients</span>
        </a>
        <a href="{{ route('orders.index') }}"
           class="sb-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
           data-tip="Commandes">
            <i class="bi bi-cart3"></i><span class="sb-lbl">Commandes</span>
        </a>
        <a href="{{ route('invoices.index') }}"
           class="sb-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}"
           data-tip="Factures">
            <i class="bi bi-receipt"></i><span class="sb-lbl">Factures</span>
        </a>

        <div class="sb-section">Stock</div>

        <a href="{{ route('products.index') }}"
           class="sb-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
           data-tip="Produits">
            <i class="bi bi-box-seam"></i><span class="sb-lbl">Produits</span>
        </a>
        <a href="{{ route('categories.index') }}"
           class="sb-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
           data-tip="Catégories">
            <i class="bi bi-tags"></i><span class="sb-lbl">Catégories</span>
        </a>
        <a href="{{ route('stock.index') }}"
           class="sb-link {{ request()->routeIs('stock.*') ? 'active' : '' }}"
           data-tip="Stock">
            <i class="bi bi-arrow-left-right"></i><span class="sb-lbl">Mouvements Stock</span>
        </a>

        <div class="sb-section">Mon compte</div>

        <a href="{{ route('profile.edit') }}"
           class="sb-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
           data-tip="Profil">
            <i class="bi bi-person-circle"></i><span class="sb-lbl">Mon profil</span>
        </a>
        <a href="{{ route('messages.index') }}"
           class="sb-link {{ request()->routeIs('messages.*') ? 'active' : '' }}"
           data-tip="Messagerie">
            <i class="bi bi-envelope"></i>
            <span class="sb-lbl">Messagerie</span>
            <span id="sb-msg-badge" class="sb-badge" style="display:none;"></span>
        </a>

        <div class="sb-section">Administration</div>

        @if(auth()->check() && method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('admin'))
        <a href="{{ route('users.index') }}"
           class="sb-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
           data-tip="Utilisateurs">
            <i class="bi bi-person-gear"></i><span class="sb-lbl">Utilisateurs</span>
        </a>
        @endif
        <a href="{{ route('reports.index') }}"
           class="sb-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
           data-tip="Rapports">
            <i class="bi bi-bar-chart"></i><span class="sb-lbl">Rapports</span>
        </a>
        @if(auth()->check() && method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('admin'))
        <a href="{{ route('audit.index') }}"
           class="sb-link {{ request()->routeIs('audit.*') ? 'active' : '' }}"
           data-tip="Journal">
            <i class="bi bi-journal-text"></i><span class="sb-lbl">Journal activité</span>
        </a>
        <a href="{{ route('login-history.index') }}"
           class="sb-link {{ request()->routeIs('login-history.*') ? 'active' : '' }}"
           data-tip="Connexions">
            <i class="bi bi-shield-lock"></i><span class="sb-lbl">Historique connexions</span>
        </a>
        <a href="{{ route('corbeille.index') }}"
           class="sb-link {{ request()->routeIs('corbeille.*') ? 'active' : '' }}"
           data-tip="Corbeille">
            <i class="bi bi-trash3"></i><span class="sb-lbl">Corbeille</span>
        </a>
        <a href="{{ route('settings.index') }}"
           class="sb-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"
           data-tip="Paramètres">
            <i class="bi bi-gear"></i><span class="sb-lbl">Paramètres</span>
        </a>
        @endif

        <div style="height:12px;"></div>
    </div>

    <div id="sb-footer">
        <button class="sf-btn" id="darkToggle" title="Thème">
            <i class="bi bi-moon-fill" id="darkIcon"></i>
            <span class="sb-lbl" id="darkLabel">Sombre</span>
        </button>
        <form method="POST" action="{{ route('logout') }}" style="flex:1;margin:0;">
            @csrf
            <button type="submit" class="sf-btn danger w-100" title="Quitter">
                <i class="bi bi-box-arrow-right"></i>
                <span class="sb-lbl">Quitter</span>
            </button>
        </form>
    </div>
</nav>

<div id="main-content">

    <div id="topbar">
        <div class="tb-left">
            <button class="tb-ham" onclick="openSidebar()" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="tb-bread">
                <i class="bi bi-house-fill bc-home"></i>
                <span class="bc-sep">/</span>
                <span>@yield('breadcrumb', 'Dashboard')</span>
            </div>
        </div>
        <div class="tb-right">
            <a href="{{ route('messages.index') }}" class="tb-bell" title="Messagerie">
                <i class="bi bi-bell-fill"></i>
                <span id="tb-msg-badge" class="tb-bell-dot" style="display:none;">0</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="tb-user">
                @if(auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" class="tb-av">
                @else
                    <div class="tb-av-ph">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                @endif
                <span class="tb-uname d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </a>
            <span class="tb-role">
                {{ (auth()->check() && method_exists(auth()->user(), 'getRoleNames') && auth()->user()->getRoleNames()->first()) ? auth()->user()->getRoleNames()->first() : 'N/A' }}
            </span>
        </div>
    </div>

    <div class="content-wrap">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('status'))
            <div class="alert alert-info alert-dismissible fade show mb-4">
                <i class="bi bi-info-circle-fill me-2"></i>{{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const html = document.documentElement;
const THEME_KEY = 'cgm_theme';
const SB_KEY    = 'cgm_sb_col';

/* ── Dark mode (مؤمنة بالكامل ضد الانهيار) ── */
function applyTheme(t) {
    html.setAttribute('data-theme', t);
    const dark = t === 'dark';
    const darkIcon = document.getElementById('darkIcon');
    const darkLabel = document.getElementById('darkLabel');
    
    if (darkIcon) {
        darkIcon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    }
    if (darkLabel) {
        darkLabel.textContent = dark ? 'Clair' : 'Sombre';
    }
    localStorage.setItem(THEME_KEY, t);
}
applyTheme(localStorage.getItem(THEME_KEY) || 'light');

document.getElementById('darkToggle')?.addEventListener('click', () =>
    applyTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark')
);

/* ── Sidebar collapse ── */
const collapseBtn  = document.getElementById('collapseBtn');
const collapseIcon = document.getElementById('collapseIcon');

function applyCollapse(on) {
    document.body.classList.toggle('sb-col', on);
    if (collapseIcon)
        collapseIcon.className = on ? 'bi bi-layout-sidebar' : 'bi bi-layout-sidebar-reverse';
    localStorage.setItem(SB_KEY, on ? '1' : '0');
}
if (localStorage.getItem(SB_KEY) === '1' && window.innerWidth >= 992) applyCollapse(true);
if (collapseBtn)
    collapseBtn.addEventListener('click', () => applyCollapse(!document.body.classList.contains('sb-col')));

/* ── Mobile sidebar ── */
function openSidebar() {
    document.getElementById('sidebar')?.classList.add('show');
    document.getElementById('sb-overlay')?.classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('sidebar')?.classList.remove('show');
    document.getElementById('sb-overlay')?.classList.remove('show');
    document.body.style.overflow = '';
}
window.addEventListener('resize', () => { if (window.innerWidth >= 992) closeSidebar(); });

/* ── Unread badge ── */
function fetchUnread() {
    fetch('{{ route("messages.unread") }}', { headers: {'X-Requested-With':'XMLHttpRequest'} })
        .then(r => r.json()).then(d => {
            const c = d.count || 0, fmt = c > 9 ? '9+' : c;
            const tb = document.getElementById('tb-msg-badge');
            const sb = document.getElementById('sb-msg-badge');
            if (tb) { tb.textContent = fmt; tb.style.display = c > 0 ? '' : 'none'; }
            if (sb) { sb.textContent = fmt; sb.style.display = c > 0 ? '' : 'none'; }
        }).catch(() => {});
}
fetchUnread();
setInterval(fetchUnread, 30000);
</script>
@stack('scripts')
</body>
</html>