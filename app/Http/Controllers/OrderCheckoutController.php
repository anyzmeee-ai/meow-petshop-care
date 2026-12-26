<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderCheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index(): View
    {
        return view('pages.public.checkout', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Store a newly created order from checkout.
     */
    public function store(Request $request): RedirectResponse
    {
        $items = $request->input('items');
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            if (is_array($decoded)) {
                $items = $decoded;
            }
        }
        if (is_array($items)) {
            $items = array_map(function ($item) {
                if (is_array($item)) {
                    if (! isset($item['quantity']) && isset($item['qty'])) {
                        $item['quantity'] = $item['qty'];
                    }

                    if (isset($item['id'])) {
                        if (! is_numeric($item['id'])) {
                            $resolved = Product::where('slug', $item['id'])
                                ->orWhere('name', $item['id'])
                                ->orWhere('slug', 'like', '%'.$item['id'].'%')
                                ->orWhere('name', 'like', '%'.$item['id'].'%')
                                ->first();

                            if ($resolved) {
                                $item['id'] = (int) $resolved->id;
                            }
                        } else {
                            $item['id'] = (int) $item['id'];
                        }
                    }
                }

                return $item;
            }, $items);
            $request->merge(['items' => $items]);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'delivery_method' => 'required|in:delivery,pickup',
            'shipping_address' => 'required_if:delivery_method,delivery|nullable|string|max:500',
            'shipping_maps_link' => 'nullable|url|max:500',
            'shipping_notes' => 'nullable|string|max:255',
            'payment_method' => 'required|in:qris,bank_transfer,transfer,cod',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'items.required' => 'Keranjang belanja Anda masih kosong.',
            'items.*.id.integer' => 'Produk di keranjang belanja tidak valid.',
            'items.*.id.exists' => 'Salah satu produk di keranjang belanja tidak ditemukan.',
            'items.*.quantity.min' => 'Jumlah produk minimal 1.',
            'shipping_address.required_if' => 'Alamat pengiriman wajib diisi jika memilih kurir antar toko.',
            'shipping_maps_link.url' => 'Format tautan Google Maps pengiriman tidak valid.',
        ]);

        $checkoutResult = DB::transaction(function () use ($validated) {
            $aggregatedQuantities = collect($validated['items'])
                ->groupBy('id')
                ->map(fn ($group): int => $group->sum(fn (array $item): int => (int) $item['quantity']));

            $itemIds = $aggregatedQuantities->keys()->sort()->values()->all();
            $products = Product::whereIn('id', $itemIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            $itemsToCreate = [];

            foreach ($aggregatedQuantities as $productId => $qty) {
                $product = $products->get((int) $productId);

                if ($product && ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Produk {$product->name} sedang tidak tersedia. Silakan hapus dari keranjang.",
                    ]);
                }

                if (! $product || $product->stock < $qty) {
                    $available = $product ? $product->stock : 0;
                    $productName = $product ? $product->name : 'tersebut';
                    throw ValidationException::withMessages([
                        'items' => "Stok produk {$productName} tidak mencukupi (tersisa {$available}). Silakan sesuaikan jumlah di keranjang.",
                    ]);
                }

                $itemSubtotal = $product->price * $qty;
                $subtotal += $itemSubtotal;

                $itemsToCreate[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $shippingFee = max(0, (int) store_setting('shipping_flat_fee', 15000));
            $shippingCost = ($validated['delivery_method'] === 'delivery') ? $shippingFee : 0;
            $totalAmount = $subtotal + $shippingCost;

            // Generate 3 digit unique code (100-999) for manual transfer & QRIS when enabled
            $paymentMethod = $validated['payment_method'];
            $useUniqueCode = (string) store_setting('payment_unique_code_enabled', '1') === '1';
            $uniqueCode = ($useUniqueCode && in_array($paymentMethod, ['qris', 'bank_transfer', 'transfer'])) ? random_int(100, 999) : 0;
            $finalAmount = $totalAmount + $uniqueCode;
            $orderCode = 'ORD-'.date('ymd').strtoupper(Str::random(4));

            $isDelivery = $validated['delivery_method'] === 'delivery';

            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'delivery_method' => $validated['delivery_method'],
                'shipping_address' => $isDelivery ? ($validated['shipping_address'] ?? null) : null,
                'shipping_maps_link' => $isDelivery && ! empty($validated['shipping_maps_link']) ? $validated['shipping_maps_link'] : null,
                'shipping_notes' => $validated['shipping_notes'] ?? null,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'unique_code' => $uniqueCode,
                'final_amount' => $finalAmount,
                'payment_method' => $paymentMethod,
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            $orderedProductIds = [];
            foreach ($itemsToCreate as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product']->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['price'],
                    'subtotal' => $itemData['subtotal'],
                ]);

                $itemData['product']->decrement('stock', $itemData['quantity']);
                $orderedProductIds[] = (string) $itemData['product']->id;
            }

            $orderedProductIds = array_values(array_unique($orderedProductIds));
            $orderedLookup = array_flip($orderedProductIds);
            $sessionCart = session('cart', []);
            if (is_array($sessionCart) && ! empty($sessionCart)) {
                $remainingCart = array_filter(
                    $sessionCart,
                    static function (mixed $item, int|string $key) use ($orderedLookup): bool {
                        if (is_array($item) && isset($item['id'])) {
                            return ! isset($orderedLookup[(string) $item['id']]);
                        }

                        return ! isset($orderedLookup[(string) $key]);
                    },
                    ARRAY_FILTER_USE_BOTH
                );

                if (empty($remainingCart)) {
                    session()->forget('cart');
                } else {
                    session(['cart' => $remainingCart]);
                }
            } else {
                session()->forget('cart');
            }

            return [
                'order' => $order,
                'ordered_product_ids' => $orderedProductIds,
            ];
        });

        $order = $checkoutResult['order'];
        $orderedProductIds = $checkoutResult['ordered_product_ids'];

        if ($order->payment_method === 'cod') {
            $statusMessage = $order->delivery_method === 'pickup'
                ? "Pesanan #{$order->order_code} berhasil dibuat dengan metode Bayar di Kasir! Silakan bayar saat mengambil pesanan di toko."
                : "Pesanan #{$order->order_code} berhasil dibuat dengan metode Bayar di Tempat (COD)! Silakan siapkan uang tunai saat kurir tiba.";

            return redirect()->route('account.orders.show', $order->order_code)
                ->with('status', $statusMessage)
                ->with('clear_cart_ids', $orderedProductIds);
        }

        return redirect()->route('orders.payment', $order->id)
            ->with('status', "Pesanan #{$order->order_code} berhasil dibuat! Silakan selesaikan pembayaran.")
            ->with('clear_cart_ids', $orderedProductIds);
    }
}
