<div class="brutal-card p-6 space-y-4">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Kelas Mengajar Terpilih Saya
    </h3>

    @if ($myAssignments->isEmpty())
    <x-empty-state message="Anda belum memilih kelas mengajar aktif." />
    @else
    <div class="brutal-table-wrap shadow-none">
        <table class="brutal-table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Kelas &amp; Mata Kuliah</th>
                    <th>Jadwal &amp; Ruang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($myAssignments as $assignment)
                @php $tc = $assignment->teachingClass; @endphp
                <tr>
                    <td class="text-xs font-bold">{{ $tc?->period?->name ?? '-' }}</td>
                    <td>
                        <div class="font-extrabold text-forest-950">{{ $tc?->course_name ?? '-' }}</div>
                        <div class="text-xs text-ink/75">Kode: {{ $tc?->class_code ?? '-' }}</div>
                    </td>
                    <td class="text-xs font-semibold">
                        {{ $tc?->day_of_week }}, {{ substr((string) $tc?->start_time, 0, 5) }} - {{ substr((string) $tc?->end_time, 0, 5) }}
                        @if ($tc?->room)
                        <div class="text-ink/75">Ruang: {{ $tc->room }}</div>
                        @endif
                    </td>
                    <td>
                        <x-status-badge :status="$assignment->status" />
                    </td>
                    <td>
                        <form method="POST" action="{{ route('class-assignments.cancel', $assignment) }}">
                            @csrf
                            @method('PATCH')
                            <x-danger-button class="px-2.5 py-1 text-[11px]">{{ __('Batalkan') }}</x-danger-button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>