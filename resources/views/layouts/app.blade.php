<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF TOKEN --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- TITLE APP --}}
    <title>{{ config('app.name', 'Sakura Art Corner') }}</title>

    {{-- FONT (OPSIONAL, DARI BREEZE) --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- ASSET GLOBAL (TAILWIND + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-b from-[#fde2eb] to-[#f9ddea]">

    {{-- SIDEBAR GLOBAL --}}
    @include('layouts.sidebar')

    {{-- HEADER HALAMAN (JIKA ADA) --}}
    @if (isset($header))
        <header
            class="bg-pink-100/60 border-b border-pink-300 ml-64 p-6 sticky top-0 z-40 backdrop-blur-md shadow-sm">
            <div class="flex justify-between items-center">

                {{-- JUDUL HALAMAN --}}
                <h1 class="text-2xl font-bold text-pink-700">
                    {{ $header }}
                </h1>

                {{-- USER DROPDOWN --}}
                <div class="relative">
                    <button id="userDropdownBtn"
                        onclick="document.getElementById('userDropdown').classList.toggle('hidden')"
                        class="px-4 py-2 bg-pink-200/80 hover:bg-pink-300/90 rounded-xl text-pink-800 font-semibold">

                        {{ Auth::user()->username ?? 'User' }}

                    </button>

                    <div id="userDropdown"
                        class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-xl border p-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-3 py-2 rounded-lg hover:bg-pink-100 text-pink-700">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </header>
    @endif

    {{-- NOTIFIKASI SUCCESS (TOAST GLOBAL) --}}
    @if (session('success'))
        <div id="matcha-toast"
            class="fixed bottom-6 right-6 z-50
               bg-[#dff5d2] text-[#2f5d3f]
               px-5 py-3 rounded-xl shadow-lg border border-[#bfe3b5]
               flex items-center gap-2 transition-all duration-300 animate-toast-in">

            {{-- ICON CHECK --}}
            <svg class="w-5 h-5 text-[#2f5d3f]" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M5 13l4 4L19 7" />
            </svg>

            <span class="font-medium">{{ session('success') }}</span>
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('matcha-toast');
                if (toast) {
                    toast.classList.add('animate-toast-out');
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3000);
        </script>
    @endif

    {{-- AREA KONTEN UTAMA --}}
    <main class="ml-64 p-8 min-h-screen overflow-x-hidden">
        {{ $slot }}
    </main>

</body>

</html>
