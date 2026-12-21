<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pesanan Saya - WarungSunda</title>
        
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'brand-cream': '#D2B48C', 
                            'brand-cokelat' : '#B05E27',
                            'brand-gold': '#FFB22C', 
                            'brand-dark': '#2C1810',  
                            'brand-light': '#FDFBF7'  
                        }
                    }
                }
            }
        </script>
        
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
        
        <style>
            body { font-family: 'Poppins', sans-serif; }
            h1, h2, h3, .font-playfair { font-family: 'Playfair Display', serif; }
        </style>
    </head>
    <body class="bg-brand-light text-brand-dark flex flex-col min-h-screen" x-data="{ 
            activeFilter: 'semua',
            statuses: {
                @foreach($orders as $o)
                    {{ $o->id }}: {
                        display: '{{ $o->status == 'ready' ? ($o->pengiriman == 'diantar' ? 'shipping' : 'ready') : $o->status }}',
                        raw: '{{ $o->status }}'
                    },
                @endforeach
            },
            get hasVisibleOrders() {
                if(this.activeFilter === 'semua') return Object.keys(this.statuses).length > 0;
                if(this.activeFilter === 'ready_shipping') {
                    return Object.values(this.statuses).some(s => s.display === 'ready' || s.display === 'shipping');
                }
                return Object.values(this.statuses).some(s => s.display === this.activeFilter);
            },
            init() {
                // Polling API setiap 10 detik
                setInterval(() => {
                    fetch('{{ route('pelanggan.order.apiStatus') }}')
                        .then(res => res.json())
                        .then(data => {
                            data.forEach(apiOrder => {
                                if (this.statuses[apiOrder.id]) {
                                    let newDisplay = apiOrder.status;
                                    if (newDisplay === 'ready') {
                                        newDisplay = apiOrder.pengiriman === 'diantar' ? 'shipping' : 'ready';
                                    }
                                    
                                    if (this.statuses[apiOrder.id].raw !== apiOrder.status) {
                                        this.statuses[apiOrder.id].raw = apiOrder.status;
                                        this.statuses[apiOrder.id].display = newDisplay;
                                    }
                                }
                            });
                        });
                }, 10000);
            },
            imageModal: null
        }">

        <!-- Modal Gambar Bukti Pembayaran -->
        <template x-teleport="body">
            <div x-show="imageModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/90 backdrop-blur-md px-4" x-transition.opacity style="display: none;">
                <div class="relative max-w-2xl w-full" @click.away="imageModal = null">
                    <button @click="imageModal = null" class="absolute -top-12 right-0 text-white hover:text-red-400 bg-slate-800 hover:bg-slate-700 p-2 rounded-full transition-colors w-10 h-10 flex items-center justify-center border border-slate-600">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                    <img :src="imageModal" class="w-full h-auto max-h-[85vh] object-contain rounded-xl shadow-2xl border border-slate-700" alt="Bukti Pembayaran">
                </div>
            </div>
        </template>

        <!-- Navbar -->
        <nav class="bg-[#6F4E37] shadow-lg sticky top-0 z-40 w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-brand-cream hidden md:block">
                            Warung<span class="text-brand-gold">Sunda</span> 
                        </h1>
                        <a href="{{ route('pelanggan.home') }}" class="md:hidden w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-brand-cream transition-colors">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                    
                    <div class="flex-1 overflow-x-auto flex items-center md:justify-center px-4 custom-scrollbar-hide gap-2">   
                        <template x-for="filter in [
                            { id: 'semua', name: 'Semua' },
                            { id: 'pending', name: 'Menunggu' },
                            { id: 'cooking', name: 'Sedang Dimasak' },
                            { id: 'ready_shipping', name: 'Siap/Diantar' },
                            { id: 'completed', name: 'Selesai' },
                            { id: 'diterima', name: 'Diterima & Ulasan' },
                            { id: 'dibatalkan', name: 'Dibatalkan' }
                        ]">
                            <button @click="activeFilter = filter.id" 
                                    :class="activeFilter === filter.id ? 'text-brand-gold font-bold drop-shadow-md' : 'text-white font-medium hover:text-brand-gold'" 
                                    class="px-4 py-1.5 text-sm whitespace-nowrap transition-colors duration-300"
                                    x-text="filter.name">
                            </button>
                        </template>
                    </div>

                    <div class="flex items-center gap-4 sm:gap-6">
                        @auth
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false" class="flex items-center justify-center w-10 h-10 rounded-full bg-brand-gold/20 text-brand-gold border-2 border-brand-gold hover:bg-brand-gold hover:text-brand-dark transition-all duration-300 shadow-lg">
                                    <i class="fas fa-user"></i>
                                </button>
                                
                                <div x-show="open" x-transition.opacity.duration.300ms class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50" style="display: none;">
                                    <div class="px-4 py-3 bg-slate-50 border-b border-slate-100">
                                        <p class="text-xs text-slate-500 font-medium">Masuk sebagai</p>
                                        <p class="text-sm font-bold text-brand-dark truncate">{{ auth()->user()->name }}</p>
                                    </div>
                                    <a href="{{ route('pelanggan.home') }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-brand-cream hover:text-white transition-colors">
                                        <i class="fas fa-home mr-2 w-4 text-center"></i> Kembali ke Beranda
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="block border-t border-slate-100">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium">
                                            <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-8">
            
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-4">
                    <h2 class="text-3xl font-playfair font-bold text-brand-dark">Pesanan Saya</h2>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-50 text-green-700 border border-green-200 rounded-xl p-4 mb-6 text-sm flex items-center gap-3 shadow-sm">
                    <i class="fas fa-check-circle text-lg text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 text-red-700 border border-red-200 rounded-xl p-4 mb-6 text-sm flex items-center gap-3 shadow-sm">
                    <i class="fas fa-exclamation-circle text-lg text-red-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($orders->count() > 0)
                <div class="grid gap-6" x-show="hasVisibleOrders">
                    @foreach($orders as $order)
                        <div x-data="{ showCancelModal: false }" 
                             x-show="activeFilter === 'semua' || activeFilter === statuses[{{ $order->id }}].display || (activeFilter === 'ready_shipping' && (statuses[{{ $order->id }}].display === 'ready' || statuses[{{ $order->id }}].display === 'shipping'))"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden transition-transform hover:-translate-y-1 hover:shadow-xl relative">
                            
                            <div class="p-6 sm:p-8">
                                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6 pb-6 border-b border-slate-100">
                                    <div>
                                        <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">Kode Pesanan</p>
                                        <h3 class="text-xl font-bold text-brand-dark">{{ $order->order_code }}</h3>
                                        <p class="text-sm text-slate-500 mt-1"><i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d F Y, H:i') }}</p>
                                    </div>
                                    <div class="flex flex-col items-start sm:items-end gap-2">
                                        <!-- Reactive Badges -->
                                        <template x-if="statuses[{{ $order->id }}].raw === 'pending'">
                                            <span class="px-4 py-1.5 rounded-full bg-yellow-100 text-yellow-700 text-sm font-bold border border-yellow-200">
                                                <i class="fas fa-clock mr-1"></i> Menunggu
                                            </span>
                                        </template>
                                        <template x-if="statuses[{{ $order->id }}].raw === 'cooking'">
                                            <span class="px-4 py-1.5 rounded-full bg-orange-100 text-orange-700 text-sm font-bold border border-orange-200">
                                                <i class="fas fa-fire mr-1"></i> Sedang Dimasak
                                            </span>
                                        </template>
                                        <template x-if="statuses[{{ $order->id }}].display === 'ready'">
                                            <span class="px-4 py-1.5 rounded-full bg-blue-100 text-blue-700 text-sm font-bold border border-blue-200">
                                                <i class="fas fa-box mr-1"></i> Siap Diambil
                                            </span>
                                        </template>
                                        <template x-if="statuses[{{ $order->id }}].display === 'shipping'">
                                            <span class="px-4 py-1.5 rounded-full bg-indigo-100 text-indigo-700 text-sm font-bold border border-indigo-200">
                                                <i class="fas fa-motorcycle mr-1"></i> Sedang Dikirim
                                            </span>
                                        </template>
                                        <template x-if="statuses[{{ $order->id }}].raw === 'completed'">
                                            <span class="px-4 py-1.5 rounded-full bg-green-100 text-green-700 text-sm font-bold border border-green-200">
                                                <i class="fas fa-check-circle mr-1"></i> Selesai
                                            </span>
                                        </template>
                                        <template x-if="statuses[{{ $order->id }}].raw === 'diterima'">
                                            <span class="px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-sm font-bold border border-emerald-200">
                                                <i class="fas fa-star mr-1"></i> Diterima
                                            </span>
                                        </template>
                                        <template x-if="statuses[{{ $order->id }}].raw === 'dibatalkan'">
                                            <div class="text-left sm:text-right">
                                                <span class="px-4 py-1.5 rounded-full bg-red-100 text-red-700 text-sm font-bold border border-red-200 inline-block">
                                                    <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                                                </span>
                                                @if($order->cancel_reason)
                                                    <p class="text-xs text-red-500 italic mt-2">Alasan: {{ $order->cancel_reason }}</p>
                                                @endif
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Reactive Progress Tracker -->
                                <template x-if="statuses[{{ $order->id }}].raw !== 'dibatalkan'">
                                    <div class="mb-8 relative">
                                        <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-slate-100">
                                            <div :style="'width: ' + (statuses[{{ $order->id }}].raw === 'pending' ? 25 : (statuses[{{ $order->id }}].raw === 'cooking' ? 50 : (statuses[{{ $order->id }}].display === 'ready' || statuses[{{ $order->id }}].display === 'shipping' ? 75 : 100))) + '%'" 
                                                 class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-brand-gold transition-all duration-1000 ease-in-out"></div>
                                        </div>
                                        <div class="flex justify-between text-xs font-bold text-slate-400">
                                            <span :class="statuses[{{ $order->id }}].raw !== 'dibatalkan' ? 'text-brand-gold flex flex-col items-center gap-1' : 'flex flex-col items-center gap-1'">
                                                <i class="fas fa-file-invoice"></i> <span class="hidden sm:inline">Pesanan Masuk</span>
                                            </span>
                                            <span :class="['cooking', 'ready', 'shipping', 'completed'].includes(statuses[{{ $order->id }}].raw) ? 'text-brand-gold flex flex-col items-center gap-1' : 'flex flex-col items-center gap-1'">
                                                <i class="fas fa-fire"></i> <span class="hidden sm:inline">Dimasak</span>
                                            </span>
                                            <span :class="['ready', 'shipping', 'completed', 'diterima'].includes(statuses[{{ $order->id }}].raw) || ['ready', 'shipping'].includes(statuses[{{ $order->id }}].display) ? 'text-brand-gold flex flex-col items-center gap-1' : 'flex flex-col items-center gap-1'">
                                                <i class="fas fa-box"></i> <span class="hidden sm:inline">Siap/Dikirim</span>
                                            </span>
                                            <span :class="['completed', 'diterima'].includes(statuses[{{ $order->id }}].raw) ? 'text-brand-gold flex flex-col items-center gap-1' : 'flex flex-col items-center gap-1'">
                                                <i class="fas fa-check-circle"></i> <span class="hidden sm:inline">Selesai</span>
                                            </span>
                                        </div>
                                    </div>
                                </template>

                                <div class="grid md:grid-cols-2 gap-8 mb-6">
                                    <div>
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Rincian Menu</p>
                                        <div class="text-sm text-slate-700 space-y-2 font-medium">
                                            @foreach(explode(', ', $order->items) as $item)
                                                <div class="flex items-start gap-2">
                                                    <i class="fas fa-utensils text-brand-gold mt-1 text-xs"></i>
                                                    <span>{{ $item }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Informasi Pengiriman</p>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-slate-500">Metode:</span>
                                                <span class="font-bold text-brand-dark">
                                                    @if($order->pengiriman == 'diantar')
                                                        <i class="fas fa-motorcycle text-brand-gold mr-1"></i> Diantarkan
                                                    @else
                                                        <i class="fas fa-store text-brand-gold mr-1"></i> Ambil Sendiri
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-500">No. HP:</span>
                                                <span class="font-semibold text-brand-dark">{{ $order->no_hp }}</span>
                                            </div>
                                            @if($order->pengiriman == 'diantar' && $order->alamat)
                                                <div class="mt-2 pt-2 border-t border-slate-200">
                                                    <span class="text-slate-500 block mb-1">Alamat:</span>
                                                    <span class="font-medium text-slate-700">{{ $order->alamat }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row justify-between items-center bg-[#fcf7f3] p-5 rounded-2xl border border-brand-cream/30 gap-4">
                                    <div class="text-center sm:text-left">
                                        <p class="text-xs font-bold text-brand-cokelat uppercase tracking-wider mb-1">Metode Pembayaran</p>
                                        <p class="font-bold text-brand-dark text-lg capitalize">
                                            @if($order->payment_method == 'tunai')
                                                <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>Tunai (Bayar di tempat)
                                            @elseif($order->payment_method == 'qris')
                                                <i class="fas fa-qrcode text-blue-600 mr-2"></i>QRIS
                                            @elseif($order->payment_method == 'transfer')
                                                <i class="fas fa-university text-orange-600 mr-2"></i>Transfer Bank ({{ strtoupper($order->bank_tujuan) }})
                                            @endif
                                        </p>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-center gap-6 text-center sm:text-right">
                                        <template x-if="statuses[{{ $order->id }}].raw === 'pending'">
                                            <button type="button" @click="showCancelModal = true" class="px-5 py-2 border-2 border-red-500 text-red-500 hover:bg-red-500 hover:text-white font-bold rounded-xl transition-all shadow-sm text-sm">
                                                Batalkan Pesanan
                                            </button>
                                        </template>
                                        <template x-if="['ready', 'completed'].includes(statuses[{{ $order->id }}].raw)">
                                            <form action="{{ route('pelanggan.order.receive', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl transition-all shadow-sm text-sm whitespace-nowrap">
                                                    Pesanan Diterima
                                                </button>
                                            </form>
                                        </template>
                                        <div class="border-t sm:border-t-0 sm:border-l border-brand-cream/30 pt-4 sm:pt-0 sm:pl-6 w-full sm:w-auto">
                                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Tagihan</p>
                                            <p class="text-2xl font-playfair font-bold text-brand-cokelat">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                @if(in_array($order->payment_method, ['qris', 'transfer']))
                                    <div class="mt-4 p-5 rounded-2xl border border-slate-200 bg-white shadow-sm" x-show="statuses[{{ $order->id }}].raw === 'pending'">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Instruksi & Verifikasi Pembayaran</p>
                                        
                                        @if($order->payment_method == 'qris')
                                            @php
                                                $qrisImage = \App\Models\Setting::where('key', 'qris_image')->value('value');
                                                $bankAccountName = \App\Models\Setting::where('key', 'bank_account_name')->value('value') ?? 'WarungSunda';
                                            @endphp
                                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center mb-4">
                                                <p class="text-xs font-bold text-slate-600 mb-3 uppercase tracking-wider">Scan QRIS (Mendukung Semua E-Wallet)</p>
                                                <div class="bg-white p-2 inline-block rounded-xl shadow-sm border border-slate-100 mb-2">
                                                    @if($qrisImage)
                                                        <img src="{{ asset('storage/' . $qrisImage) }}" alt="QRIS" class="w-48 h-auto object-contain mx-auto">
                                                    @else
                                                        <img src="{{ asset('img/qris.jpg') }}" alt="QRIS Default" class="w-48 h-auto object-contain mx-auto">
                                                    @endif
                                                </div>
                                                <p class="text-sm font-bold text-brand-dark">A.n {{ $bankAccountName }}</p>
                                                <div class="flex justify-center gap-2 mt-2 mb-2">
                                                    <span class="bg-[#00AEEF] text-white text-[10px] px-2 py-1 rounded font-bold">DANA</span>
                                                    <span class="bg-[#00AA13] text-white text-[10px] px-2 py-1 rounded font-bold">GOPAY</span>
                                                    <span class="bg-[#4C3494] text-white text-[10px] px-2 py-1 rounded font-bold">OVO</span>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-2 px-4 leading-relaxed">Silakan scan kode QRIS ini menggunakan m-Banking atau aplikasi e-Wallet apa saja.</p>
                                            </div>
                                        @elseif($order->payment_method == 'transfer')
                                            @php
                                                $bankName = \App\Models\Setting::where('key', 'bank_name')->value('value') ?? 'BCA';
                                                $bankAccountName = \App\Models\Setting::where('key', 'bank_account_name')->value('value') ?? 'WarungSunda';
                                                $bankAccountNumber = \App\Models\Setting::where('key', 'bank_account_number')->value('value') ?? '1234567890';
                                            @endphp
                                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-4">
                                                <p class="text-xs font-bold text-slate-600 mb-3 uppercase tracking-wider text-center">Transfer Bank</p>
                                                <div class="text-center">
                                                    <p class="text-lg font-bold text-brand-dark">{{ strtoupper($order->bank_tujuan ?? $bankName) }}</p>
                                                    <p class="text-xl font-playfair font-bold text-brand-cokelat my-1">{{ $bankAccountNumber }}</p>
                                                    <p class="text-sm font-medium text-slate-700">a.n {{ $bankAccountName }}</p>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-3 text-center">Silakan transfer sesuai dengan total tagihan ke rekening di atas.</p>
                                            </div>
                                        @endif

                                        @if($order->bukti_pembayaran)
                                            <div class="flex items-center gap-3 text-sm text-green-700 bg-green-50 p-3 rounded-xl border border-green-200">
                                                <i class="fas fa-check-circle text-lg"></i>
                                                <span>Bukti pembayaran telah diunggah. Menunggu verifikasi.</span>
                                                <button @click="imageModal = '{{ asset('storage/' . $order->bukti_pembayaran) }}'" class="ml-auto underline text-brand-cokelat hover:text-brand-dark font-bold bg-transparent">Lihat</button>
                                            </div>
                                        @else
                                            <form action="{{ route('pelanggan.order.upload_bukti', $order->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 items-center">
                                                @csrf
                                                <input type="file" name="bukti_pembayaran" accept="image/*" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-gold/10 file:text-brand-dark hover:file:bg-brand-gold/20 focus:outline-none focus:ring-2 focus:ring-brand-gold/50 rounded-full border border-slate-200"/>
                                                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-brand-gold hover:bg-yellow-500 text-brand-dark font-bold rounded-full shadow-lg transition-transform hover:-translate-y-0.5 text-sm whitespace-nowrap">
                                                    <i class="fas fa-upload mr-1"></i> Unggah Bukti
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif

                                @if($order->status === 'diterima')
                                    <div class="mt-4 p-5 rounded-2xl border border-emerald-100 bg-emerald-50/30 shadow-sm">
                                        @if($order->review)
                                            <div class="flex items-start gap-4">
                                                <div class="flex-1">
                                                    <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Ulasan Anda</p>
                                                    <div class="flex items-center gap-1 mb-2 text-brand-gold">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="fas fa-star {{ $i <= $order->review->rating ? '' : 'text-slate-300' }}"></i>
                                                        @endfor
                                                    </div>
                                                    <p class="text-sm text-slate-700 italic">"{{ $order->review->komentar ?: 'Tidak ada komentar.' }}"</p>
                                                </div>
                                            </div>
                                        @else
                                            <form action="{{ route('pelanggan.order.review', $order->id) }}" method="POST" class="space-y-4">
                                                @csrf
                                                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Berikan Ulasan Anda</p>
                                                
                                                <div x-data="{ rating: 0, hoverRating: 0 }" class="flex flex-col gap-2">
                                                    <div class="flex items-center gap-1 cursor-pointer">
                                                        <template x-for="i in 5">
                                                            <i class="fas fa-star text-2xl transition-colors"
                                                               :class="(hoverRating >= i || rating >= i) ? 'text-brand-gold' : 'text-slate-300'"
                                                               @mouseenter="hoverRating = i"
                                                               @mouseleave="hoverRating = 0"
                                                               @click="rating = i">
                                                            </i>
                                                        </template>
                                                    </div>
                                                    <input type="hidden" name="rating" x-model="rating" required>
                                                    <p x-show="rating === 0" class="text-xs text-red-500">Silakan pilih rating bintang</p>
                                                </div>
                                                
                                                <div>
                                                    <textarea name="komentar" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm resize-none" placeholder="Bagaimana rasa makanannya? (Opsional)"></textarea>
                                                </div>
                                                <button type="submit" class="px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-md transition-transform hover:-translate-y-0.5 text-sm w-full sm:w-auto">
                                                    <i class="fas fa-paper-plane mr-1"></i> Kirim Ulasan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif

                                <!-- Cancel Modal -->
                                <div x-show="showCancelModal" style="display: none;" class="absolute inset-0 z-50 flex items-center justify-center bg-white/90 backdrop-blur-sm p-6 rounded-3xl">
                                    <div class="bg-white border border-slate-200 shadow-2xl rounded-2xl p-6 w-full max-w-md" @click.away="showCancelModal = false">
                                        <h4 class="font-playfair text-xl font-bold text-brand-dark mb-2">Batalkan Pesanan?</h4>
                                        <p class="text-sm text-slate-500 mb-4">Silakan pilih alasan pembatalan. Stok menu akan dikembalikan secara otomatis.</p>
                                        
                                        <form action="{{ route('pelanggan.order.cancel', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="space-y-3 mb-6">
                                                <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                                                    <input type="radio" name="cancel_reason" value="Ingin mengubah pesanan" class="w-4 h-4 text-brand-gold focus:ring-brand-gold" required>
                                                    <span class="text-sm font-medium text-slate-700">Ingin mengubah pesanan</span>
                                                </label>
                                                <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                                                    <input type="radio" name="cancel_reason" value="Waktu tunggu terlalu lama" class="w-4 h-4 text-brand-gold focus:ring-brand-gold">
                                                    <span class="text-sm font-medium text-slate-700">Waktu tunggu terlalu lama</span>
                                                </label>
                                                <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                                                    <input type="radio" name="cancel_reason" value="Ingin mengganti metode pembayaran" class="w-4 h-4 text-brand-gold focus:ring-brand-gold">
                                                    <span class="text-sm font-medium text-slate-700">Ingin mengganti metode pembayaran</span>
                                                </label>
                                                <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                                                    <input type="radio" name="cancel_reason" value="Berubah pikiran (Lainnya)" class="w-4 h-4 text-brand-gold focus:ring-brand-gold">
                                                    <span class="text-sm font-medium text-slate-700">Berubah pikiran (Lainnya)</span>
                                                </label>
                                            </div>

                                            <div class="flex justify-end gap-3">
                                                <button type="button" @click="showCancelModal = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition-colors text-sm">Kembali</button>
                                                <button type="submit" class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl shadow-lg transition-transform hover:-translate-y-0.5 text-sm">Ya, Batalkan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- State ketika filter kosong -->
                <div x-show="!hasVisibleOrders" x-cloak class="bg-white rounded-3xl shadow-lg border border-slate-100 p-16 text-center" style="display: none;">
                    <div class="w-24 h-24 bg-brand-light text-brand-gold rounded-full flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-brand-dark mb-3">Pesanan Tidak Ditemukan</h3>
                    <p class="text-slate-500 mb-2 max-w-md mx-auto">Tidak ada pesanan dengan kategori yang Anda pilih.</p>
                </div>

            @else
                <!-- State ketika belum ada pesanan sama sekali -->
                <div class="bg-white rounded-3xl shadow-lg border border-slate-100 p-16 text-center">
                    <div class="w-24 h-24 bg-brand-light text-brand-gold rounded-full flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-brand-dark mb-3">Belum Ada Pesanan</h3>
                    <p class="text-slate-500 mb-8 max-w-md mx-auto">Anda belum melakukan pesanan apa pun. Yuk, lihat menu favorit kami dan mulai pesan sekarang!</p>
                    <a href="{{ route('pelanggan.menu') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-brand-gold hover:bg-yellow-500 text-brand-dark font-bold rounded-xl shadow-lg transition-transform hover:-translate-y-1">
                        <i class="fas fa-utensils"></i> Lihat Daftar Menu
                    </a>
                </div>
            @endif

        </main>

        <footer class="bg-brand-dark text-white py-8 text-center mt-auto">
            <p class="opacity-70">&copy; {{ date('Y') }} WarungSunda. Dibuat dengan cinta untuk cita rasa Indonesia.</p>
        </footer>

    </body>
</html>