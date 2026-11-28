<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'WargaLab') }} — Asisten Laboratorium Informatika UTM</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                body { font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif; background: #F5F7F2; color: #111814; margin: 0; }
                .wl-wrap { max-width: 72rem; margin: 0 auto; padding: 2rem 1.25rem; }
                .wl-card { background: #FFFFFF; border: 2px solid #0D1F17; box-shadow: 4px 4px 0px #0D1F17; padding: 1.5rem; }
                .wl-btn { display: inline-block; padding: 0.65rem 1.1rem; font-weight: 800; text-transform: uppercase; font-size: 0.8rem; border: 2px solid #0D1F17; box-shadow: 2px 2px 0px #0D1F17; text-decoration: none; }
            </style>
        @endif
    </head>
    <body class="font-sans antialiased bg-bone text-ink min-h-screen flex flex-col justify-between">
        <header class="bg-forest-950 text-white border-b-2 border-forest-950">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 px-3 py-1.5 bg-forest-800 border-2 border-white/80 shadow-brutal-sm">
                    <x-application-logo class="h-6 w-6 fill-current text-limecard" />
                    <span class="font-extrabold text-xs uppercase tracking-wider">{{ config('app.name', 'WargaLab') }}</span>
                </a>

                <nav class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-3.5 py-2 bg-limecard text-forest-950 border-2 border-white shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-mintbadge transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 bg-forest-800 text-white border-2 border-white/80 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-3.5 py-2 bg-limecard text-forest-950 border-2 border-white shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-mintbadge transition">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <section class="lg:col-span-7 brutal-card p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-limecard text-forest-950 border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider mb-4">
                            Teknik Informatika UTM
                        </span>
                        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-forest-950 leading-tight uppercase">
                            Portal Rekrutmen & Plotting Asisten Lab.
                        </h1>
                        <p class="mt-4 text-sm sm:text-base text-ink/85 leading-relaxed">
                            Kelola periode rekrutmen, kuota dinamis, verifikasi berkas &amp; hardcopy, jadwal tes, penilaian akhir, konfirmasi penerimaan, hingga plotting kelas mengajar dalam satu alur terstruktur.
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t-2 border-forest-950 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                                Mulai Pendaftaran
                            </a>
                            <a href="{{ route('login') }}" class="px-5 py-2.5 bg-white text-forest-950 border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-50 transition">
                                Masuk Akun
                            </a>
                        @endauth
                    </div>
                </section>

                <aside class="lg:col-span-5 grid grid-cols-1 gap-4">
                    <div class="bg-forest-800 text-white border-2 border-forest-950 shadow-brutal p-5">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Alur Seleksi</p>
                        <ol class="mt-3 space-y-2 text-sm font-medium">
                            <li>01. Pendaftaran &amp; verifikasi administrasi + hardcopy</li>
                            <li>02. Jadwal tes &amp; penetapan hasil seleksi akhir</li>
                            <li>03. Konfirmasi kesediaan &amp; plotting kelas mengajar</li>
                        </ol>
                    </div>

                    <div class="brutal-card-muted p-5">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-forest-800">Validasi Otomatis</p>
                        <p class="mt-2 text-sm text-ink/85">
                            Kuota kelas terjaga secara transaksional serta mencegah bentrok jadwal pada hari dan jam yang sama.
                        </p>
                    </div>
                </aside>
            </div>
        </main>

        <footer class="border-t-2 border-forest-950 bg-white py-4 text-xs font-bold text-forest-950/80">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <span>{{ config('app.name', 'WargaLab') }}</span>
                <span>Prodi Teknik Informatika UTM</span>
            </div>
        </footer>
    </body>
</html>