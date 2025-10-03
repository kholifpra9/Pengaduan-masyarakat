<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Pengaduan Masyarakat Cianjur') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style></style>
    @endif
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-900">
    <!-- NAV -->
    <header class="border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('storage/asset/images/logo-cianjur.png') }}" alt="Logo Kabupaten Cianjur" class="h-10 w-auto">
                <div class="leading-tight">
                    <p class="text-xs text-slate-600">Pemerintah Kabupaten Cianjur</p>
                    <h1 class="font-semibold">Aplikasi Pengaduan Masyarakat</h1>
                </div>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-2 text-sm">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-800 hover:text-white transition">
                           Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-md border border-transparent hover:border-slate-300 transition">
                           Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 rounded-md border border-slate-300 hover:bg-slate-800 hover:text-white transition">
                               Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <section
        class="relative"
        style="background-image: url('{{ asset('storage/asset/images/cianjur-bg.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
    >
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-blue-800/60 to-yellow-500/40"></div>

        <div class="relative mx-auto max-w-7xl px-6 py-14 lg:py-20 grid lg:grid-cols-2 gap-10 items-center">
            <div class="backdrop-blur-[2px]">
                <h2 class="text-3xl sm:text-4xl font-semibold leading-tight text-white">
                    Sampaikan aduan Anda, kami tindak lanjuti dengan cepat & transparan.
                </h2>
                <p class="mt-4 text-blue-50">
                    Aplikasi resmi Kabupaten Cianjur untuk menyampaikan keluhan, saran, atau laporan kejadian.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-blue-600 text-white border border-blue-700 hover:bg-blue-700 transition">
                        Lapor Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="square" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="#cara-kerja"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-md border border-white/70 text-white hover:bg-white/10 transition">
                        Cara Kerja
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section id="cara-kerja" class="mx-auto max-w-7xl px-6 py-14">
        <h3 class="text-2xl sm:text-3xl font-semibold">Cara Kerja</h3>
        <p class="mt-2 text-slate-600 max-w-2xl">
            Tiga langkah ringkas untuk menyampaikan dan menuntaskan aduan Anda.
        </p>

        <div class="mt-8 grid sm:grid-cols-3 gap-6">
            <div class="rounded-xl border border-slate-200 p-6 bg-white">
                <span class="inline-flex items-center gap-2 text-xs uppercase tracking-wider px-2 py-1 rounded bg-yellow-400 text-slate-900">1</span>
                <h4 class="mt-3 font-medium">Buat Laporan</h4>
                <p class="mt-1 text-sm text-slate-600">Isi formulir, jelaskan peristiwa, tambahkan bukti (opsional), lalu kirim.</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-6 bg-white">
                <span class="inline-flex items-center gap-2 text-xs uppercase tracking-wider px-2 py-1 rounded bg-yellow-400 text-slate-900">2</span>
                <h4 class="mt-3 font-medium">Verifikasi & Disposisi</h4>
                <p class="mt-1 text-sm text-slate-600">Petugas memverifikasi, lalu meneruskan ke OPD terkait untuk ditindaklanjuti.</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-6 bg-white">
                <span class="inline-flex items-center gap-2 text-xs uppercase tracking-wider px-2 py-1 rounded bg-yellow-400 text-slate-900">3</span>
                <h4 class="mt-3 font-medium">Tindak Lanjut & Selesai</h4>
                <p class="mt-1 text-sm text-slate-600">OPD menindaklanjuti; Anda dapat memantau status hingga selesai.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 pb-14">
        <div class="rounded-2xl border border-slate-200 bg-blue-50 p-8 lg:p-12 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-2xl font-semibold text-slate-900">Siap menyampaikan aduan?</h3>
                <p class="mt-2 text-slate-700">Klik tombol di samping untuk mulai melapor.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-blue-600 text-white border border-blue-700 hover:bg-blue-700 transition">
                    Lapor Sekarang
                </a>
                @guest
                    <!-- <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-md border border-slate-300 hover:bg-slate-100 transition">
                        Buat Akun
                    </a> -->
                @endguest
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="mt-auto border-t border-slate-200">
        <div class="mx-auto max-w-7xl px-6 py-8 text-sm flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; {{ date('Y') }} Pemerintah Kabupaten Cianjur.</p>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:underline underline-offset-4">Kebijakan Privasi</a>
                <a href="#" class="hover:underline underline-offset-4">Syarat Layanan</a>
            </div>
        </div>
    </footer>
</body>
</html>
