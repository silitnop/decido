<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - Decido</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#23352F] flex flex-col items-center justify-center p-4 font-sans antialiased">

    <!-- Kartu Utama -->
    <div class="w-full max-w-[460px] bg-white rounded-[28px] shadow-xl px-8 py-10 sm:px-10">
        
        <!-- Logo Decido -->
        <div class="flex items-center justify-center gap-2.5 mb-6">
            <div class="w-9 h-9 rounded-xl bg-[#7FA89B] flex items-center justify-center text-[#1F312B] font-bold text-lg">
                D
            </div>
            <span class="text-xl font-bold text-gray-900 tracking-tight">Decido</span>
        </div>

        <!-- Judul & Subjudul -->
        <div class="text-center mb-7">
            <h1 class="text-[26px] font-bold text-gray-900 leading-tight mb-2">
                Lupa Password?
            </h1>
            <p class="text-sm text-gray-500 leading-relaxed">
                Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.
            </p>
        </div>

        <!-- Status Sesi (Pesan Sukses Kirim Link) -->
        @if (session('status'))
            <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700 text-center">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Alamat Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-800 mb-2">
                    Alamat Email
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       placeholder="Masukkan email terdaftar"
                       class="w-full px-4 py-3.5 rounded-xl border border-gray-200 text-gray-800 placeholder-gray-400 text-sm focus:outline-none focus:border-[#3E7B6D] focus:ring-2 focus:ring-[#3E7B6D]/20 transition">
                
                @error('email')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Submit -->
            <button type="submit" 
                    class="w-full py-3.5 px-4 bg-[#3E7B6D] hover:bg-[#32665A] text-white font-semibold text-sm rounded-xl transition duration-150 cursor-pointer shadow-sm">
                Kirim Tautan Reset Sandi
            </button>
        </form>

        <!-- Garis Pemisah & Link Kembali -->
        <div class="mt-7 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-500">
                Sudah ingat password? 
                <a href="{{ route('login') }}" class="font-semibold text-[#3E7B6D] hover:underline">
                    Kembali ke halaman masuk
                </a>
            </p>
        </div>
    </div>

    <!-- Footer Tagline -->
    <p class="mt-7 text-xs text-gray-400/80 text-center">
        Kamu yang memilih, Decido yang membantu memutuskan.
    </p>

</body>
</html>
