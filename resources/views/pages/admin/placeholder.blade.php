@extends('layouts.admin')

@section('title', $title ?? 'Manajemen Modul')
@section('page_title', $title ?? 'Manajemen Modul')
@section('page_subtitle', $description ?? 'Halaman pengelolaan data MEOW Pet Shop.')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-stone-200/90 shadow-xs text-center space-y-5 max-w-3xl mx-auto my-8">
        <div class="w-16 h-16 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="{{ $icon ?? 'folder-clock' }}" class="w-8 h-8"></i>
        </div>
        
        <div class="space-y-2">
            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-orange-50 text-orange-700 border border-orange-200/60 uppercase tracking-wider">
                Tahap Pengembangan UI
            </span>
            <h2 class="text-2xl font-black text-[#131b2e] tracking-tight">
                {{ $title ?? 'Modul Admin' }}
            </h2>
            <p class="text-sm text-stone-500 max-w-md mx-auto leading-relaxed">
                {{ $description ?? 'Tampilan UI dan tabel manajemen untuk modul ini siap dirancang pada langkah berikutnya.' }}
            </p>
        </div>

        <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#131b2e] hover:bg-stone-800 text-white font-bold text-xs shadow-sm transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Dashboard Utama</span>
            </a>
        </div>
    </div>
</div>
@endsection
