<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col
             bg-gradient-to-br from-blue-50 via-white to-yellow-50">

   <!-- NAVBAR -->
<nav class="sticky top-0 z-50 backdrop-blur-lg
            bg-yellow-500/90 border-b border-yellow-500 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

        <!-- LEFT -->
        <div class="flex items-center gap-8">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl shadow flex items-center justify-center">
                    <img src="{{ asset('logo-klinik-edukasi.png') }}"
                         class="w-8 h-8 object-contain"
                         onerror="this.style.display='none'">
                </div>

                <div class="leading-tight">
                    <h1 class="text-sm font-semibold text-blue-900">
                        Klinik Edukasi
                    </h1>
                    <p class="text-xs text-blue-800">
                        BGTK Riau
                    </p>
                </div>
            </div>

            <!-- MENU -->
            <div class="hidden md:flex items-center gap-6">
                <a href="/peserta/dashboard"
                   class="text-sm font-semibold text-blue-900 hover:text-blue-700 transition">
                    Dashboard
                </a>

                <a href="/peserta/kegiatan"
                   class="text-sm font-semibold text-blue-800 hover:text-blue-700 transition">
                    Daftar Kegiatan
                </a>
            </div>
        </div>


        <!-- RIGHT -->
        <!-- USER DROPDOWN -->
<div class="relative group">

<button class="flex items-center gap-2 px-4 py-2 rounded-xl
               bg-white shadow text-blue-900 font-semibold
               hover:bg-blue-50 transition">
    {{ auth()->user()->name }}

    <svg class="w-4 h-4 text-blue-900" fill="none" stroke="currentColor"
         viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              stroke-width="2" d="M19 9l-7 7-7-7" />
    </svg>
</button>

<!-- DROPDOWN MENU -->
<div class="absolute right-0 mt-3 w-52 bg-white rounded-xl shadow-xl
            border border-gray-100 overflow-hidden
            hidden group-hover:block">

    <a href="{{ route('pengaturan') }}"
       class="block px-5 py-3 text-sm text-gray-700
              hover:bg-blue-50 transition">
        ⚙️ Pengaturan Akun
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="w-full text-left px-5 py-3 text-sm text-red-600
                       hover:bg-red-50 transition">
            🚪 Logout
        </button>
    </form>
</div>
</div>


    </div>
</nav>
    <!-- CONTENT -->
    <main class="flex-1 py-8">
    @yield('content')
</main>


    <!-- FOOTER -->
    <footer class="py-4 text-center text-xs text-gray-500">
        © {{ date('Y') }} Klinik Edukasi BGTK Riau · Sistem Informasi
    </footer>

</body>
</html>
