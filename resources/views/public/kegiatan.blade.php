    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Klinik Edukasi BGTK Riau</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'id,en',
            autoDisplay: false
        }, 'google_translate_hidden');
    }
    </script>

    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
    /* SEMBUNYIKAN TOTAL GOOGLE TRANSLATE */
    #google_translate_hidden,
    .goog-te-banner-frame,
    .goog-logo-link,
    .goog-te-gadget {
        display: none !important;
    }
    body {
        top: 0 !important;
    }
    </style>


    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
    /* Rapihin tampilan Google Translate */
    .goog-logo-link,
    .goog-te-gadget span {
        display: none !important;
    }
    .goog-te-gadget {
        color: transparent !important;
    }
    .goog-te-combo {
        background: #ffffff;
        color: #000000;
        border-radius: 8px;
        padding: 4px 6px;
        font-size: 12px;
    }
    </style>

        <style>
    /* === ANIMASI MASUK === */
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease;
    }
    .fade-up.show {
        opacity: 1;
        transform: translateY(0);
    }

    .fade-left {
        opacity: 0;
        transform: translateX(-40px);
        transition: all 0.9s ease;
    }
    .fade-left.show {
        opacity: 1;
        transform: translateX(0);
    }

    .zoom-in {
        opacity: 0;
        transform: scale(0.9);
        transition: all 0.7s ease;
    }
    .zoom-in.show {
        opacity: 1;
        transform: scale(1);
    }
    </style>
    <style>
    @keyframes marquee {
        0%   { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }

    .animate-marquee {
        display: inline-block;
        white-space: nowrap;
        min-width: 100%;
        animation: marquee 18s linear infinite;
    }
    </style>

    </head>

    <body class="bg-slate-50 min-h-screen text-gray-800">

    <!-- HEADER (FIXED) -->

    <!-- HEADER -->
    <header class="fixed top-0 left-0 w-full z-50
                bg-gradient-to-r from-blue-900 to-blue-700
                text-white shadow-lg">

        <!-- BAR ATAS (LOGO + LOGIN) -->
        <div class="max-w-7xl mx-auto px-6 py-4 relative flex items-center">

        <!-- KIRI : LOGO -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo-klinik-edukasi.png') }}" class="h-10" alt="BGTK Riau">
            <div>
                <h1 class="text-lg font-bold">Klinik Edukasi</h1>
                <p class="text-xs text-blue-200">BGTK Riau</p>
            </div>
        </div>
        <!-- KANAN : LOGIN -->
        <div class="ml-auto flex items-center gap-3">

        <!-- TRANSLATE -->
        <div id="google_translate_element" class="hidden md:block"></div>

        <!-- LOGIN -->
        <a href="{{ route('login') }}"
        class="bg-yellow-400 hover:bg-yellow-500 text-blue-900
                font-semibold px-5 py-2 rounded-xl shadow">
            Daftar
        </a>
    </div>
    </div>
        <!-- TEKS BERJALAN DI DALAM NAVBAR -->
        <div class="w-full overflow-hidden bg-blue-950/80">
            <div class="animate-marquee py-1 text-sm font-semibold text-yellow-300">
                <span class="mx-8">📢 Balai Guru dan Tenaga Kependidikan Provinsi Riau</span>
                <span class="mx-8">✉️ bgtkriau@kemdikdasmen.go.id</span>
                <span class="mx-8">📍 Jl. Sarwo Edhi No.07, Suka Mulia, Kec. Sail, Kota Pekanbaru</span>
            </div>
        </div>

    </header>
    <!-- SPACER AGAR KONTEN TIDAK KETIBAN NAVBAR -->
    <div class="h-20 md:h-24"></div>

    <!-- HERO WITH BACKGROUND SLIDER -->
    <section class="relative h-[600px] overflow-hidden text-white pt-6">

        <!-- BACKGROUND SLIDER -->
        <div class="absolute inset-0">
            <img src="{{ asset('slider/slide1.jpg') }}"
                class="slider absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
            <img src="{{ asset('slider/slide2.jpg') }}"
                class="slider absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            <img src="{{ asset('slider/slide3.jpg') }}"
                class="slider absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
        </div>

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-blue-900/75"></div>

        <!-- HERO CONTENT -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            <!-- LEFT -->
            <div>
                <span class="inline-block mb-4 px-4 py-1 rounded-full bg-white/10 text-sm">
                    🎓 Learning Management System
                </span>

                <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-5">
                    Klinik Edukasi<br>
                    <span class="text-yellow-400">BGTK Riau</span>
                </h2>

                <p class="text-blue-100 text-lg leading-relaxed mb-8">
                    Platform pembelajaran dan pengembangan kompetensi
                    bagi Pendidik dan Tenaga Kependidikan.
                </p>

                <div class="flex gap-4">
                    <a href="#kegiatan"
                    class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-semibold px-6 py-3 rounded-xl shadow">
                        Lihat Kegiatan
                    </a>

                    <a href="{{ route('login') }}"
                    class="border border-white/30 hover:bg-white/10 px-6 py-3 rounded-xl font-semibold">
                        Masuk
                    </a>
                </div>
            </div>

           <!-- RIGHT -->
<div class="hidden md:grid grid-cols-2 gap-6">

<!-- Program Pelatihan -->
<div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
    <p class="text-3xl font-bold">📘</p>
    <p class="mt-2 font-semibold">Program Pelatihan Aktif</p>
</div>

<!-- Modul Pelatihan -->
<div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
    <p class="text-3xl font-bold">📂</p>
    <p class="mt-2 font-semibold">Modul Pelatihan</p>
</div>

<!-- Evaluasi -->
<div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
    <p class="text-3xl font-bold">📝</p>
    <p class="mt-2 font-semibold">Evaluasi & Tugas</p>
</div>

<!-- Capaian Kompetensi -->
<div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
    <p class="text-3xl font-bold">📊</p>
    <p class="mt-2 font-semibold">Capaian Kompetensi</p>
</div>

</div>


        </div>
    </section>

    <!-- DAFTAR KEGIATAN (TIDAK DIHAPUS) -->
    <section id="kegiatan" class="bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 py-20">

            <!-- JUDUL -->
            <div class="mb-8">
                <h3 class="text-3xl font-extrabold text-blue-900">
                    📘 Daftar Kegiatan
                </h3>
                <p class="text-gray-500 mt-2">
                    Pilih kegiatan untuk mulai belajar dan mengembangkan kompetensi
                </p>
            </div>

            <!-- FILTER -->
            <form method="GET" class="mb-10">
                <div class="flex flex-wrap gap-4 items-center">

                    <select name="bulan"
                            class="border border-gray-300 rounded-xl px-4 py-2 text-sm
                                focus:ring focus:ring-blue-200">
                        <option value="">📅 Semua Bulan</option>
                        @foreach(range(1,12) as $b)
                            <option value="{{ $b }}"
                                {{ request('bulan') == $b ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                            class="bg-blue-900 text-white px-5 py-2 rounded-xl text-sm hover:bg-blue-800">
                        Terapkan Filter
                    </button>

                    @if(request('bulan'))
                        <a href="{{ url()->current() }}"
                        class="text-sm text-gray-500 underline">
                            Reset
                        </a>
                    @endif

                </div>
            </form>

            <!-- GRID KEGIATAN -->
            @if($kegiatan->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($kegiatan as $item)
        <div class="bg-white rounded-2xl shadow hover:shadow-xl transition flex flex-col overflow-hidden">

            <!-- GAMBAR / POSTER -->
            <div class="relative h-44 overflow-hidden">
                <img src="{{ $item->poster 
                            ? asset($item->poster) 
                            : asset('poster/poster.jpeg') }}"
                    alt="Poster {{ $item->judul }}"
                    class="w-full h-full object-cover hover:scale-105 transition duration-500">

                <!-- OVERLAY TANGGAL -->
                <div class="absolute top-3 left-3 bg-blue-900/80 text-white text-xs px-3 py-1 rounded-full">
                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                </div>
            </div>

            <!-- JUDUL -->
            <div class="bg-gradient-to-r from-blue-800 to-blue-700 text-white p-5">
                <h4 class="font-bold text-lg line-clamp-2">
                    {{ $item->judul }}
                </h4>
            </div>

            <!-- KONTEN -->
            <div class="p-5 flex flex-col flex-1">
                <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                    {{ $item->deskripsi ?? 'Deskripsi kegiatan belum tersedia.' }}
                </p>

                <div class="text-xs text-gray-500 space-y-2 mb-6">

    <!-- NARASUMBER -->
    <div class="flex items-center gap-2">
        👨‍🏫
        <span>
            Narasumber:
            <strong>
                {{ $item->narasumber->name ?? 'Belum ditentukan' }}
            </strong>
        </span>
    </div>

    <!-- JENIS KEGIATAN -->
    <div class="flex items-center gap-2">
        @if($item->jenis_kegiatan === 'daring')
            💻
            <span class="text-blue-600 font-semibold">
                Daring (Online)
            </span>
        @else
            🏫
            <span class="text-green-600 font-semibold">
                Luring (Tatap Muka)
            </span>
        @endif
    </div>
    <!-- KUOTA -->
    <div class="flex items-center gap-2">
        👥
        <span>
            Kuota: {{ $item->kuota }} peserta
        </span>
    </div>

    </div>
                <a href="{{ route('login') }}"
                class="mt-auto bg-yellow-400 hover:bg-yellow-500
                        text-blue-900 font-semibold px-4 py-2
                        rounded-xl text-center shadow">
                    Daftar
                </a>
            </div>
        </div>
    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow p-12 text-center">
                    <p class="font-semibold text-gray-600">
                        Belum ada kegiatan tersedia.
                    </p>
                </div>
            @endif

        </div>
    </section>
    <!-- FOOTER -->
    <footer class="bg-black text-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-14">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- PROFIL -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('logo-klinik-edukasi.png') }}" class="h-12" alt="BGTK Riau">
                        <div>
                            <h3 class="font-bold text-lg text-white">
                                BGTK Riau
                            </h3>
                            <p class="text-xs text-gray-400">
                                Balai Guru dan Tenaga Kependidikan
                            </p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-400 leading-relaxed">
                        Balai Guru dan Tenaga Kependidikan Riau adalah unit pelaksana teknis
                        setingkat eselon III di bidang pengembangan dan pemberdayaan guru,
                        pendidik lainnya, tenaga kependidikan, calon kepala sekolah,
                        kepala sekolah, calon pengawas sekolah, dan pengawas sekolah.
                    </p>

                    <!-- SOSIAL MEDIA -->
                    <div class="flex gap-3 mt-5">
                        <a href="#" class="w-9 h-9 rounded-full bg-white text-black flex items-center justify-center hover:bg-yellow-400">IG</a>
                        <a href="#" class="w-9 h-9 rounded-full bg-white text-black flex items-center justify-center hover:bg-yellow-400">FB</a>
                        <a href="#" class="w-9 h-9 rounded-full bg-white text-black flex items-center justify-center hover:bg-yellow-400">X</a>
                        <a href="#" class="w-9 h-9 rounded-full bg-white text-black flex items-center justify-center hover:bg-yellow-400">YT</a>
                    </div>
                </div>

                <!-- LINK KEMENDIKDASMEN -->
                <div>
                    <h3 class="text-yellow-400 font-bold text-lg mb-4">
                        Link Kemendikdasmen
                    </h3>

                    <ul class="space-y-3 text-sm">
                        <li>› <a href="#" class="hover:text-yellow-400">Kemendikdasmen</a></li>
                        <li>› <a href="#" class="hover:text-yellow-400">Portal Layanan GTK</a></li>
                        <li>› <a href="#" class="hover:text-yellow-400">Info GTK</a></li>
                        <li>› <a href="#" class="hover:text-yellow-400">Berita GTK</a></li>
                        <li>› <a href="#" class="hover:text-yellow-400">Cari Data GTK</a></li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div>
                    <h3 class="text-yellow-400 font-bold text-lg mb-4">
                        Contact Us
                    </h3>

                    <div class="space-y-4 text-sm text-gray-300">
                        <div class="flex items-start gap-3 border-b border-gray-700 pb-3">
                            <span>📍</span>
                            <span>
                                Jl. Sarwo Edhi No.07, Suka Mulia,<br>
                                Kec. Sail, Kota Pekanbaru
                            </span>
                        </div>

                        <div class="flex items-center gap-3 border-b border-gray-700 pb-3">
                            <span>📞</span>
                            <span>(0761) 8406168</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <span>✉️</span>
                            <span>bgtkriau@kemdikdasmen.go.id</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- GARIS -->
            <div class="border-t border-gray-800 mt-12 pt-4 text-sm text-gray-400 flex flex-col md:flex-row justify-between items-center gap-2">
                <p>
                    © {{ date('Y') }} Balai Guru dan Tenaga Kependidikan Riau
                </p>
                <p>
                    All rights reserved.
                </p>
            </div>

        </div>
    </footer>

    <!-- BACK TO TOP -->
    <a href="#"
    class="fixed bottom-6 right-6 bg-yellow-400 text-black w-11 h-11
            rounded-full flex items-center justify-center shadow-lg hover:bg-yellow-500">
        ↑
    </a>

    <!-- SLIDER SCRIPT -->
    <!-- POPUP VIDEO -->
    <div id="introModal"
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/70">
        
        <div class="bg-white rounded-2xl w-[90%] max-w-3xl p-4 relative">

            <!-- CLOSE BUTTON -->
            <button onclick="closeIntro()"
                    class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl font-bold">
                ✕
            </button>

            <!-- VIDEO -->
            <div class="aspect-video rounded-xl overflow-hidden">
                <iframe class="w-full h-full"
                        src="https://www.youtube.com/embed/o6XABVQqPQE?si=7oHFYFFkl6Ov-NLO?autoplay=1"
                        title="Profil Klinik Edukasi BGTK Riau"
                        frameborder="0"
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                </iframe>
            </div>

            <p class="text-center text-sm text-gray-600 mt-3">
                🎓 Profil Klinik Edukasi BGTK Riau
            </p>
        </div>
    </div>

    <script>
    function closeIntro() {
        document.getElementById('introModal').remove();
    }
    </script>

    <script>
        const slides = document.querySelectorAll('.slider');
        let index = 0;

        setInterval(() => {
            slides[index].classList.remove('opacity-100');
            slides[index].classList.add('opacity-0');

            index = (index + 1) % slides.length;

            slides[index].classList.remove('opacity-0');
            slides[index].classList.add('opacity-100');
        }, 5000);

    </script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const loader = document.getElementById('page-loader');

        // DURASI LOADING (ms)
        setTimeout(() => {
            loader.classList.add('opacity-0');
            loader.style.transition = 'opacity 0.6s ease';

            setTimeout(() => {
                loader.remove();
            }, 400);
        }, 1000); // 2 detik
    });
    </script>

    </body>
    <!-- LOADING SCREEN -->
    <div id="page-loader"
        class="fixed inset-0 z-[999999] flex flex-col items-center justify-center
                bg-gradient-to-r from-blue-500 to-blue-300 text-white">

        <img src="{{ asset('logo-klinik-edukasi.png') }}"
        class="h-20 mb-6 animate-pulse scale-150"
        alt="BGTK Riau">
        <div class="w-14 h-14 border-4 border-white/30 border-t-white rounded-full animate-spin mb-4"></div>
    </div>

    </html>
