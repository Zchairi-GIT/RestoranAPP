<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Manajemen') }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; /* Slate 50 */
            color: #334155; /* Slate 700 */
        }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#a85b1c',
                        'primary-hover': '#8e4a11', 
                        secondary: '#ffffff',
                        page: '#f8fafc',
                        surface: '#ffffff',
                        success: '#22c55e', 
                        danger: '#ef4444', 
                        warning: '#eab308', 
                        'lembur-green': '#193318',
                        'lembur-price': '#4ade80',
                        'lembur-brown': '#a85b1c',
                    }
                }
            }
        }
    </script>
    
    @stack('styles')
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.0/dist/cdn.min.js"></script>
</head>
<body>
    <div id="root" class="flex h-screen overflow-hidden bg-page text-slate-800" x-data="{ isSidebarOpen: false, showNotif: false, notifications: [] }">
        
        <!-- Sidebar Backdrop -->
        <div x-show="isSidebarOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 md:hidden fade-in" @click="isSidebarOpen = false" style="display: none;"></div>

        <!-- Sidebar -->
        <div :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white transform md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col border-r border-slate-200 shadow-sm">
            <div class="flex items-center justify-between h-16 px-6 border-b border-slate-100">
                <div class="flex items-center gap-1.5">
                    <span class="text-xl font-bold tracking-tight text-[#193318]">Warung<span class="text-primary font-bold">Sunda</span></span>
                </div>
                <button class="md:hidden text-slate-400 hover:text-slate-600" @click="isSidebarOpen = false">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto py-6">
                <nav class="px-4 space-y-1.5">
                    <a href="{{ route('dashboard') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-chart-pie w-5 text-center {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Dashboard</span>
                    </a>
                    <a href="{{ route('order.index') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('order.*') && !request()->routeIs('order.tracking') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-list-alt w-5 text-center {{ request()->routeIs('order.*') && !request()->routeIs('order.tracking') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Data Pesanan</span>
                    </a>
                    <a href="{{ route('order.tracking') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('order.tracking') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-map-marker-alt w-5 text-center {{ request()->routeIs('order.tracking') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Tracking Pesanan</span>
                    </a>
                    <a href="{{ route('menu.index') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('menu.*') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-utensils w-5 text-center {{ request()->routeIs('menu.*') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Kelola Menu</span>
                    </a>
                    <a href="{{ route('report.index') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('report.*') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-file-invoice w-5 text-center {{ request()->routeIs('report.*') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Laporan</span>
                    </a>
                    <a href="{{ route('admin.review.index') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.review.*') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-star w-5 text-center {{ request()->routeIs('admin.review.*') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Ulasan</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="w-full flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-[#faf6f2] text-primary font-semibold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        <i class="fas fa-cog w-5 text-center {{ request()->routeIs('admin.settings.*') ? 'text-primary' : 'text-slate-400' }}"></i>
                        <span class="ml-3 text-sm">Pengaturan</span>
                    </a>
                </nav>
            </div>
            <div class="p-4 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl transition-all duration-200">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        <span class="ml-3 text-sm font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-1 flex flex-col md:ml-64 transition-all duration-300 h-screen overflow-hidden relative">
            <!-- Topbar -->
            <header class="bg-white h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-30 relative border-b border-slate-200 shadow-sm">
                <div class="flex items-center">
                    <button @click="isSidebarOpen = true" class="md:hidden p-2 rounded-md text-slate-500 hover:text-slate-800 hover:bg-slate-50 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">

                    <div class="relative" x-data="{ 
                        notifications: [], 
                        unreadCount: 0,
                        fetchNotifs() {
                            fetch('{{ route('notifications.api') }}')
                                .then(r => r.json())
                                .then(d => { 
                                    this.notifications = d; 
                                    let newUnreadCount = d.filter(n => !n.is_read).length;
                                    if (newUnreadCount > this.unreadCount && this.unreadCount !== 0) {
                                        const audio = new Audio('{{ asset('audio/notifikasi.mp3') }}');
                                        audio.play().catch(e => console.log('Browser memblokir pemutaran audio otomatis.'));
                                    }
                                    this.unreadCount = newUnreadCount; 
                                });
                        },
                        markAllRead() {
                            fetch('{{ route('notifications.readAll') }}', {
                                method: 'POST', 
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json'
                                }
                            })
                            .then(res => {
                                if (res.ok) {
                                    this.notifications = this.notifications.map(n => ({...n, is_read: true}));
                                    this.unreadCount = 0;
                                }
                            });
                        }
                    }" x-init="
                        fetchNotifs();
                        setInterval(() => fetchNotifs(), 10000);
                    ">
                        <button 
                            @click="showNotif = !showNotif"
                            :class="showNotif ? 'bg-slate-100 text-slate-800' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50'"
                            class="relative p-2 rounded-full transition-colors"
                        >
                            <i class="fas fa-bell text-xl"></i>
                            <span x-show="unreadCount > 0" x-text="unreadCount" class="absolute top-1 right-1 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-danger text-[9px] font-bold text-white ring-2 ring-white fade-in" style="display: none;"></span>
                        </button>

                        <!-- Dropdown Notifikasi -->
                        <div x-show="showNotif" @click.away="showNotif = false" class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-xl shadow-xl border border-slate-100 overflow-hidden fade-in z-50" style="display: none;">
                            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-slate-800">Notifikasi</h3>
                                </div>
                                <button x-show="unreadCount > 0" @click="markAllRead()" class="text-xs text-primary hover:text-primary-hover font-medium transition-colors">
                                    Tandai dibaca
                                </button>
                            </div>
                            <div class="max-h-[60vh] overflow-y-auto custom-scrollbar bg-white">
                                <template x-if="notifications.length > 0">
                                    <div class="divide-y divide-slate-50">
                                        <template x-for="notif in notifications" :key="notif.id">
                                            <div :class="!notif.is_read ? 'bg-blue-50/50' : ''" class="p-4 hover:bg-slate-50 transition-colors flex gap-3">
                                                <div :class="notif.type == 'order' ? 'bg-blue-100 text-blue-500' : (notif.type == 'stock' ? 'bg-amber-100 text-amber-500' : 'bg-slate-100 text-slate-500')" class="mt-0.5 w-9 h-9 rounded-full flex items-center justify-center shrink-0">
                                                    <i class="fas" :class="notif.type == 'order' ? 'fa-shopping-bag' : (notif.type == 'stock' ? 'fa-exclamation-triangle' : 'fa-bell')"></i>
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex justify-between items-start mb-1">
                                                        <p :class="!notif.is_read ? 'text-slate-800' : 'text-slate-600'" class="text-sm font-semibold" x-text="notif.title"></p>
                                                    </div>
                                                    <p class="text-xs text-slate-500 leading-relaxed" x-text="notif.message"></p>
                                                    <p class="text-[10px] text-slate-400 mt-1" x-text="new Date(notif.created_at).toLocaleString('id-ID')"></p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="notifications.length == 0">
                                    <div class="p-8 text-center text-slate-400 text-sm flex flex-col items-center gap-2">
                                        <i class="fas fa-bell-slash text-3xl text-slate-300"></i>
                                        Belum ada notifikasi
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="relative ml-2 sm:ml-4 border-l border-slate-200 pl-2 sm:pl-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 bg-[#f7f3ee] text-primary rounded-full flex items-center justify-center font-bold">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-xs text-slate-500 leading-none mb-0.5">Role aktif:</p>
                                <p class="text-sm font-bold text-slate-800 leading-none capitalize">{{ auth()->user()->role ?? 'Admin' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="flex-1 overflow-y-auto custom-scrollbar relative z-10">
                @if(session('success'))
                <div class="m-4 sm:m-6 lg:m-8 mb-0 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3">
                    <i class="fas fa-check-circle text-green-500"></i>
                    {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="m-4 sm:m-6 lg:m-8 mb-0 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
