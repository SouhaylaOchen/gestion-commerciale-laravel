@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>
    /* ── KPI Cards ── */
    .kpi-card{
        border-radius:16px!important;border:none!important;
        overflow:hidden;position:relative;
        transition:transform .22s,box-shadow .22s!important;
    }
    .kpi-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.18)!important;}
    .kpi-card .card-body{padding:18px 20px!important;}

    .kpi-label{
        font-size:.68rem;font-weight:700;letter-spacing:.11em;
        text-transform:uppercase;opacity:.78;margin-bottom:6px;
    }
    .kpi-value{
        font-family:'Syne',sans-serif;
        font-size:1.4rem;          /* ← smaller */
        font-weight:800;line-height:1;margin-bottom:5px;
    }
    .kpi-sub{font-size:.72rem;opacity:.72;}

    .kpi-icon{
        position:absolute;right:16px;top:50%;transform:translateY(-50%);
        font-size:2.6rem;opacity:.12;
    }

    /* KPI colour themes */
    .kpi-green { background:linear-gradient(135deg,#1b5e35,#2d9e62)!important;color:#fff!important; }
    .kpi-blue  { background:linear-gradient(135deg,#0a3d6e,#1976d2)!important;color:#fff!important; }
    .kpi-amber { background:linear-gradient(135deg,#7a3d00,#e57c00)!important;color:#fff!important; }
    .kpi-red   { background:linear-gradient(135deg,#6b1820,#d93232)!important;color:#fff!important; }
    .kpi-ok    { background:linear-gradient(135deg,#1b5e35,#43a047)!important;color:#fff!important; }

    /* ── Revenue banner ── */
    .revenue-banner{
        border-radius:16px!important;border:none!important;color:#fff!important;
        background:linear-gradient(135deg,#0d2b1c 0%,#1b5e35 55%,#3a9d60 100%)!important;
        position:relative;overflow:hidden;
    }
    .revenue-banner::before{
        content:'';position:absolute;right:-40px;top:-40px;
        width:200px;height:200px;border-radius:50%;
        background:rgba(255,255,255,.04);
    }
    .revenue-banner .card-body{padding:20px 26px!important;}
    .revenue-label{
        font-size:.68rem;letter-spacing:.13em;text-transform:uppercase;
        opacity:.7;margin-bottom:4px;
    }
    .revenue-amount{
        font-family:'Syne',sans-serif;
        font-size:1.55rem;        /* ← smaller */
        font-weight:800;letter-spacing:-.01em;
    }

    /* ── Chart cards ── */
    .chart-card{border-radius:16px!important;}
    .chart-card .card-header{font-size:.84rem;}

    /* ── Tables inside dashboard ── */
    .dash-table{font-size:.82rem;}
    .dash-table thead th{padding:10px 14px!important;}
    .dash-table tbody td{padding:9px 14px!important;}

    /* user avatar small */
    .u-av-sm{
        width:32px;height:32px;border-radius:8px;
        object-fit:cover;border:2px solid var(--border);
    }
    .u-ph-sm{
        width:32px;height:32px;border-radius:8px;
        display:inline-flex;align-items:center;justify-content:center;
        font-weight:700;font-size:.78rem;color:#fff;
        background:linear-gradient(135deg,var(--g600,#2d6a4f),#52b788);
    }

    /* ── Dark-mode table row fix ── */
    [data-theme="dark"] .dash-table tbody tr{background:transparent!important;}
    [data-theme="dark"] .dash-table tbody td{color:var(--txt)!important;}

    /* ── Mobile ── */
    @media(max-width:575px){
        .kpi-card .card-body{padding:14px 16px!important;}
        .kpi-value{font-size:1.2rem;}
        .kpi-label{font-size:.63rem;}
        .revenue-amount{font-size:1.3rem;}
        .revenue-banner .card-body{padding:16px 18px!important;}
        .dash-table{font-size:.76rem;}
        .dash-table thead th{padding:8px 10px!important;font-size:.63rem;}
        .dash-table tbody td{padding:8px 10px!important;}
        .chart-card .card-body{padding:12px!important;}
    }
    @media(max-width:400px){
        .kpi-value{font-size:1.1rem;}
        .revenue-amount{font-size:1.15rem;}
    }
</style>
@endpush

@section('content')

{{-- ── KPI Cards ── --}}
<div class="row g-3 mb-4">

    {{-- Produits --}}
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card kpi-green shadow-sm">
            <div class="card-body">
                <div class="kpi-label">Produits</div>
                <div class="kpi-value">{{ $stats['products'] }}</div>
                <div class="kpi-sub">articles en catalogue</div>
                <i class="bi bi-box-seam kpi-icon"></i>
            </div>
        </div>
    </div>

    {{-- Clients --}}
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card kpi-blue shadow-sm">
            <div class="card-body">
                <div class="kpi-label">Clients</div>
                <div class="kpi-value">{{ $stats['clients'] }}</div>
                <div class="kpi-sub">clients enregistrés</div>
                <i class="bi bi-people kpi-icon"></i>
            </div>
        </div>
    </div>

    {{-- Commandes --}}
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card kpi-amber shadow-sm">
            <div class="card-body">
                <div class="kpi-label">Commandes</div>
                <div class="kpi-value">{{ $stats['orders'] }}</div>
                @if($stats['pending_orders'] > 0)
                    <div class="kpi-sub">
                        <span class="badge" style="background:rgba(255,255,255,.25);font-size:.68rem;">
                            {{ $stats['pending_orders'] }} en attente
                        </span>
                    </div>
                @else
                    <div class="kpi-sub">toutes traitées</div>
                @endif
                <i class="bi bi-cart3 kpi-icon"></i>
            </div>
        </div>
    </div>

    {{-- Stock faible --}}
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('products.index') }}" class="text-decoration-none d-block">
            <div class="card kpi-card {{ $stats['low_stock'] > 0 ? 'kpi-red' : 'kpi-ok' }} shadow-sm">
                <div class="card-body">
                    <div class="kpi-label">Stock faible</div>
                    <div class="kpi-value">{{ $stats['low_stock'] }}</div>
                    <div class="kpi-sub">
                        {{ $stats['low_stock'] > 0 ? 'produits à réapprovisionner →' : 'Tout est OK ✓' }}
                    </div>
                    <i class="bi bi-{{ $stats['low_stock'] > 0 ? 'exclamation-triangle' : 'check-circle' }} kpi-icon"></i>
                </div>
            </div>
        </a>
    </div>

</div>

{{-- ── Revenue Banner ── --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card revenue-banner shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="revenue-label">Chiffre d'affaires total</div>
                    <div class="revenue-amount">{{ number_format($stats['revenue'], 2) }} MAD</div>
                </div>
                <div style="opacity:.6;font-size:4rem;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Charts Row 1 ── --}}
<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="card chart-card shadow-sm h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-graph-up me-2" style="color:var(--green-600,#2d6a4f);"></i>Revenus — 6 derniers mois</span>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="95"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card chart-card shadow-sm h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2" style="color:var(--green-600,#2d6a4f);"></i>Statut des commandes
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- ── Charts Row 2 ── --}}
<div class="row g-3 mb-4">

    <div class="col-lg-6">
        <div class="card chart-card shadow-sm h-100">
            <div class="card-header">
                <i class="bi bi-trophy me-2" style="color:var(--green-600,#2d6a4f);"></i>Top 5 produits vendus
            </div>
            <div class="card-body">
                <canvas id="topProductsChart" height="145"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card chart-card shadow-sm h-100">
            <div class="card-header">
                <i class="bi bi-arrow-left-right me-2" style="color:var(--green-600,#2d6a4f);"></i>Mouvements stock — 7 jours
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="145"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- ── Tables ── --}}
<div class="row g-3 mb-4">

    {{-- Commandes récentes --}}
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-cart3 me-2" style="color:var(--green-600,#2d6a4f);"></i>Commandes récentes</span>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover dash-table mb-0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Client</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_orders as $order)
                            @php
                                $badges = ['pending'=>'warning','confirmed'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                                $labels = ['pending'=>'En attente','confirmed'=>'Confirmé','delivered'=>'Livré','cancelled'=>'Annulé'];
                            @endphp
                            <tr>
                                <td><code style="font-size:.78rem;color:var(--green-600,#2d6a4f);">{{ $order->reference }}</code></td>
                                <td>{{ $order->client->name ?? '—' }}</td>
                                <td class="fw-600">{{ number_format($order->total_amount, 2) }} MAD</td>
                                <td>
                                    <span class="badge bg-{{ $badges[$order->status] ?? 'secondary' }}"
                                          style="font-size:.7rem;padding:4px 8px;border-radius:6px;">
                                        {{ $labels[$order->status] ?? $order->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox me-1"></i>Aucune commande
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Stock faible --}}
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>
                    <i class="bi bi-exclamation-triangle me-2 {{ $stats['low_stock'] > 0 ? 'text-danger' : 'text-success' }}"></i>
                    Produits stock faible
                </span>
                @if($stats['low_stock'] > 0)
                    <span class="badge bg-danger" style="font-size:.7rem;border-radius:6px;">{{ $stats['low_stock'] }}</span>
                @else
                    <span class="badge bg-success" style="font-size:.7rem;border-radius:6px;">OK</span>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover dash-table mb-0">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock</th>
                                <th>Min</th>
                                <th>Niveau</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($low_stock_products as $product)
                            @php
                                if ($product->stock_quantity == 0)          { $lvl = 'danger';  $lbl = 'Rupture'; }
                                elseif ($product->stock_quantity <= 2)      { $lvl = 'danger';  $lbl = 'Critique'; }
                                elseif ($product->stock_quantity <= 5)      { $lvl = 'warning'; $lbl = 'Faible'; }
                                else                                         { $lvl = 'info';    $lbl = 'Bas'; }
                            @endphp
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $lvl }}" style="font-size:.72rem;border-radius:6px;">
                                        {{ $product->stock_quantity }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $product->stock_min }}</td>
                                <td>
                                    <span class="badge bg-{{ $lvl }} bg-opacity-15 text-{{ $lvl }}"
                                          style="font-size:.7rem;border-radius:6px;">
                                        {{ $lbl }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-check-circle text-success me-1"></i>Stock OK
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Recent Users (admin) ── --}}
@if(auth()->user()->hasRole('admin'))
<div class="row g-3">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-people me-2" style="color:var(--green-600,#2d6a4f);"></i>Utilisateurs récemment connectés</span>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-success">Voir tous</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover dash-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Nom</th>
                                <th>Rôle</th>
                                <th>Dernière connexion</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_users as $u)
                            <tr>
                                <td>
                                    @if($u->avatar)
                                        <img src="{{ Storage::url($u->avatar) }}" class="user-avatar-sm">
                                    @else
                                        <div class="user-ph-sm">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $u->name }}</strong>
                                    @if($u->id === auth()->id())
                                        <span class="badge bg-success ms-1" style="font-size:.65rem;border-radius:5px;">Vous</span>
                                    @endif
                                </td>
                                <td>
                                    @php $colors = ['admin'=>'danger','commercial'=>'primary','stock'=>'warning','personnel'=>'secondary']; @endphp
                                    @foreach($u->roles as $role)
                                        <span class="badge bg-{{ $colors[$role->name] ?? 'secondary' }}"
                                              style="font-size:.7rem;border-radius:6px;">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>{{ $u->last_login_at->diffForHumans() }}
                                    </small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Aucune connexion enregistrée</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
/* ── Detect dark mode for charts ── */
function isDark() { return document.documentElement.getAttribute('data-theme') === 'dark'; }

function chartColors() {
    return {
        grid:    isDark() ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.06)',
        text:    isDark() ? '#6b9e7e' : '#5e7a6a',
        tooltip: isDark() ? '#111d17' : '#fff',
    };
}

const C = {
    green:  '#2d9e62',
    greenA: 'rgba(45,158,98,.15)',
    blue:   '#1976d2',
    amber:  '#f57c00',
    red:    '#e53935',
    purple: '#8e44ad',
};

const revenueLabels = @json($revenue_by_month->keys());
const revenueData   = @json($revenue_by_month->values());
const statusLabels  = @json($orders_by_status->keys());
const statusData    = @json($orders_by_status->values());
const topLabels     = @json($top_products->pluck('name'));
const topData       = @json($top_products->pluck('total_qty'));

const stockRaw  = @json($stock_movements_chart);
const stockDays = [...new Set(stockRaw.map(r => r.day))].sort();
const stockIn   = stockDays.map(d => { const r = stockRaw.find(x => x.day===d && x.type==='in');  return r ? r.total : 0; });
const stockOut  = stockDays.map(d => { const r = stockRaw.find(x => x.day===d && x.type==='out'); return r ? r.total : 0; });

/* shared defaults */
Chart.defaults.font.family = "'DM Sans', sans-serif";

function baseOptions(extra = {}) {
    const cc = chartColors();
    return {
        responsive: true,
        plugins: {
            legend: { labels: { color: cc.text, font: { size: 11 } } },
            tooltip: { backgroundColor: cc.tooltip, titleColor: isDark() ? '#d4ede0' : '#1a2e23', bodyColor: cc.text, borderColor: isDark() ? '#1e3428' : '#dce8e0', borderWidth: 1 }
        },
        scales: {
            x: { grid: { color: cc.grid }, ticks: { color: cc.text, font: { size: 11 } } },
            y: { grid: { color: cc.grid }, ticks: { color: cc.text, font: { size: 11 } } },
            ...(extra.scales || {})
        },
        ...extra
    };
}

/* Revenue */
const revenueChart = new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: revenueLabels,
        datasets: [{
            label: 'Revenus (MAD)',
            data: revenueData,
            borderColor: C.green,
            backgroundColor: C.greenA,
            borderWidth: 2.5,
            fill: true,
            tension: 0.45,
            pointBackgroundColor: C.green,
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    },
    options: baseOptions({
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.y.toLocaleString() + ' MAD' } } },
        scales: { y: { beginAtZero: true, ticks: { callback: v => v.toLocaleString() } } }
    })
});

/* Status Doughnut */
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{ data: statusData, backgroundColor: [C.amber, C.blue, C.green, C.red], borderWidth: 0, hoverOffset: 6 }]
    },
    options: {
        responsive: true,
        cutout: '68%',
        plugins: {
            legend: { position: 'bottom', labels: { color: chartColors().text, padding: 14, font: { size: 11 } } },
            tooltip: { backgroundColor: chartColors().tooltip }
        }
    }
});

