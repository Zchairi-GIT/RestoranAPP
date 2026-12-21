<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Semua Ulasan - WarungSunda</title>
        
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
    <body class="bg-brand-light text-brand-dark overflow-x-hidden pt-20">

        <!-- Navbar (Solid Background for inside pages) -->
        <nav id="navbar" class="fixed top-0 w-full z-50 bg-[#6F4E37] shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20 relative">

                    <div class="flex items-center gap-2 z-10">
                        <a href="{{ route('pelanggan.home') }}">
                            <h1 class="text-2xl font-bold tracking-tight text-brand-cream">
                                Warung<span class="text-brand-gold">Sunda</span>
                            </h1>
                        </a>
                    </div>

                    <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 items-center gap-8">
                        <a href="{{ route('pelanggan.home') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Beranda</a>
                        <a href="{{ route('pelanggan.menu') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Daftar Menu</a>                
                        <a href="{{ route('pelanggan.reviews') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-brand-gold font-bold drop-shadow-md">Ulasan</a>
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

        <section class="bg-white min-h-screen py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h3 class="font-playfair text-4xl font-bold text-brand-dark mb-3">Semua Ulasan Pelanggan</h3>
                    <div class="w-24 h-1 bg-brand-gold mx-auto rounded-full mb-4"></div>
                    <p class="text-slate-500">Membaca pengalaman jujur dari pelanggan setia kami.</p>
                </div>

                @if($reviews->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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
                                        <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($review->created_at)->translatedFormat('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-12 text-slate-500 border border-slate-200 rounded-2xl bg-slate-50">
                        <i class="fas fa-star-half-stroke text-4xl mb-4 text-slate-300"></i>
                        <p>Belum ada ulasan yang masuk saat ini.</p>
                    </div>
                @endif
                
                <div class="mt-12 text-center">
                    <a href="{{ route('pelanggan.home') }}" class="inline-flex items-center gap-2 text-brand-cokelat hover:text-brand-gold font-medium transition-colors">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </section>

        <footer class="bg-brand-dark text-white py-8 text-center">
            <p class="opacity-70">&copy; {{ date('Y') }} WarungSunda. Dibuat dengan cinta untuk cita rasa Indonesia.</p>
        </footer>

        <!-- Cart Overlay & Drawer -->
        <div id="cartOverlay" class="fixed inset-0 bg-brand-dark/50 z-50 hidden backdrop-blur-sm transition-opacity" onclick="toggleCart()"></div>
    
        <div id="cartDrawer" class="cart-drawer fixed top-0 right-0 h-full w-full sm:w-[400px] bg-white z-50 transform translate-x-full shadow-2xl flex flex-col">
            @include('customer.pelanggan.partials.cart_drawer')
        </div>

        <div id="checkoutWrapper">
            @include('customer.pelanggan.checkout')
        </div>

        <script>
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
        </script>
        @include('customer.pelanggan.partials.cart_script')
    </body>
</html>
