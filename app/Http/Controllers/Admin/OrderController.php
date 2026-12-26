<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request): View
    {
        $query = Order::with('items.product');

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $allowedStatuses = ['pending', 'processing', 'shipping', 'completed', 'cancelled'];
        if (in_array($status = (string) $request->input('status', ''), $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $allowedPaymentStatuses = ['unpaid', 'pending_verification', 'paid', 'rejected'];
        if (in_array($paymentStatus = (string) $request->input('payment_status', ''), $allowedPaymentStatuses, true)) {
            $query->where('payment_status', $paymentStatus);
        }

        $allowedDeliveries = ['pickup', 'delivery'];
        if (in_array($delivery = (string) $request->input('delivery_method', ''), $allowedDeliveries, true)) {
            $query->where('delivery_method', $delivery);
        }

        $paymentMethod = (string) $request->input('payment_method', '');
        if ($paymentMethod === 'bank_transfer') {
            $query->whereIn('payment_method', ['bank_transfer', 'transfer']);
        } elseif (in_array($paymentMethod, ['qris', 'cod'], true)) {
            $query->where('payment_method', $paymentMethod);
        }

        $dateFrom = (string) $request->input('date_from', '');
        if ($dateFrom !== '' && strtotime($dateFrom) !== false && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        $dateTo = (string) $request->input('date_to', '');
        if ($dateTo !== '' && strtotime($dateTo) !== false && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            'total_desc' => $query->orderByRaw('CASE WHEN final_amount > 0 THEN final_amount ELSE total_amount END DESC')->orderByDesc('id'),
            'total_asc' => $query->orderByRaw('CASE WHEN final_amount > 0 THEN final_amount ELSE total_amount END ASC')->orderBy('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $allowedPerPage = [10, 25, 50];
        $requestedPerPage = (int) $request->input('per_page', 10);
        $perPage = in_array($requestedPerPage, $allowedPerPage, true) ? $requestedPerPage : 10;

        $orders = $query->paginate($perPage)->withQueryString();

        $isStaff = Auth::check() && Auth::user()->isStaff();

        $totalOrdersCount = Order::count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $processingOrdersCount = Order::whereIn('status', ['processing', 'shipping'])->count();
        $completedOrdersCount = Order::where('status', 'completed')->count();
        $totalSalesAmount = $isStaff
            ? null
            : (int) Order::where('status', 'completed')
                ->selectRaw('COALESCE(SUM(CASE WHEN final_amount > 0 THEN final_amount ELSE total_amount END), 0) as total')
                ->value('total');
        $pendingVerificationCount = $isStaff
            ? 0
            : Order::where('payment_status', 'pending_verification')->count();

        $products = $isStaff
            ? collect()
            : Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'price', 'stock']);
        $flatShippingFee = $isStaff
            ? 0
            : max(0, (int) store_setting('shipping_flat_fee', 15000));

        return view('pages.admin.orders.index', compact(
            'orders',
            'isStaff',
            'totalOrdersCount',
            'pendingOrdersCount',
            'processingOrdersCount',
            'completedOrdersCount',
            'totalSalesAmount',
            'pendingVerificationCount',
            'products',
            'flatShippingFee'
        ));
    }

    /**
     * Store a manual walk-in or WhatsApp order created by Admin/Super Admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:25',
            'delivery_method' => 'required|in:pickup,delivery',
            'shipping_address' => 'required_if:delivery_method,delivery|nullable|string|max:1000',
            'shipping_notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,qris,bank_transfer',
            'mark_paid_completed' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:999',
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp / telepon pelanggan wajib diisi.',
            'shipping_address.required_if' => 'Alamat pengiriman wajib diisi jika memilih Kurir Antar.',
            'items.required' => 'Minimal satu produk harus dipilih.',
            'items.min' => 'Minimal satu produk harus dipilih.',
            'items.*.product_id.required' => 'Produk pada setiap baris wajib dipilih.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'items.*.quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        /** @var array<int, int> $consolidatedItems */
        $consolidatedItems = [];
        foreach ($validated['items'] as $row) {
            $productId = (int) $row['product_id'];
            $qty = (int) $row['quantity'];
            $consolidatedItems[$productId] = ($consolidatedItems[$productId] ?? 0) + $qty;
        }
        ksort($consolidatedItems);

        $markPaidCompleted = $request->boolean('mark_paid_completed');
        $flatShippingFee = max(0, (int) store_setting('shipping_flat_fee', 15000));
        $shippingCost = $validated['delivery_method'] === 'delivery' ? $flatShippingFee : 0;

        $order = DB::transaction(function () use ($validated, $consolidatedItems, $markPaidCompleted, $shippingCost): Order {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($consolidatedItems as $productId => $qty) {
                $product = Product::query()->whereKey($productId)->lockForUpdate()->first();
                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk yang dipilih sudah tidak aktif atau tidak ditemukan.',
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk \"{$product->name}\" tidak mencukupi (sisa {$product->stock}, diminta {$qty}).",
                    ]);
                }

                $unitPrice = (int) $product->price;
                $lineSubtotal = $unitPrice * $qty;
                $subtotal += $lineSubtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $totalAmount = $subtotal + $shippingCost;

            do {
                $orderCode = 'ORD-'.now()->format('ymd').strtoupper(Str::random(4));
            } while (Order::where('order_code', $orderCode)->exists());

            $shippingAddress = $validated['delivery_method'] === 'delivery'
                ? trim((string) ($validated['shipping_address'] ?? ''))
                : null;
            $shippingNotes = trim((string) ($validated['shipping_notes'] ?? ''));

            $createdOrder = Order::create([
                'order_code' => $orderCode,
                'user_id' => null,
                'customer_name' => trim($validated['customer_name']),
                'customer_phone' => trim($validated['customer_phone']),
                'delivery_method' => $validated['delivery_method'],
                'shipping_address' => $shippingAddress !== '' ? $shippingAddress : null,
                'shipping_maps_link' => null,
                'shipping_notes' => $shippingNotes !== '' ? $shippingNotes : null,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'unique_code' => 0,
                'final_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_proof' => null,
                'payment_status' => $markPaidCompleted ? 'paid' : 'unpaid',
                'status' => $markPaidCompleted ? 'completed' : 'pending',
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $createdOrder->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);
                $item['product']->decrement('stock', $item['quantity']);
            }

            return $createdOrder;
        });

        return redirect()->route('admin.orders.index')
            ->with('status', "Pesanan manual #{$order->order_code} berhasil dibuat.");
    }

    /**
     * Update the status of the specified order.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipping,completed,cancelled',
        ]);

        $status = $validated['status'];

        // Transisi hanya maju; completed/cancelled adalah status akhir
        // supaya order batal tidak bisa dihidupkan lagi (dan stok tidak
        // dikembalikan dua kali).
        $allowedTransitions = [
            'pending' => ['processing', 'shipping', 'completed', 'cancelled'],
            'processing' => ['shipping', 'completed', 'cancelled'],
            'shipping' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        if ($status !== $order->status
            && ! in_array($status, $allowedTransitions[$order->status] ?? [], true)) {
            return redirect()->back()
                ->withErrors(['status' => "Status pesanan #{$order->order_code} tidak dapat diubah dari {$order->status} ke {$status}."]);
        }

        DB::transaction(function () use ($order, $status) {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $updateData = ['status' => $status];

            if ($status === 'cancelled' && $lockedOrder->status !== 'cancelled') {
                // Kembalikan stok yang dikurangi saat checkout.
                foreach ($lockedOrder->items()->with('product')->get() as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
            }

            // Jika pesanan diselesaikan dan belum lunas (misal pesanan COD), otomatis tandai lunas
            if ($status === 'completed' && $lockedOrder->payment_status !== 'paid') {
                $updateData['payment_status'] = 'paid';
            }

            $lockedOrder->update($updateData);
            $order->refresh();
        });

        $statusLabels = [
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Sedang Diproses',
            'shipping' => 'Dalam Pengiriman',
            'completed' => 'Selesai / Lunas',
            'cancelled' => 'Dibatalkan',
        ];

        $label = $statusLabels[$status] ?? $status;

        return redirect()->back()
            ->with('status', "Status pesanan #{$order->order_code} berhasil diubah menjadi: {$label}");
    }

    /**
     * Verify and approve payment for the specified order.
     */
    public function verifyPayment(Order $order): RedirectResponse
    {
        // Hanya bukti yang sedang menunggu verifikasi yang bisa disetujui;
        // order batal/selesai tidak boleh berubah lagi.
        if ($order->payment_status !== 'pending_verification'
            || in_array($order->status, ['completed', 'cancelled'], true)) {
            return redirect()->back()
                ->with('status', "Pembayaran pesanan #{$order->order_code} tidak sedang menunggu verifikasi.");
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => $order->status === 'pending' ? 'processing' : $order->status,
            'payment_notes' => null,
        ]);

        return redirect()->back()
            ->with('status', "Pembayaran pesanan #{$order->order_code} berhasil disetujui (Lunas). Status pesanan kini diubah ke 'Sedang Diproses'.");
    }

    /**
     * Reject payment for the specified order with a reason note.
     */
    public function rejectPayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->payment_status !== 'pending_verification'
            || in_array($order->status, ['completed', 'cancelled'], true)) {
            return redirect()->back()
                ->with('status', "Pembayaran pesanan #{$order->order_code} tidak sedang menunggu verifikasi.");
        }

        $validated = $request->validate([
            'payment_notes' => 'required|string|max:500',
        ], [
            'payment_notes.required' => 'Alasan penolakan pembayaran wajib diisi.',
            'payment_notes.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $order->update([
            'payment_status' => 'rejected',
            'payment_notes' => $validated['payment_notes'],
        ]);

        return redirect()->back()
            ->with('status', "Pembayaran pesanan #{$order->order_code} telah ditolak. Alasan: {$validated['payment_notes']}");
    }

    /**
     * Permanently delete a cancelled or pending+unpaid order (Super Admin only).
     */
    public function destroy(Order $order): RedirectResponse
    {
        $errorMessage = null;
        $orderCode = $order->order_code;
        $proofPath = null;

        DB::transaction(function () use ($order, &$errorMessage, &$orderCode, &$proofPath): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $orderCode = $lockedOrder->order_code;

            $isDeletable = $lockedOrder->status === 'cancelled'
                || ($lockedOrder->status === 'pending' && ($lockedOrder->payment_status ?? 'unpaid') === 'unpaid');

            if (! $isDeletable) {
                $errorMessage = "Pesanan #{$orderCode} tidak dapat dihapus karena sudah dibayar, menunggu verifikasi, atau sedang diproses/selesai. Gunakan status Dibatalkan terlebih dahulu jika diperlukan.";

                return;
            }

            // Kembalikan stok jika pesanan masih pending (belum pernah dibatalkan).
            if ($lockedOrder->status !== 'cancelled') {
                foreach ($lockedOrder->items()->with('product')->get() as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
            }

            $proofPath = $lockedOrder->payment_proof;
            $lockedOrder->items()->delete();
            $lockedOrder->delete();
        });

        if ($errorMessage !== null) {
            return redirect()->back()->withErrors(['delete' => $errorMessage]);
        }

        if (! empty($proofPath) && Storage::disk('public')->exists($proofPath)) {
            Storage::disk('public')->delete($proofPath);
        }

        return redirect()->route('admin.orders.index')
            ->with('status', "Pesanan #{$orderCode} berhasil dihapus permanen.");
    }
}
