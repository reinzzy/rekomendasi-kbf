<x-guest-layout>
    <div class="relative py-2">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-indigo-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>

        <div class="relative">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    BUAT <span class="text-blue-600 italic font-serif">AKUN</span>
                </h2>
                <div class="h-1 w-12 bg-blue-600 mx-auto mt-2 rounded-full"></div>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="group">
                    <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 transition-colors group-focus-within:text-blue-600">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm shadow-sm"
                            placeholder="Masukkan nama Anda">
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs" />
                </div>

                <div class="group">
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 transition-colors group-focus-within:text-blue-600">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                        <input id="email" type="email" name="email" :value="old('email')" required
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm shadow-sm"
                            placeholder="nama@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
                </div>

                <div class="group">
                    <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 transition-colors group-focus-within:text-blue-600">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        <input id="password" type="password" name="password" required
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm shadow-sm"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
                </div>

                <div class="group">
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 transition-colors group-focus-within:text-blue-600">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                            <i class="bi bi-check-circle-fill"></i>
                        </span>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm shadow-sm"
                            placeholder="Ulangi kata sandi">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-bold rounded-2xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all duration-300 transform hover:-translate-y-1 shadow-xl shadow-blue-200 uppercase tracking-widest">
                        Daftar Akun Baru
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:text-blue-800 transition-colors underline-offset-4 hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
