<?php

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ServicePackageController as AdminServicePackageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\BookingPaymentController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\OrderCheckoutController;
use App\Http\Controllers\OrderPaymentController;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    $featuredProducts = Product::with('category')
        ->where('is_active', true)
        ->where('is_featured', true)
        ->take(8)
        ->get();

    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->take(8)
            ->get();
    }

    $categories = Category::withCount('products')->get();
    $latestPosts = Post::with('user')
        ->where('is_published', true)
        ->latest('published_at')
        ->take(3)
        ->get();

    return view('pages.public.home', compact('featuredProducts', 'categories', 'latestPosts'));
})->name('home');

Route::get('/about', function () {
    return view('pages.public.about');
})->name('about');

Route::get('/catalog', function (Request $request) {
    $categories = Category::withCount('products')->get();

    $query = Product::with('category')->where('is_active', true);

    if ($request->filled('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->input('category'));
        });
    }

    if ($request->filled('q')) {
        $search = $request->input('q');
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    $products = $query->orderBy('is_featured', 'desc')->orderBy('name')->get();

    return view('pages.public.catalog', compact('categories', 'products'));
})->name('catalog');

Route::get('/booking', function () {
    $servicePackages = ServicePackage::where('is_active', true)->get();

    return view('pages.public.booking', compact('servicePackages'));
})->name('booking');

Route::post('/booking', function (Request $request) {
    $serviceType = $request->input('service_type', 'grooming');
    $packageId = $request->input('service_package_id');

    if (! $packageId) {
        $selectedPackageRaw = match ($serviceType) {
            'vet' => $request->input('selected_vet_package'),
            'hotel' => $request->input('selected_hotel_package'),
            default => $request->input('selected_grooming_package'),
        };

        if (is_numeric($selectedPackageRaw)) {
            $packageId = (int) $selectedPackageRaw;
        } else {
            $packageId = ServicePackage::where('service_type', $serviceType === 'combo' ? 'grooming' : $serviceType)
                ->where('is_active', true)
                ->value('id') ?? ServicePackage::first()?->id;
        }
    }

    $petTypeRaw = strtolower((string) $request->input('pet_type', 'kucing'));
    $petType = 'lainnya';
    if (str_contains($petTypeRaw, 'kucing')) {
        $petType = 'kucing';
    } elseif (str_contains($petTypeRaw, 'anjing')) {
        $petType = 'anjing';
    }

    $slotRaw = strtolower((string) $request->input('booking_slot', $request->input('session_time', 'pagi')));
    $sessionTime = 'pagi';
    if (str_contains($slotRaw, 'siang')) {
        $sessionTime = 'siang';
    } elseif (str_contains($slotRaw, 'sore') || str_contains($slotRaw, 'malam')) {
        $sessionTime = 'sore';
    }

    $isPickup = $request->boolean('pickup_service') || $request->input('service_method') === 'pickup_delivery';
    $serviceMethod = $isPickup ? 'pickup_delivery' : 'walk_in';

    $customerName = $request->input('customer_name') ?? $request->input('owner_name') ?? 'Pelanggan Meow';
    $customerPhone = $request->input('customer_phone') ?? $request->input('owner_phone') ?? '081234567890';
    $petName = $request->input('pet_name') ?? 'Anabul';
    $bookingDate = $request->input('booking_date', now()->addDay()->toDateString());
    $pickupAddress = $request->input('pickup_address');
    $specialNotes = $request->input('special_notes') ?? $request->input('notes');

    $petAge = $request->input('pet_age');
    $petWeight = $request->filled('pet_weight')
        ? (float) $request->input('pet_weight')
        : 3.5;
    if (! $request->filled('pet_weight') && $petAge && preg_match('/([0-9]+(\.[0-9]+)?)\s*kg/i', (string) $petAge, $matches)) {
        $petWeight = (float) $matches[1];
    }

    $package = ServicePackage::find($packageId) ?? ServicePackage::firstOrFail();
    $deliveryFee = ($serviceMethod === 'pickup_delivery') ? 15000 : 0;
    $durationDays = max(1, (int) ($request->input('duration_days', 1)));
    $totalPrice = ($package->price * $durationDays) + $deliveryFee;

    $paymentMethod = $request->input('payment_method', 'pay_on_site');
    if (! in_array($paymentMethod, ['pay_on_site', 'qris', 'transfer', 'bank_transfer'])) {
        $paymentMethod = 'pay_on_site';
    }

    $uniqueCode = in_array($paymentMethod, ['qris', 'transfer', 'bank_transfer']) ? random_int(100, 999) : 0;
    $finalAmount = $totalPrice + $uniqueCode;

    $bookingCode = 'BK-'.strtoupper(Str::random(6));

    $booking = Booking::create([
        'booking_code' => $bookingCode,
        'user_id' => Auth::id(),
        'service_package_id' => $package->id,
        'customer_name' => $customerName,
        'customer_phone' => $customerPhone,
        'pet_name' => $petName,
        'pet_type' => $petType,
        'pet_weight' => $petWeight,
        'special_notes' => $specialNotes,
        'booking_date' => $bookingDate,
        'session_time' => $sessionTime,
        'duration_days' => $durationDays,
        'service_method' => $serviceMethod,
        'pickup_address' => $pickupAddress,
        'delivery_fee' => $deliveryFee,
        'total_price' => $totalPrice,
        'payment_method' => $paymentMethod,
        'unique_code' => $uniqueCode,
        'final_amount' => $finalAmount,
        'payment_status' => 'unpaid',
        'status' => 'pending',
    ]);

    if ($paymentMethod !== 'pay_on_site') {
        $redirectUrl = route('bookings.payment', $booking->id);
        $statusMessage = "Reservasi #{$bookingCode} berhasil dibuat! Silakan selesaikan pembayaran.";
    } else {
        $redirectUrl = Auth::check() ? route('account.orders', ['tab' => 'bookings']) : null;
        $statusMessage = "Reservasi #{$bookingCode} berhasil dibuat dengan metode Bayar di Kasir! Silakan bayar saat anabul tiba di toko atau selesai treatment.";
    }

    if ($request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => $statusMessage,
            'booking_code' => $bookingCode,
            'booking' => $booking,
            'redirect_url' => $redirectUrl,
        ]);
    }

    if ($paymentMethod !== 'pay_on_site') {
        return redirect()->route('bookings.payment', $booking->id)
            ->with('status', $statusMessage);
    }

    if (Auth::check()) {
        return redirect()->route('account.orders', ['tab' => 'bookings'])
            ->with('status', $statusMessage);
    }

    return back()->with('status', $statusMessage);
})->name('booking.post');

