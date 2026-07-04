<x-guest-layout>
    <div class="relative py-3">
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-indigo-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>

        <div class="relative">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    PILIH <span class="text-blue-600 italic font-serif">SOLO</span>
                </h2>
                <div class="h-1 w-12 bg-blue-600 mx-auto mt-2 rounded-full"></div>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div class="group">
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2 transition-colors group-focus-within:text-blue-600">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm shadow-sm"
                            placeholder="nama@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                </div>

                <div class="group">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-widest transition-colors group-focus-within:text-blue-600">
                            Kata Sandi
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        <input id="password" type="password" name="password" required
                            class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm shadow-sm"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                </div>

                <div class="flex items-center justify-between py-2">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 transition-all cursor-pointer">
                        <span class="ms-3 text-sm text-gray-500 group-hover:text-gray-700 transition-colors">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-bold rounded-2xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all duration-300 transform hover:-translate-y-1 shadow-xl shadow-blue-200 uppercase tracking-widest">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-4 opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="bi bi-box-arrow-in-right"></i>
                    </span>
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-10 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:text-blue-800 transition-colors underline-offset-4 hover:underline">
                        Daftar
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
