<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menu - WarungSunda</title>
        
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
            .cart-drawer { transition: transform 0.3s ease-in-out; }
        </style>
    </head>
    <body class="bg-brand-light text-brand-dark overflow-x-hidden flex flex-col min-h-screen">

        <nav id="navbar" class="fixed w-full z-40 top-0 transition-all duration-300 bg-transparent">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20 relative">
                
                    <div class="flex items-center gap-2 z-10">
                        <h1 class="text-2xl font-bold tracking-tight text-brand-cream">
                        Warung<span class="text-brand-gold">Sunda</span> 
                        </h1>
                    </div>

                    <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 items-center gap-8">
                        <a href="{{ route('pelanggan.home') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Beranda</a>
                        <a href="{{ route('pelanggan.menu') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-brand-gold font-bold drop-shadow-md">Daftar Menu</a>                
                        <a href="{{ route('pelanggan.reviews') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Ulasan</a>
                        <a href="{{ route('pelanggan.home') }}#tentang-kami" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Tentang Kami</a>
                    </div>

                    <div class="flex items-center gap-4 sm:gap-6 z-10">
                        <button onclick="toggleCart()" class="relative p-2 text-white hover:text-brand-gold transition">
                            <i class="fas fa-cart-shopping text-2xl"></i>
                            <div id="cartBadgeContainer">
                                @if($cartCount > 0)
                                    <span class="absolute top-0 right-0 -mt-1 -mr-1 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white shadow-sm">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </div>
                        </button>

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
                                    <a href="{{ route('pelanggan.orders') }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-brand-cream hover:text-white transition-colors">
                                        <i class="fas fa-file-invoice mr-2 w-4 text-center"></i> Pesanan Saya
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="block border-t border-slate-100">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium">
                                            <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center gap-2 px-5 py-2 border-2 border-white text-white font-bold rounded-xl transition-all duration-200 hover:bg-brand-cokelat hover:text-white hover:shadow-lg hover:-translate-y-1 active:translate-y-1">
                                <span class="hidden sm:inline">Login</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <div class="relative bg-brand-dark pt-20">
            <div class="absolute inset-0 bg-opacity-70 z-10 pt-20"></div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 text-center">
                <h1 class="font-playfair text-3xl md:text-5xl font-bold text-white mb-4 tracking-wide">
                    Katalog Menu Lengkap
                </h1>
                <p class="text-brand-light text-lg max-w-2xl mx-auto opacity-90">
                    Eksplorasi seluruh sajian istimewa kami. Dari makanan berat, cemilan, hingga minuman segar siap menemani hari Anda.
                </p>
            </div>
        </div>

        <main class="w-full relative min-h-screen bg-white bg-cover bg-center bg-fixed">
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                
                <!-- TOMBOL FILTER KATEGORI -->
                <div class="flex gap-3 mb-8 overflow-x-auto pb-2 custom-scrollbar">
                    <button onclick="filterMenu('semua', this)" class="btn-filter bg-brand-gold text-white border-brand-gold px-5 py-2 rounded-full border shadow-sm font-bold text-sm transition-colors whitespace-nowrap">
                        <i class="fas fa-utensils mr-1.5"></i> Semua
                    </button>
                    <button onclick="filterMenu('makanan', this)" class="btn-filter bg-white text-brand-dark border-slate-200 hover:bg-brand-gold hover:text-white px-5 py-2 rounded-full border shadow-sm font-bold text-sm transition-colors whitespace-nowrap">
                        <i class="fas fa-hamburger mr-1.5"></i> Makanan
                    </button>
                    <button onclick="filterMenu('minuman', this)" class="btn-filter bg-white text-brand-dark border-slate-200 hover:bg-brand-gold hover:text-white px-5 py-2 rounded-full border shadow-sm font-bold text-sm transition-colors whitespace-nowrap">
                        <i class="fas fa-glass-cheers mr-1.5"></i> Minuman
                    </button>
                    <button onclick="filterMenu('cemilan', this)" class="btn-filter bg-white text-brand-dark border-slate-200 hover:bg-brand-gold hover:text-white px-5 py-2 rounded-full border shadow-sm font-bold text-sm transition-colors whitespace-nowrap">
                        <i class="fas fa-cookie mr-1.5"></i> Cemilan
                    </button>
                </div>

                @if($menus->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($menus as $item)
                        <!-- Tambahkan class 'menu-card' dan atribut 'data-kategori' untuk JavaScript -->
                        <div 
                            class="menu-card bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 overflow-hidden border border-slate-100 group flex flex-col cursor-pointer hover:border-brand-gold hover:ring-2 hover:ring-brand-gold hover:-translate-y-2 hover:shadow-2xl"
                            data-kategori="{{ strtolower(trim($item->kategori_menu)) }}"
                        >
                            <div class="relative h-56 bg-slate-100 flex items-center justify-center overflow-hidden">
                                
                                <!-- PANAS/DINGIN -->
                                @if(Str::contains(strtolower($item->nama_menu), ['es ', 'dingin', 'ice', ' es']))
                                    <div class="absolute top-4 left-4 px-2.5 py-1 bg-blue-500 text-white text-xs font-bold rounded-full shadow-sm z-20">
                                        <i class="fas fa-snowflake mr-1"></i> Dingin
                                    </div>
                                @elseif(Str::contains(strtolower($item->nama_menu), ['panas', 'hangat', 'hot']))
                                    <div class="absolute top-4 left-4 px-2.5 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-sm z-20">
                                        <i class="fas fa-fire mr-1"></i> Panas
                                    </div>
                                @endif

                                @if($item->foto)
                                    <img src="{{ $item->foto }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <i class="fas fa-utensils text-5xl text-slate-300"></i>
                                @endif
                                
                                <!-- Badge Stok -->
                                <div class="absolute top-4 right-4 px-3 py-1 bg-white/90 backdrop-blur text-xs font-bold text-brand-dark rounded-full shadow-sm z-20">
                                    Sisa: <span class="{{ $item->stok_tampil < 5 ? 'text-red-500' : 'text-green-600' }}">{{ $item->stok_tampil }}</span>
                                </div>
                            </div>
                            
                            <div class="p-5 flex flex-col flex-1 bg-brand-cokelat">
                                <div class="text-xs font-bold text-brand-gold uppercase tracking-wider mb-2">{{ $item->kategori_menu }}</div>
                                <h4 class="font-playfair font-bold text-xl mb-1 text-brand-dark">{{ $item->nama_menu }}</h4>
                                <p class="text-lg font-semibold text-white mt-auto mb-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                
                                @if($item->stok_tampil > 0)
                                    @auth
                                        <form action="{{ route('pelanggan.add_cart') }}" method="POST" class="ajax-cart-form">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $item->id_menu }}">
                                            <button type="submit" class="w-full py-3 border-brand-gold bg-white text-brand-cokelat hover:text-white hover:bg-brand-gold font-medium rounded-lg transition-colors flex justify-center items-center gap-2 border">
                                                <i class="fas fa-cart-plus text-l"></i> Tambah Pesanan
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" onclick="harusLogin()" class="w-full py-3 border-brand-gold bg-white text-brand-cokelat hover:text-white hover:bg-brand-gold font-medium rounded-lg transition-colors flex justify-center items-center gap-2 border">
                                            <i class="fas fa-cart-plus text-l"></i> Tambah Pesanan
                                        </button>
                                    @endauth
                                @else
                                    <button disabled class="w-full py-3 bg-slate-200 text-slate-400 font-medium rounded-lg cursor-not-allowed">
                                        Habis Terjual
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                @else
                    <div class="flex flex-col items-center justify-center text-center py-20 opacity-60">
                        <i class="fas fa-box-open text-6xl text-slate-300 mb-4"></i>
                        <h3 class="text-2xl font-playfair font-bold text-brand-dark mb-2">Belum Ada Menu</h3>
                        <p class="text-slate-500">Mohon maaf, katalog menu sedang diperbarui. Silakan kembali lagi nanti.</p>
                    </div>
                @endif
            </div>
        </main>

        <footer class="bg-brand-dark text-white py-8 text-center">
            <p class="opacity-70">&copy; {{ date('Y') }} WarungSunda. Dibuat dengan cinta untuk cita rasa Indonesia.</p>
        </footer>

        <div id="cartOverlay" class="fixed inset-0 bg-brand-dark/50 z-50 hidden backdrop-blur-sm transition-opacity" onclick="toggleCart()"></div>
        <div id="cartDrawer" class="cart-drawer fixed top-0 right-0 h-full w-full sm:w-[400px] bg-white z-50 transform translate-x-full shadow-2xl flex flex-col">
            @include('customer.pelanggan.partials.cart_drawer')
        </div>

        <div id="loginModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center">  
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity cursor-pointer" onclick="closeLoginModal()"></div>
            <div id="loginModalContent" class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-8 text-center transform scale-95 opacity-0 transition-all duration-300"> 
                <div class="w-16 h-16 bg-brand-light text-brand-cokelat rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                    <i class="fas fa-user-lock text-2xl"></i>
                </div>
                
                <h3 class="font-playfair text-2xl font-bold text-brand-dark mb-2">Oops! Kamu Belum Login</h3>
                <p class="text-slate-500 text-sm mb-8">Kamu harus login sebelum nambahin pesanan ke keranjang</p>
                
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button onclick="closeLoginModal()" class="px-5 py-2.5 rounded-xl border-2 border-brand-cokelat bg-white text-brand-cokelat font-bold hover:bg-brand-cokelat hover:text-white transition-all duration-300">
                        Batal
                    </button>
                    <a href="{{ route('login') }}" class="w-full py-4 bg-brand-gold hover:bg-yellow-500 text-brand-dark font-bold rounded-xl text-lg shadow-lg transition-transform hover:-translate-y-0.5 flex justify-center items-center">
                        Login Sekarang 
                    </a>
                </div>
            </div>
        </div>

        <div id="checkoutWrapper">
            @include('customer.pelanggan.checkout')
        </div>

        <script>
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.remove('bg-transparent');
                    navbar.classList.add('bg-[#6F4E37]', 'shadow-lg'); 
                } else {
                    navbar.classList.remove('bg-[#6F4E37]', 'shadow-lg');
                    navbar.classList.add('bg-transparent');
                }
            });

            function toggleCart() {
                const drawer = document.getElementById('cartDrawer');
                const overlay = document.getElementById('cartOverlay');
                
                if (drawer.classList.contains('translate-x-full')) {
                    drawer.classList.remove('translate-x-full');
                    overlay.classList.remove('hidden');
                } else {
                    drawer.classList.add('translate-x-full');
                    overlay.classList.add('hidden');
                }
            }
            // FUNGSI UNTUK MEMBUKA POP-UP
            function harusLogin() {
                const modal = document.getElementById('loginModal');
                const content = document.getElementById('loginModalContent');
                
                // Tampilkan bungkus luar
                modal.classList.remove('hidden');
                
                // Animasi muncul kotak
                setTimeout(() => {
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }, 10);
            }

            // FUNGSI UNTUK MENUTUP POP-UP 
            function closeLoginModal() {
                const modal = document.getElementById('loginModal');
                const content = document.getElementById('loginModalContent');
                
                // Animasi kotak mengecil dan hilang
                content.classList.remove('scale-100', 'opacity-100');
                content.classList.add('scale-95', 'opacity-0');
                
                // Sembunyikan bungkus luar setelah animasi selesai
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }

            // Kategori menu
            function filterMenu(kategoriPilihan, tombolDiklik) {
                
                let semuaTombol = document.querySelectorAll('.btn-filter');
                semuaTombol.forEach(function(tombol) {
                    tombol.className = 'btn-filter bg-white text-brand-dark border-slate-200 hover:bg-brand-gold hover:text-white px-5 py-2 rounded-full border shadow-sm font-bold text-sm transition-colors whitespace-nowrap';
                });
                tombolDiklik.className = 'btn-filter bg-brand-gold text-white border-brand-gold px-5 py-2 rounded-full border shadow-sm font-bold text-sm transition-colors whitespace-nowrap';

                let semuaMenu = document.querySelectorAll('.menu-card');
                semuaMenu.forEach(function(menu) {
                    let kategoriMenu = menu.getAttribute('data-kategori');
                    if (kategoriPilihan === 'semua' || kategoriPilihan === kategoriMenu) {
                        menu.style.display = 'flex'; 
                    } else {
                        menu.style.display = 'none'; 
                    }
                });
            }
        </script>
        @include('customer.pelanggan.partials.cart_script')
    </body>
</html>