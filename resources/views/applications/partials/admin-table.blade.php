<div class="brutal-card p-6 space-y-4">
    <div class="flex items-center justify-between pb-3 border-b-2 border-forest-950">
        <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950">
            Daftar Pendaftar &amp; Verifikasi Administrasi
        </h3>
        <span class="px-2.5 py-0.5 bg-forest-50 border-2 border-forest-950 text-xs font-extrabold">
            Total: {{ $applications->count() }}
        </span>
    </div>

    @if ($applications->isEmpty())
    <x-empty-state message="Belum ada data pendaftaran masuk." />
    @else
    <div class="brutal-table-wrap shadow-none">
        <table class="brutal-table">
            <thead>
                <tr>
                    <th>Pendaftar</th>
                    <th>Periode</th>
                    <th>Status Admin</th>
                    <th>Hardcopy</th>
                    <th>Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $app)
                <tr>
                    <td>
                        <div class="font-extrabold text-forest-950">{{ $app->user?->name ?? '-' }}</div>
                        <div class="text-xs text-ink/75">NIM: {{ $app->nim }} • Angk. {{ $app->angkatan }}</div>
                        @if ($app->portfolio_or_link)
                        <a href="{{ $app->portfolio_or_link }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold underline text-forest-800">
                            Portofolio
                        </a>
                        @endif
                    </td>
                    <td class="text-xs font-bold">{{ $app->period?->name ?? '-' }}</td>
                    <td class="space-y-1">
                        <x-status-badge :status="$app->admin_status" />
                        @if ($app->admin_notes)
                        <p class="text-xs text-ink/75">{{ $app->admin_notes }}</p>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('applications.hardcopy', $app) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="hardcopy_submitted" value="0">
                            <label class="inline-flex items-center gap-1.5 text-xs font-bold">
                                <input type="checkbox" name="hardcopy_submitted" value="1" @checked($app->hardcopy_submitted) class="border-2 border-forest-950 text-forest-800 focus:ring-0">
                                <span>Hardcopy</span>
                            </label>
                            <x-secondary-button type="submit" class="px-2.5 py-1 text-[11px]">{{ __('Simpan') }}</x-secondary-button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('applications.verify-admin', $app) }}" class="flex flex-col gap-1.5 min-w-[210px]">
                            @csrf
                            @method('PATCH')
                            <div class="flex gap-1.5">
                                <select name="admin_status" class="brutal-input text-xs py-1 flex-1" aria-label="Status Administrasi">
                                    @foreach (['pending' => 'Menunggu', 'passed' => 'Lolos', 'failed' => 'Tidak Lolos'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($app->admin_status === $val || (is_object($app->admin_status) && $app->admin_status->value === $val))>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                                <x-primary-button class="px-2.5 py-1 text-[11px]">{{ __('Verifikasi') }}</x-primary-button>
                            </div>
                            <input type="text" name="admin_notes" value="{{ $app->admin_notes }}" placeholder="Catatan verifikasi..." class="brutal-input text-xs py-1 w-full">
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>