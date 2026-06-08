@extends('layouts.app')

@section('title', 'Commande ' . $order->reference)
@section('breadcrumb', 'Détail commande')

@section('content')
<div class="container-fluid">
    
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1 font-syne fw-bold">
                <i class="bi bi-cart3 me-2 text-success"></i>
                Commande <code class="text-dark">{{ $order->reference }}</code>
            </h4>
            <small class="text-muted">Créée le {{ $order->created_at->format('d/m/Y à H:i') }} par {{ $order->user->name ?? 'Système' }}</small>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="row g-4">
        {{-- كرت معلومات الطلب والحالة --}}
        <div class="col-lg-4">
            <div class="card p-4 mb-4 shadow-sm">
                <h5 class="mb-3 font-syne fw-bold" style="color: var(--g600);">
                    <i class="bi bi-info-circle me-2"></i>Détails Généraux
                </h5>
                <hr class="mt-0 opacity-10">
                
                <div class="mb-3">
                    <label class="text-muted small d-block">Statut Actuel</label>
                    <div class="mt-1">
                        @if($order->status == 'pending')
                            <span class="status-pill bg-warning-subtle text-warning py-1 px-3"><i class="bi bi-clock-history"></i> En attente</span>
                        @elseif($order->status == 'confirmed')
                            <span class="status-pill bg-primary-subtle text-primary py-1 px-3"><i class="bi bi-check-circle"></i> Confirmée</span>
                        @elseif($order->status == 'delivered')
                            <span class="status-pill bg-success-subtle text-success py-1 px-3"><i class="bi bi-truck"></i> Livrée</span>
                        @else
                            <span class="status-pill bg-danger-subtle text-danger py-1 px-3"><i class="bi bi-x-circle"></i> Annulée</span>
                        @endif
                    </div>
                </div>

                {{-- استمارة تحديث الحالة السريعة للتحكم المباشر بسير العملية ومستوى المخزون بالتزامن --}}
                <form action="{{ route('orders.status', $order) }}" method="POST" class="mt-4 p-3 rounded" style="background: var(--bg-card2); border: 1px solid var(--border);">
                    @csrf @method('PATCH')
                    <label class="form-label small fw-bold">Changer le statut :</label>
                    <div class="input-group input-group-sm">
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }} {{ $order->status == 'delivered' ? 'disabled' : '' }}>Annulée</option>
                        </select>
                        <button type="submit" class="btn btn-gradient m-0">Mettre à jour</button>
                    </div>
                </form>
            </div>

            {{-- كرت بيانات العميل المرفق بالطلب --}}
            <div class="card p-4 shadow-sm">
                <h5 class="mb-3 font-syne fw-bold" style="color: var(--g600);">
                    <i class="bi bi-person me-2"></i>Informations Client
                </h5>
                <hr class="mt-0 opacity-10">
                @if($order->client)
                    <div class="mb-2"><strong>Nom :</strong> {{ $order->client->name }}</div>
                    <div class="mb-2"><strong>Entreprise :</strong> {{ $order->client->company ?? 'Particulier' }}</div>
                    <div class="mb-2"><strong>Email :</strong> {{ $order->client->email ?? '—' }}</div>
                    <div class="mb-0"><strong>Téléphone :</strong> {{ $order->client->phone ?? '—' }}</div>
                @else
                    <p class="text-danger mb-0">Client introuvable ou supprimé</p>
                @endif
            </div>
        </div>

        {{-- قائمة المنتجات المشتراة ضمن هذا الطلب بالتفصيل والأسعار --}}
        <div class="col-lg-8">
            <div class="card overflow-hidden shadow-sm">
                <div class="p-4" style="background: var(--bg-card2); border-bottom: 1px solid var(--border);">
                    <h5 class="m-0 font-syne fw-bold" style="color: var(--g600);">
                        <i class="bi bi-list-stars me-2"></i>Articles Commandés
                    </h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Désignation du Produit</th>
                                <th>Prix Unitaire</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->product->name ?? 'Produit inconnu' }}</div>
                                    <small class="text-muted">Réf: {{ $item->product->reference ?? '—' }}</small>
                                </td>
                                <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                                <td class="text-center fw-semibold">{{ $item->quantity }}</td>
                                <td class="text-end fw-bold text-success">{{ number_format($item->total_price, 2) }} MAD</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: var(--bg-card2); border-top: 2px solid var(--border);">
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-6 py-3">Montant Total Net :</td>
                                <td class="text-end fw-extrabold text-success fs-5 py-3">{{ number_format($order->total_amount, 2) }} MAD</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection