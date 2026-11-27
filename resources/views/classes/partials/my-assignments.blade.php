<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Kelas Terpilih Saya</h2>

    <ul class="mt-4 space-y-3 text-sm">
        @forelse ($myAssignments as $assignment)
            <li class="flex flex-wrap items-center justify-between gap-3 rounded-md border border-gray-200 p-3">
                <div>
                    <strong>{{ $assignment->teachingClass->course_name }}
                        ({{ $assignment->teachingClass->class_code }})</strong>
                    <div class="text-gray-600">
                        {{ $assignment->teachingClass->day_of_week->value }},
                        {{ substr($assignment->teachingClass->start_time, 0, 5) }} -
                        {{ substr($assignment->teachingClass->end_time, 0, 5) }}
                        @if ($assignment->teachingClass->room)
                            ({{ $assignment->teachingClass->room }})
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('class-assignments.cancel', $assignment) }}">
                    @csrf
                    @method('PATCH')
                    <x-danger-button type="submit">Batalkan</x-danger-button>
                </form>
            </li>
        @empty
            <li><x-empty-state message="Belum ada kelas yang dipilih." /></li>
        @endforelse
    </ul>
</div>
