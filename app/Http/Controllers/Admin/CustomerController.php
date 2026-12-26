<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Display a read-only listing of registered customers and their unique pets.
     */
    public function index(Request $request): View
    {
        $appTz = config('app.timezone', 'Asia/Jakarta');
        $search = trim((string) $request->input('search', ''));

        $query = User::query()
            ->where('role', 'pelanggan')
            ->withCount(['orders', 'bookings'])
            ->with([
                'orders' => fn ($q) => $q
                    ->select('id', 'order_code', 'user_id', 'customer_phone', 'status', 'payment_status', 'delivery_method', 'total_amount', 'final_amount', 'created_at')
                    ->latest(),
                'bookings' => fn ($q) => $q
                    ->with('servicePackage:id,name')
                    ->select('id', 'booking_code', 'user_id', 'service_package_id', 'customer_phone', 'pet_name', 'pet_type', 'pet_weight', 'booking_date', 'session_time', 'status', 'payment_status', 'total_price', 'final_amount', 'created_at')
                    ->latest(),
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('orders', function ($orderQuery) use ($search): void {
                        $orderQuery->where('customer_phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('bookings', function ($bookingQuery) use ($search): void {
                        $bookingQuery->where('customer_phone', 'like', "%{$search}%")
                            ->orWhere('pet_name', 'like', "%{$search}%");
                    });
            });
        }

        $activity = (string) $request->input('activity', '');
        if ($activity === 'active') {
            $query->where(function ($q): void {
                $q->has('orders')->orHas('bookings');
            });
        } elseif ($activity === 'orders') {
            $query->has('orders');
        } elseif ($activity === 'bookings') {
            $query->has('bookings');
        } elseif ($activity === 'none') {
            $query->doesntHave('orders')->doesntHave('bookings');
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'transactions_desc' => $query->orderByRaw(
                '((SELECT COUNT(*) FROM orders WHERE orders.user_id = users.id) + (SELECT COUNT(*) FROM bookings WHERE bookings.user_id = users.id)) DESC'
            )->latest('id'),
            'spend_desc' => $query->orderByRaw(
                "(COALESCE((SELECT SUM(CASE WHEN final_amount > 0 THEN final_amount ELSE total_amount END) FROM orders WHERE orders.user_id = users.id AND orders.status != 'cancelled'), 0) + COALESCE((SELECT SUM(CASE WHEN final_amount > 0 THEN final_amount ELSE total_price END) FROM bookings WHERE bookings.user_id = users.id AND bookings.status != 'cancelled'), 0)) DESC"
            )->latest('id'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest()->orderByDesc('id'),
        };

        $customers = $query->paginate(12)->withQueryString();

        $modalCustomersPayload = [];

        foreach ($customers as $customer) {
            $displayPhone = $this->resolveCustomerPhone($customer);
            $waNumber = $this->normalizeWhatsappNumber($displayPhone);
            $uniquePets = $this->extractUniquePets($customer->bookings);
            $joinedAtLabel = $customer->created_at
                ? $customer->created_at->timezone($appTz)->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                : '-';

            $customer->setAttribute('display_phone', $displayPhone);
            $customer->setAttribute('wa_number', $waNumber);
            $customer->setAttribute('unique_pets', $uniquePets);
            $customer->setAttribute('joined_at_label', $joinedAtLabel);

            $modalCustomersPayload[$customer->id] = [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'username' => $customer->username,
                'phone' => $displayPhone !== '' ? $displayPhone : '-',
                'wa_url' => $waNumber !== ''
                    ? 'https://wa.me/'.$waNumber.'?text='.rawurlencode("Halo kak {$customer->name}, kami dari MEOW Pet Shop n Care.")
                    : null,
                'joined_at' => $joinedAtLabel,
                'orders_count' => (int) $customer->orders_count,
                'bookings_count' => (int) $customer->bookings_count,
                'pets' => $uniquePets,
                'recent_orders' => $customer->orders->take(5)->map(fn (Order $order): array => [
                    'code' => '#'.$order->order_code,
                    'date' => $order->created_at
                        ? $order->created_at->timezone($appTz)->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                        : '-',
                    'status_label' => $order->status_label,
                    'status_class' => $this->orderStatusClass($order->status),
                    'payment_status_label' => $order->payment_status_label,
                    'amount' => $order->formatted_final_amount,
                    'url' => route('admin.orders.index', ['search' => $order->order_code]),
                ])->values()->all(),
                'recent_bookings' => $customer->bookings->take(5)->map(function (Booking $booking) use ($appTz): array {
                    $slot = (string) ($booking->session_time ?? '');
                    $slotLabel = preg_match('/^\d{2}:\d{2}$/', $slot) ? $slot.' WIB' : ucfirst($slot);
                    $scheduleDate = $booking->booking_date
                        ? Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('d M Y')
                        : '-';

                    return [
                        'code' => '#'.$booking->booking_code,
                        'pet_name' => $booking->pet_name ?: 'Anabul',
                        'package_name' => $booking->servicePackage?->name ?? 'Layanan MEOW',
                        'schedule' => trim($scheduleDate.' • '.$slotLabel, ' •'),
                        'created_at' => $booking->created_at
                            ? $booking->created_at->timezone($appTz)->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                            : '-',
                        'status_label' => $booking->status_label,
                        'status_class' => $this->bookingStatusClass($booking->status),
                        'amount' => $booking->formatted_final_amount,
                        'url' => route('admin.bookings.index', ['search' => $booking->booking_code]),
                    ];
                })->values()->all(),
            ];
        }

        $totalCustomersCount = User::where('role', 'pelanggan')->count();
        $customersWithOrdersCount = User::where('role', 'pelanggan')->has('orders')->count();
        $customersWithBookingsCount = User::where('role', 'pelanggan')->has('bookings')->count();
        $totalCustomerOrdersCount = Order::whereHas('user', fn ($q) => $q->where('role', 'pelanggan'))->count();
        $totalCustomerBookingsCount = Booking::whereHas('user', fn ($q) => $q->where('role', 'pelanggan'))->count();

        return view('pages.admin.customers.index', compact(
            'customers',
            'modalCustomersPayload',
            'totalCustomersCount',
            'customersWithOrdersCount',
            'customersWithBookingsCount',
            'totalCustomerOrdersCount',
            'totalCustomerBookingsCount'
        ));
    }

    /**
     * Resolve the customer's best available phone number from profile or transaction history.
     */
    protected function resolveCustomerPhone(User $customer): string
    {
        $profilePhone = trim((string) ($customer->phone ?? ''));
        if ($profilePhone !== '') {
            return $profilePhone;
        }

        $bookingPhone = trim((string) ($customer->bookings->first(fn (Booking $b): bool => trim((string) $b->customer_phone) !== '')?->customer_phone ?? ''));
        if ($bookingPhone !== '') {
            return $bookingPhone;
        }

        return trim((string) ($customer->orders->first(fn (Order $o): bool => trim((string) $o->customer_phone) !== '')?->customer_phone ?? ''));
    }

    /**
     * Normalize Indonesian phone numbers (e.g. 08... -> 628...) for wa.me links.
     */
    protected function normalizeWhatsappNumber(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /**
     * Extract unique pets from a customer's booking history (ordered latest first).
     *
     * @param  iterable<int, Booking>  $bookings
     * @return array<int, array{name: string, type: string, weight: string|null, summary: string}>
     */
    protected function extractUniquePets(iterable $bookings): array
    {
        $seen = [];
        $pets = [];

        foreach ($bookings as $booking) {
            $name = trim((string) ($booking->pet_name ?? ''));
            if ($name === '') {
                continue;
            }

            $typeRaw = trim((string) ($booking->pet_type ?? ''));
            $key = strtolower($name).'|'.strtolower($typeRaw);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $typeLabel = $typeRaw !== '' ? ucfirst($typeRaw) : '';
            $weightLabel = $this->formatPetWeight($booking->pet_weight);

            $detailParts = array_filter([$typeLabel, $weightLabel]);
            $summary = count($detailParts) > 0
                ? $name.' • '.implode(', ', $detailParts)
                : $name;

            $pets[] = [
                'name' => $name,
                'type' => $typeLabel,
                'weight' => $weightLabel,
                'summary' => $summary,
            ];
        }

        return $pets;
    }

    /**
     * Format numeric pet weight cleanly (5.00 -> "5 kg", 4.50 -> "4,5 kg").
     */
    protected function formatPetWeight(mixed $weight): ?string
    {
        if ($weight === null || $weight === '') {
            return null;
        }

        if (is_numeric($weight)) {
            return rtrim(rtrim(number_format((float) $weight, 2, ',', '.'), '0'), ',').' kg';
        }

        $trimmed = trim((string) $weight);

        return $trimmed !== '' ? $trimmed : null;
    }

    protected function orderStatusClass(string $status): string
    {
        return match ($status) {
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
            'shipping' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }

    protected function bookingStatusClass(string $status): string
    {
        return match ($status) {
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'confirmed' => 'bg-sky-50 text-sky-700 border-sky-200',
            'picked_up' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'in_progress' => 'bg-purple-50 text-purple-700 border-purple-200',
            'delivering' => 'bg-blue-50 text-blue-700 border-blue-200',
            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }
}
