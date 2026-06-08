<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'       => Product::count(),
            'clients'        => Client::count(),
            'orders'         => Order::count(),
            'invoices'       => Invoice::count(),
            'users'          => User::count(),
            'low_stock'      => Product::whereColumn('stock_quantity', '<=', 'stock_min')->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'revenue'        => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        $recent_orders = Order::with('client')->latest()->take(5)->get();

        $low_stock_products = Product::with('category')
            ->whereColumn('stock_quantity', '<=', 'stock_min')
            ->take(5)->get();

        $recent_movements = StockMovement::with('product', 'user')->latest()->take(5)->get();

        // المستخدمين المتصلين مؤخراً
        $recent_users = User::whereNotNull('last_login_at')
            ->orderByDesc('last_login_at')
            ->take(5)
            ->get();

        // Chart 1
        $orders_by_status = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // Chart 2
        $revenue_by_month = Order::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Chart 3
        $top_products = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Chart 4
        $stock_movements_chart = StockMovement::select(
                DB::raw('DATE(created_at) as day'),
                'type',
                DB::raw('SUM(quantity) as total')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('day', 'type')
            ->orderBy('day')
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'recent_orders',
            'low_stock_products',
            'recent_movements',
            'recent_users',
            'orders_by_status',
            'revenue_by_month',
            'top_products',
            'stock_movements_chart'
        ));
    }
}