<div class="brutal-card p-6 space-y-4">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Jadwal Tes Seleksi
    </h3>

    @php
    $hasSchedules = $periods->contains(fn ($p) => $p->testSchedules->isNotEmpty());
    @endphp

    @if (! $hasSchedules)
    <x-empty-state message="Belum ada jadwal tes yang diterbitkan." />
    @else
    <div class="space-y-4">
        @foreach ($periods as $period)
        @if ($period->testSchedules->isNotEmpty())
        <div class="border-2 border-forest-950 bg-forest-50 p-4">
            <h4 class="text-xs font-extrabold uppercase tracking-wider text-forest-800 mb-2.5">
                {{ $period->name }}
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach ($period->testSchedules as $schedule)
                <div class="bg-white border-2 border-forest-950 p-3 shadow-brutal-sm">
                    <div class="font-extrabold text-sm text-forest-950">{{ $schedule->title }}</div>
                    <div class="text-xs font-bold text-forest-800 mt-1">{{ $schedule->scheduled_at }}</div>
                    @if ($schedule->location)
                    <div class="text-xs text-ink/80 mt-0.5">Lokasi: {{ $schedule->location }}</div>
                    @endif
                    @if ($schedule->instructions)
                    <p class="text-xs text-ink/75 mt-1.5">{{ $schedule->instructions }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @endif
</div>