Route::get('/blog', function () {
    $posts = Post::with('user')
        ->where('is_published', true)
        ->latest('published_at')
        ->get();

    $featuredPost = $posts->first();

    return view('pages.public.blog', compact('featuredPost', 'posts'));
})->name('blog');

Route::get('/location', function () {
    return view('pages.public.location');
})->name('location');

Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => 'nullable|string',
        'email' => 'nullable|string',
        'password' => 'required|string',
    ]);

    $identifier = $credentials['username'] ?? $credentials['email'] ?? '';

    $user = User::where('username', $identifier)
        ->orWhere('email', $identifier)
        ->first();

    if ($user && Hash::check($credentials['password'], $user->password)) {
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home')->with('status', 'Selamat datang kembali, '.$user->name.'! Berhasil masuk ke akun.');
    }

    return back()->withErrors([
        'username' => 'Username/email atau kata sandi tidak cocok dengan data pengguna kami.',
    ])->onlyInput('username');
})->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('status', 'Anda telah berhasil keluar dari akun.');
})->name('logout');

Route::get('/register', function () {
    return view('pages.auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|string|email|max:150|unique:users,email',
        'username' => 'nullable|string|max:50|unique:users,username',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'username' => $validated['username'] ?: (Str::slug($validated['name']).rand(100, 999)),
        'password' => Hash::make($validated['password']),
        'role' => 'pelanggan',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('home')->with('status', 'Pendaftaran berhasil! Selamat datang di MEOW Pet Shop n Care, '.$user->name.'.');
})->name('register.post');

// Pelanggan: Alur Checkout & Customer Portal
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderCheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [OrderCheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders/{order}/payment', [OrderPaymentController::class, 'show'])->name('orders.payment');
    Route::post('/orders/{order}/payment-proof', [OrderPaymentController::class, 'uploadProof'])->name('orders.payment.upload');

    Route::get('/bookings/{booking}/payment', [BookingPaymentController::class, 'show'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment-proof', [BookingPaymentController::class, 'uploadProof'])->name('bookings.payment.upload');

    Route::get('/account', function () {
        return redirect()->route('account.orders', ['tab' => 'profile']);
    })->name('account.index');
    Route::put('/account/profile', [CustomerPortalController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/account/orders', [CustomerPortalController::class, 'index'])->name('account.orders');
    Route::get('/orders', function () {
        return redirect()->route('account.orders', ['tab' => 'orders']);
    })->name('orders.index');
    Route::get('/account/orders/{order:order_code}', [CustomerPortalController::class, 'showOrder'])->name('account.orders.show');
});

// Admin Panel Routes (Protected by AdminMiddleware)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', function () {
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount')
            + Booking::where('status', 'completed')->sum('total_price');

        $todayBookingsCount = Booking::whereDate('booking_date', today())->count();
        $pendingBookingsCount = Booking::where('status', 'pending')->count();
        $confirmedBookingsCount = Booking::where('status', 'confirmed')->count();

        $totalOrdersCount = Order::count();
        $pendingOrdersCount = Order::whereIn('status', ['pending', 'processing'])->count();

        $lowStockProducts = Product::where('stock', '<', 5)->where('is_active', true)->get();

        $totalProductsCount = Product::count();
        $totalCustomersCount = User::where('role', 'pelanggan')->count();

        return view('pages.admin.dashboard', compact(
            'totalRevenue',
            'todayBookingsCount',
            'pendingBookingsCount',
            'confirmedBookingsCount',
            'totalOrdersCount',
            'pendingOrdersCount',
            'lowStockProducts',
            'totalProductsCount',
            'totalCustomersCount'
        ));
    })->name('dashboard');

    // Operasional Toko: Transaksi Produk
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
    Route::post('/orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');

    // Operasional Toko: Transaksi Layanan
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/verify-payment', [AdminBookingController::class, 'verifyPayment'])->name('bookings.verify-payment');
    Route::post('/bookings/{booking}/reject-payment', [AdminBookingController::class, 'rejectPayment'])->name('bookings.reject-payment');

    // Produk & Layanan: CRUD Katalog Produk
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Produk & Layanan: CRUD Kelola Layanan
    Route::get('/services', [AdminServicePackageController::class, 'index'])->name('services.index');
    Route::post('/services', [AdminServicePackageController::class, 'store'])->name('services.store');
    Route::put('/services/{service}', [AdminServicePackageController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [AdminServicePackageController::class, 'destroy'])->name('services.destroy');

    // Laporan & Rekap Omzet
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

    // Konten & Edukasi: CRUD Kelola Blog
    Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
    Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
    Route::put('/blogs/{post}', [AdminBlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{post}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');
    Route::patch('/blogs/{post}/status', [AdminBlogController::class, 'toggleStatus'])->name('blogs.update-status');

    // Superadmin: Kelola Akun Pengguna
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Pengaturan Akun: Profil, Biodata & Password
    Route::get('/settings', [AdminProfileController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [AdminProfileController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [AdminProfileController::class, 'updatePassword'])->name('settings.password');
    Route::delete('/settings/avatar', [AdminProfileController::class, 'deleteAvatar'])->name('settings.avatar.delete');
});

// Shortcut Route: /superadmin (Protected by AdminMiddleware)
Route::get('/superadmin', function () {
    if (auth()->check() && auth()->user()->isSuperAdmin()) {
        return redirect()->route('admin.users.index');
    }

    return redirect()->route('admin.dashboard');
})->middleware('admin')->name('superadmin');
