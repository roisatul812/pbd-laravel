<x-guest-layout>

    <!-- Background Sakura Theme -->
    <div class="min-h-screen flex flex-col justify-center items-center 
                bg-gradient-to-b from-[#fde2eb] to-[#f9ddea] px-4 py-12">

        <!-- Card -->
        <div class="w-full max-w-md bg-white/70 backdrop-blur-xl rounded-3xl 
                    shadow-xl p-8 border border-pink-200">

            <!-- Logo Sakura -->
            <div class="text-center mb-6">
                <div class="text-5xl mb-2">🌸</div>
                <h1 class="text-2xl font-bold text-pink-600">Sakura Art Corner</h1>
                <p class="text-pink-500 text-sm">Silakan login untuk melanjutkan ✨</p>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- USERNAME -->
                <div class="mb-4">
                    <label for="username" class="block font-semibold text-[#b5124d] mb-1">
                        Username
                    </label>

                    <x-text-input id="username"
                        class="block mt-1 w-full rounded-xl border-pink-300 bg-white/90
                            focus:border-pink-500 focus:ring-pink-500 text-gray-700"
                        type="text"
                        name="username"
                        required autofocus />

                    <x-input-error :messages="$errors->get('username')" class="mt-1" />
                </div>

                <!-- PASSWORD -->
                <div class="mb-4">
                    <label for="password" class="block font-semibold text-[#b5124d] mb-1">
                        Password
                    </label>

                    <x-text-input id="password"
                        class="block mt-1 w-full rounded-xl border-pink-300 bg-white/90
                            focus:border-pink-500 focus:ring-pink-500 text-gray-700"
                        type="password"
                        name="password"
                        required />

                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>


                <!-- Remember me -->
                <div class="flex items-center mb-4">
                    <input id="remember_me" type="checkbox"
                           class="rounded text-pink-600 border-pink-300
                                  focus:ring-pink-500 focus:outline-none"
                           name="remember">

                    <label for="remember_me" class="ml-2 text-sm text-pink-700">
                        Remember me
                    </label>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between mt-2">
                    @if (Route::has('password.request'))
                        <a class="text-sm text-pink-600 hover:text-pink-800 transition"
                           href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                    @endif

                    <button
                        class="px-6 py-2 bg-pink-500 hover:bg-pink-600 text-white 
                               rounded-xl shadow-md transition duration-200">
                        Log in
                    </button>
                </div>

            </form>
        </div>

    </div>

</x-guest-layout>
