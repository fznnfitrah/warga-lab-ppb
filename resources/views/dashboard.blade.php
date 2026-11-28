@php
$user = auth()->user();$isStaff = $user && method_exists($user, 'isStaff')
? $user->isStaff()
: ($user && in_array($user->role, ['koordinator', 'panitia'], true));$isCandidate = $user && method_exists($user, 'isCandidate')
? $user->isCandidate()
: ($user &&$user->role === 'calon_asisten');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Ringkasan Portal</p>
            <h2 class="font-extrabold text-xl uppercase tracking-tight leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
        <span class="inline-block px-3 py-1 bg-limecard text-forest-950 border-2 border-forest-950 text-xs font-extrabold uppercase tracking-wider">
            {{ str_replace('_', ' ', $user?->role ?? 'pengguna') }}
        </span>
    </x-slot>

    <div class="space-y-6">
        <div class="brutal-card p-6">
            <h3 class="text-lg font-extrabold uppercase tracking-tight text-forest-950">
                Selamat datang, {{ $user?->name }}
            </h3>
            <p class="mt-1 text-sm text-ink/80">
                Gunakan menu modul di bawah ini sesuai hak akses peran Anda untuk mengelola proses rekrutmen asisten laboratorium.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @if ($isStaff)
            <div class="brutal-card p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-forest-700">Modul 01</span>
                    <h4 class="mt-1 text-base font-extrabold uppercase text-forest-950">Periode &amp; Kuota</h4>
                    <p class="mt-2 text-xs text-ink/80">Atur status periode pendaftaran serta kuota target dan disetujui.</p>
                </div>
                <div class="mt-4">
                    <a href="{{ route('periods.index') }}" class="inline-block px-3.5 py-2 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                        Kelola Periode
                    </a>
                </div>
            </div>
            @endif

            @if ($isStaff || $isCandidate)
            <div class="brutal-card p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-forest-700">Modul 02</span>
                    <h4 class="mt-1 text-base font-extrabold uppercase text-forest-950">Pendaftaran</h4>
                    <p class="mt-2 text-xs text-ink/80">
                        {{ $isStaff ? 'Verifikasi berkas administrasi dan status hardcopy pendaftar.' : 'Ajukan pendaftaran pada periode aktif dan pantau status administrasi.' }}
                    </p>
                </div>
                <div class="mt-4">
                    <a href="{{ route('applications.index') }}" class="inline-block px-3.5 py-2 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                        Buka Pendaftaran
                    </a>
                </div>
            </div>

            <div class="brutal-card p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-forest-700">Modul 03</span>
                    <h4 class="mt-1 text-base font-extrabold uppercase text-forest-950">Seleksi &amp; Nilai</h4>
                    <p class="mt-2 text-xs text-ink/80">
                        {{ $isStaff ? 'Kelola jadwal tes dan input penilaian akhir peserta lolos administrasi.' : 'Lihat jadwal tes, hasil seleksi akhir, dan konfirmasi kesediaan.' }}
                    </p>
                </div>
                <div class="mt-4">
                    <a href="{{ route('selection.index') }}" class="inline-block px-3.5 py-2 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                        Buka Seleksi
                    </a>
                </div>
            </div>

            <div class="brutal-card p-5 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-forest-700">Modul 04</span>
                    <h4 class="mt-1 text-base font-extrabold uppercase text-forest-950">Plotting Kelas</h4>
                    <p class="mt-2 text-xs text-ink/80">
                        {{ $isStaff ? 'Tambah kelas mengajar dan pantau kuota serta plotting asisten.' : 'Pilih kelas mengajar yang tersedia dan kelola jadwal terpilih.' }}
                    </p>
                </div>
                <div class="mt-4">
                    <a href="{{ route('classes.index') }}" class="inline-block px-3.5 py-2 bg-forest-800 text-white border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider hover:bg-forest-700 transition">
                        Buka Kelas
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>