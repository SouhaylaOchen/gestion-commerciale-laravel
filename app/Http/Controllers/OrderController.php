<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Client;
use App\Models\Product;
use App\Models\StockMovement;
use App\Helpers\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('client', 'user');

        if ($request->search) {
            $query->where('reference', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', fn($q) =>
                      $q->where('name', 'like', '%' . $request->search . '%'));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders   = $query->latest()->paginate(10)->withQueryString();
        $clients  = Client::where('status', 'active')->get();
        $products = Product::where('status', 'active')->get();

        return view('orders.index', compact('orders', 'clients', 'products'));
    }

    public function create()
    {
        $clients  = Client::where('status', 'active')->get();
        $products = Product::with('category')
                           ->where('status', 'active')->get();
        return view('orders.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        // التحقق من البيانات المطلوبة مع استقبال مصفوفة المنتجات كـ JSON string
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items'     => 'required|string', 
        ]);

        // فك تشفير البيانات القادمة من الواجهة
        $items = json_decode($request->items, true);

        if (empty($items)) {
            return back()->withInput()->with('error', 'Veuillez ajouter au moins un produit à la commande.');
        }

        try {
            DB::beginTransaction();

            // إنشاء مرجع فريد وتلقائي للطلب
            $reference = 'CMD-' . strtoupper(Str::random(8));

            // إنشاء الطلب الأساسي بمبلغ مبدئي 0
            $order = Order::create([
                'reference'    => $reference,
                'client_id'   => $request->client_id,
                'user_id'     => auth()->id(),
                'total_amount'=> 0,
                'status'      => 'pending',
            ]);

            $totalAmount = 0;

            // المرور على المنتجات المضافة وحفظها داخل جدول العناصر التابع للطلب
            foreach ($items as $item) {
                if (empty($item['product_id']) || empty($item['quantity'])) {
                    continue;
                }

                $product = Product::find($item['product_id']);
                
                if (!$product) {
                    continue;
                }

                // التحقق من أن الكمية المطلوبة متوفرة بالمخزن
                if ($product->stock_quantity < $item['quantity']) {
                    DB::rollBack();
                    return back()->withInput()->with('error', "Stock insuffisant pour le produit: {$product->name} (Disponible: {$product->stock_quantity})");
                }

                $unitPrice = $product->price; 
                $lineTotal = $unitPrice * $item['quantity'];
                $totalAmount += $lineTotal;

                // إنشاء عنصر الطلب
                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $unitPrice,
                    'total_price' => $lineTotal,
                ]);

                // الخصم من المخزن
                $product->decrement('stock_quantity', $item['quantity']);

                // تسجيل حركة المخزن المغادرة
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'type'       => 'out',
                    'quantity'   => $item['quantity'],
                    'reason'     => 'Vente - Commande ' . $reference,
                ]);
            }

            // تحديث المبلغ الإجمالي النهائي للطلب بعد حساب كافة الأسطر
            $order->update(['total_amount' => $totalAmount]);

            // تسجيل العملية في نظام الرقابة والتدقيق
            Audit::log('CREATE', 'Order', $order->id, 'Commande créée: ' . $reference . ' pour ' . $totalAmount . ' MAD');

            DB::commit();

            return redirect()->route('orders.index')->with('success', 'Commande créée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load('client', 'user', 'items.product');
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,delivered,cancelled'
        ]);

        if ($order->status === $request->status) {
            return back();
        }

        // إذا تم إلغاء الطلب، نقوم بإعادة الكميات المحجوزة إلى المخزن
        if ($request->status === 'cancelled' && $order->status !== 'cancelled') {
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);

                StockMovement::create([
                    'product_id' => $item->product_id,
                    'user_id'    => auth()->id(),
                    'type'       => 'in',
                    'quantity'   => $item->quantity,
                    'reason'     => 'Annulation commande ' . $order->reference,
                ]);
            }
        }

        $order->update(['status' => $request->status]);

        Audit::log('UPDATE', 'Order', $order->id,
            'Statut changé: ' . $order->getOriginal('status') . ' → ' . $request->status);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Order $order)
    {
        if (in_array($order->status, ['delivered', 'confirmed'])) {
            return back()->with('error',
                'Impossible de supprimer une commande confirmée ou livrée.');
        }

        if ($order->status !== 'cancelled') {
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);

                StockMovement::create([
                    'product_id' => $item->product_id,
                    'user_id'    => auth()->id(),
                    'type'       => 'in',
                    'quantity'   => $item->quantity,
                    'reason'     => 'Suppression commande ' . $order->reference,
                ]);
            }
        }

        Audit::log('DELETE', 'Order', $order->id,
            'Commande supprimée: ' . $order->reference);

        $order->items()->delete();
        $order->delete();

        return back()->with('success', 'Commande supprimée et stock restauré.');
    }
}