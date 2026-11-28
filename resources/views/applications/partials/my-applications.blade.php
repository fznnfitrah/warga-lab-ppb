<div class="brutal-card p-6 space-y-4">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Riwayat Pendaftaran Saya
    </h3>

    @if ($myApplications->isEmpty())
    <x-empty-state message="Anda belum mengirimkan pendaftaran pada periode mana pun." />
    @else
    <div class="brutal-table-wrap shadow-none">
        <table class="brutal-table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>NIM / Angkatan</th>
                    <th>Administrasi</th>
                    <th>Hardcopy</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($myApplications as $app)
                <tr>
                    <td class="font-bold">{{ $app->period?->name ?? '-' }}</td>
                    <td>
                        <span class="font-bold">{{ $app->nim }}</span>
                        <span class="text-xs text-ink/70">({{ $app->angkatan }})</span>
                    </td>
                    <td>
                        <x-status-badge :status="$app->admin_status" />
                    </td>
                    <td>
                        <span class="inline-block px-2 py-0.5 text-xs font-extrabold uppercase border-2 border-forest-950 {{ $app->hardcopy_submitted ? 'bg-mintbadge' : 'bg-forest-50' }}">
                            {{ $app->hardcopy_submitted ? 'Sudah Diserahkan' : 'Belum' }}
                        </span>
                    </td>
                    <td class="text-xs text-ink/80">{{ $app->admin_notes ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>