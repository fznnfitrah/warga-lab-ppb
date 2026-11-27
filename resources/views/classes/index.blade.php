<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Plotting & Pemilihan Kelas Mengajar</title>
</head>

<body>
    <h1>Plotting & Pemilihan Kelas Mengajar</h1>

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
    <h2>Tambah Kelas Mengajar</h2>
    <form method="POST" action="{{ route('classes.store') }}">
        @csrf
        <select name="recruitment_period_id" required>
            @foreach ($periods as $period)
            <option value="{{ $period->id }}">{{ $period->name }}</option>
            @endforeach
        </select>
        <input type="text" name="course_name" placeholder="Nama mata kuliah / praktikum" required>
        <input type="text" name="class_code" placeholder="Kode kelas (mis. IF-2A)" required>
        <select name="day_of_week" required>
            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
            <option value="{{ $day }}">{{ $day }}</option>
            @endforeach
        </select>
        <input type="time" name="start_time" required>
        <input type="time" name="end_time" required>
        <input type="text" name="room" placeholder="Ruang / Lab">
        <input type="number" name="assistant_quota" min="1" value="2" style="width:70px;" required>
        <input type="text" name="notes" placeholder="Catatan">
        <button type="submit">Simpan Kelas</button>
    </form>
    @else
    <h2>Kelas Terpilih Saya</h2>
    <ul>
        @forelse ($myAssignments as $item)
        <li>
            <strong>{{ $item->teachingClass->course_name }} ({{ $item->teachingClass->class_code }})</strong> —
            {{ $item->teachingClass->day_of_week }},
            {{ substr($item->teachingClass->start_time, 0, 5) }} - {{ substr($item->teachingClass->end_time, 0, 5) }}
            @if ($item->teachingClass->room)
            ({{ $item->teachingClass->room }})
            @endif
            <form method="POST" action="{{ route('class-assignments.cancel', $item) }}" style="display:inline;">
                @csrf
                @method('PATCH')
                <button type="submit">Batalkan</button>
            </form>
        </li>
        @empty
        <li>Belum ada kelas yang dipilih.</li>
        @endforelse
    </ul>
    @endunless

    <hr>

    @foreach ($periods as $period)
    <h2>{{ $period->name }}</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Mata Kuliah & Kelas</th>
                <th>Jadwal & Ruang</th>
                <th>Kuota Asisten</th>
                <th>Asisten Terplotting</th>
                @if (auth()->user()->hasRole('calon_asisten'))
                <th>Aksi Pilih Kelas</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($period->teachingClasses as $class)
            @php
            $filled = $class->activeAssignments->count();
            $remaining = max(0, $class->assistant_quota - $filled);
            @endphp
            <tr>
                <td><strong>{{ $class->course_name }}</strong> ({{ $class->class_code }})</td>
                <td>
                    {{ $class->day_of_week }},
                    {{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }}
                    @if ($class->room)
                    <br><small>Ruang: {{ $class->room }}</small>
                    @endif
                </td>
                <td>{{ $filled }} / {{ $class->assistant_quota }} terisi (sisa {{ $remaining }})</td>
                <td>
                    @if ($class->activeAssignments->isEmpty())
                    -
                    @else
                    <ul>
                        @foreach ($class->activeAssignments as $assign)
                        <li>{{ $assign->application->user->name }} ({{ $assign->application->nim }})</li>
                        @endforeach
                    </ul>
                    @endif
                </td>
                @if (auth()->user()->hasRole('calon_asisten'))
                <td>
                    @php
                    $matchingApps = $confirmedApplications->where('recruitment_period_id', $period->id);
                    @endphp
                    @if ($matchingApps->isEmpty())
                    <small>Belum memenuhi syarat pilih kelas</small>
                    @elseif ($remaining <= 0)
                        <small>Kuota penuh</small>
                        @else
                        @foreach ($matchingApps as $app)
                        <form method="POST" action="{{ route('classes.select', $class) }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="application_id" value="{{ $app->id }}">
                            <button type="submit">Pilih ({{ $app->nim }})</button>
                        </form>
                        @endforeach
                        @endif
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->hasRole('calon_asisten') ? 5 : 4 }}">Belum ada kelas pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endforeach
</body>

</html>