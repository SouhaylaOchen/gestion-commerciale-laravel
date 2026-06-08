<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\StockMovement;
use App\Exports\OrdersExport;
use App\Exports\ProductsExport;
use App\Exports\ClientsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue'  => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'total_orders'   => Order::count(),
            'delivered'      => Order::where('status', 'delivered')->count(),
            'pending'        => Order::where('status', 'pending')->count(),
            'cancelled'      => Order::where('status', 'cancelled')->count(),
            'total_products' => Product::count(),
            'low_stock'      => Product::whereColumn('stock_quantity', '<=', 'stock_min')->count(),
            'total_clients'  => Client::count(),
            'total_invoices' => Invoice::count(),
            'paid_invoices'  => Invoice::where('status', 'paid')->count(),
        ];

        $top_products = Product::withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->take(5)
            ->get();

        $top_clients = Client::withCount('orders')
            ->orderByDesc('orders_count')
            ->take(5)
            ->get();

        $recent_orders = Order::with('client')
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'stats', 'top_products', 'top_clients', 'recent_orders'
        ));
    }

    // ===== PDF Exports =====

    public function exportOrders()
    {
        $orders = Order::with('client', 'user', 'items.product')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('reports.pdf_orders', compact('orders'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('rapport-commandes-' . date('Y-m-d') . '.pdf');
    }

    public function exportStock()
    {
        $products = Product::with('category')->get();

        $pdf = Pdf::loadView('reports.pdf_stock', compact('products'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('rapport-stock-' . date('Y-m-d') . '.pdf');
    }

    // ===== Excel Exports =====

    public function exportOrdersExcel()
    {
        return Excel::download(
            new OrdersExport,
            'commandes-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportProductsExcel()
    {
        return Excel::download(
            new ProductsExport,
            'produits-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportClientsExcel()
    {
        return Excel::download(
            new ClientsExport,
            'clients-' . date('Y-m-d') . '.xlsx'
        );
    }
}