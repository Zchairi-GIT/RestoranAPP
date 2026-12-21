<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name', 'Sistem Manajemen') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { primary: '#a85b1c', 'primary-hover': '#8e4a11' } } }
        }
    </script>
</head>
<body class="bg-slate-50 font-['Inter'] text-slate-800 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-[#193318] mb-2">Warung<span class="text-primary">Sunda</span></h1>
            <p class="text-slate-500">Silakan login ke akun Anda</p>
        </div>
        
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-50 text-green-600 text-sm rounded-lg border border-green-100">
                {{ session('status') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 text-red-600 text-sm rounded-lg border border-red-100">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <div class="relative">
                    <input type="email" name="email" required value="{{ old('email') }}" class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all" placeholder="admin@gmail.com">
                    <i class="fas fa-envelope absolute left-3 top-3 text-slate-400"></i>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" required class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all" placeholder="••••••••">
                    <i class="fas fa-lock absolute left-3 top-3 text-slate-400"></i>
                </div>
            </div>
            <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-medium py-2.5 rounded-xl transition-colors shadow-sm">
                Login
            </button>
        </form>

        <div class="mt-4 flex flex-col gap-2 text-center text-sm text-slate-600">
            <a href="{{ route('password.request') }}" class="text-primary hover:text-primary-hover font-medium transition-colors">Lupa Password?</a>
            <div>
                Belum punya akun? <a href="{{ route('register') }}" class="text-primary hover:text-primary-hover font-medium transition-colors">Daftar Akun</a>
            </div>
        </div>
    </div>
</body>
</html>
