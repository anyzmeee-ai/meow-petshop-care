<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Brand filter slugs mapped to product name SQL LIKE patterns.
     *
     * @var array<string, list<string>>
     */
    private const BRAND_PATTERNS = [
        'royal-canin' => ['%royal canin%'],
        'nature-bridge' => ['%nature bridge%'],
        'pro-plan' => ['%pro plan%'],
        'whiskas' => ['%whiskas%'],
        'advocate' => ['%advocate%'],
        'me-o' => ['%me-o%', '%meo%'],
        'bravecto' => ['%bravecto%'],
        'bolt' => ['%bolt%'],
    ];

    /**
     * Display the filterable product catalog page.
     */
    public function index(Request $request): View
    {
        $categories = Category::withCount(['products' => function ($query): void {
            $query->where('is_active', true);
        }])->get();

        $selectedCategories = $this->parseSlugList(
            $request->input('categories', $request->input('category', ''))
        );

        $selectedBrands = collect(
            $this->parseSlugList($request->input('brand', $request->input('brands', '')))
        )->filter(fn (string $slug): bool => array_key_exists($slug, self::BRAND_PATTERNS))
            ->values()
            ->all();

        $search = $this->parseScalarString(
            $request->input('search', $request->input('q', ''))
        );

        $minPrice = $this->sanitizePriceParam($request->input('min_price'));
        $maxPrice = $this->sanitizePriceParam($request->input('max_price'));
        if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }

        $sortInput = strtolower($this->parseScalarString($request->input('sort', 'popular'), 'popular'));
        $sort = match ($sortInput) {
            'newest', 'price_asc', 'price_desc', 'popular' => $sortInput,
            default => 'popular',
        };

        $animalInput = strtolower($this->parseScalarString(
            $request->input('pet_type', $request->input('animal', 'all')),
            'all'
        ));
        $petType = match ($animalInput) {
            'cat', 'kucing' => 'cat',
            'dog', 'anjing' => 'dog',
            default => 'all',
        };

        $query = Product::with('category')->where('is_active', true);

        if ($petType === 'cat') {
            $query->where(function ($q): void {
                $q->whereIn('pet_type', ['cat', 'all'])
                    ->orWhereNull('pet_type');
            });
        } elseif ($petType === 'dog') {
            $query->where(function ($q): void {
                $q->whereIn('pet_type', ['dog', 'all'])
                    ->orWhereNull('pet_type');
            });
        }

        if ($selectedCategories !== []) {
            $query->whereHas('category', function ($q) use ($selectedCategories): void {
                $q->whereIn('slug', $selectedCategories);
            });
        }

        if ($selectedBrands !== []) {
            $query->where(function ($subQuery) use ($selectedBrands): void {
                foreach ($selectedBrands as $brandSlug) {
                    foreach (self::BRAND_PATTERNS[$brandSlug] as $pattern) {
                        $subQuery->orWhereRaw('LOWER(name) LIKE ?', [$pattern]);
                    }
                }
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($catQuery) use ($search): void {
                        $catQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($minPrice !== null && $maxPrice !== null) {
            $query->whereBetween('price', [$minPrice, $maxPrice]);
        } elseif ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        } elseif ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        match ($sort) {
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'price_asc' => $query->orderBy('price', 'asc')->orderBy('name'),
            'price_desc' => $query->orderBy('price', 'desc')->orderBy('name'),
            default => $query->orderByDesc('is_featured')->orderBy('name'),
        };

        $currentPage = $this->resolvePageNumber($request);
        $products = $query->paginate(12, ['*'], 'page', $currentPage)->withQueryString();

        return view('pages.public.catalog', compact(
            'categories',
            'products',
            'selectedCategories',
            'selectedBrands',
            'search',
            'minPrice',
            'maxPrice',
            'sort',
            'petType'
        ));
    }

    /**
     * Display a single active product page with related items.
     */
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product): void {
                $query->where('category_id', $product->category_id);
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('pages.public.product-detail', compact('product', 'relatedProducts'));
    }

    /**
     * Add an active product to the session shopping cart.
     */
    public function addToCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $product = Product::where('is_active', true)->findOrFail($validated['product_id']);
        $qtyToAdd = (int) ($validated['quantity'] ?? 1);

        if ($product->stock < 1) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, stok produk sedang habis.',
                ], 422);
            }

            return back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        $cart = session('cart', []);
        if (! is_array($cart)) {
            $cart = [];
        }

        $key = (string) $product->id;
        $existingQty = isset($cart[$key]['qty']) ? (int) $cart[$key]['qty'] : 0;
        $cart[$key] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'qty' => min($product->stock, $existingQty + $qtyToAdd),
        ];

        session(['cart' => $cart]);

        $cartCount = collect($cart)->sum(fn (mixed $item): int => is_array($item) ? (int) ($item['qty'] ?? $item['quantity'] ?? 1) : 1);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Berhasil ditambahkan ke keranjang',
                'cart_count' => $cartCount,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image_url,
                ],
            ]);
        }

        return back()->with('status', 'Berhasil ditambahkan ke keranjang');
    }

    /**
     * Extract a flat list of trimmed non-empty slug strings from scalar or array input.
     *
     * @return list<string>
     */
    private function parseSlugList(mixed $raw): array
    {
        if (is_array($raw)) {
            $items = $raw;
        } elseif (is_scalar($raw)) {
            $items = explode(',', (string) $raw);
        } else {
            return [];
        }

        return collect($items)
            ->filter(fn (mixed $item): bool => is_scalar($item))
            ->map(fn (mixed $item): string => trim((string) $item))
            ->filter(fn (string $slug): bool => $slug !== '')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Safely coerce an arbitrary query input into a trimmed string.
     */
    private function parseScalarString(mixed $raw, string $default = ''): string
    {
        if (! is_scalar($raw)) {
            return $default;
        }

        $trimmed = trim((string) $raw);

        return $trimmed === '' ? $default : $trimmed;
    }

    /**
     * Sanitize a raw price query parameter into a strictly positive integer or null.
     */
    private function sanitizePriceParam(mixed $raw): ?int
    {
        if (! is_scalar($raw)) {
            return null;
        }

        $value = trim((string) $raw);
        if ($value === '') {
            return null;
        }

        if (preg_match('/^-?\d+$/', $value)) {
            $parsed = (int) $value;

            return $parsed > 0 ? $parsed : null;
        }

        $digits = preg_replace('/\D+/', '', $value);
        if ($digits === null || $digits === '') {
            return null;
        }

        $parsed = (int) $digits;

        return $parsed > 0 ? $parsed : null;
    }

    /**
     * Resolve a safe positive integer page number from query input.
     */
    private function resolvePageNumber(Request $request): int
    {
        $rawPage = $request->input('page', 1);
        if (! is_scalar($rawPage)) {
            return 1;
        }

        $parsed = filter_var($rawPage, FILTER_VALIDATE_INT);
        if ($parsed === false || $parsed < 1) {
            return 1;
        }

        return min($parsed, 10000);
    }
}
