<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profil Saya - WarungSunda</title>
        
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
    <body class="bg-brand-light text-brand-dark overflow-x-hidden flex flex-col min-h-screen">

        <!-- Navbar -->
        <nav class="bg-[#6F4E37] shadow-lg sticky top-0 z-40 w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-brand-cream">
                            Warung<span class="text-brand-gold">Sunda</span> 
                        </h1>
                    </div>
                    <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 items-center gap-8">   
                        <a href="{{ route('pelanggan.home') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Beranda</a>                  
                        <a href="{{ route('pelanggan.menu') }}" class="whitespace-nowrap transition-colors duration-300 hover:text-brand-gold text-white font-medium">Daftar Menu</a>                    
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
                                    <a href="{{ route('pelanggan.profile') }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-brand-cream hover:text-white transition-colors">
                                        <i class="fas fa-user-edit mr-2 w-4 text-center"></i> Profil Saya
                                    </a>
                                    <a href="{{ route('pelanggan.orders') }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-brand-cream hover:text-white transition-colors">
                                        <i class="fas fa-file-invoice mr-2 w-4 text-center"></i> Pesanan Saya
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="block border-t border-slate-100">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium">
                                            <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i> Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 w-full max-w-3xl mx-auto px-4 py-12">
            
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('pelanggan.home') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-500 hover:bg-brand-cream hover:text-white hover:border-brand-cream transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-3xl font-playfair font-bold text-brand-dark">Profil Saya</h2>
            </div>

            @if(session('success'))
                <div class="bg-green-50 text-green-700 border border-green-200 rounded-xl p-4 mb-6 text-sm flex items-center gap-3 shadow-sm">
                    <i class="fas fa-check-circle text-lg text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <div class="flex items-center gap-6 mb-8 border-b border-slate-100 pb-8">
                        <div class="w-20 h-20 bg-brand-cream/20 text-brand-cokelat rounded-full flex items-center justify-center text-3xl shadow-inner border-2 border-brand-cream">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-playfair font-bold text-brand-dark">{{ auth()->user()->name }}</h3>
                            <p class="text-slate-500 flex items-center gap-2 mt-1">
                                <i class="fas fa-envelope text-brand-gold"></i> {{ auth()->user()->email }}
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('pelanggan.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="space-y-6">
                            <!-- Nama Lengkap -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-slate-400"></i>
                                    </div>
                                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-gold focus:border-brand-gold outline-none transition-all text-slate-700" placeholder="Masukkan nama lengkap Anda">
                                </div>
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Nomor HP -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Telepon / WhatsApp</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-slate-400"></i>
                                    </div>
                                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-gold focus:border-brand-gold outline-none transition-all text-slate-700" placeholder="Contoh: 08123456789">
                                </div>
                                <p class="text-xs text-slate-400 mt-1"><i class="fas fa-info-circle"></i> Nomor ini akan digunakan kurir saat mengantar pesanan Anda.</p>
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Alamat -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Lengkap</label>
                                <div class="relative">
                                    <div class="absolute top-4 left-0 pl-4 flex items-start pointer-events-none">
                                        <i class="fas fa-map-marker-alt text-slate-400 mt-0.5"></i>
                                    </div>
                                    <textarea name="address" rows="4" class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-gold focus:border-brand-gold outline-none transition-all text-slate-700 resize-none" placeholder="Masukkan alamat lengkap pengiriman (Nama Jalan, RT/RW, Patokan, dll)">{{ old('address', auth()->user()->address) }}</textarea>
                                </div>
                                <p class="text-xs text-slate-400 mt-1"><i class="fas fa-info-circle"></i> Alamat ini akan otomatis terisi saat Anda melakukan checkout pesanan.</p>
                                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tombol Simpan -->
                            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                                <button type="reset" class="px-6 py-3 border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition-colors">Batal</button>
                                <button type="submit" class="px-8 py-3 bg-brand-gold hover:bg-yellow-500 text-brand-dark font-bold rounded-xl shadow-lg transition-transform hover:-translate-y-0.5 flex items-center gap-2">
                                    <i class="fas fa-save"></i> Simpan Profil
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <footer class="bg-brand-dark text-white py-8 text-center mt-auto">
            <p class="opacity-70">&copy; {{ date('Y') }} WarungSunda. Dibuat dengan cinta untuk cita rasa Indonesia.</p>
        </footer>

    </body>
</html>
