@props(['period', 'confirmedApplications' => collect(), 'myAssignments' => collect()])

@php
$user = auth()->user();
$isCandidate = $user && method_exists($user, 'isCandidate')
? $user->isCandidate()
: ($user && $user->role === 'calon_asisten');
$matchingApps = $isCandidate
? $confirmedApplications->where('recruitment_period_id', $period->id)
: collect();
@endphp

<div class="brutal-card p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b-2 border-forest-950">
        <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950">
            {{ $period->name }}
        </h3>
        <span class="px-2.5 py-0.5 bg-forest-50 border-2 border-forest-950 text-xs font-extrabold">
            {{ $period->teachingClasses->count() }} Kelas
        </span>
    </div>

    @if ($period->teachingClasses->isEmpty())
    <x-empty-state message="Belum ada kelas mengajar pada periode ini." />
    @else
    <div class="brutal-table-wrap shadow-none">
        <table class="brutal-table">
            <thead>
                <tr>
                    <th>Kode &amp; Mata Kuliah</th>
                    <th>Jadwal</th>
                    <th>Kuota</th>
                    <th>Asisten Terpilih</th>
                    @if ($isCandidate)
                    <th>Pilih Kelas</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($period->teachingClasses as $tc)
                @php
                $filled = $tc->activeAssignments->count();
                @endphp
                <tr>
                    <td>
                        <div class="font-extrabold text-forest-950">{{ $tc->class_code }} — {{ $tc->course_name }}</div>
                        @if ($tc->room)
                        <div class="text-xs text-ink/75">Ruang: {{ $tc->room }}</div>
                        @endif
                    </td>
                    <td class="text-xs font-semibold">
                        {{ $tc->day_of_week }}, {{ substr((string) $tc->start_time, 0, 5) }} - {{ substr((string) $tc->end_time, 0, 5) }}
                    </td>
                    <td class="text-xs font-extrabold">
                        {{ $filled }} / {{ $tc->assistant_quota }}
                    </td>
                    <td class="text-xs">
                        @forelse ($tc->activeAssignments as $assign)
                        <span class="inline-block px-2 py-0.5 mr-1 mb-1 bg-forest-100 border border-forest-950 font-bold">
                            {{ $assign->application?->user?->name ?? ($assign->application?->nim ?? 'Asisten') }}
                        </span>
                        @empty
                        <span class="text-ink/60">Belum ada</span>
                        @endforelse
                    </td>
                    @if ($isCandidate)
                    <td>
                        @if ($matchingApps->isEmpty())
                        <span class="text-xs text-ink/60">Tidak ada aplikasi terkonfirmasi di periode ini</span>
                        @else
                        <form method="POST" action="{{ route('classes.select', $tc) }}" class="flex items-center gap-1.5">
                            @csrf
                            <select name="application_id" class="brutal-input text-xs py-1" required>
                                @foreach ($matchingApps as $mApp)
                                <option value="{{ $mApp->id }}">NIM {{ $mApp->nim }}</option>
                                @endforeach
                            </select>
                            <x-primary-button class="px-2.5 py-1 text-[11px]">{{ __('Pilih') }}</x-primary-button>
                        </form>
                        @endif
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>