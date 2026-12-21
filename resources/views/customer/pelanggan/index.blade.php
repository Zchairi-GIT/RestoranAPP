<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>WarungSunda - Seafood & Sundanese</title>
        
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
            @keyframes slideDown {
                0% {
                    opacity: 0;
                    transform: translateY(-100px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .animate-slide-down {
                animation: slideDown 1.5s ease-out forwards;
            }
            @keyframes slideRight {
                0% {
                    opacity: 0;
                    transform: translateX(-60px); 
                }
                100% {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            .animate-slide-right {
                animation: slideRight 1.5s ease-out forwards;
            }
        </style>
    </head>
    <body class="bg-brand-light text-brand-dark overflow-x-hidden">

        <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 ease-in-out bg-transparent">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20 relative">

                    <div class="flex items-center gap-2 z-10">
                        <h1 class="text-2xl font-bold tracking-tight text-brand-cream">
                            Warung<span class="text-brand-gold">Sunda</span>
                        </h1>
                    </div>

                    <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 items-center gap-8">
                        <a href="#home" class=" nav-scroll whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-brand-gold font-bold drop-shadow-md">Beranda</a>
                        <a href="{{ route('pelanggan.menu') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Daftar Menu</a>                
                        <a href="#ulasan-pelanggan" class="nav-scroll whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Ulasan</a>
                        <a href="#tentang-kami" class="nav-scroll whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Tentang Kami</a>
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

        <div id="home" class="relative pt-20">
            <div class="absolute inset-0 bg-brand-dark bg-opacity-70 z-10 pt-20"></div>
            <img src="https://ik.imagekit.io/tvlk/blog/2022/05/shutterstock_797685025-Copy.jpg" alt="Restaurant Interior" class="absolute inset-0 w-full h-full object-cover " />
            
            <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 text-center">
                <h2 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 tracking-wide leading-tight animate-slide-down">
                    Nikmati Sajian Sunda & <br> Seafood Terbaik
                </h2>
                <p class="text-brand-light text-lg mb-8 max-w-2xl mx-auto opacity-90 animate-slide-right">
                    Resep rahasia keluarga sejak 1990. Kami menyajikan cita rasa Sunda dengan kualitas premium untuk setiap momen berharga Anda.
                </p>
            </div>
        </div>

        <main id="menu-favorit" class="bg-brand-light w-full py-20">
    
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center mb-12">
                    <h3 class="font-playfair text-3xl font-bold text-brand-dark mb-3">Menu Favorit Kami</h3>
                    <div class="w-24 h-1 bg-brand-gold mx-auto rounded-full"></div>
                    <p class="mt-4 text-slate-500">Pilihan terbaik yang paling sering dipesan oleh pelanggan setia kami.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($menus as $item)
                        <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 overflow-hidden border border-slate-100 group flex flex-col cursor-pointer hover:border-brand-gold hover:ring-2 hover:ring-brand-gold hover:-translate-y-2 hover:shadow-2xl">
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
                                        {{-- Jika user SUDAH login, tampilkan form yang bisa disubmit --}}
                                        <form action="{{ route('pelanggan.add_cart') }}" method="POST" class="ajax-cart-form">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $item->id_menu }}">
                                            <button type="submit" class="w-full py-3 border-brand-gold bg-white text-brand-cokelat hover:text-white hover:bg-brand-gold font-medium rounded-lg transition-colors flex justify-center items-center gap-2 border">
                                                <i class="fas fa-cart-plus text-l"></i> Tambah Pesanan
                                            </button>
                                        </form>
                                    @else
                                        {{-- Jika user BELUM login, jadikan tombol biasa yang memicu JavaScript --}}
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

                <div class="mt-14 text-center">
                    <a href="{{ route('pelanggan.menu') }}" class="inline-flex items-center gap-3 px-8 py-3 border-2 border-brand-cokelat text-brand-cokelat font-bold rounded-3xl hover:bg-brand-cokelat hover:text-white transition-all shadow-sm">
                        Lihat Menu <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
            </div> 
        </main>

        <section id="ulasan-pelanggan" class="bg-white py-20 border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h3 class="font-playfair text-3xl font-bold text-brand-dark mb-3">Apa Kata Mereka?</h3>
                    <div class="w-24 h-1 bg-brand-gold mx-auto rounded-full"></div>
                    <p class="mt-4 text-slate-500">Ulasan dari pelanggan setia WarungSunda.</p>
                </div>
                
                @if(isset($reviews) && $reviews->count() > 0)
                    
                    <!-- Rating Overview Detail -->
                    <div class="bg-white rounded-3xl shadow-lg border border-slate-100 p-8 md:p-10 flex flex-col md:flex-row gap-8 items-center mb-12 w-full max-w-4xl mx-auto hover:shadow-xl transition-shadow">
                        <div class="flex flex-col items-center justify-center text-center w-full md:w-1/3 border-b md:border-b-0 md:border-r border-slate-100 pb-8 md:pb-0 md:pr-8">
                            <div class="w-16 h-16 rounded-full bg-brand-gold/10 text-brand-gold flex items-center justify-center mb-4 text-2xl">
                                <i class="fas fa-medal"></i>
                            </div>
                            <h1 class="text-6xl font-bold text-brand-dark mb-2 font-playfair">{{ number_format($ratingRataRata, 1) }}</h1>
                            <div class="flex items-center text-brand-gold text-xl gap-1 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($ratingRataRata) ? '' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                            <p class="text-sm font-medium text-slate-500">{{ number_format($ratingRataRata, 1) }} • {{ number_format($totalUlasan) }} Ulasan</p>
                        </div>
                        <div class="w-full md:w-2/3 space-y-3">
                            @for($i = 5; $i >= 1; $i--)
                                @php
                                    $percentage = $totalUlasan > 0 ? ($ratingCounts[$i] / $totalUlasan) * 100 : 0;
                                @endphp
                                <div class="flex items-center gap-4">
                                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                        <div class="bg-brand-gold h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <div class="flex items-center gap-1.5 min-w-[50px] justify-end text-sm font-bold text-slate-500">
                                        {{ $i }}.0 <i class="fas fa-star text-brand-gold text-xs"></i>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($reviews as $review)
                            <div class="bg-brand-light p-6 rounded-2xl shadow-sm border border-slate-100 relative hover:-translate-y-1 transition-transform">
                                <i class="fas fa-quote-left text-4xl text-brand-gold/20 absolute top-4 left-4"></i>
                                <div class="relative z-10 flex flex-col h-full">
                                    <div class="flex items-center gap-1 text-brand-gold mb-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-slate-300' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="text-slate-700 italic flex-1">"{{ $review->komentar ?: 'Makanan enak, pelayanan memuaskan!' }}"</p>
                                    <div class="mt-4 pt-4 border-t border-slate-200">
                                        <h4 class="font-bold text-brand-dark">{{ $review->user->name }}</h4>
                                        <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-12 text-center">
                        <a href="{{ route('pelanggan.reviews') }}" class="inline-flex items-center gap-3 px-8 py-3 border-2 border-brand-gold text-brand-dark bg-brand-gold/10 font-bold rounded-3xl hover:bg-brand-gold hover:text-white transition-all shadow-sm">
                            Lihat Semua Ulasan <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center p-8 text-slate-500">
                        Belum ada ulasan yang ditampilkan.
                    </div>
                @endif
            </div>
        </section>

        <section id="tentang-kami" class="bg-white py-20 border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">

                    <div class="w-full lg:w-1/2 relative h-[400px] cursor-pointer group mb-8 lg:mb-0" onclick="switchImages()">
                        <img id="img2" src="https://thumb.viva.id/vivapurwasuka/1265x711/2025/01/08/677db7c9a5a35-menu-makanan-khas-sunda_purwasuka.jpg" 
                            class="absolute top-0 left-0 w-full h-full object-cover rounded-2xl transition-all duration-500 ease-in-out z-10 scale-95 translate-x-4 -translate-y-4 -rotate-3 brightness-90 shadow-lg will-change-transform">
                        <img id="img1" src="https://i.pinimg.com/1200x/e4/ef/5d/e4ef5d835864c095db2df2536d8feb48.jpg" 
                            class="absolute top-0 left-0 w-full h-full object-cover rounded-2xl transition-all duration-500 ease-in-out z-20 scale-100 translate-x-0 translate-y-0 rotate-0 brightness-100 shadow-2xl group-hover:scale-[1.02] will-change-transform">        
                    </div>

                    <div class="w-full lg:w-1/2 text-center lg:text-left">
                        <h3 class="font-playfair text-3xl md:text-4xl font-bold text-brand-dark mb-4">Tentang Kami</h3>
                        <p class="text-slate-600 leading-relaxed mb-6 text-lg">
                            Berawal dari resep warisan keluarga di tanah Pasundan, WarungSunda hadir untuk melestarikan pengalaman kuliner Nusantara yang otentik. Kami percaya bahwa makanan lezat berasal dari bahan yang segar, bumbu yang kaya, dan dimasak dengan penuh cinta.
                        </p>
                        <p class="text-slate-600 leading-relaxed mb-8">
                            Jadikan setiap momen berkumpul bersama keluarga dan kolega Anda menjadi lebih hangat dengan hidangan khas kami.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <div class="flex items-center gap-4 bg-brand-light px-6 py-4 rounded-xl border border-slate-100 shadow-sm">
                                <i class="fas fa-clock text-brand-gold text-2xl"></i>
                                <div class="text-left">
                                    <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Jam Buka (Setiap Hari)</p>
                                    <p class="text-sm font-bold text-brand-dark">10:00 - 22:00 WIB</p>
                                </div>
                            </div>
                            <a href="https://maps.google.com/?q=Jalan+Pramuka,+Air+Putih,+Bengkalis" target="_blank" class="flex items-center gap-4 bg-brand-light px-6 py-4 rounded-xl border border-slate-100 shadow-sm hover:border-brand-gold hover:shadow-md transition-all group">
                                <i class="fas fa-map-marker-alt text-brand-gold text-2xl group-hover:-translate-y-1 transition-transform"></i>
                                <div class="text-left">
                                    <p class="text-xs text-slate-500 font-medium uppercase tracking-wider group-hover:text-brand-gold transition-colors">Lokasi</p>
                                    <p class="text-sm font-bold text-brand-dark flex items-center gap-2">Jl. Pramuka, Air Putih <i class="fas fa-external-link-alt text-[10px] text-slate-400"></i></p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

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
            // Balik lagi ke transparan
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
            document.addEventListener("DOMContentLoaded", function() {
                const sections = document.querySelectorAll('#home, #ulasan-pelanggan, #tentang-kami');
                const navLinks = document.querySelectorAll('.nav-scroll');

                const observerOptions = {
                    root: null,
                    rootMargin: '-40% 0px -60% 0px', 
                    threshold: 0
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Matikan warna emas (kembalikan ke dark)
                            navLinks.forEach(link => {
                                link.classList.remove('text-brand-gold', 'font-bold');
                                link.classList.add('text-white', 'font-medium');
                            });

                            // Nyalakan warna emas berdasarkan href="#id"
                            const activeLink = document.querySelector(`.nav-scroll[href="#${entry.target.id}"]`);
                            if (activeLink) {
                                activeLink.classList.remove('text-white', 'font-medium');
                                activeLink.classList.add('text-brand-gold', 'font-bold');
                            }
                        }
                    });
                }, observerOptions);

                sections.forEach(sec => observer.observe(sec));
            });

            let isSwapped = false;
        let isAnimating = false;

            function switchImages() {
                if (isAnimating) return; 
                isAnimating = true;

                const img1 = document.getElementById('img1');
                const img2 = document.getElementById('img2');

                let front = isSwapped ? img2 : img1;
                let back = isSwapped ? img1 : img2;

                const classFront = ['z-20', 'scale-100', 'translate-x-0', 'translate-y-0', 'rotate-0', 'brightness-100', 'shadow-2xl', 'group-hover:scale-[1.02]']; 
                const classBack = ['z-10', 'scale-95', 'translate-x-4', '-translate-y-4', '-rotate-3', 'brightness-90', 'shadow-lg'];

                front.classList.remove(...classFront);
                front.classList.add(...classBack);

                back.classList.remove(...classBack);
                back.classList.add(...classFront);

                isSwapped = !isSwapped;
                setTimeout(() => {
                    isAnimating = false;
                }, 500); 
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
        </script>
        @include('customer.pelanggan.partials.cart_script')
    </body>
</html>