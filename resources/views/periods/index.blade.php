<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Periode Rekrutmen & Kuota</title>
</head>

<body>
    <h1>Periode Rekrutmen & Kuota</h1>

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

    <h2>Buat Periode Baru</h2>
    <form method="POST" action="{{ route('periods.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama periode" required>
        <input type="text" name="semester" placeholder="Semester (mis. Genap)">
        <input type="text" name="academic_year" placeholder="Tahun ajaran (mis. 2026/2027)">
        <input type="date" name="registration_start">
        <input type="date" name="registration_end">
        <select name="status">
            <option value="draft">Draft</option>
            <option value="open">Open</option>
            <option value="closed">Closed</option>
        </select>
        <input type="text" name="notes" placeholder="Catatan">
        <button type="submit">Simpan Periode</button>
    </form>

    <hr>

    @foreach ($periods as $period)
    <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
        <h3>{{ $period->name }} ({{ strtoupper($period->status) }})</h3>
        <p>
            {{ $period->semester }} {{ $period->academic_year }} |
            Periode: {{ optional($period->registration_start)->format('Y-m-d') }} s/d {{ optional($period->registration_end)->format('Y-m-d') }} |
            Total Kuota Disetujui: <strong>{{ $period->total_approved_quota }}</strong>
        </p>

        <form method="POST" action="{{ route('periods.status', $period) }}" style="display:inline;">
            @csrf
            @method('PATCH')
            <select name="status">
                <option value="draft" @selected($period->status === 'draft')>Draft</option>
                <option value="open" @selected($period->status === 'open')>Open</option>
                <option value="closed" @selected($period->status === 'closed')>Closed</option>
            </select>
            <button type="submit">Ubah Status</button>
        </form>

        <h4>Daftar Kuota</h4>
        <ul>
            @forelse ($period->quotas as $quota)
            <li>
                <form method="POST" action="{{ route('quotas.update', $quota) }}" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="label" value="{{ $quota->label }}" required>
                    Target: <input type="number" name="target_count" value="{{ $quota->target_count }}" min="0" style="width:70px;">
                    Disetujui: <input type="number" name="approved_count" value="{{ $quota->approved_count }}" min="0" style="width:70px;">
                    <input type="text" name="notes" value="{{ $quota->notes }}" placeholder="Catatan">
                    <button type="submit">Update Kuota</button>
                </form>
            </li>
            @empty
            <li>Belum ada data kuota.</li>
            @endforelse
        </ul>

        <form method="POST" action="{{ route('quotas.store', $period) }}">
            @csrf
            <input type="text" name="label" placeholder="Label kuota / mata kuliah" required>
            <input type="number" name="target_count" placeholder="Target" min="0" value="0" style="width:80px;">
            <input type="number" name="approved_count" placeholder="Disetujui" min="0" value="0" style="width:80px;">
            <input type="text" name="notes" placeholder="Catatan koordinasi">
            <button type="submit">Tambah Kuota</button>
        </form>
    </div>
    @endforeach
</body>

</html>