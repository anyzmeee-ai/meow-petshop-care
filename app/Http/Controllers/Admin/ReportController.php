<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display a comprehensive financial and operational report.
     */
    public function index(Request $request): View
    {
        $period = $request->input('period', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $source = in_array((string) $request->input('source', 'all'), ['all', 'product', 'service'], true)
            ? (string) $request->input('source', 'all')
            : 'all';
        $paymentMethod = in_array((string) $request->input('payment_method', 'all'), ['all', 'qris', 'bank_transfer', 'cod'], true)
            ? (string) $request->input('payment_method', 'all')
            : 'all';

        $start = null;
        $end = null;
        $periodLabel = 'Semua Periode';

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $period = 'custom';
                $periodLabel = $start->isSameDay($end)
                    ? $start->translatedFormat('d M Y')
                    : $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y');
            } catch (\Throwable) {
                // Tanggal tidak valid: tampilkan semua periode, jangan 500.
                $start = null;
                $end = null;
                $period = 'all';
                $periodLabel = 'Semua Waktu Operasional';
            }
        } elseif ($period === 'today') {
            $start = Carbon::today()->startOfDay();
            $end = Carbon::today()->endOfDay();
            $periodLabel = 'Hari Ini ('.Carbon::today()->translatedFormat('d F Y').')';
        } elseif ($period === 'this_week') {
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
            $periodLabel = 'Minggu Ini ('.$start->translatedFormat('d M').' - '.$end->translatedFormat('d M Y').')';
        } elseif ($period === 'this_month') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
            $periodLabel = 'Bulan Ini ('.Carbon::now()->translatedFormat('F Y').')';
        } elseif ($period === 'this_year') {
            $start = Carbon::now()->startOfYear();
            $end = Carbon::now()->endOfYear();
            $periodLabel = 'Tahun Ini ('.Carbon::now()->year.')';
        } else {
            $period = 'all';
            $periodLabel = 'Semua Waktu Operasional';
        }

        // Query Scopes for Orders
        $orderQuery = Order::query();
        if ($start && $end) {
            $orderQuery->whereBetween('created_at', [$start, $end]);
        }
        if ($paymentMethod === 'bank_transfer') {
            $orderQuery->whereIn('payment_method', ['bank_transfer', 'transfer']);
        } elseif (in_array($paymentMethod, ['qris', 'cod'], true)) {
            $orderQuery->where('payment_method', $paymentMethod);
        }

        $allOrders = $source === 'service' ? collect() : (clone $orderQuery)->latest()->get();
        $completedOrders = $allOrders->where('status', 'completed');
        $productRevenue = (int) $completedOrders->sum(fn (Order $order): int => (int) ($order->final_amount ?: $order->total_amount));
        $completedOrdersCount = $completedOrders->count();
        $totalOrdersCount = $allOrders->count();
        $pendingOrdersCount = $allOrders->whereIn('status', ['pending', 'processing', 'shipping'])->count();

        // Query Scopes for Bookings
        $bookingQuery = Booking::with('servicePackage');
        if ($start && $end) {
            $bookingQuery->where(function ($q) use ($start, $end) {
                $q->whereBetween('booking_date', [$start->toDateString(), $end->toDateString()])
                    ->orWhereBetween('created_at', [$start, $end]);
            });
        }
        if ($paymentMethod === 'bank_transfer') {
            $bookingQuery->whereIn('payment_method', ['bank_transfer', 'transfer']);
        } elseif ($paymentMethod === 'cod') {
            $bookingQuery->whereIn('payment_method', ['cod', 'pay_on_site']);
        } elseif ($paymentMethod === 'qris') {
            $bookingQuery->where('payment_method', 'qris');
        }

        $allBookings = $source === 'product' ? collect() : (clone $bookingQuery)->latest()->get();
        $completedBookings = $allBookings->where('status', 'completed');

        // If there are few completed in demo, include confirmed/in_progress for potential if completed is 0,
        // but report completed revenue strictly as realized revenue
        $serviceRevenue = (int) $completedBookings->sum(fn (Booking $booking): int => (int) ($booking->final_amount ?: $booking->total_price));
        $completedBookingsCount = $completedBookings->count();
        $totalBookingsCount = $allBookings->count();
        $activeBookingsCount = $allBookings->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();

        // Pipeline Omzet (Pending/Confirmed orders and bookings)
        $pipelineOrderRevenue = (int) $allOrders->whereIn('status', ['pending', 'processing', 'shipping'])->sum('total_amount');
        $pipelineBookingRevenue = (int) $allBookings->whereIn('status', ['pending', 'confirmed', 'in_progress'])->sum('total_price');
        $potentialRevenue = $pipelineOrderRevenue + $pipelineBookingRevenue;

        // Total Combined Realized Revenue
        $totalRevenue = $productRevenue + $serviceRevenue;
        $totalCompletedCount = $completedOrdersCount + $completedBookingsCount;

        // Breakdown Shares (Percentages)
        $productSharePercent = $totalRevenue > 0 ? round(($productRevenue / $totalRevenue) * 100, 1) : 0;
        $serviceSharePercent = $totalRevenue > 0 ? round(($serviceRevenue / $totalRevenue) * 100, 1) : 0;

        // Service Type Breakdown (Grooming vs Boarding)
        $groomingRevenue = 0;
        $boardingRevenue = 0;
        foreach ($completedBookings as $b) {
            $type = $b->servicePackage?->service_type ?? 'grooming';
            $amount = (int) ($b->final_amount ?: $b->total_price);
            if ($type === 'boarding') {
                $boardingRevenue += $amount;
            } else {
                $groomingRevenue += $amount;
            }
        }

        // Top Selling Products (Aggregated from OrderItems)
        if ($source === 'service') {
            $topProducts = collect();
        } else {
            $topProductsQuery = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', 'completed');

            if ($start && $end) {
                $topProductsQuery->whereBetween('orders.created_at', [$start, $end]);
            }
            if ($paymentMethod === 'bank_transfer') {
                $topProductsQuery->whereIn('orders.payment_method', ['bank_transfer', 'transfer']);
            } elseif (in_array($paymentMethod, ['qris', 'cod'], true)) {
                $topProductsQuery->where('orders.payment_method', $paymentMethod);
            }

            $topProducts = $topProductsQuery->groupBy('product_id')
                ->orderByDesc('total_sales')
                ->take(5)
                ->with('product')
                ->get();
        }

        // Top Service Packages
        if ($source === 'product') {
            $topServices = collect();
        } else {
            $topServicesQuery = Booking::selectRaw('service_package_id, COUNT(*) as booking_count, SUM(COALESCE(NULLIF(final_amount, 0), total_price)) as total_revenue')
                ->where('status', 'completed');

            if ($start && $end) {
                $topServicesQuery->whereBetween('created_at', [$start, $end]);
            }
            if ($paymentMethod === 'bank_transfer') {
                $topServicesQuery->whereIn('payment_method', ['bank_transfer', 'transfer']);
            } elseif ($paymentMethod === 'cod') {
                $topServicesQuery->whereIn('payment_method', ['cod', 'pay_on_site']);
            } elseif ($paymentMethod === 'qris') {
                $topServicesQuery->where('payment_method', 'qris');
            }

            $topServices = $topServicesQuery->groupBy('service_package_id')
                ->orderByDesc('total_revenue')
                ->take(5)
                ->with('servicePackage')
                ->get();
        }

        // Unified Recent Transactions List
        $combinedTransactions = collect();

        foreach ($allOrders->take(20) as $order) {
            $combinedTransactions->push([
                'id' => 'ord-'.$order->id,
                'date' => $order->created_at,
                'code' => $order->order_code,
                'category' => 'Produk',
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'details' => $order->items->count() > 0
                    ? $order->items->pluck('product.name')->filter()->join(', ')
                    : 'Pesanan Produk Pet Shop',
                'delivery_method' => $order->delivery_method,
                'amount' => $order->total_amount,
                'status' => $order->status,
                'type' => 'order',
            ]);
        }

        foreach ($allBookings->take(20) as $booking) {
            $combinedTransactions->push([
                'id' => 'bkg-'.$booking->id,
                'date' => $booking->created_at,
                'code' => $booking->booking_code,
                'category' => match ($booking->servicePackage?->service_type) {
                    'boarding' => 'Pet Hotel',
                    'vet' => 'Dokter Hewan',
                    default => 'Grooming',
                },
                'customer_name' => $booking->customer_name,
                'customer_phone' => $booking->customer_phone,
                'details' => ($booking->servicePackage?->name ?? 'Layanan').' (Anabul: '.$booking->pet_name.')',
                'delivery_method' => $booking->service_method,
                'amount' => $booking->total_price,
                'status' => $booking->status,
                'type' => 'booking',
            ]);
        }

        $recentTransactions = $combinedTransactions->sortByDesc('date')->values()->take(25);

        return view('pages.admin.reports.index', compact(
            'period',
            'periodLabel',
            'startDate',
            'endDate',
            'source',
            'paymentMethod',
            'totalRevenue',
            'productRevenue',
            'serviceRevenue',
            'potentialRevenue',
            'completedOrdersCount',
            'totalOrdersCount',
            'pendingOrdersCount',
            'completedBookingsCount',
            'totalBookingsCount',
            'activeBookingsCount',
            'totalCompletedCount',
            'productSharePercent',
            'serviceSharePercent',
            'groomingRevenue',
            'boardingRevenue',
            'topProducts',
            'topServices',
            'recentTransactions'
        ));
    }
}
