@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 fade-in h-full flex flex-col relative text-slate-800" x-data="adminOrders" x-init="initPolling()">

    <!-- Toast Notifikasi Pesanan Baru -->
    <div x-show="newOrderNotification" x-transition class="fixed top-20 left-1/2 -translate-x-1/2 z-[100] bg-primary text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 cursor-pointer hover:bg-primary-hover transition-colors" @click="window.location.reload()" style="display: none;">
        <i class="fas fa-bell animate-bounce text-xl"></i>
        <span class="font-bold">Ada Pesanan Baru! Klik untuk memuat ulang.</span>
    </div>

    <!-- Modal Konfirmasi -->
    <div x-show="confirmModal" class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm fade-in px-4" style="display: none;">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-sm overflow-hidden relative flex flex-col p-6 text-center" @click.away="confirmModal = null">
            <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-blue-50 mb-4 border border-blue-100">
                <i class="fas fa-question-circle text-blue-500 text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">Konfirmasi Status</h3>
            <p class="text-slate-500 text-sm mb-6" x-text="confirmModal?.message"></p>
            <div class="flex gap-3 justify-center">
                <button @click="confirmModal = null" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg text-sm font-medium hover:bg-slate-200 transition-colors w-full">
                    Batal
                </button>
                <form :action="confirmModal?.action" method="POST" class="w-full">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" :value="confirmModal?.newStatus">
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-hover transition-colors w-full shadow-sm">
                        Ya, Lanjutkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div x-show="detailModal" class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm fade-in px-4" style="display: none;">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-md overflow-hidden relative flex flex-col p-6" @click.away="detailModal = null">
            <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-4">
                <h3 class="text-lg font-bold text-slate-800">Detail Pesanan <span x-text="detailModal?.order_code"></span></h3>
                <button @click="detailModal = null" class="text-slate-400 hover:text-red-500 bg-slate-50 hover:bg-red-50 p-1.5 rounded-full transition-colors">
                    <i class="fas fa-times text-sm px-0.5"></i>
                </button>
            </div>
            
            <!-- Info Pengiriman di Modal -->
            <template x-if="detailModal?.pengiriman">
                <div class="mb-4 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                    <div class="text-xs font-bold text-blue-800 mb-1 uppercase tracking-wider">Metode: <span x-text="detailModal.pengiriman"></span></div>
                    <template x-if="detailModal.pengiriman.toLowerCase().includes('antar') && detailModal.alamat">
                        <div class="flex items-start gap-2 mt-2">
                            <i class="fas fa-map-marker-alt text-red-500 mt-0.5"></i>
                            <span class="text-sm text-blue-900 leading-tight" x-text="detailModal.alamat"></span>
                        </div>
                    </template>
                </div>
            </template>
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

    <!-- Modal Gambar Bukti Pembayaran -->
    <template x-teleport="body">
        <div x-show="imageModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/90 backdrop-blur-md fade-in px-4" x-transition.opacity style="display: none;">
            <div class="relative max-w-3xl w-full" @click.away="imageModal = null">
                <button @click="imageModal = null" class="absolute -top-12 right-0 text-white hover:text-red-400 bg-slate-800 hover:bg-slate-700 p-2 rounded-full transition-colors w-10 h-10 flex items-center justify-center border border-slate-600">
                    <i class="fas fa-times text-lg"></i>
                </button>
                <img :src="imageModal" class="w-full h-auto max-h-[85vh] object-contain rounded-xl shadow-2xl border border-slate-700" alt="Bukti Pembayaran">
            </div>
        </div>
    </template>

    <!-- Modal Alamat -->
    <div x-show="addressModal" class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm fade-in px-4" style="display: none;">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl w-full max-w-sm overflow-hidden relative flex flex-col p-6" @click.away="addressModal = null">
            <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-4">
                <h3 class="text-lg font-bold text-slate-800">Alamat Pengiriman</h3>
                <button @click="addressModal = null" class="text-slate-400 hover:text-red-500 bg-slate-50 hover:bg-red-50 p-1.5 rounded-full transition-colors">
                    <i class="fas fa-times text-sm px-0.5"></i>
                </button>
            </div>
            <div class="mb-6">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Order <span x-text="addressModal?.order_code"></span></div>
                <div class="flex items-start gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <i class="fas fa-map-marker-alt text-red-500 mt-1 text-lg"></i>
                    <p class="text-sm text-slate-700 leading-relaxed font-medium" x-text="addressModal?.alamat"></p>
                </div>
            </div>
            <button @click="addressModal = null" class="w-full py-2.5 bg-primary hover:bg-primary-hover text-white font-bold rounded-lg text-sm transition-colors shadow-sm">
                Tutup
            </button>
        </div>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-1">Data Pesanan</h1>
        <p class="text-slate-500 text-sm">Kelola semua pesanan masuk dari pelanggan Anda.</p>
    </div>

    @if($orders->isEmpty())
        <div class="flex-1 flex flex-col items-center justify-center bg-white rounded-xl shadow-sm border border-slate-200 p-8 text-center min-h-[400px]">
            <div class="w-20 h-20 bg-[#faf6f2] rounded-full flex items-center justify-center mb-4 border border-[#f2e7dd]">
                <i class="fas fa-receipt text-4xl text-primary"></i>
            </div>
            <h2 class="text-xl font-bold text-slate-800 mb-1">Belum ada pesanan</h2>
            <p class="text-slate-500 text-sm">Belum ada pesanan masuk dari pelanggan.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex-1 flex flex-col">
            <div class="overflow-x-auto custom-scrollbar flex-1">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-slate-50 text-slate-500 text-xs uppercase tracking-wider z-10 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 font-bold">ID Pesanan</th>
                            <th class="px-6 py-4 font-bold">Tanggal & Waktu</th>
                            <th class="px-6 py-4 font-bold">Item</th>
                            <th class="px-6 py-4 font-bold">Pembayaran</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold">Total</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-100">
                        @foreach($orders as $order)
                            @php
                                $statusMap = [
                                    'pending' => ['icon' => 'clock', 'text' => 'PENDING', 'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
                                    'cooking' => ['icon' => 'fire', 'text' => 'COOKING', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                    'ready' => ['icon' => 'bell', 'text' => 'READY', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                                    'completed' => ['icon' => 'check-circle', 'text' => 'COMPLETED', 'class' => 'bg-green-50 text-green-600 border-green-200'],
                                    'dibatalkan' => ['icon' => 'times-circle', 'text' => 'DIBATALKAN', 'class' => 'bg-red-50 text-red-600 border-red-200'],
                                ];
                                $status = $statusMap[$order->status] ?? ['icon' => 'circle', 'text' => strtoupper($order->status), 'class' => 'bg-gray-100 text-gray-600 border-gray-200'];
                                
                                $itemList = array_map('trim', explode(',', $order->items));
                                $previewItems = array_slice($itemList, 0, 2);
                                $remainingItems = count($itemList) - 2;
                                
                                $iconPayment = strtolower($order->payment_method) === 'qris' ? 'wallet' : (strtolower($order->payment_method) === 'tunai' ? 'money-bill-wave' : 'university');
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition-colors duration-200 group cursor-default">
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    <div class="font-bold text-slate-800">{{ $order->order_code }}</div>
                                    
                                    @if(isset($order->no_hp) && $order->no_hp)
                                    @php
                                        $itemsArray = array_map('trim', explode(',', $order->items));
                                        $itemsList = "• " . implode("\n• ", $itemsArray);
                                        $formattedTotal = number_format($order->total, 0, ',', '.');
                                        
                                        $waText = "Halo, Kak! \n\n" .
                                                  "Kami dari *WarungSunda*.\n\n" .
                                                  "Terima kasih telah memesan di WarungSunda. Berikut detail pesanan Kakak:\n\n" .
                                                  " *ID Pesanan:* *$order->order_code*\n" .
                                                  " *Pesanan:*\n" .
                                                  $itemsList . "\n\n" .
                                                  " *Total Tagihan:* *Rp$formattedTotal*\n\n" .
                                                  "Apakah pesanan yang Kakak terima sudah sesuai? \n\n" .
                                                  "Silakan balas:\n" .
                                                  " *Sudah Sesuai* jika pesanan sudah diterima dengan baik.\n" .
                                                  " *Belum Sesuai* jika terdapat kendala pada pesanan.\n\n" .
                                                  "Terima kasih atas kepercayaannya. Selamat menikmati hidangan dari WarungSunda! ";
                                    @endphp
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $order->no_hp) }}?text={{ urlencode($waText) }}" target="_blank" class="flex w-max items-center gap-1 mt-1.5 text-xs text-green-600 hover:text-green-700 bg-green-50 hover:bg-green-100 px-2 py-1 rounded-md transition-colors border border-green-200">
                                        <i class="fab fa-whatsapp font-bold text-sm"></i>
                                        <span>{{ $order->no_hp }}</span>
                                    </a>
                                    @endif

                                    @if(isset($order->pengiriman))
                                        @if(Str::contains(strtolower($order->pengiriman), 'antar'))
                                            <button @click="addressModal = {{ json_encode(['alamat' => $order->alamat ?? 'Alamat tidak diisi oleh pelanggan', 'order_code' => $order->order_code]) }}" class="mt-2 text-[11px] font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-2 py-1 rounded flex items-center gap-1 w-max cursor-pointer transition-colors shadow-sm">
                                                <i class="fas fa-motorcycle"></i>
                                                Diantar (Lihat Alamat)
                                            </button>
                                        @else
                                            <div class="mt-2 text-[11px] font-bold text-slate-600 bg-slate-100 border border-slate-200 px-2 py-1 rounded flex items-center gap-1 w-max">
                                                @if(Str::contains(strtolower($order->pengiriman), 'ambil'))
                                                    <i class="fas fa-shopping-bag text-primary"></i>
                                                @else
                                                    <i class="fas fa-utensils text-primary"></i>
                                                @endif
                                                {{ str_replace('_', ' ', $order->pengiriman) }}
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    <div class="font-medium text-slate-700">{{ \Carbon\Carbon::parse($order->order_date)->translatedFormat('d M Y') }}</div>
                                    <div class="text-slate-500 text-xs mt-0.5">{{ $order->created_at->format('H:i') }} WIB</div>
                                </td>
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
                                            class="text-[11px] text-primary font-bold hover:text-primary-hover transition-colors text-left mt-1 w-max bg-[#faf6f2] hover:bg-[#f2e7dd] px-2 py-1 rounded border border-[#f2e7dd]"
                                        >
                                            +{{ $remainingItems }} item lainnya
                                        </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i class="fas fa-{{ $iconPayment }} text-slate-400 w-4 text-center"></i>
                                        <span class="font-medium text-sm">{{ $order->payment_method ?: '-' }}</span>
                                    </div>
                                    @if(in_array(strtolower($order->payment_method), ['qris', 'transfer']))
                                        @if($order->bukti_pembayaran)
                                            <button @click="imageModal = '{{ asset('storage/' . $order->bukti_pembayaran) }}'" class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded border border-green-200 hover:bg-green-100 transition-colors">
                                                <i class="fas fa-image"></i> Lihat Bukti
                                            </button>
                                        @else
                                            <span class="mt-2 inline-flex items-center gap-1 text-[11px] font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded border border-amber-200">
                                                <i class="fas fa-clock"></i> Menunggu Bukti
                                            </span>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1.5 border shadow-sm {{ $status['class'] }}">
                                        <i class="fas fa-{{ $status['icon'] }} text-[10px]"></i> 
                                        {{ $status['text'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap align-top">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminOrders', () => ({
            detailModal: null,
            confirmModal: null,
            imageModal: null,
            addressModal: null,
            lastId: {{ \App\Models\Order::max('id') ?? 0 }},
            newOrderNotification: false,
            
            initPolling() {
                setInterval(() => {
                    fetch(`{{ route('order.checkNew') }}?last_id=${this.lastId}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.new_order && !this.newOrderNotification) {
                                this.newOrderNotification = true;
                                // Suara diputar secara global oleh topbar notification di app.blade.php
                            }
                        })
                        .catch(err => console.error(err));
                }, 10000);
            }
        }));
    });
</script>
@endpush
