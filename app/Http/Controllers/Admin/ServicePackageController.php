<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServicePackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = ServicePackage::query()->withCount('bookings');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($type = (string) $request->input('service_type', ''), ['grooming', 'boarding', 'vet'], true)) {
            $query->where('service_type', $type);
        }

        $activeStatus = (string) $request->input('is_active', '');
        if ($activeStatus === '1') {
            $query->where('is_active', true);
        } elseif ($activeStatus === '0') {
            $query->where('is_active', false);
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price')->orderBy('name'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest()->orderByDesc('id'),
        };

        $services = $query->paginate(12)->withQueryString();

        $totalServices = ServicePackage::count();
        $groomingCount = ServicePackage::where('service_type', 'grooming')->count();
        $boardingCount = ServicePackage::where('service_type', 'boarding')->count();
        $vetCount = ServicePackage::where('service_type', 'vet')->count();
        $activeCount = ServicePackage::where('is_active', true)->count();

        return view('pages.admin.services.index', compact(
            'services',
            'totalServices',
            'groomingCount',
            'boardingCount',
            'vetCount',
            'activeCount'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'service_type' => 'required|in:grooming,boarding,vet',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'duration_label' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (ServicePackage::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $defaultDuration = match ($validated['service_type']) {
            'boarding' => 'Per Malam',
            'vet' => 'Per Sesi / Kunjungan',
            default => '60 Menit',
        };

        $service = ServicePackage::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'service_type' => $validated['service_type'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? 'Layanan terpadu berkualitas MEOW Pet Shop n Care.',
            'duration_label' => $validated['duration_label'] ?? $defaultDuration,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.services.index')
            ->with('status', "Paket layanan \"{$service->name}\" berhasil ditambahkan ke database!");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServicePackage $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'service_type' => 'required|in:grooming,boarding,vet',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'duration_label' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $service->update([
            'name' => $validated['name'],
            'service_type' => $validated['service_type'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? $service->description,
            'duration_label' => $validated['duration_label'] ?? $service->duration_label,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')
            ->with('status', "Paket layanan \"{$service->name}\" berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServicePackage $service): RedirectResponse
    {
        $name = $service->name;

        if ($service->bookings()->exists()) {
            $service->update(['is_active' => false]);

            return redirect()->route('admin.services.index')
                ->with('status', "Paket \"{$name}\" memiliki riwayat booking, sehingga statusnya dinonaktifkan (diarsipkan).");
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('status', "Paket layanan \"{$name}\" berhasil dihapus dari database!");
    }
}
