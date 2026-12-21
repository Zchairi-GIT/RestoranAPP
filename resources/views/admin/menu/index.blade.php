@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in h-full flex flex-col relative text-slate-800" x-data="{ deleteConfirmId: null }">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Menu</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola daftar hidangan dan harga restoran Anda.</p>
        </div>
        <a 
            href="{{ route('menu.create') }}"
            class="bg-primary hover:bg-primary-hover text-white py-2 px-4 rounded-xl text-sm font-medium transition-all shadow-sm flex items-center gap-2"
        >
            <i class="fas fa-plus"></i> Tambah Menu
        </a>
    </div>

    <!-- Desain Card Menu Responsif dengan Rounded Corner yang Sempurna -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 pb-8">
        @foreach($Menu as $item)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden group relative flex flex-col hover:shadow-md transition-all duration-300">
                
                <div x-show="deleteConfirmId === {{ $item->id }}" class="absolute inset-0 bg-white/95 z-20 flex flex-col items-center justify-center p-4 text-center fade-in backdrop-blur-sm" style="display: none;">
                    <p class="text-slate-800 font-medium mb-4">Hapus {{ $item->name }}?</p>
                    <div class="flex gap-3">
                        <button @click="deleteConfirmId = null" class="px-4 py-2 bg-slate-100 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-200 text-sm font-medium">Batal</button>
                        <form action="{{ route('menu.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 font-medium text-sm">Hapus</button>
                        </form>
                    </div>
                </div>

                <!-- 1. Gambar Menu -->
                <div class="relative h-48 sm:h-56 bg-slate-100 overflow-hidden shrink-0 flex items-center justify-center">
                    @if($item->image)
                        <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    @else
                        <div class="text-slate-400 font-bold text-2xl uppercase tracking-wider">{{ substr($item->name, 0, 3) }}</div>
                    @endif
                    <div class="absolute top-3 right-3 px-2 py-1 rounded-lg text-[10px] uppercase font-bold tracking-wider shadow-sm border {{ $item->stock < 10 ? 'text-red-600 bg-red-50 border-red-100' : 'text-slate-700 bg-white/90 backdrop-blur border-slate-100' }}">
                        Stok: {{ $item->stock }}
                    </div>
                </div>
                
                <!-- 2. Nama Menu (Teks Coklat Lembur Kuring) -->
                <div class="bg-white py-3 px-4 text-center z-10 relative border-b border-slate-100">
                    <h3 class="font-bold text-lembur-brown text-lg leading-tight truncate">{{ $item->name }}</h3>
                </div>

                <!-- 3. Baris Harga (Hijau Lembur, Harga Hijau Terang) -->
                <div class="bg-lembur-green py-3 px-4 flex items-center justify-between text-white">
                    <span class="font-bold text-sm tracking-wide">Harga</span>
                    <div class="flex-1 mx-3 border-b border-dashed border-white/20 relative top-[2px]"></div>
                    <span class="font-bold text-lembur-price text-sm md:text-base">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                </div>

                <!-- 4. Aksi Admin (Clean White Controls) -->
                <div class="p-4 flex flex-col bg-slate-50 mt-auto border-t border-slate-100">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 text-center">{{ $item->category }}</div>
                    <div class="flex justify-between gap-2">
                        <a href="{{ route('menu.edit', $item->id) }}" class="flex-1 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-[#faf6f2] hover:text-primary hover:border-[#f2e7dd] rounded-xl transition-all flex items-center justify-center">
                            <i class="fas fa-edit mr-1.5"></i> Edit
                        </a>
                        <button @click="deleteConfirmId = {{ $item->id }}" class="px-3 py-2 text-slate-400 bg-white border border-slate-200 hover:bg-red-50 hover:text-red-500 hover:border-red-200 rounded-xl transition-all flex items-center justify-center">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
