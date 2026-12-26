@extends('layouts.admin')

@section('title', 'Kelola Halaman Website')
@section('page_title', 'Konten Website')
@section('page_subtitle', 'Atur banner slider Beranda, seluruh konten Tentang Kami (kecuali banner CTA), serta halaman Lokasi & Kontak.')

@section('content')
<div class="space-y-6 max-w-6xl">

    @if ($errors->any())
        <div class="p-4 sm:p-5 rounded-2xl bg-red-50 border border-red-200 text-red-800 space-y-1.5 text-xs sm:text-sm font-medium shadow-xs">
            <div class="flex items-center gap-2 font-bold text-red-900">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                <span>Terdapat kesalahan pada input:</span>
            </div>
            <ul class="list-disc list-inside pl-7 space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Mobile Underline Navigation Tabs (< sm) -->
    <nav class="sm:hidden grid grid-cols-3 border-b border-[#E2E0D8]" aria-label="Menu Konten Website">
        <a href="{{ route('admin.content.index', ['tab' => 'banners']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'banners' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="images" class="w-4 h-4"></i>
            <span class="leading-none">Banner</span>
        </a>

        <a href="{{ route('admin.content.index', ['tab' => 'about']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'about' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="info" class="w-4 h-4"></i>
            <span class="leading-none">Tentang</span>
        </a>

        <a href="{{ route('admin.content.index', ['tab' => 'location']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'location' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span class="leading-none">Lokasi</span>
        </a>
    </nav>

    <!-- Desktop Tab Navigation -->
    <div class="hidden sm:flex flex-wrap items-center gap-2 bg-[#FCFAF6] p-2 rounded-2xl border border-[#E2E0D8] shadow-xs w-fit">
        <a href="{{ route('admin.content.index', ['tab' => 'banners']) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'banners' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
            <i data-lucide="images" class="w-4 h-4"></i>
            <span>Banner Beranda</span>
        </a>

        <a href="{{ route('admin.content.index', ['tab' => 'about']) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'about' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
            <i data-lucide="info" class="w-4 h-4"></i>
            <span>Tentang Kami</span>
        </a>

        <a href="{{ route('admin.content.index', ['tab' => 'location']) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'location' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>Lokasi & Kontak</span>
        </a>
    </div>

    @if ($activeTab === 'banners')
        @include('pages.admin.content._banners')
    @elseif ($activeTab === 'about')
        @include('pages.admin.content._about')
    @elseif ($activeTab === 'location')
        @include('pages.admin.content._location')
    @endif

</div>
@endsection
