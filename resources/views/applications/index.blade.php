<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran & Seleksi Administrasi</title>
</head>

<body>
    <h1>Pendaftaran & Seleksi Administrasi</h1>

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

    @if (auth()->user()->hasRole('calon_asisten'))
    <h2>Form Pendaftaran</h2>
    @if ($openPeriods->isEmpty())
    <p>Belum ada periode rekrutmen yang dibuka saat ini.</p>
    @else
    <form method="POST" action="{{ route('applications.store') }}">
        @csrf
        <div>
            <label>Periode Rekrutmen:</label>
            <select name="recruitment_period_id" required>
                @foreach ($openPeriods as $period)
                <option value="{{ $period->id }}">{{ $period->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>NIM:</label>
            <input type="text" name="nim" value="{{ old('nim', auth()->user()->nim) }}" required>
        </div>
        <div>
            <label>Angkatan:</label>
            <input type="number" name="angkatan" value="{{ old('angkatan', auth()->user()->angkatan) }}" min="2000" max="2100" required>
        </div>
        <div>
            <label>No. HP / WA:</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>
        <div>
            <label>Link Portofolio / Berkas Digital:</label>
            <input type="text" name="portfolio_or_link" value="{{ old('portfolio_or_link') }}" placeholder="https://...">
        </div>
        <div>
            <label>Motivasi Singkat:</label>
            <textarea name="motivation" rows="3">{{ old('motivation') }}</textarea>
        </div>
        <button type="submit">Kirim Pendaftaran</button>
    </form>
    @endif

    <hr>
    <h2>Riwayat Pendaftaran Saya</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Periode</th>
                <th>NIM / Angkatan</th>
                <th>Status Administrasi</th>
                <th>Catatan</th>
                <th>Status Hardcopy</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($myApplications as $app)
            <tr>
                <td>{{ $app->period->name }}</td>
                <td>{{ $app->nim }} ({{ $app->angkatan }})</td>
                <td>{{ strtoupper($app->admin_status) }}</td>
                <td>{{ $app->admin_notes ?? '-' }}</td>
                <td>
                    @if ($app->admin_status === 'passed')
                    {{ $app->hardcopy_submitted ? 'Sudah Diserahkan (' . optional($app->hardcopy_submitted_at)->format('d/m/Y H:i') . ')' : 'Belum Diserahkan' }}
                    @else
                    -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada pendaftaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @else
    <h2>Daftar Pendaftar & Verifikasi Administrasi</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Peserta</th>
                <th>NIM / Angkatan</th>
                <th>Periode</th>
                <th>Link Berkas</th>
                <th>Verifikasi Administrasi</th>
                <th>Penyerahan Hardcopy</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $app)
            <tr>
                <td>{{ $app->user->name }}<br><small>{{ $app->user->email }}</small></td>
                <td>{{ $app->nim }} / {{ $app->angkatan }}</td>
                <td>{{ $app->period->name }}</td>
                <td>
                    @if ($app->portfolio_or_link)
                    <a href="{{ $app->portfolio_or_link }}" target="_blank" rel="noopener">Lihat Link</a>
                    @else
                    -
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('applications.verify-admin', $app) }}">
                        @csrf
                        @method('PATCH')
                        <select name="admin_status">
                            <option value="pending" @selected($app->admin_status === 'pending')>Pending</option>
                            <option value="passed" @selected($app->admin_status === 'passed')>Lolos (Passed)</option>
                            <option value="failed" @selected($app->admin_status === 'failed')>Tidak Lolos (Failed)</option>
                        </select>
                        <input type="text" name="admin_notes" value="{{ $app->admin_notes }}" placeholder="Catatan verifikasi">
                        <button type="submit">Simpan</button>
                    </form>
                </td>
                <td>
                    @if ($app->admin_status === 'passed')
                    <form method="POST" action="{{ route('applications.hardcopy', $app) }}">
                        @csrf
                        @method('PATCH')
                        <label>
                            <input type="checkbox" name="hardcopy_submitted" value="1" @checked($app->hardcopy_submitted)>
                            Sudah serahkan hardcopy
                        </label>
                        <button type="submit">Update</button>
                    </form>
                    @else
                    <small>Hanya untuk lolos administrasi</small>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada pendaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endif
</body>

</html>