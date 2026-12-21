@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in relative text-slate-800 pb-10">
    
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-1">Pengaturan Pembayaran</h1>
        <p class="text-slate-500 text-sm">Kelola informasi rekening bank dan QRIS untuk pembayaran pelanggan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Kartu Form QRIS -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex-1">
                <h3 class="font-bold text-lg text-slate-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-qrcode text-primary"></i> Metode Pembayaran QRIS
                </h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" id="formQris" class="flex flex-col h-full">
                    @csrf
                    @method('PUT')
                    <label class="block text-sm font-bold text-slate-700 mb-2">Gambar QRIS Saat Ini</label>
                    @if(isset($settings['qris_image']) && $settings['qris_image'])
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $settings['qris_image']) }}" alt="QRIS" class="w-48 h-48 object-contain rounded-xl border border-slate-200 shadow-sm p-2 bg-slate-50">
                        </div>
                    @else
                        <div class="mb-4 w-48 h-48 bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center text-slate-400 flex-col">
                            <i class="fas fa-qrcode text-3xl mb-2 text-slate-300"></i>
                            <span class="text-xs">Belum ada QRIS</span>
                        </div>
                    @endif
                    <input type="file" name="qris_image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer">
                    <p class="mt-2 text-xs text-slate-500 mb-6">Pilih gambar kode QR (Maks 2MB, JPG/PNG).</p>
                </form>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="submit" form="formQris" class="bg-primary hover:bg-primary-hover text-white font-bold py-2.5 px-6 rounded-xl transition-colors flex items-center gap-2 text-sm shadow-sm hover:shadow">
                    <i class="fas fa-save"></i> Simpan QRIS
                </button>
            </div>
        </div>

        <!-- Kartu Form Bank Transfer -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex-1">
                <h3 class="font-bold text-lg text-slate-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-university text-primary"></i> Metode Transfer Bank
                </h3>
                
                <form action="{{ route('admin.settings.update') }}" method="POST" id="formBank" class="flex flex-col gap-5 h-full">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Bank</label>
                        <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? 'BCA' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 transition-all" placeholder="Contoh: Bank BCA">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pemilik Rekening</label>
                        <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? 'WarungSunda' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 transition-all" placeholder="Contoh: A/N WarungSunda">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Rekening</label>
                        <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '1234567890' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-primary focus:ring focus:ring-primary/20 transition-all" placeholder="Contoh: 1234 5678 90">
                    </div>
                </form>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="submit" form="formBank" class="bg-primary hover:bg-primary-hover text-white font-bold py-2.5 px-6 rounded-xl transition-colors flex items-center gap-2 text-sm shadow-sm hover:shadow">
                    <i class="fas fa-save"></i> Simpan Rekening
                </button>
            </div>
        </div>

    </div>

</div>
@endsection
