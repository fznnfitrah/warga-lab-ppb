<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Jadwal Tes, Penilaian & Hasil Akhir</title>
</head>

<body>
    <h1>Jadwal Tes, Penilaian & Hasil Akhir</h1>

    @if (session('status'))
    <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    @unless (auth()->user()->hasRole('calon_asisten'))
    <h2>Tambah Jadwal Tes</h2>
    <form method="POST" action="{{ route('test-schedules.store') }}">
        @csrf
        <select name="recruitment_period_id" required>
            @foreach ($periods as $period)
            <option value="{{ $period->id }}">{{ $period->name }}</option>
            @endforeach
        </select>
        <input type="text" name="title" placeholder="Nama tes (mis. Microteaching)" required>
        <input type="datetime-local" name="scheduled_at" required>
        <input type="text" name="location" placeholder="Ruang / Lokasi">
        <input type="text" name="instructions" placeholder="Catatan / ketentuan">
        <button type="submit">Simpan Jadwal</button>
    </form>
    @endunless

    <h2>Daftar Jadwal Tes per Periode</h2>
    @foreach ($periods as $period)
    <h3>{{ $period->name }}</h3>
    <ul>
        @forelse ($period->testSchedules as $schedule)
        <li>
            <strong>{{ $schedule->title }}</strong> —
            {{ $schedule->scheduled_at->format('d/m/Y H:i') }}
            @if ($schedule->location)
            ({{ $schedule->location }})
            @endif
            @if ($schedule->instructions)
            — <small>{{ $schedule->instructions }}</small>
            @endif
        </li>
        @empty
        <li>Belum ada jadwal tes.</li>
        @endforelse
    </ul>
    @endforeach

    <hr>

    @if (auth()->user()->hasRole('calon_asisten'))
    <h2>Status Tes & Hasil Seleksi Saya</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Periode</th>
                <th>Status Admin</th>
                <th>Kehadiran Tes</th>
                <th>Nilai Akhir</th>
                <th>Hasil Seleksi</th>
                <th>Konfirmasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($myApplications as $app)
            @php $assessment = $app->assessment; @endphp
            <tr>
                <td>{{ $app->period->name }}</td>
                <td>{{ strtoupper($app->admin_status) }}</td>
                <td>{{ $assessment?->attended_all_tests ? 'Hadir Lengkap' : 'Belum Tercatat' }}</td>
                <td>{{ $assessment?->final_score ?? '-' }}</td>
                <td>{{ strtoupper($assessment?->final_status ?? 'pending') }}</td>
                <td>
                    @if ($assessment && $assessment->final_status === 'accepted')
                    <form method="POST" action="{{ route('assessments.confirm', $assessment) }}">
                        @csrf
                        <select name="acceptance_confirmation">
                            <option value="confirmed" @selected($assessment->acceptance_confirmation === 'confirmed')>Bersedia (Confirmed)</option>
                            <option value="declined" @selected($assessment->acceptance_confirmation === 'declined')>Mengundurkan Diri (Declined)</option>
                        </select>
                        <button type="submit">Kirim Konfirmasi</button>
                    </form>
                    @if ($assessment->confirmed_at)
                    <small>Diperbarui: {{ $assessment->confirmed_at->format('d/m/Y H:i') }}</small>
                    @endif
                    @else
                    -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada data pendaftaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @else
    <h2>Penilaian & Hasil Akhir (Lolos Administrasi)</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Peserta</th>
                <th>Periode</th>
                <th>Hardcopy</th>
                <th>Form Penilaian & Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($eligibleApplications as $app)
            @php $assessment = $app->assessment; @endphp
            <tr>
                <td>{{ $app->user->name }}<br><small>{{ $app->nim }}</small></td>
                <td>{{ $app->period->name }}</td>
                <td>{{ $app->hardcopy_submitted ? 'Sudah' : 'Belum' }}</td>
                <td>
                    <form method="POST" action="{{ route('assessments.save', $app) }}">
                        @csrf
                        @method('PUT')
                        <label>
                            <input type="checkbox" name="attended_all_tests" value="1" @checked($assessment?->attended_all_tests)>
                            Hadir tes
                        </label>
                        Teknis: <input type="number" step="0.01" min="0" max="100" name="technical_score" value="{{ $assessment?->technical_score }}" style="width:65px;">
                        Mengajar: <input type="number" step="0.01" min="0" max="100" name="teaching_score" value="{{ $assessment?->teaching_score }}" style="width:65px;">
                        Wawancara: <input type="number" step="0.01" min="0" max="100" name="interview_score" value="{{ $assessment?->interview_score }}" style="width:65px;">
                        Nilai Akhir: <input type="number" step="0.01" min="0" max="100" name="final_score" value="{{ $assessment?->final_score }}" placeholder="Auto" style="width:65px;">
                        <select name="final_status">
                            <option value="pending" @selected(($assessment?->final_status ?? 'pending') === 'pending')>Pending</option>
                            <option value="accepted" @selected(($assessment?->final_status ?? '') === 'accepted')>Accepted (Diterima)</option>
                            <option value="rejected" @selected(($assessment?->final_status ?? '') === 'rejected')>Rejected (Ditolak)</option>
                        </select>
                        <input type="text" name="evaluator_notes" value="{{ $assessment?->evaluator_notes }}" placeholder="Catatan">
                        <button type="submit">Simpan</button>
                    </form>
                    @if ($assessment && $assessment->final_status === 'accepted')
                    <small>Konfirmasi peserta: <strong>{{ strtoupper($assessment->acceptance_confirmation) }}</strong></small>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Belum ada peserta yang lolos administrasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endif
</body>

</html>