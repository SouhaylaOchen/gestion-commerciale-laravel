<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Http\Controllers\NotificationController;
use App\Observers\ProductObserver;
use App\Observers\OrderObserver;
use App\Observers\ClientObserver;
use App\Observers\UserObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Observers
        \App\Models\Product::observe(ProductObserver::class);
        \App\Models\Order::observe(OrderObserver::class);
        \App\Models\Client::observe(ClientObserver::class);
        \App\Models\User::observe(UserObserver::class);

        // View Composer — Notifications globales & Messages Badges
        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $notifications = [];

                // 1. حساب عدد الرسائل غير المقروءة لتمريرها للعداد الجديد
                $view->with('unread_messages_count', NotificationController::getUnreadMessagesCount());

                // 2. إشعارات النظام التقليدية (المخزون المنخفض)
                $low_stock = Product::whereColumn('stock_quantity', '<=', 'stock_min')
                    ->take(5)->get();

                foreach ($low_stock as $product) {
                    $level = $product->stock_quantity == 0 ? 'danger' : 'warning';
                    $notifications[] = [
                        'type'    => $level,
                        'icon'    => 'bi-exclamation-triangle',
                        'title'   => 'Stock faible',
                        'message' => $product->name . ' — ' . $product->stock_quantity . ' restant(s)',
                        'url'     => route('products.index'),
                    ];
                }

                // 3. الطلبات المعلقة
                $pending = Order::where('status', 'pending')
                    ->with('client')->latest()->take(3)->get();

                foreach ($pending as $order) {
                    $notifications[] = [
                        'type'    => 'primary',
                        'icon'    => 'bi-cart3',
                        'title'   => 'Commande en attente',
                        'message' => $order->reference . ' — ' . ($order->client->name ?? ''),
                        'url'     => route('orders.index'),
                    ];
                }

                $view->with('notifications', $notifications);
                $view->with('notif_count', count($notifications));
            }
        });
    }
}