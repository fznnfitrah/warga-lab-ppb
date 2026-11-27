<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Daftar Jadwal Tes per Periode</h2>

    <div class="mt-4 space-y-5">
        @forelse ($periods as $period)
            <div>
                <h3 class="font-semibold text-gray-800">{{ $period->name }}</h3>
                <ul class="mt-2 space-y-2 text-sm text-gray-700">
                    @forelse ($period->testSchedules as $schedule)
                        <li class="rounded-md border border-gray-200 p-3">
                            <strong>{{ $schedule->title }}</strong> —
                            {{ $schedule->scheduled_at->format('d/m/Y H:i') }}
                            @if ($schedule->location)
                                <span class="text-gray-500">({{ $schedule->location }})</span>
                            @endif
                            @if ($schedule->instructions)
                                <div class="mt-1 text-xs text-gray-500">{{ $schedule->instructions }}</div>
                            @endif
                        </li>
                    @empty
                        <li><x-empty-state message="Belum ada jadwal tes." /></li>
                    @endforelse
                </ul>
            </div>
        @empty
            <x-empty-state message="Belum ada periode rekrutmen." />
        @endforelse
    </div>
</div>
