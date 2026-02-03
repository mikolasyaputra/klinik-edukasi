<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Peserta | Klinik Edukasi BGTK Riau</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ANIMASI -->
    <style>
        /* Background putih bergerak */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animated-bg {
            background-size: 300% 300%;
            animation: gradientMove 16s ease infinite;
        }

        /* Ikon edukasi melayang */
        @keyframes drift {
            0% { transform: translateY(0) rotate(0deg); opacity: .2; }
            50% { transform: translateY(-40px) rotate(8deg); opacity: .35; }
            100% { transform: translateY(0) rotate(0deg); opacity: .2; }
        }

        .edu-icon {
            position: absolute;
            font-size: 2.5rem;
            animation: drift 12s ease-in-out infinite;
            pointer-events: none;
        }

        .edu-icon.i1 { top: 15%; left: 10%; animation-delay: 1s; }
        .edu-icon.i2 { top: 70%; left: 15%; animation-delay: 3s; }
        .edu-icon.i3 { top: 20%; right: 15%; animation-delay: 5s; }
        .edu-icon.i4 { top: 65%; right: 10%; animation-delay: 7s; }
    </style>
</head>

<body class="relative min-h-screen flex items-center justify-center
             bg-gradient-to-br from-white-900 via-blue-700 to-yellow-400
             animated-bg overflow-hidden">

    <!-- ANIMASI EDUKASI -->
    <div class="edu-icon i1">📘</div>
    <div class="edu-icon i2">📚</div>
    <div class="edu-icon i3">🎓</div>
    <div class="edu-icon i4">📖</div>

    <!-- CARD REGISTER -->
    <div class="relative z-10 w-full max-w-md
                bg-white/90 backdrop-blur-xl
                rounded-3xl shadow-2xl p-8">

        <!-- TITLE -->
        <h1 class="text-center text-2xl font-extrabold text-blue-900">
            Pendaftaran Peserta
        </h1>
        <p class="text-center text-sm text-gray-600 mb-6">
            Klinik Edukasi BGTK Riau
        </p>

        <!-- INFO -->
        <div class="mb-4 text-sm
                    text-yellow-800 bg-yellow-100
                    p-3 rounded-xl border border-yellow-200">
            Pendaftaran ini hanya untuk <strong>Peserta</strong>.
            Akun Narasumber dikelola oleh Admin BGTK Riau.
        </div>

        <!-- ERROR -->
        @if(session('error'))
            <div class="bg-red-100 text-red-700 text-sm rounded-lg px-3 py-2 mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Nama Lengkap" required
                   class="w-full px-4 py-2.5 rounded-xl border
                          focus:ring-2 focus:ring-blue-500
                          focus:border-blue-500 focus:outline-none">

            <input type="text" name="nik" placeholder="NIK" required
                   class="w-full px-4 py-2.5 rounded-xl border
                          focus:ring-2 focus:ring-blue-500
                          focus:border-blue-500 focus:outline-none">

            <input type="email" name="email" placeholder="Email Aktif" required
                   class="w-full px-4 py-2.5 rounded-xl border
                          focus:ring-2 focus:ring-blue-500
                          focus:border-blue-500 focus:outline-none">

            <input type="password" name="password" placeholder="Password" required
                   class="w-full px-4 py-2.5 rounded-xl border
                          focus:ring-2 focus:ring-blue-500
                          focus:border-blue-500 focus:outline-none">

            <input type="password" name="password_confirmation"
                   placeholder="Konfirmasi Password" required
                   class="w-full px-4 py-2.5 rounded-xl border
                          focus:ring-2 focus:ring-blue-500
                          focus:border-blue-500 focus:outline-none">

            <!-- BUTTON REGISTER -->
            <button type="submit"
                class="w-full mt-4 py-3 rounded-xl font-semibold
                       bg-gradient-to-r from-yellow-400 to-yellow-500
                       text-blue-900 shadow-lg
                       hover:from-yellow-300 hover:to-yellow-400
                       transition">
                Daftar sebagai Peserta
            </button>
        </form>

        <!-- FOOTER -->
        <p class="text-center text-xs text-gray-600 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}"
               class="text-blue-700 font-semibold hover:underline">
                Login
            </a>
        </p>

        <!-- AKSEN GLOW -->
        <div class="absolute -top-10 -right-10 w-32 h-32
                    bg-yellow-300/30 rounded-full blur-3xl"></div>
    </div>

</body>
</html>
