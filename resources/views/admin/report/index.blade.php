@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in h-full flex flex-col text-slate-800">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Laporan Penjualan</h1>
            <p class="text-slate-500 text-sm">Riwayat transaksi dan pendapatan.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('report.excel', request()->query()) }}" class="py-2 px-4 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-medium shadow-sm flex items-center gap-2 transition-colors">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
            <a href="{{ route('report.pdf', request()->query()) }}" target="_blank" class="py-2 px-4 bg-primary hover:bg-primary-hover text-white rounded-xl text-sm font-medium shadow-sm flex items-center gap-2 transition-colors">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-sm text-slate-500 font-medium">Total Pendapatan</p>
            <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-sm text-slate-500 font-medium">Total Transaksi</p>
            <h3 class="text-2xl font-bold text-slate-800">{{ number_format($totalTransaksi) }} Pesanan</h3>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <p class="text-sm text-slate-500 font-medium">Rata-rata Pesanan</p>
            <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($rataRata, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="flex-1 flex flex-col bg-white p-2 rounded-xl shadow-sm border border-slate-200">
        <div class="flex-1 flex flex-col overflow-hidden min-h-[400px]">
            <div class="px-4 py-4 flex flex-wrap justify-between items-center gap-4 border-b border-slate-100 bg-slate-50/50 rounded-t-lg">
                <h2 class="text-lg font-bold text-slate-800">Detail Transaksi</h2>
                <div class="flex gap-3 items-center">
                    <form action="" method="GET" class="flex items-center gap-2" id="filterForm">
                        <span class="text-sm text-slate-500">Tanggal:</span>
                        <input 
                            type="date" 
                            name="filter_date"
                            value="{{ request('filter_date') ?: date('Y-m-d') }}"
                            onchange="document.getElementById('filterForm').submit()"
                            class="bg-white border border-slate-300 rounded-xl py-1.5 px-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" 
                        />
                        @if(request('filter_date'))
                            <a href="{{ route('report.index') }}" class="text-xs text-red-500 hover:text-red-700 font-medium bg-red-50 px-3 py-2 rounded-xl border border-red-100 ml-2">
                                Hapus
                            </a>
                        @endif
                    </form>
                </div>
            </div>
            
            <div class="overflow-x-auto custom-scrollbar flex-1 p-2 bg-white">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-slate-50 z-10 border-y border-slate-200">
                        <tr class="text-slate-500 text-xs font-bold uppercase tracking-wider">
                            <th class="px-5 py-4">ID Transaksi</th>
                            <th class="px-5 py-4">Tanggal & Waktu</th>
                            <th class="px-5 py-4">Detail Pesanan</th>
                            <th class="px-5 py-4 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-100">
                        @forelse($orders as $data)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-4 font-bold text-slate-800">{{ $data->order_code }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-slate-700">{{ \Carbon\Carbon::parse($data->order_date)->translatedFormat('d M Y') }}</div>
                                    <div class="text-slate-500 text-xs mt-1">{{ $data->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-5 py-4 text-slate-600 max-w-sm leading-relaxed">{{ $data->items }}</td>
                                <td class="px-5 py-4 font-bold text-slate-800 text-right text-base">
                                    Rp {{ number_format($data->total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center text-slate-500">
                                    <i class="fas fa-calendar-times text-4xl mb-3 opacity-30"></i>
                                    <p>Tidak ada transaksi.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
