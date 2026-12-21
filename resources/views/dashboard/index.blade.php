@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in space-y-6 relative text-slate-800" x-data="{ detailModal: null }">

    <!-- Modal Detail -->
    <div x-show="detailModal" class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm fade-in px-4" style="display: none;">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-md overflow-hidden relative flex flex-col p-6" @click.away="detailModal = null">
            <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-4">
                <h3 class="text-lg font-bold text-slate-800">Detail <span x-text="detailModal?.order_code"></span></h3>
                <button @click="detailModal = null" class="text-slate-400 hover:text-red-500 bg-slate-50 hover:bg-red-50 p-1.5 rounded-full transition-colors">
                    <i class="fas fa-times text-sm px-0.5"></i>
                </button>
            </div>
            <div class="space-y-2.5 mb-6 max-h-[60vh] overflow-y-auto custom-scrollbar pr-2">
                <template x-if="detailModal">
                    <template x-for="item in detailModal.items.split(',').map(i => i.trim())" :key="item">
                        <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <div class="w-2 h-2 bg-primary rounded-full shrink-0"></div>
                            <span class="text-sm font-medium text-slate-700" x-text="item"></span>
                        </div>
                    </template>
                </template>
            </div>
            <button @click="detailModal = null" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-sm transition-colors">
                Tutup
            </button>
        </div>
    </div>

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-slate-800">Ringkasan Hari Ini</h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Pendapatan Hari Ini</p>
                    <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-primary text-white shadow-sm">
                    <i class="fas fa-wallet text-lg"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Total Pesanan</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $totalPesanan }}</h3>
                </div>
                <div class="p-3 rounded-xl bg-blue-500 text-white shadow-sm">
                    <i class="fas fa-shopping-bag text-lg"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Rata-rata Ulasan</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-2xl font-bold text-slate-800">{{ number_format($ratingRataRata, 1) }}</h3>
                        <div class="flex items-center text-brand-gold text-xs">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="p-3 rounded-xl bg-brand-gold text-white shadow-sm">
                    <i class="fas fa-star-half-alt text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Pendapatan -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <h2 class="text-lg font-bold text-slate-800 mb-4">Grafik Pendapatan (7 Hari Terakhir)</h2>
        <div class="relative h-72 w-full">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-lg font-bold text-slate-800">Pesanan Terbaru</h2>
        </div>
        <div class="overflow-x-auto custom-scrollbar flex-1">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">ID Pesanan</th>
                        <th class="px-6 py-4 font-bold">Item</th>
                        <th class="px-6 py-4 font-bold">Total</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse($orders as $order)
                        @php
                            $statusMap = [
                                'pending' => ['icon' => 'clock', 'text' => 'PENDING', 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
                                'cooking' => ['icon' => 'fire', 'text' => 'COOKING', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                'ready' => ['icon' => 'bell', 'text' => 'READY', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                                'completed' => ['icon' => 'check-circle', 'text' => 'COMPLETED', 'class' => 'bg-green-50 text-green-600 border-green-200'],
                            ];
                            $status = $statusMap[$order->status] ?? ['icon' => 'circle', 'text' => strtoupper($order->status), 'class' => 'bg-gray-100 text-gray-600 border-gray-200'];
                            
                            $itemList = array_map('trim', explode(',', $order->items));
                            $previewItems = array_slice($itemList, 0, 2);
                            $remainingItems = count($itemList) - 2;
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors duration-200">
                            <td class="px-6 py-4 font-bold text-slate-800 align-top">{{ $order->order_code }}</td>
                            <td class="px-6 py-4 min-w-[200px] align-top">
                                <div class="flex flex-col gap-1.5">
                                    @foreach($previewItems as $item)
                                    <div class="flex items-start gap-1.5 text-sm text-slate-600">
                                        <span class="text-slate-400 mt-0.5">•</span>
                                        <span class="leading-tight">{{ $item }}</span>
                                    </div>
                                    @endforeach
                                    
                                    @if($remainingItems > 0)
                                    <button 
                                        @click="detailModal = {{ json_encode($order) }}"
                                        class="text-[11px] text-primary font-bold hover:text-primary-hover transition-colors text-left mt-1 w-max bg-[#faf6f2] px-2 py-1 rounded border border-[#f2e7dd]"
                                    >
                                        +{{ $remainingItems }} item lainnya
                                    </button>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800 align-top">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap align-top">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1.5 border shadow-sm {{ $status['class'] }}">
                                    <i class="fas fa-{{ $status['icon'] }} text-[10px]"></i> 
                                    {{ $status['text'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                <i class="fas fa-search text-4xl mb-3 opacity-50"></i>
                                <p>Tidak ada pesanan yang sesuai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const chartDates = {!! json_encode($chartDates) !!};
        const chartRevenues = {!! json_encode($chartRevenues) !!};
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartDates,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: chartRevenues,
                    borderColor: '#f97316', // Orange-500 (Assuming it's close to your primary color)
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#f97316',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [5, 5],
                            color: '#f1f5f9'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
