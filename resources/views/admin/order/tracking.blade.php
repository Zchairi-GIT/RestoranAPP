@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in h-full flex flex-col" x-data="{
        refreshInterval: null,
        init() {
            this.refreshInterval = setInterval(() => {
                window.location.reload();
            }, 15000); // refresh every 15 seconds
        }
    }">
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Tracking Pesanan</h1>
            <p class="text-slate-500 text-sm">Monitor status pesanan secara real-time (Otomatis refresh setiap 15 detik).</p>
        </div>
        <div>
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-50 text-green-600 text-xs font-bold border border-green-200 shadow-sm">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                </span>
                LIVE TRACKING AKTIF
            </span>
        </div>
    </div>

    @php
        $pending = $orders->where('status', 'pending');
        $cooking = $orders->where('status', 'cooking');
        $ready = $orders->where('status', 'ready');
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 flex-1 items-start min-h-[500px]">
        
        <!-- PENDING (MENUNGGU) -->
        <div class="bg-slate-100 rounded-3xl p-5 min-h-[500px] flex flex-col border border-slate-200 shadow-inner relative">
            <div class="flex items-center justify-between mb-5 px-2">
                <h3 class="font-bold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-clock text-slate-400"></i> MENUNGGU
                </h3>
                <span class="bg-white text-slate-600 px-3 py-1 rounded-full shadow-sm text-xs font-bold border border-slate-200">
                    {{ $pending->count() }}
                </span>
            </div>
            
            <div class="space-y-4 overflow-y-auto custom-scrollbar pr-1 pb-4 flex-1">
                @forelse($pending as $order)
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-slate-400 transition-transform hover:-translate-y-1">
                        <div class="flex justify-between items-start mb-3">
                            <span class="font-bold text-slate-800">{{ $order->order_code }}</span>
                            <span class="text-xs font-medium text-slate-500 bg-slate-50 px-2 py-1 rounded">{{ $order->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm text-slate-600 mb-4 space-y-1.5 font-medium">
                            @foreach(explode(',', $order->items) as $item)
                                <div class="flex items-start gap-2">
                                    <i class="fas fa-utensils text-slate-300 mt-1 text-[10px]"></i> {{ trim($item) }}
                                </div>
                            @endforeach
                        </div>
                        <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin memproses (Mulai Masak) pesanan {{ $order->order_code }}?');">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="cooking">
                            <button type="submit" class="w-full py-2.5 bg-blue-500 hover:bg-blue-600 text-white text-sm font-bold rounded-xl transition-all shadow-sm">
                                <i class="fas fa-fire mr-1"></i> Mulai Masak
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex-1 flex flex-col items-center justify-center text-slate-400 p-8 text-center h-full">
                        <i class="fas fa-receipt mb-3 text-3xl"></i>
                        <p class="text-sm">Tidak ada pesanan baru.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- COOKING (DIMASAK) -->
        <div class="bg-blue-50/50 rounded-3xl p-5 min-h-[500px] flex flex-col border border-blue-100 shadow-inner relative">
            <div class="flex items-center justify-between mb-5 px-2">
                <h3 class="font-bold text-blue-700 flex items-center gap-2">
                    <i class="fas fa-fire text-blue-500 animate-pulse"></i> SEDANG DIMASAK
                </h3>
                <span class="bg-white text-blue-600 px-3 py-1 rounded-full shadow-sm text-xs font-bold border border-blue-200">
                    {{ $cooking->count() }}
                </span>
            </div>
            
            <div class="space-y-4 overflow-y-auto custom-scrollbar pr-1 pb-4 flex-1">
                @forelse($cooking as $order)
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-blue-400 transition-transform hover:-translate-y-1">
                        <div class="flex justify-between items-start mb-3">
                            <span class="font-bold text-slate-800">{{ $order->order_code }}</span>
                            <span class="text-xs font-medium text-slate-500 bg-slate-50 px-2 py-1 rounded">{{ $order->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm text-slate-600 mb-4 space-y-1.5 font-medium">
                            @foreach(explode(',', $order->items) as $item)
                                <div class="flex items-start gap-2">
                                    <i class="fas fa-utensils text-blue-300 mt-1 text-[10px]"></i> {{ trim($item) }}
                                </div>
                            @endforeach
                        </div>
                        <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Apakah pesanan {{ $order->order_code }} sudah selesai dimasak?');">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="ready">
                            <button type="submit" class="w-full py-2.5 bg-yellow-400 hover:bg-yellow-500 text-yellow-900 text-sm font-bold rounded-xl transition-all shadow-sm">
                                <i class="fas fa-bell mr-1"></i> Selesai Masak
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex-1 flex flex-col items-center justify-center text-blue-300 p-8 text-center h-full">
                        <i class="fas fa-fire-burner mb-3 text-3xl"></i>
                        <p class="text-sm">Tidak ada pesanan yang sedang dimasak.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- READY (SIAP) -->
        <div class="bg-green-50/50 rounded-3xl p-5 min-h-[500px] flex flex-col border border-green-100 shadow-inner relative">
            <div class="flex items-center justify-between mb-5 px-2">
                <h3 class="font-bold text-green-700 flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i> SIAP DIAMBIL / ANTAR
                </h3>
                <span class="bg-white text-green-600 px-3 py-1 rounded-full shadow-sm text-xs font-bold border border-green-200">
                    {{ $ready->count() }}
                </span>
            </div>
            
            <div class="space-y-4 overflow-y-auto custom-scrollbar pr-1 pb-4 flex-1">
                @forelse($ready as $order)
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 border-l-4 border-l-green-400 transition-transform hover:-translate-y-1">
                        <div class="flex justify-between items-start mb-3">
                            <span class="font-bold text-slate-800">{{ $order->order_code }}</span>
                            <span class="text-xs font-medium text-slate-500 bg-slate-50 px-2 py-1 rounded">{{ $order->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm text-slate-600 mb-3 space-y-1.5 font-medium">
                            @foreach(explode(',', $order->items) as $item)
                                <div class="flex items-start gap-2">
                                    <i class="fas fa-utensils text-green-300 mt-1 text-[10px]"></i> {{ trim($item) }}
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mb-4 p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-{{ $order->pengiriman == 'diantar' ? 'motorcycle' : 'store' }} text-primary"></i>
                                <span class="font-bold uppercase text-slate-700">{{ $order->pengiriman }}</span>
                            </div>
                            @if($order->pengiriman == 'diantar')
                                <div class="mt-1.5 pt-1.5 border-t border-slate-200">
                                    <span class="font-medium">{{ $order->no_hp }}</span><br>
                                    <span class="text-slate-500">{{ $order->alamat }}</span>
                                </div>
                            @endif
                        </div>

                        <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Yakin pesanan {{ $order->order_code }} sudah diserahkan kepada pelanggan? Status ini tidak dapat dibatalkan.');">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="w-full py-2.5 bg-green-500 hover:bg-green-600 text-white text-sm font-bold rounded-xl transition-all shadow-sm">
                                <i class="fas fa-check-double mr-1"></i> Selesaikan
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex-1 flex flex-col items-center justify-center text-green-400 p-8 text-center h-full">
                        <i class="fas fa-box-open mb-3 text-3xl"></i>
                        <p class="text-sm">Tidak ada pesanan yang siap.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
