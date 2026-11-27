<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">{{ $period->name }}</h2>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-3 py-2">Mata Kuliah &amp; Kelas</th>
                    <th class="px-3 py-2">Jadwal &amp; Ruang</th>
                    <th class="px-3 py-2">Kuota</th>
                    <th class="px-3 py-2">Asisten Terplotting</th>
                    @if (auth()->user()->isCandidate())
                        <th class="px-3 py-2">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($period->teachingClasses as $class)
                    @php
                        $filled = $class->activeAssignments->count();
                        $remaining = max(0, $class->assistant_quota - $filled);
                    @endphp
                    <tr>
                        <td class="px-3 py-3">
                            <strong>{{ $class->course_name }}</strong>
                            <span class="text-gray-500">({{ $class->class_code }})</span>
                        </td>
                        <td class="px-3 py-3">
                            {{ $class->day_of_week->value }},
                            {{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }}
                            @if ($class->room)
                                <div class="text-xs text-gray-500">Ruang: {{ $class->room }}</div>
                            @endif
                        </td>
                        <td class="px-3 py-3">
                            {{ $filled }} / {{ $class->assistant_quota }}
                            <span class="block text-xs text-gray-500">Sisa {{ $remaining }}</span>
                        </td>
                        <td class="px-3 py-3">
                            @if ($class->activeAssignments->isEmpty())
                                -
                            @else
                                <ul class="list-inside list-disc">
                                    @foreach ($class->activeAssignments as $assignment)
                                        <li>
                                            {{ $assignment->application->user->name }}
                                            ({{ $assignment->application->nim }})
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                        @if (auth()->user()->isCandidate())
                            <td class="px-3 py-3">
                                @php
                                    $matchingApplications = $confirmedApplications->where('recruitment_period_id', $period->id);
                                    $alreadySelected = $myAssignments->where('teaching_class_id', $class->id)->isNotEmpty();
                                @endphp

                                @if ($alreadySelected)
                                    <span class="text-xs font-medium text-green-700">Sudah dipilih</span>
                                @elseif ($matchingApplications->isEmpty())
                                    <span class="text-xs text-gray-500">Belum memenuhi syarat</span>
                                @elseif ($remaining <= 0)
                                    <span class="text-xs text-gray-500">Kuota penuh</span>
                                @else
                                    @foreach ($matchingApplications as $application)
                                        <form method="POST" action="{{ route('classes.select', $class) }}">
                                            @csrf
                                            <input type="hidden" name="application_id" value="{{ $application->id }}">
                                            <x-secondary-button type="submit">
                                                Pilih ({{ $application->nim }})
                                            </x-secondary-button>
                                        </form>
                                    @endforeach
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isCandidate() ? 5 : 4 }}" class="px-3 py-4">
                            <x-empty-state message="Belum ada kelas pada periode ini." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
