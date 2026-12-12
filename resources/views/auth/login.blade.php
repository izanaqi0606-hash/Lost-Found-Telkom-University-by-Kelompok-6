<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Lost & Found Telkom University</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-red-800 via-red-700 to-rose-900 min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Header Branding -->
        <div class="bg-red-700 px-8 py-7 text-center text-white relative">
            <div class="w-16 h-16 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-inner text-3xl">
                🔍
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Lost & Found Tel-U</h1>
            <p class="text-red-100 text-xs mt-1">Portal Pelaporan & Pengembalian Barang Kampus</p>
        </div>

        <!-- Form Login -->
        <div class="p-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email Civitas / Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@student.telkomuniversity.ac.id"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:border-red-600 focus:ring-2 focus:ring-red-200 transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- Password -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-red-700 hover:underline font-medium">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:border-red-600 focus:ring-2 focus:ring-red-200 transition">
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-red-700 shadow-sm focus:ring-red-600">
                        <span class="ms-2 text-sm text-gray-600">Ingat sesi saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-2.5 px-4 bg-red-700 hover:bg-red-800 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition duration-150 text-sm">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Footer Links -->
            <div class="mt-6 pt-5 border-t border-gray-100 text-center space-y-2">
                <p class="text-sm text-gray-600">
                    Belum memiliki akun mahasiswa?
                    <a href="{{ route('register') }}" class="text-red-700 font-bold hover:underline">Daftar sekarang</a>
                </p>
                <div>
                    <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-gray-600 transition">
                        &larr; Kembali ke Papan Laporan Publik
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>