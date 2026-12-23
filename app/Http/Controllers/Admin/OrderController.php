<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request): View
    {
        $query = Order::with('items.product')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($delivery = $request->input('delivery_method')) {
            $query->where('delivery_method', $delivery);
        }

        $orders = $query->paginate(10)->withQueryString();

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

        return view('pages.admin.orders.index', compact(
            'orders',
            'isStaff',
            'totalOrdersCount',
            'pendingOrdersCount',
            'processingOrdersCount',
            'completedOrdersCount',
            'totalSalesAmount',
            'pendingVerificationCount'
        ));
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
                ->with('status', "Status pesanan #{$order->order_code} tidak dapat diubah dari {$order->status} ke {$status}.");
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
}
