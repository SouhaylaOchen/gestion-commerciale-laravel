@extends('layouts.app')

@section('title', 'Nouvelle commande')
@section('breadcrumb', 'Nouvelle commande')

@push('styles')
<style>
    .product-row {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        transition: all 0.2s ease;
    }
    
    .product-row:hover {
        border-color: var(--g500);
        box-shadow: 0 2px 8px var(--glow);
    }
    
    .total-bubble {
        background: linear-gradient(135deg, var(--g600), var(--g400));
        border-radius: 20px;
        padding: 1.25rem;
        text-align: center;
        color: white;
        box-shadow: 0 4px 12px rgba(45,106,79,.25);
    }
    
    .total-bubble .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        opacity: 0.85;
    }
    
    .total-bubble .amount {
        font-family: 'Syne', sans-serif;
        font-weight: 800;
        font-size: 1.6rem;
        line-height: 1.2;
        margin-top: 0.25rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    
    {{-- عرض رسائل الأخطاء إن وجدت --}}
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
        @csrf
        
        {{-- هنا الحقل المخفي المسؤول عن تجميع المنتجات وإرسالها للمتحكم باسم items ليتوافق مع الـ validation --}}
        <input type="hidden" name="items" id="itemsInput" value="[]">

        <div class="row g-4">
            {{-- الجانب الأيسر: اختيار العميل والمنتجات --}}
            <div class="col-lg-8">
                {{-- بطاقة العميل --}}
                <div class="card p-4 mb-4">
                    <h5 class="mb-3 font-syne fw-bold" style="color: var(--g600);">
                        <i class="bi bi-person me-2"></i>Informations du client
                    </h5>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Sélectionner un client <span class="text-danger">*</span></label>
                            <select name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Choisir un client...</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }} ({{ $client->company ?? 'Particulier' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- بطاقة المنتجات المضافة للطلب --}}
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="m-0 font-syne fw-bold" style="color: var(--g600);">
                            <i class="bi bi-box-seam me-2"></i>Articles de la commande
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-gradient" onclick="addProductRow()">
                            <i class="bi bi-plus-lg me-1"></i>Ajouter un produit
                        </button>
                    </div>

                    {{-- حاوية صفوف المنتجات الديناميكية --}}
                    <div id="productsContainer">
                        {{-- سيتم ملؤها بواسطة JavaScript --}}
                    </div>
                </div>
            </div>

            {{-- الجانب الأيمن: ملخص الحسابات وزر الإرسال الحاسم --}}
            <div class="col-lg-4">
                <div class="card p-4 sticky-top" style="top: 80px; z-index: 10;">
                    <h5 class="mb-4 font-syne fw-bold" style="color: var(--g600);">
                        <i class="bi bi-receipt me-2"></i>Résumé de la commande
                    </h5>

                    <div class="total-bubble mb-4">
                        <div class="label">Montant Total Général</div>
                        <div class="amount"><span id="grandTotal">0.00</span> <span class="fs-6 fw-normal">MAD</span></div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn-gradient justify-content-center py-2.5">
                            <i class="bi bi-check-lg fs-5"></i> Enregistrer la commande
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-back justify-content-center">
                            Annuler
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let rowCounter = 0;
    
    // قائمة المنتجات المتاحة الممررة من السيرفر بصيغة JSON لاستخدامها في الواجهة
    const availableProducts = @json($products);

    // تفعيل أول سطر منتج بشكل تلقائي عند تحميل الصفحة لتسهيل الإدخال
    document.addEventListener('DOMContentLoaded', function() {
        addProductRow();
    });

    function addProductRow() {
        rowCounter++;
        const id = 'row_' + rowCounter;
        
        let options = '<option value="" selected disabled>Choisir un produit...</option>';
        availableProducts.forEach(p => {
            const catName = p.category ? p.category.name : 'Général';
            options += `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock_quantity}">
                [${catName}] ${p.name} (Stock: ${p.stock_quantity})
            </option>`;
        });

        const html = `
            <div class="product-row" id="${id}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6 col-12">
                        <label class="form-label small text-muted mb-1">Produit</label>
                        <select class="form-select product-select" onchange="onProductChange('${id}')" required>
                            ${options}
                        </select>
                    </div>
                    <div class="col-md-2 col-4">
                        <label class="form-label small text-muted mb-1">Prix Unitaire</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control product-price-view" readonly value="0.00">
                        </div>
                    </div>
                    <div class="col-md-2 col-5">
                        <label class="form-label small text-muted mb-1">Quantité</label>
                        <input type="number" class="form-control form-control-sm product-qty" min="1" value="1" disabled oninput="updateTotal()" required>
                    </div>
                    <div class="col-md-2 col-3 text-end pt-3">
                        <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeProductRow('${id}')">
                            <i class="bi bi-trash fs-5"></i>
                        </button>
                    </div>
                </div>
                <div class="row mt-1">
                    <div class="col-12 text-end">
                        <small class="text-muted">Sous-total: <span class="fw-bold text-success line-total">0.00</span> MAD</small>
                    </div>
                </div>
            </div>
        `;
        
        const container = document.getElementById('productsContainer');
        // إزالة رسالة "لا توجد عناصر" إن وجدت قبل إدراج الصف الجديد
        if(container.querySelector('.text-center.py-4')) {
            container.innerHTML = '';
        }
        
        container.insertAdjacentHTML('beforeend', html);
        updateTotal();
    }

    function removeProductRow(id) {
        const row = document.getElementById(id);
        if (row) {
            row.remove();
            updateTotal();
        }
        
        // إذا قام بحذف جميع الصفوف نعرض رسالة تنبيهية
        const container = document.getElementById('productsContainer');
        if (container.children.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 opacity-50">
                    <i class="bi bi-cart-x fs-2"></i>
                    <p class="mt-2 mb-0">Aucun article ajouté</p>
                    <small>Cliquez sur "Ajouter un produit"</small>
                </div>
            `;
        }
    }

    function onProductChange(rowId) {
        const row = document.getElementById(rowId);
        if (!row) return;

        const select = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.product-qty');
        const priceView = row.querySelector('.product-price-view');
        
        if (select && select.value) {
            const selectedOption = select.options[select.selectedIndex];
            const price = parseFloat(selectedOption.getAttribute('data-price') || 0);
            const stock = parseInt(selectedOption.getAttribute('data-stock') || 0);
            
            priceView.value = price.toFixed(2);
            qtyInput.removeAttribute('disabled');
            qtyInput.setAttribute('max', stock);
            qtyInput.value = 1;
        } else {
            priceView.value = "0.00";
            qtyInput.setAttribute('disabled', 'true');
            qtyInput.value = 0;
        }
        
        updateTotal();
    }

    function updateTotal() {
        let grandTotal = 0;
        const items = [];
        
        document.querySelectorAll('.product-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.product-qty');
            const lineTotalSpan = row.querySelector('.line-total');
            
            if (select && select.value && qtyInput && !qtyInput.hasAttribute('disabled')) {
                const productId = select.value;
                const selectedOption = select.options[select.selectedIndex];
                const price = parseFloat(selectedOption.getAttribute('data-price') || 0);
                let qty = parseInt(qtyInput.value) || 0;
                
                // التأكد من عدم تخطي المخزن الفعلي في الواجهة
                const maxStock = parseInt(qtyInput.getAttribute('max') || 0);
                if (qty > maxStock) {
                    qty = maxStock;
                    qtyInput.value = maxStock;
                    alert("La quantité demandée dépasse le stock disponible !");
                }
                
                const lineTotal = price * qty;
                grandTotal += lineTotal;
                
                if (lineTotalSpan) {
                    lineTotalSpan.textContent = lineTotal.toFixed(2);
                }
                
                items.push({ product_id: parseInt(productId), quantity: qty });
            }
        });
        
        const totalElement = document.getElementById('grandTotal');
        if (totalElement) {
            totalElement.textContent = grandTotal.toFixed(2);
        }
        
        // التحديث الفوري والديناميكي للحقل المخفي المطلوب من الـ Controller
        document.getElementById('itemsInput').value = JSON.stringify(items);
    }
</script>
@endpush