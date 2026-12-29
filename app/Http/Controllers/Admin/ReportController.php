<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Allowed report view tabs.
     *
     * @var array<string, string>
     */
    private const REPORT_TITLES = [
        'summary' => 'Ringkasan Keuangan',
        'daily' => 'Laporan Penjualan Harian',
        'weekly' => 'Laporan Penjualan Mingguan',
        'monthly' => 'Laporan Penjualan Bulanan',
        'product' => 'Laporan Penjualan per Produk',
        'service' => 'Laporan Penjualan per Layanan',
    ];

    /**
     * Display a comprehensive, readable financial and sales report.
     */
    public function index(Request $request): View
    {
        return view('pages.admin.reports.index', $this->buildReportData($request));
    }

    /**
     * Stream an Excel-compatible UTF-8 CSV export tailored to the active report tab and filters.
     */
    public function export(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $tz = config('app.timezone', 'Asia/Jakarta');
        $reportType = $data['reportType'];
        $slugMap = [
            'daily' => 'harian',
            'weekly' => 'mingguan',
            'monthly' => 'bulanan',
            'product' => 'per-produk',
            'service' => 'per-layanan',
            'summary' => 'transaksi',
        ];
        $filename = 'laporan-'.($slugMap[$reportType] ?? 'keuangan').'-meow-'.now()->timezone($tz)->format('Ymd-His').'.csv';

        $sanitize = static function (mixed $value): string {
            $text = (string) ($value ?? '');
            if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'".$text;
            }

            return $text;
        };

        return response()->streamDownload(function () use ($data, $tz, $sanitize, $reportType): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            // UTF-8 BOM agar Microsoft Excel membaca karakter Indonesia dengan benar.
            fwrite($out, "\xEF\xBB\xBF");

            if (in_array($reportType, ['daily', 'weekly', 'monthly'], true)) {
                $colTitle = match ($reportType) {
                    'daily' => 'Tanggal',
                    'weekly' => 'Periode Minggu',
                    default => 'Bulan',
                };
                $rows = match ($reportType) {
                    'daily' => $data['dailySales'],
                    'weekly' => $data['weeklySales'],
                    default => $data['monthlySales'],
                };

                fputcsv($out, [
                    $colTitle,
                    'Transaksi Produk',
                    'Transaksi Layanan',
                    'Total Transaksi',
                    'Omzet Produk (Rp)',
                    'Omzet Layanan (Rp)',
                    'Total Omzet (Rp)',
                ]);

                foreach ($rows as $row) {
                    fputcsv($out, [
                        $sanitize($row['label']),
                        $row['order_count'],
                        $row['booking_count'],
                        $row['total_count'],
                        $row['product_revenue'],
                        $row['service_revenue'],
                        $row['total_revenue'],
                    ]);
                }
            } elseif ($reportType === 'product') {
                fputcsv($out, [
                    'No',
                    'Nama Produk',
                    'Kategori',
                    'Qty Terjual',
                    'Total Omzet (Rp)',
                    'Kontribusi (%)',
                ]);

                foreach ($data['productSales'] as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1,
                        $sanitize($row['name']),
                        $sanitize($row['category_name']),
                        $row['total_qty'],
                        $row['total_sales'],
                        $row['share_percent'],
                    ]);
                }
            } elseif ($reportType === 'service') {
                fputcsv($out, [
                    'No',
                    'Nama Paket Layanan',
                    'Jenis Layanan',
                    'Jumlah Reservasi Selesai',
                    'Biaya Antar-Jemput (Rp)',
                    'Total Omzet (Rp)',
                    'Kontribusi (%)',
                ]);

                foreach ($data['serviceSales'] as $idx => $row) {
                    fputcsv($out, [
                        $idx + 1,
                        $sanitize($row['name']),
                        $sanitize($row['type_label']),
                        $row['booking_count'],
                        $row['delivery_fee_total'],
                        $row['total_revenue'],
                        $row['share_percent'],
                    ]);
                }
            } else {
                fputcsv($out, [
                    'Tanggal',
                    'Jam (WIB)',
                    'Kode Transaksi',
                    'Sumber',
                    'Kategori',
                    'Nama Pelanggan',
                    'No HP',
                    'Rincian',
                    'Metode Kirim/Layanan',
                    'Metode Pembayaran',
                    'Status',
                    'Subtotal Bersih (Rp)',
                    'Ongkir / Antar-Jemput (Rp)',
                    'Kode Unik (Rp)',
                    'Total Akhir (Rp)',
                ]);

                foreach ($data['allTransactions'] as $tx) {
                    $dt = $tx['date']->timezone($tz);
                    fputcsv($out, [
                        $dt->format('Y-m-d'),
                        $dt->format('H:i'),
                        $sanitize($tx['code']),
                        $tx['type'] === 'order' ? 'Produk' : 'Layanan',
                        $sanitize($tx['category']),
                        $sanitize($tx['customer_name']),
                        $sanitize($tx['customer_phone']),
                        $sanitize($tx['details']),
                        $sanitize($tx['delivery_method_label']),
                        $sanitize($tx['payment_method_label']),
                        $sanitize($tx['status_label']),
                        $tx['net_amount'],
                        $tx['extra_fee'],
                        $tx['unique_code'],
                        $tx['amount'],
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Build shared report metrics, periodic summaries, per-product/service breakdowns, and ledger rows.
     *
     * @return array<string, mixed>
     */
    private function buildReportData(Request $request): array
    {
        $reportType = (string) $request->input('report', 'summary');
        if (! array_key_exists($reportType, self::REPORT_TITLES)) {
            $reportType = 'summary';
        }
        $reportTitle = self::REPORT_TITLES[$reportType];

        $period = (string) $request->input('period', 'all');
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

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                if ($start->greaterThan($end)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }
                $period = 'custom';
                $periodLabel = $start->isSameDay($end)
                    ? $start->translatedFormat('d M Y')
                    : $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y');
            } catch (\Throwable) {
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

        $orderAmount = static fn (Order $order): int => (int) ($order->final_amount > 0 ? $order->final_amount : $order->total_amount);
        $bookingAmount = static fn (Booking $booking): int => (int) ($booking->final_amount > 0 ? $booking->final_amount : $booking->total_price);

        $activeBookingStatuses = ['pending', 'confirmed', 'picked_up', 'in_progress', 'delivering'];

        // Query Scopes for Orders (eager loaded to prevent N+1)
        $orderQuery = Order::with('items.product.category');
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
        $activeOrders = $allOrders->whereIn('status', ['pending', 'processing', 'shipping']);
        $cancelledOrders = $allOrders->where('status', 'cancelled');

        $productRevenue = (int) $completedOrders->sum($orderAmount);
        $completedOrdersCount = $completedOrders->count();
        $totalOrdersCount = $allOrders->count();
        $pendingOrdersCount = $activeOrders->count();
        $cancelledOrdersCount = $cancelledOrders->count();

        // Query Scopes for Bookings
        $bookingQuery = Booking::with('servicePackage');
        if ($start && $end) {
            $bookingQuery->where(function ($q) use ($start, $end): void {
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
        $activeBookings = $allBookings->whereIn('status', $activeBookingStatuses);
        $cancelledBookings = $allBookings->where('status', 'cancelled');

        $serviceRevenue = (int) $completedBookings->sum($bookingAmount);
        $completedBookingsCount = $completedBookings->count();
        $totalBookingsCount = $allBookings->count();
        $activeBookingsCount = $activeBookings->count();
        $cancelledBookingsCount = $cancelledBookings->count();

        // Pipeline & Cancelled Omzet (konsisten memakai final_amount)
        $pipelineOrderRevenue = (int) $activeOrders->sum($orderAmount);
        $pipelineBookingRevenue = (int) $activeBookings->sum($bookingAmount);
        $potentialRevenue = $pipelineOrderRevenue + $pipelineBookingRevenue;

        $totalCancelledCount = $cancelledOrdersCount + $cancelledBookingsCount;
        $cancelledRevenue = (int) $cancelledOrders->sum($orderAmount) + (int) $cancelledBookings->sum($bookingAmount);

        // Total Combined Realized Revenue
        $totalRevenue = $productRevenue + $serviceRevenue;
        $totalCompletedCount = $completedOrdersCount + $completedBookingsCount;
        $totalAllCount = $totalOrdersCount + $totalBookingsCount;

        // Breakdown Shares (Percentages)
        $productSharePercent = $totalRevenue > 0 ? round(($productRevenue / $totalRevenue) * 100, 1) : 0;
        $serviceSharePercent = $totalRevenue > 0 ? round(($serviceRevenue / $totalRevenue) * 100, 1) : 0;
        $cancelRatePercent = $totalAllCount > 0 ? round(($totalCancelledCount / $totalAllCount) * 100, 1) : 0;

        // Service Type Breakdown (Grooming vs Dokter Hewan vs Pet Hotel)
        $groomingRevenue = 0;
        $vetRevenue = 0;
        $boardingRevenue = 0;
        $groomingCount = 0;
        $vetCount = 0;
        $boardingCount = 0;

        foreach ($completedBookings as $booking) {
            $type = $booking->servicePackage?->service_type ?? 'grooming';
            $amount = $bookingAmount($booking);
            if (in_array($type, ['boarding', 'hotel'], true)) {
                $boardingRevenue += $amount;
                $boardingCount++;
            } elseif ($type === 'vet') {
                $vetRevenue += $amount;
                $vetCount++;
            } else {
                $groomingRevenue += $amount;
                $groomingCount++;
            }
        }

        // Fee Breakdown (Omzet Bersih vs Ongkir, Antar-Jemput & Kode Unik)
        $shippingFeesTotal = (int) $completedOrders->sum(fn (Order $o): int => (int) ($o->shipping_cost ?? 0));
        $deliveryFeesTotal = (int) $completedBookings->sum(fn (Booking $b): int => (int) ($b->delivery_fee ?? 0));
        $uniqueCodesTotal = (int) $completedOrders->sum(fn (Order $o): int => (int) ($o->unique_code ?? 0))
            + (int) $completedBookings->sum(fn (Booking $b): int => (int) ($b->unique_code ?? 0));
        $netProductAndServiceRevenue = max(0, $totalRevenue - $shippingFeesTotal - $deliveryFeesTotal - $uniqueCodesTotal);

        // Payment Method Reconciliation Breakdown (Completed Transactions Only)
        $paymentBreakdown = [
            'qris' => ['label' => 'QRIS (Toko)', 'amount' => 0, 'count' => 0, 'percent' => 0.0],
            'bank_transfer' => ['label' => 'Transfer Bank', 'amount' => 0, 'count' => 0, 'percent' => 0.0],
            'cod' => ['label' => 'COD / Bayar Kasir', 'amount' => 0, 'count' => 0, 'percent' => 0.0],
        ];
        $normalizePayKey = static function (?string $method): string {
            return match ($method) {
                'qris' => 'qris',
                'bank_transfer', 'transfer' => 'bank_transfer',
                default => 'cod',
            };
        };
        foreach ($completedOrders as $order) {
            $key = $normalizePayKey($order->payment_method);
            $paymentBreakdown[$key]['amount'] += $orderAmount($order);
            $paymentBreakdown[$key]['count']++;
        }
        foreach ($completedBookings as $booking) {
            $key = $normalizePayKey($booking->payment_method);
            $paymentBreakdown[$key]['amount'] += $bookingAmount($booking);
            $paymentBreakdown[$key]['count']++;
        }
        foreach ($paymentBreakdown as $key => $row) {
            $paymentBreakdown[$key]['percent'] = $totalRevenue > 0
                ? round(($row['amount'] / $totalRevenue) * 100, 1)
                : 0.0;
        }

        // 1, 2, 3: Laporan Penjualan Harian, Mingguan, dan Bulanan
        [$dailySales, $weeklySales, $monthlySales] = $this->buildPeriodicSales(
            $completedOrders,
            $completedBookings,
            $orderAmount,
            $bookingAmount
        );

        // 4: Laporan Penjualan per Produk (Lengkap, bukan hanya Top 5)
        $productSales = [];
        if ($source !== 'service') {
            $productRows = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', 'completed')
                ->when($start && $end, fn ($q) => $q->whereBetween('orders.created_at', [$start, $end]))
                ->when($paymentMethod === 'bank_transfer', fn ($q) => $q->whereIn('orders.payment_method', ['bank_transfer', 'transfer']))
                ->when(in_array($paymentMethod, ['qris', 'cod'], true), fn ($q) => $q->where('orders.payment_method', $paymentMethod))
                ->groupBy('product_id')
                ->orderByDesc('total_sales')
                ->with('product.category')
                ->get();

            $productSalesTotal = (int) $productRows->sum('total_sales');
            foreach ($productRows as $row) {
                $sales = (int) $row->total_sales;
                $productSales[] = [
                    'name' => $row->product?->name ?? 'Produk Toko',
                    'category_name' => $row->product?->category?->name ?? '-',
                    'total_qty' => (int) $row->total_qty,
                    'total_sales' => $sales,
                    'share_percent' => $productSalesTotal > 0 ? round(($sales / $productSalesTotal) * 100, 1) : 0.0,
                ];
            }
        }
        $productSalesTotalQty = array_sum(array_column($productSales, 'total_qty'));
        $productSalesTotalAmount = array_sum(array_column($productSales, 'total_sales'));

        // 5: Laporan Penjualan per Layanan (Lengkap, bukan hanya Top 5)
        $serviceSales = [];
        if ($source !== 'product') {
            $serviceRows = Booking::selectRaw('service_package_id, COUNT(*) as booking_count, SUM(COALESCE(delivery_fee, 0)) as delivery_fee_total, SUM(COALESCE(NULLIF(final_amount, 0), total_price)) as total_revenue')
                ->where('status', 'completed')
                ->when($start && $end, function ($q) use ($start, $end): void {
                    $q->where(function ($sub) use ($start, $end): void {
                        $sub->whereBetween('booking_date', [$start->toDateString(), $end->toDateString()])
                            ->orWhereBetween('created_at', [$start, $end]);
                    });
                })
                ->when($paymentMethod === 'bank_transfer', fn ($q) => $q->whereIn('payment_method', ['bank_transfer', 'transfer']))
                ->when($paymentMethod === 'cod', fn ($q) => $q->whereIn('payment_method', ['cod', 'pay_on_site']))
                ->when($paymentMethod === 'qris', fn ($q) => $q->where('payment_method', 'qris'))
                ->groupBy('service_package_id')
                ->orderByDesc('total_revenue')
                ->with('servicePackage')
                ->get();

            $serviceSalesTotal = (int) $serviceRows->sum('total_revenue');
            foreach ($serviceRows as $row) {
                $rev = (int) $row->total_revenue;
                $typeLabel = match ($row->servicePackage?->service_type) {
                    'boarding', 'hotel' => 'Pet Hotel',
                    'vet' => 'Dokter Hewan',
                    default => 'Grooming',
                };
                $serviceSales[] = [
                    'name' => $row->servicePackage?->name ?? 'Paket Layanan',
                    'type_label' => $typeLabel,
                    'booking_count' => (int) $row->booking_count,
                    'delivery_fee_total' => (int) $row->delivery_fee_total,
                    'total_revenue' => $rev,
                    'share_percent' => $serviceSalesTotal > 0 ? round(($rev / $serviceSalesTotal) * 100, 1) : 0.0,
                ];
            }
        }
        $serviceSalesTotalCount = array_sum(array_column($serviceSales, 'booking_count'));
        $serviceSalesTotalDelivery = array_sum(array_column($serviceSales, 'delivery_fee_total'));
        $serviceSalesTotalAmount = array_sum(array_column($serviceSales, 'total_revenue'));

        // Unified Ledger Rows
        $combinedTransactions = collect();

        foreach ($allOrders as $order) {
            $amount = $orderAmount($order);
            $extraFee = (int) ($order->shipping_cost ?? 0);
            $uniqueCode = (int) ($order->unique_code ?? 0);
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
                'delivery_method_label' => $order->delivery_method === 'delivery' ? 'Kurir Antar' : 'Ambil di Toko',
                'payment_method_label' => $order->payment_method_label,
                'net_amount' => max(0, $amount - $extraFee - $uniqueCode),
                'extra_fee' => $extraFee,
                'unique_code' => $uniqueCode,
                'amount' => $amount,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'type' => 'order',
            ]);
        }

        foreach ($allBookings as $booking) {
            $amount = $bookingAmount($booking);
            $extraFee = (int) ($booking->delivery_fee ?? 0);
            $uniqueCode = (int) ($booking->unique_code ?? 0);
            $combinedTransactions->push([
                'id' => 'bkg-'.$booking->id,
                'date' => $booking->created_at,
                'code' => $booking->booking_code,
                'category' => match ($booking->servicePackage?->service_type) {
                    'boarding', 'hotel' => 'Pet Hotel',
                    'vet' => 'Dokter Hewan',
                    default => 'Grooming',
                },
                'customer_name' => $booking->customer_name,
                'customer_phone' => $booking->customer_phone,
                'details' => ($booking->servicePackage?->name ?? 'Layanan').' (Anabul: '.$booking->pet_name.')',
                'delivery_method' => $booking->service_method,
                'delivery_method_label' => $booking->service_method === 'pickup_delivery' ? 'Antar-Jemput' : 'Datang ke Toko',
                'payment_method_label' => $booking->payment_method_label,
                'net_amount' => max(0, $amount - $extraFee - $uniqueCode),
                'extra_fee' => $extraFee,
                'unique_code' => $uniqueCode,
                'amount' => $amount,
                'status' => $booking->status,
                'status_label' => $booking->status_label,
                'type' => 'booking',
            ]);
        }

        $allTransactions = $combinedTransactions->sortByDesc('date')->values();
        $recentTransactions = $allTransactions->take(25);

        return compact(
            'reportType',
            'reportTitle',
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
            'cancelledOrdersCount',
            'completedBookingsCount',
            'totalBookingsCount',
            'activeBookingsCount',
            'cancelledBookingsCount',
            'totalCancelledCount',
            'cancelledRevenue',
            'cancelRatePercent',
            'totalCompletedCount',
            'totalAllCount',
            'productSharePercent',
            'serviceSharePercent',
            'groomingRevenue',
            'groomingCount',
            'vetRevenue',
            'vetCount',
            'boardingRevenue',
            'boardingCount',
            'netProductAndServiceRevenue',
            'shippingFeesTotal',
            'deliveryFeesTotal',
            'uniqueCodesTotal',
            'paymentBreakdown',
            'dailySales',
            'weeklySales',
            'monthlySales',
            'productSales',
            'productSalesTotalQty',
            'productSalesTotalAmount',
            'serviceSales',
            'serviceSalesTotalCount',
            'serviceSalesTotalDelivery',
            'serviceSalesTotalAmount',
            'allTransactions',
            'recentTransactions'
        );
    }

    /**
     * Aggregate completed sales into daily, weekly, and monthly summaries sorted newest first.
     *
     * @param  Collection<int, Order>  $completedOrders
     * @param  Collection<int, Booking>  $completedBookings
     * @param  callable(Order): int  $orderAmount
     * @param  callable(Booking): int  $bookingAmount
     * @return array{0: array<int, array<string, mixed>>, 1: array<int, array<string, mixed>>, 2: array<int, array<string, mixed>>}
     */
    private function buildPeriodicSales(
        Collection $completedOrders,
        Collection $completedBookings,
        callable $orderAmount,
        callable $bookingAmount
    ): array {
        $tz = config('app.timezone', 'Asia/Jakarta');
        $daily = [];
        $weekly = [];
        $monthly = [];

        $accumulate = static function (array &$bucket, string $key, string $label, string $kind, int $amount): void {
            if (! isset($bucket[$key])) {
                $bucket[$key] = [
                    'key' => $key,
                    'label' => $label,
                    'order_count' => 0,
                    'booking_count' => 0,
                    'total_count' => 0,
                    'product_revenue' => 0,
                    'service_revenue' => 0,
                    'total_revenue' => 0,
                ];
            }
            if ($kind === 'order') {
                $bucket[$key]['order_count']++;
                $bucket[$key]['product_revenue'] += $amount;
            } else {
                $bucket[$key]['booking_count']++;
                $bucket[$key]['service_revenue'] += $amount;
            }
            $bucket[$key]['total_count']++;
            $bucket[$key]['total_revenue'] += $amount;
        };

        $ingest = static function (Carbon $dt, string $kind, int $amount) use (&$daily, &$weekly, &$monthly, $accumulate): void {
            $dayKey = $dt->format('Y-m-d');
            $dayLabel = $dt->copy()->locale('id')->translatedFormat('l, d M Y');
            $accumulate($daily, $dayKey, $dayLabel, $kind, $amount);

            $weekStart = $dt->copy()->startOfWeek();
            $weekEnd = $dt->copy()->endOfWeek();
            $weekKey = $weekStart->format('o-W');
            $weekLabel = 'Minggu '.$weekStart->format('W').' ('.$weekStart->copy()->locale('id')->translatedFormat('d M').' – '.$weekEnd->copy()->locale('id')->translatedFormat('d M Y').')';
            $accumulate($weekly, $weekKey, $weekLabel, $kind, $amount);

            $monthKey = $dt->format('Y-m');
            $monthLabel = $dt->copy()->locale('id')->translatedFormat('F Y');
            $accumulate($monthly, $monthKey, $monthLabel, $kind, $amount);
        };

        foreach ($completedOrders as $order) {
            $dt = ($order->created_at ?? now())->copy()->timezone($tz);
            $ingest($dt, 'order', $orderAmount($order));
        }

        foreach ($completedBookings as $booking) {
            $dt = ($booking->created_at ?? Carbon::parse($booking->booking_date, $tz))->copy()->timezone($tz);
            $ingest($dt, 'booking', $bookingAmount($booking));
        }

        krsort($daily);
        krsort($weekly);
        krsort($monthly);

        return [array_values($daily), array_values($weekly), array_values($monthly)];
    }
}
