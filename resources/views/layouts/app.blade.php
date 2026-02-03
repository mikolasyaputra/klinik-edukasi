<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Narasumber')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-feature-settings: "liga" 1, "kern" 1;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-yellow-50 text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 backdrop-blur-lg bg-blue-900/90 border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

            <!-- LEFT -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow">
                    <img src="/logo-klinik-edukasi.png"
                         onerror="this.style.display='none'"
                         class="w-8 h-8 object-contain">
                </div>

                <div class="leading-tight">
                    <h1 class="text-white font-semibold tracking-wide">
                        Klinik Edukasi
                    </h1>
                    <p class="text-xs text-blue-200">
                        BGTK Riau · Narasumber
                    </p>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">

                <!-- USER -->
                <div class="hidden sm:flex items-center gap-2 text-white text-sm">
                    <div class="w-8 h-8 rounded-full bg-yellow-400
                                flex items-center justify-center
                                text-blue-900 font-bold">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>
                    <span class="font-medium">
                        {{ auth()->user()->name }}
                    </span>
                </div>

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="flex items-center gap-2 text-sm font-semibold
                               bg-gradient-to-r from-yellow-400 to-yellow-500
                               text-blue-900 px-4 py-2 rounded-lg shadow
                               hover:from-yellow-300 hover:to-yellow-400
                               transition">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    <main class="flex-1 max-w-7xl mx-auto px-6 py-8 w-full">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="py-4 text-center text-xs text-gray-500">
        © {{ date('Y') }} Klinik Edukasi BGTK Riau · Sistem Informasi
    </footer>

</body>
</html>