/* Top Products */
new Chart(document.getElementById('topProductsChart'), {
    type: 'bar',
    data: {
        labels: topLabels,
        datasets: [{ label: 'Qté vendue', data: topData, backgroundColor: C.green, borderRadius: 7, borderSkipped: false }]
    },
    options: baseOptions({
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } },
        indexAxis: 'y',
    })
});

/* Stock movements */
new Chart(document.getElementById('stockChart'), {
    type: 'bar',
    data: {
        labels: stockDays,
        datasets: [
            { label: 'Entrées',  data: stockIn,  backgroundColor: C.green, borderRadius: 5, borderSkipped: false },
            { label: 'Sorties',  data: stockOut, backgroundColor: C.red,   borderRadius: 5, borderSkipped: false }
        ]
    },
    options: baseOptions({
        scales: { y: { beginAtZero: true }, x: {}, },
        plugins: { legend: { position: 'top' } }
    })
});

/* Re-render charts on theme toggle */
document.getElementById('darkToggle').addEventListener('click', () => {
    setTimeout(() => {
        [revenueChart].forEach(ch => {
            const cc = chartColors();
            ch.options.scales.x.grid.color = cc.grid;
            ch.options.scales.y.grid.color = cc.grid;
            ch.options.scales.x.ticks.color = cc.text;
            ch.options.scales.y.ticks.color = cc.text;
            ch.update('none');
        });
    }, 350);
});
</script>
@endpush