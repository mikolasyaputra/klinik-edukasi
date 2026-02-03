<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Klinik Edukasi BGTK Riau</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ANIMASI -->
    <style>
        /* Background gradient putih bergerak */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animated-bg {
            background-size: 300% 300%;
            animation: gradientMove 16s ease infinite;
        }

        /* Karikatur melayang */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-14px); }
        }

        .float-animation {
            animation: float 4s ease-in-out infinite;
        }

        /* Buku / ikon edukasi melayang */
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

        .edu-icon.delay-1 { animation-delay: 2s; left: 10%; top: 70%; }
        .edu-icon.delay-2 { animation-delay: 4s; left: 80%; top: 60%; }
        .edu-icon.delay-3 { animation-delay: 6s; left: 20%; top: 20%; }
        .edu-icon.delay-4 { animation-delay: 8s; left: 75%; top: 25%; }
    </style>
</head>

<body class="relative min-h-screen flex items-center justify-center
             bg-gradient-to-br from-white-900 via-blue-700 to-yellow-400
             animated-bg overflow-hidden">

    <!-- ANIMASI BUKU / EDUKASI -->
    <div class="edu-icon delay-1">📘</div>
    <div class="edu-icon delay-2">📚</div>
    <div class="edu-icon delay-3">🎓</div>
    <div class="edu-icon delay-4">📖</div>

    <!-- CARD LOGIN -->
    <div class="relative z-10 w-full max-w-4xl
                bg-white/90 backdrop-blur-xl
                rounded-3xl shadow-2xl overflow-hidden">

        <div class="grid grid-cols-1 md:grid-cols-2">

            <!-- PANEL ILUSTRASI (KIRI) -->
            <div class="flex items-center justify-center
            bg-gradient-to-br from-yellow-300 via-yellow-400 to-yellow-500
            p-8">
                <img src="{{ asset('karikaturr.png') }}"
                     alt="Karikatur Klinik Edukasi"
                     class="w-full max-w-sm object-contain float-animation"
                     onerror="this.style.display='none'">
            </div>

            <!-- FORM LOGIN (KANAN) -->
            <div class="p-10">

                <h1 class="text-center text-2xl md:text-3xl font-extrabold
                           text-blue-900 mb-2">
                    Klinik Edukasi BGTK Riau
                </h1>

                <p class="text-center text-sm text-gray-600 mb-6">
                    Silakan login untuk mengikuti kegiatan
                </p>

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 text-sm rounded-lg px-3 py-2 mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/login" class="space-y-4">
                    @csrf

                    <div>
                        <label class="text-sm text-gray-600 font-medium">Email</label>
                        <input type="email" name="email" required
                               class="w-full mt-1 px-4 py-2.5 rounded-xl border
                                      focus:ring-2 focus:ring-blue-500
                                      focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 font-medium">Password</label>
                        <input type="password" name="password" required
                               class="w-full mt-1 px-4 py-2.5 rounded-xl border
                                      focus:ring-2 focus:ring-blue-500
                                      focus:border-blue-500 focus:outline-none">
                    </div>

                    <button type="submit"
                        class="w-full mt-4 py-3 rounded-xl font-semibold
                               bg-gradient-to-r from-yellow-400 to-yellow-500
                               text-blue-900 shadow-lg
                               hover:from-yellow-300 hover:to-yellow-400
                               transition">
                        Login
                    </button>

                    <a href="/register"
                       class="block w-full mt-3 py-3 text-center rounded-xl font-semibold
                              border-2 border-blue-700 text-blue-700
                              hover:bg-blue-700 hover:text-white
                              transition">
                        Daftar Akun
                    </a>
                </form>

                <p class="text-center text-xs text-gray-500 mt-8">
                    © {{ date('Y') }} Klinik Edukasi BGTK Riau
                </p>
            </div>
        </div>
    </div>

</body>
</html>
