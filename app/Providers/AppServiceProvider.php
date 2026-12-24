<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));

        Setting::syncToConfig();

        if (request()->isSecure() || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('*', function (ViewInstance $view): void {
            $cart = session('cart', []);
            $cartCount = is_array($cart)
                ? collect($cart)->sum(fn (mixed $item): int => is_array($item) ? (int) ($item['qty'] ?? $item['quantity'] ?? 1) : 1)
                : 0;

            $view->with('cartCount', $cartCount);
        });

        // View Composer notifikasi dinamis khusus layout Admin (tidak dijalankan di halaman publik)
        View::composer('layouts.admin', function (ViewInstance $view): void {
            $isStaff = Auth::check() && Auth::user()->isStaff();

            $pendingVerificationOrdersCount = $isStaff
                ? 0
                : Order::where('status', '!=', 'cancelled')
                    ->where('payment_status', 'pending_verification')
                    ->count();

            $pendingConfirmOrdersCount = Order::where('status', 'pending')
                ->whereNotIn('payment_status', ['pending_verification', 'paid'])
                ->count();

            $attentionOrdersCount = $pendingVerificationOrdersCount + $pendingConfirmOrdersCount;
            $pendingBookingsCount = Booking::where('status', 'pending')->count();
            $lowStockThreshold = max(1, (int) store_setting('low_stock_threshold', 5));
            $lowStockProductsCount = $isStaff
                ? 0
                : Product::where('is_active', true)
                    ->where('stock', '<', $lowStockThreshold)
                    ->count();

            $notifications = collect();

            if ($pendingVerificationOrdersCount > 0) {
                $notifications->push([
                    'type' => 'order_verification',
                    'icon' => 'credit-card',
                    'icon_class' => 'bg-amber-50 text-amber-700',
                    'title' => 'Verifikasi Pembayaran Produk',
                    'subtitle' => "{$pendingVerificationOrdersCount} pesanan menunggu verifikasi bukti pembayaran.",
                    'target_label' => 'Buka Transaksi Produk →',
                    'count' => $pendingVerificationOrdersCount,
                    'url' => route('admin.orders.index', ['payment_status' => 'pending_verification']),
                ]);
            }

            if ($pendingConfirmOrdersCount > 0) {
                $notifications->push([
                    'type' => 'order_pending',
                    'icon' => 'shopping-bag',
                    'icon_class' => 'bg-orange-50 text-[#D95D28]',
                    'title' => 'Pesanan Produk Menunggu Konfirmasi',
                    'subtitle' => "{$pendingConfirmOrdersCount} pesanan baru perlu segera ditindaklanjuti.",
                    'target_label' => 'Buka Transaksi Produk →',
                    'count' => $pendingConfirmOrdersCount,
                    'url' => route('admin.orders.index', ['status' => 'pending']),
                ]);
            }

            if ($pendingBookingsCount > 0) {
                $notifications->push([
                    'type' => 'booking_pending',
                    'icon' => 'calendar-check',
                    'icon_class' => 'bg-sky-50 text-sky-700',
                    'title' => 'Reservasi Layanan Menunggu Konfirmasi',
                    'subtitle' => "{$pendingBookingsCount} reservasi grooming, dokter, atau hotel perlu konfirmasi.",
                    'target_label' => 'Buka Transaksi Layanan →',
                    'count' => $pendingBookingsCount,
                    'url' => route('admin.bookings.index', ['status' => 'pending']),
                ]);
            }

            if ($lowStockProductsCount > 0) {
                $notifications->push([
                    'type' => 'low_stock',
                    'icon' => 'package',
                    'icon_class' => 'bg-rose-50 text-rose-700',
                    'title' => 'Stok Produk Menipis',
                    'subtitle' => "{$lowStockProductsCount} produk aktif memiliki stok kurang dari {$lowStockThreshold} pcs.",
                    'target_label' => 'Buka Katalog Produk →',
                    'count' => $lowStockProductsCount,
                    'url' => route('admin.products.index'),
                ]);
            }

            $totalCount = $attentionOrdersCount + $pendingBookingsCount + $lowStockProductsCount;

            $view->with([
                'adminNotifications' => $notifications,
                'adminNotificationCount' => $totalCount,
                'adminAttentionOrdersCount' => $attentionOrdersCount,
                'adminPendingBookingsCount' => $pendingBookingsCount,
                'adminLowStockCount' => $lowStockProductsCount,
            ]);
        });
    }
}
