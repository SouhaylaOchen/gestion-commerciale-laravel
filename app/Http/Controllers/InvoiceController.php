<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('order', 'client');

        if ($request->search) {
            $query->where('number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', fn($q) =>
                      $q->where('name', 'like', '%' . $request->search . '%'));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $invoices = $query->latest()->paginate(10)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'type'     => 'required|in:invoice,delivery_note',
        ]);

        $order = Order::with('client', 'items.product')->findOrFail($request->order_id);

        $prefix = $request->type === 'invoice' ? 'FAC' : 'BL';
        $number = $prefix . '-' . date('Ymd') . '-' . str_pad(Invoice::count() + 1, 4, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'number'    => $number,
            'order_id'  => $order->id,
            'client_id' => $order->client_id,
            'amount'    => $order->total_amount,
            'type'      => $request->type,
            'status'    => 'draft',
            'issued_at' => now(),
        ]);

        return redirect()->route('invoices.show', $invoice)
                         ->with('success', 'Document créé: ' . $number);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('order.items.product', 'client');
        $orders = Order::whereDoesntHave('invoice')
                       ->where('status', '!=', 'cancelled')
                       ->with('client')
                       ->get();

        return view('invoices.show', compact('invoice', 'orders'));
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,paid',
        ]);

        $invoice->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function download(Invoice $invoice)
    {
        $invoice->load('order.items.product', 'client');

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download($invoice->number . '.pdf');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return back()->with('success', 'Document supprimé.');
    }
}