<div class="brutal-card p-6 space-y-4">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Hasil Seleksi &amp; Konfirmasi Penerimaan
    </h3>

    @if ($myApplications->isEmpty())
    <x-empty-state message="Belum ada data seleksi yang dapat ditampilkan." />
    @else
    <div class="space-y-4">
        @foreach ($myApplications as $app)
        @php
        $assessment = $app->assessment;
        $finalVal = is_object($assessment?->final_status) ? $assessment->final_status->value : ($assessment?->final_status ?? 'pending');
        $confVal = is_object($assessment?->acceptance_confirmation) ? $assessment->acceptance_confirmation->value : ($assessment?->acceptance_confirmation ?? 'pending');
        @endphp

        <div class="p-4 bg-forest-50 border-2 border-forest-950 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-extrabold text-base text-forest-950">{{ $app->period?->name ?? '-' }}</span>
                    <x-status-badge :status="$finalVal" />
                    @if ($assessment)
                    <x-status-badge :status="$confVal" />
                    @endif
                </div>
                <p class="text-xs font-semibold text-ink/80">
                    NIM: {{ $app->nim }} • Administrasi: <span class="font-bold">{{ is_object($app->admin_status) ? $app->admin_status->value : $app->admin_status }}</span>
                    @if (! is_null($assessment?->final_score))
                    • Nilai Akhir: <span class="font-extrabold text-forest-800">{{ $assessment->final_score }}</span>
                    @endif
                </p>
                @if ($assessment?->evaluator_notes)
                <p class="text-xs text-ink/80">Catatan: {{ $assessment->evaluator_notes }}</p>
                @endif
            </div>

            @if ($assessment && $finalVal === 'accepted' && (is_object($app->admin_status) ? $app->admin_status->value : $app->admin_status) === 'passed')
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('assessments.confirm', $assessment) }}">
                    @csrf
                    <input type="hidden" name="acceptance_confirmation" value="confirmed">
                    <x-primary-button>{{ __('Konfirmasi Bersedia') }}</x-primary-button>
                </form>

                <form method="POST" action="{{ route('assessments.confirm', $assessment) }}">
                    @csrf
                    <input type="hidden" name="acceptance_confirmation" value="declined">
                    <x-danger-button>{{ __('Mengundurkan Diri') }}</x-danger-button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>