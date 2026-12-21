            <div class="h-20 border-b border-slate-100 flex items-center justify-between px-6 bg-brand-light">
                <h2 class="font-playfair text-xl font-bold text-brand-dark"><i class="fas fa-cart-shopping text-brand-gold mr-2"></i> Keranjang Anda</h2>
                <button onclick="toggleCart()" class="text-slate-400 hover:text-red-500 text-2xl transition"><i class="fas fa-times"></i></button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-4">
                @if(session('cart') && count(session('cart')) > 0)
                    <div class="space-y-6">
                        @foreach(session('cart') as $id => $details)
                            <div class="flex items-center gap-4">
                                <div class="flex flex-col items-center bg-slate-50 rounded-lg p-1 border border-slate-100">
                                    <form action="{{ route('pelanggan.add_cart') }}" method="POST" class="ajax-cart-form">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $id }}">
                                        <button type="submit" class="w-7 h-7 flex items-center justify-center text-brand-cream hover:bg-brand-cream hover:text-white rounded transition">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </form>
                                    <span class="font-bold text-sm my-1 text-brand-dark">{{ $details['quantity'] }}</span>
                                    <form action="{{ route('pelanggan.reduce_cart') }}" method="POST" class="ajax-cart-form" 
                                        @if($details['quantity'] == 1) data-confirm="Jumlah pesanan sisa 1. Menekan tombol minus akan menghapus {{ $details['name'] }} dari keranjang. Yakin ingin menghapus?" @endif>
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $id }}">
                                        <button type="submit" class="w-7 h-7 flex items-center justify-center text-slate-500 hover:bg-red-500 hover:text-white rounded transition">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                                
                                <div class="flex-1">
                                    <h4 class="font-bold text-brand-dark leading-tight">{{ $details['name'] }}</h4>
                                    <p class="text-brand-gold font-semibold text-sm mt-1">Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="text-right">
                                    <div class="font-bold text-brand-cream">
                                        Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                    </div>
                                    <form action="{{ route('pelanggan.remove_cart') }}" method="POST" class="ajax-cart-form inline-block mt-1" data-confirm="Yakin ingin menghapus {{ $details['name'] }} dari keranjang?">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $id }}">
                                        <button type="submit" class="text-[11px] font-medium text-slate-400 hover:text-red-500 transition flex items-center justify-end w-full gap-1 mt-1">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-50">
                        <i class="fas fa-shopping-cart text-6xl text-slate-300 mb-4"></i>
                        <p class="font-medium text-brand-dark">Keranjang masih kosong.</p>
                    </div>
                @endif
            </div>

            @if(session('cart') && count(session('cart')) > 0)
                @php
                    $total = 0;
                    foreach(session('cart') as $details) {
                        $total += $details['price'] * $details['quantity'];
                    }
                @endphp
                <div class="p-6 border-t border-slate-100 bg-brand-light">
                    <div class="flex justify-between items-center mb-6">
                        <span class="font-semibold text-slate-600">Total Tagihan</span>
                        <span class="font-playfair text-2xl font-bold text-brand-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button onclick="bukaCheckout()" class="w-full py-4 bg-brand-gold hover:bg-yellow-500 text-brand-dark font-bold rounded-xl text-lg shadow-lg transition-transform hover:-translate-y-0.5 flex justify-center items-center">
                        Proses Pembayaran <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            @endif
