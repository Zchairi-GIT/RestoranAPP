<div id="modalCheckout" class="fixed inset-0 z-[100] hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300 opacity-0">
    
    <div class="bg-[#FDFBF7] w-full max-w-5xl max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl relative scale-95 transition-transform duration-300" id="modalContent">
        
        <button onclick="tutupCheckout()" class="absolute top-4 right-6 text-slate-400 hover:text-red-500 text-3xl font-bold z-10 transition-colors">
            &times;
        </button>

        <div class="p-6 sm:p-8 border-b border-slate-200">
            <h2 class="font-playfair text-2xl font-bold text-brand-dark">Checkout Pesanan</h2>
            <p class="text-slate-500 text-sm mt-1">Selesaikan pesanan Anda dengan mengisi detail di bawah ini.</p>
        </div>

        <form action="{{ route('pelanggan.store_order') }}" method="POST" class="p-6 sm:p-8 flex flex-col lg:flex-row gap-8">
            @csrf
            
            <div class="w-full lg:w-3/5 space-y-6">
                
                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <h3 class="text-md font-bold text-brand-dark mb-4"><i class="fas fa-phone text-brand-gold mr-2"></i> Informasi Kontak</h3>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Nomor WhatsApp Aktif <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ auth()->check() ? auth()->user()->phone : '' }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-[#B05E27]" placeholder="Contoh: 081234567890">
                        <p class="text-[10px] text-slate-400 mt-1">Kami akan menghubungi nomor ini jika ada kendala pesanan.</p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <h3 class="text-md font-bold text-brand-dark mb-4"><i class="fas fa-motorcycle text-brand-gold mr-2"></i> Metode Pengiriman</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer relative">
                            <input type="radio" name="pengiriman" value="ambil_sendiri" class="peer hidden" onchange="updateOngkir()" checked>
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-[#B05E27] peer-checked:bg-[#fcf7f3] transition text-sm">
                                <div class="font-bold text-brand-dark flex justify-between">Ambil Sendiri <i class="fas fa-store"></i></div>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="pengiriman" value="diantar" class="peer hidden" onchange="updateOngkir()">
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-[#B05E27] peer-checked:bg-[#fcf7f3] transition text-sm">
                                <div class="font-bold text-brand-dark flex justify-between">Diantarkan <i class="fas fa-route"></i></div>
                                <p class="text-xs text-slate-500 mt-1">Biaya + Rp 10.000</p>
                            </div>
                        </label>
                    </div>

                    <div id="formAlamatModal" class="mt-4 hidden">
                        <label class="block text-xs font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-[#B05E27]" placeholder="Contoh: Jl. Sudirman No. 10">{{ auth()->check() ? auth()->user()->address : '' }}</textarea>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <h3 class="text-md font-bold text-brand-dark mb-4"><i class="fas fa-wallet text-brand-gold mr-2"></i> Pembayaran</h3>
    
                    <div class="grid grid-cols-3 gap-3">
                        <label class="cursor-pointer relative">
                            <input type="radio" name="pembayaran" value="tunai" class="peer hidden" onchange="toggleBankOptions()" checked>
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-[#B05E27] peer-checked:bg-[#fcf7f3] text-center transition">
                                <div class="font-bold text-brand-dark text-xs">Tunai</div>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="pembayaran" value="qris" class="peer hidden" onchange="toggleBankOptions()">
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-[#B05E27] peer-checked:bg-[#fcf7f3] text-center transition">
                                <div class="font-bold text-brand-dark text-xs"><i class="fas fa-qrcode mr-1"></i> QRIS</div>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="pembayaran" value="transfer" class="peer hidden" onchange="toggleBankOptions()">
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-[#B05E27] peer-checked:bg-[#fcf7f3] text-center transition">
                                <div class="font-bold text-brand-dark text-xs">Transfer</div>
                            </div>
                        </label>
                    </div>

                    <div id="bankOptions" class="mt-4 hidden fade-in">
                        @php
                            $bankName = \App\Models\Setting::where('key', 'bank_name')->value('value') ?? 'BCA';
                            $bankAccountName = \App\Models\Setting::where('key', 'bank_account_name')->value('value') ?? 'WarungSunda';
                            $bankAccountNumber = \App\Models\Setting::where('key', 'bank_account_number')->value('value') ?? '1234567890';
                        @endphp
                        <label class="block text-xs font-medium text-slate-700 mb-1">Pilih Bank Tujuan</label>
                        <select name="bank_tujuan" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-[#B05E27]">
                            <option value="">-- Pilih Bank --</option>
                            <option value="{{ strtolower($bankName) }}">{{ $bankName }} - {{ $bankAccountNumber }} (a.n {{ $bankAccountName }})</option>
                        </select>
                    </div>

                    <div id="qrisOptions" class="mt-4 hidden fade-in">
                        @php
                            $qrisImage = \App\Models\Setting::where('key', 'qris_image')->value('value');
                        @endphp
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
                            <p class="text-xs font-bold text-slate-600 mb-3 uppercase tracking-wider">Scan QRIS (Mendukung Semua E-Wallet)</p>
                            <div class="bg-white p-2 inline-block rounded-xl shadow-sm border border-slate-100 mb-2">
                                @if($qrisImage)
                                    <img src="{{ asset('storage/' . $qrisImage) }}" alt="QRIS" class="w-48 h-auto object-contain">
                                @else
                                    <img src="{{ asset('img/qris.jpg') }}" alt="QRIS Default" class="w-48 h-auto object-contain">
                                @endif
                            </div>
                            <p class="text-sm font-bold text-brand-dark">A.n {{ $bankAccountName ?? 'WarungSunda' }}</p>
                            <div class="flex justify-center gap-2 mt-2 mb-2">
                                <span class="bg-[#00AEEF] text-white text-[10px] px-2 py-1 rounded font-bold">DANA</span>
                                <span class="bg-[#00AA13] text-white text-[10px] px-2 py-1 rounded font-bold">GOPAY</span>
                                <span class="bg-[#4C3494] text-white text-[10px] px-2 py-1 rounded font-bold">OVO</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-2 px-4 leading-relaxed">Silakan scan kode QRIS ini menggunakan m-Banking atau aplikasi e-Wallet apa saja.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-2/5">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 h-full flex flex-col">
                    <h3 class="text-md font-bold text-brand-dark mb-4 border-b border-slate-100 pb-2">Ringkasan</h3>
                    
                    @php $totalModal = 0; @endphp
                    
                    <div class="space-y-3 mb-4 flex-1 overflow-y-auto max-h-40 pr-2">
                        @if(session('cart'))
                            @foreach(session('cart') as $id => $details)
                                @php $totalModal += $details['price'] * $details['quantity']; @endphp
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600 truncate pr-2">{{ $details['quantity'] }}x {{ $details['name'] }}</span>
                                    <span class="font-semibold text-brand-dark">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        @else
                            <p class="text-xs text-slate-400 italic">Keranjang kosong</p>
                        @endif
                    </div>

                    <div class="border-t border-slate-100 pt-3 space-y-2 mb-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="font-semibold text-brand-dark">Rp {{ number_format($totalModal, 0, ',', '.') }}</span>
                        </div>
                        <div id="barisOngkirModal" class="flex justify-between hidden">
                            <span class="text-slate-500">Ongkir</span>
                            <span class="font-semibold text-red-500">+ Rp 10.000</span>
                        </div>
                    </div>

                    <div class="border-t-2 border-slate-200 pt-3 mb-6 flex justify-between items-center">
                        <span class="font-bold text-slate-800">Total</span>
                        <span id="textTotalAkhirModal" class="text-xl font-bold text-[#B05E27]">
                            Rp {{ number_format($totalModal, 0, ',', '.') }}
                        </span>
                    </div>

                    <button type="submit" class="w-full py-3 bg-[#B05E27] hover:bg-[#2C1810] text-white font-bold rounded-xl shadow-md transition-colors">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const subtotalAwal = {{ $totalModal ?? 0 }};
    const biayaOngkir = 10000;

    function bukaCheckout() {
        const badge = document.querySelector('#cartBadgeContainer span');
        if (!badge) {
            alert('Keranjang belanja masih kosong!');
            return;
        }

        // Jika keranjang diubah via AJAX, kita harus reload agar isi Checkout Modal update (Total Harga dll)
        if (typeof window.cartChanged !== 'undefined' && window.cartChanged) {
            window.location.hash = 'checkout';
            window.location.reload();
            return;
        }

        // Fallback jika halamannya benar-benar belum di-refresh sejak awal dan keranjang kosong
        @if(!session('cart') || count(session('cart')) == 0)
            window.location.hash = 'checkout';
            window.location.reload();
            return;
        @endif

        const modal = document.getElementById('modalCheckout');
        const content = document.getElementById('modalContent');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
        }, 10);
    }

    // Auto buka checkout jika baru saja reload
    document.addEventListener("DOMContentLoaded", function() {
        if (window.location.hash === '#checkout') {
            // Hapus hash agar tidak terus-terusan kebuka kalau di-refresh manual
            history.replaceState(null, null, ' ');
            bukaCheckout();
        }
    });

    function tutupCheckout() {
        const modal = document.getElementById('modalCheckout');
        const content = document.getElementById('modalContent');
        
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    function updateOngkir() {
        const metode = document.querySelector('input[name="pengiriman"]:checked').value;
        const formAlamat = document.getElementById('formAlamatModal');
        const barisOngkir = document.getElementById('barisOngkirModal');
        const textTotal = document.getElementById('textTotalAkhirModal');

        if (metode === 'diantar') {
            formAlamat.classList.remove('hidden');
            barisOngkir.classList.remove('hidden');
            textTotal.innerText = 'Rp ' + (subtotalAwal + biayaOngkir).toLocaleString('id-ID');
        } else {
            formAlamat.classList.add('hidden');
            barisOngkir.classList.add('hidden');
            textTotal.innerText = 'Rp ' + subtotalAwal.toLocaleString('id-ID');
        }
    }
    
    // Fungsi untuk memunculkan/menyembunyikan pilihan bank atau QRIS
    function toggleBankOptions() {
        const metode = document.querySelector('input[name="pembayaran"]:checked').value;
        const bankOptions = document.getElementById('bankOptions');
        const qrisOptions = document.getElementById('qrisOptions');

        if (metode === 'transfer') {
            bankOptions.classList.remove('hidden');
            qrisOptions.classList.add('hidden');
        } else if (metode === 'qris') {
            bankOptions.classList.add('hidden');
            qrisOptions.classList.remove('hidden');
        } else {
            bankOptions.classList.add('hidden');
            qrisOptions.classList.add('hidden');
        }
    }
</script>