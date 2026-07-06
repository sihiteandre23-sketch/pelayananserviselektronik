<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FixIt Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-950 via-blue-900 to-indigo-800 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Transparent Electronic Service/Spareparts Background Image Overlay -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-20 pointer-events-none" style="background-image: url('{{ asset('electronic_service_parts_bg.png') }}'); mix-blend-mode: overlay;"></div>

    <div class="w-full max-w-md relative z-10">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center bg-white/10 backdrop-blur-sm w-16 h-16 rounded-2xl mb-4 ring-1 ring-white/20 shadow-xl">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white">FixIt<span class="font-light text-blue-300">Portal</span></h1>
            <p class="text-blue-200/80 mt-1 text-sm">Daftarkan diri sebagai Pelanggan</p>
        </div>

        <!-- Card Register -->
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-bold text-white mb-1">Buat Akun Baru</h2>
            <p class="text-blue-200 text-sm mb-7">Isi data di bawah ini untuk mendaftar.</p>

            @if($errors->any())
                <div class="bg-red-500/20 border border-red-400/40 text-red-200 text-sm rounded-lg p-3 mb-5">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-blue-100 mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-blue-200/50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all"
                        placeholder="Nama Anda">
                </div>
                <div>
                    <label class="block text-sm font-medium text-blue-100 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-blue-200/50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all"
                        placeholder="contoh@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-blue-100 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-blue-200/50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all"
                        placeholder="Min. 8 karakter">
                </div>
                <div>
                    <label class="block text-sm font-medium text-blue-100 mb-1.5">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-blue-200/50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all"
                        placeholder="Ulangi password Anda">
                </div>
                <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-400 text-white font-semibold py-3 px-4 rounded-xl transition-all duration-300 shadow-lg hover:shadow-blue-500/30 hover:-translate-y-0.5 mt-2">
                    Daftar Sekarang &rarr;
                </button>
            </form>
        </div>

        <p class="text-center text-blue-200/60 text-sm mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-300 hover:text-white font-medium transition-colors ml-1">Login di sini</a>
        </p>
    </div>
</body>
</html>
