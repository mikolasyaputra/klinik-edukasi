<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- DARK MODE CONFIG -->
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <style>
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 9999px;
        }
    </style>
    <style>
    /* === DARK MODE TUNING ADMIN === */
    .dark body {
        background: linear-gradient(to bottom right, #020617, #020617) !important;
    }

    .dark main {
        background-color: #020617 !important;
    }

    .dark h1,
    .dark h2,
    .dark h3,
    .dark h4,
    .dark h5 {
        color: #f8fafc !important;
    }

    .dark p,
    .dark span,
    .dark label,
    .dark td,
    .dark th {
        color: #cbd5f5 !important;
    }

    .dark input,
    .dark textarea,
    .dark select {
        background-color: #020617 !important;
        color: #f8fafc !important;
        border-color: #334155 !important;
    }

    .dark input::placeholder,
    .dark textarea::placeholder {
        color: #94a3b8 !important;
    }

    .dark table {
        background-color: #020617 !important;
    }

    .dark .card,
    .dark .bg-white {
        background-color: #020617 !important;
        border-color: #1e293b !important;
    }

    .dark a {
        color: #7dd3fc;
    }

    .dark a:hover {
        color: #38bdf8;
    }
</style>

</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-yellow-50 min-h-screen
             dark:bg-slate-900 dark:text-slate-100
             transition-colors duration-300">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="w-64 fixed inset-y-0 z-40
                  bg-gradient-to-b from-blue-900 to-blue-800
                  text-white shadow-xl
                  transition-all duration-300
                  flex flex-col">

        <!-- LOGO -->
        <div class="flex items-center justify-between px-4 py-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo-klinik-edukasi.png') }}"
                     class="w-9 h-9 object-contain bg-white rounded-lg p-1">
                <div class="menu-label">
                    <h1 class="font-semibold text-sm leading-tight">Klinik Edukasi</h1>
                    <p class="text-xs text-blue-200">BGTK Riau</p>
                </div>
            </div>

            <button onclick="toggleSidebar()" class="hover:text-yellow-300">☰</button>
        </div>

        <!-- MENU -->
        <nav class="mt-4 px-3 space-y-1 flex-1 overflow-y-auto">

            <!-- ===== MENU UTAMA ===== -->
            <p class="menu-label px-4 pt-3 pb-1 text-xs font-semibold
                      text-blue-300 uppercase tracking-wider">
                Menu Utama
            </p>

            <a href="/admin/dashboard"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/dashboard*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                🏠 <span class="menu-label">Dashboard</span>
            </a>

            <hr class="border-white/10 my-3">

            <!-- ===== MANAJEMEN ===== -->
            <p class="menu-label px-4 pt-2 pb-1 text-xs font-semibold
                      text-blue-300 uppercase tracking-wider">
                Manajemen
            </p>

            <a href="/admin/verifikasi-akun"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/verifikasi-akun*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                ✅ <span class="menu-label">Verifikasi Akun</span>
            </a>

            <a href="/admin/narasumber"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/narasumber*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                🎤 <span class="menu-label">Data Narasumber</span>
            </a>

            <a href="/admin/kegiatan"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/kegiatan*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                📅 <span class="menu-label">Kelola Kegiatan</span>
            </a>

            <a href="/admin/peserta"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/peserta*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                👥 <span class="menu-label">Data Peserta</span>
            </a>

            <a href="/admin/sertifikat"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/sertifikat*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                🎓 <span class="menu-label">Sertifikat</span>
            </a>

            <hr class="border-white/10 my-3">

            <!-- ===== LAINNYA ===== -->
            <p class="menu-label px-4 pt-2 pb-1 text-xs font-semibold
                      text-blue-300 uppercase tracking-wider">
                Lainnya
            </p>

            <a href="/admin/laporan"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/laporan*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                📊 <span class="menu-label">Laporan</span>
            </a>

            <a href="/admin/pengaturan"
               class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
               {{ request()->is('admin/pengaturan*')
                    ? 'bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 shadow'
                    : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                ⚙️ <span class="menu-label">Pengaturan</span>
            </a>

        </nav>

        <!-- USER -->
        <div class="p-4 border-t border-white/10">

            <!-- DARK MODE -->
            <button onclick="toggleDarkMode()"
                    class="w-full mb-2 bg-white/10 hover:bg-white/20
                           text-white font-medium
                           py-2 rounded-lg transition
                           flex items-center justify-center gap-2">
                🌙 <span class="menu-label">Dark Mode</span>
            </button>

            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-yellow-400
                            flex items-center justify-center
                            text-blue-900 font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="menu-label leading-tight">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-blue-200">Admin</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full bg-yellow-400 hover:bg-yellow-300
                           text-blue-900 font-semibold
                           py-2 rounded-lg transition
                           flex items-center justify-center gap-2">
                    🚪 <span class="menu-label">Logout</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- CONTENT -->
    <main id="content"
          class="flex-1 ml-64 p-8 transition-all duration-300 dark:bg-slate-900">
        @yield('content')
    </main>

</div>

<!-- SIDEBAR -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const labels = document.querySelectorAll('.menu-label');

        sidebar.classList.toggle('w-64');
        sidebar.classList.toggle('w-20');

        content.classList.toggle('ml-64');
        content.classList.toggle('ml-20');

        labels.forEach(label => label.classList.toggle('hidden'));
    }
</script>

<!-- DARK MODE -->
<script>
    function toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem(
            'darkMode',
            document.documentElement.classList.contains('dark')
        );
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    });
</script>

</body>
</html>
