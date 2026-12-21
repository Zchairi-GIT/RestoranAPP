@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in h-full flex flex-col relative text-slate-800">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Input Menu Baru</h1>
            <p class="text-slate-500 text-sm mt-1">Tambahkan data hidangan dan harga restoran Anda.</p>
        </div>
        <a 
            href="{{ url('menu') }}"
            class="bg-slate-100 hover:bg-slate-200 text-slate-600 py-2 px-4 rounded-xl text-sm font-medium transition-all shadow-sm flex items-center gap-2"
        >
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm w-full max-w-2xl">
        <div class="p-6">
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Menu *</label>
                        <input type="text" name="name" required value="{{ old('name') }}" class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Misal: Ayam Goreng">
                        @error('name')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                        <select name="category" class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="Makanan" {{ old('category') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="Minuman" {{ old('category') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="Cemilan" {{ old('category') == 'Cemilan' ? 'selected' : '' }}>Cemilan</option>
                        </select>
                        @error('category')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp) *</label>
                            <input type="number" name="price" required min="0" value="{{ old('price') }}" class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="100000">
                            @error('price')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Stok Harian (Default)</label>
                            <input type="number" name="default_stock" min="0" value="{{ old('default_stock', 0) }}" class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Misal: 100">
                            <p class="text-[10px] text-slate-500 mt-1">Stok ini akan di-reset otomatis setiap hari jam 00:00.</p>
                            @error('default_stock')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Upload Gambar (Opsional)</label>
                        <input type="file" name="image" accept="image/*" class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl py-1.5 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                        @error('image')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="md:col-span-2 flex justify-end gap-3 mt-4 pt-4 border-t border-slate-100">
                    <a href="{{ url('menu') }}" class="px-4 py-2 bg-white border border-slate-300 rounded-xl text-slate-600 hover:bg-slate-50 transition-colors text-sm font-medium">Batal</a>
                    <button type="submit" class="px-5 py-2 bg-primary text-white rounded-xl hover:bg-primary-hover font-medium shadow-sm transition-colors text-sm">
                        Simpan Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
