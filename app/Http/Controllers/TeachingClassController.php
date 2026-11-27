<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ClassAssignment;
use App\Models\RecruitmentPeriod;
use App\Models\TeachingClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class TeachingClassController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $periods = RecruitmentPeriod::with([
            'teachingClasses.activeAssignments.application.user',
        ])->latest()->get();

        if ($user->hasRole('calon_asisten')) {
            $confirmedApplications = Application::with(['period', 'assessment', 'classAssignments.teachingClass'])
                ->where('user_id', $user->id)
                ->whereHas('assessment', function ($q) {
                    $q->where('final_status', 'accepted')
                        ->where('acceptance_confirmation', 'confirmed');
                })
                ->latest()
                ->get();

            $myAssignments = ClassAssignment::with(['teachingClass.period', 'application'])
                ->where('status', 'selected')
                ->whereHas('application', fn($q) => $q->where('user_id', $user->id))
                ->get();

            return view('classes.index', compact('periods', 'confirmedApplications', 'myAssignments'));
        }

        return view('classes.index', compact('periods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $periodId = $request->input('recruitment_period_id');

        $validated = $request->validate([
            'recruitment_period_id' => ['required', 'exists:recruitment_periods,id'],
            'course_name' => ['required', 'string', 'max:255'],
            'class_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('teaching_classes', 'class_code')->where(
                    fn($query) => $query->where('recruitment_period_id', $periodId)
                ),
            ],
            'day_of_week' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:100'],
            'assistant_quota' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        TeachingClass::create($validated);

        return back()->with('status', 'Kelas mengajar berhasil ditambahkan.');
    }

    public function selectClass(Request $request, TeachingClass $teachingClass): RedirectResponse
    {
        $validated = $request->validate([
            'application_id' => ['required', 'exists:applications,id'],
        ]);

        $application = Application::with('assessment')
            ->where('id', $validated['application_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($application->admin_status !== 'passed') {
            return back()->withErrors(['class' => 'Pemilihan kelas hanya untuk peserta yang lolos seleksi administrasi.']);
        }

        if ($application->recruitment_period_id !== $teachingClass->recruitment_period_id) {
            return back()->withErrors(['class' => 'Kelas tidak berasal dari periode pendaftaran yang sama.']);
        }

        if (
            ! $application->assessment
            || $application->assessment->final_status !== 'accepted'
            || $application->assessment->acceptance_confirmation !== 'confirmed'
        ) {
            return back()->withErrors(['class' => 'Pemilihan kelas hanya untuk peserta yang diterima dan sudah mengonfirmasi bersedia.']);
        }

        if ($application->recruitment_period_id !== $teachingClass->recruitment_period_id) {
            return back()->withErrors(['class' => 'Kelas tidak berasal dari periode pendaftaran yang sama.']);
        }

        if (
            ! $application->assessment
            || $application->assessment->final_status !== 'accepted'
            || $application->assessment->acceptance_confirmation !== 'confirmed'
        ) {
            return back()->withErrors(['class' => 'Pemilihan kelas hanya untuk peserta yang diterima dan sudah mengonfirmasi bersedia.']);
        }

        try {
            DB::transaction(function () use ($teachingClass, $application) {
                $lockedClass = TeachingClass::lockForUpdate()->findOrFail($teachingClass->id);

                $currentCount = ClassAssignment::where('teaching_class_id', $lockedClass->id)
                    ->where('status', 'selected')
                    ->count();

                $alreadySelected = ClassAssignment::where('teaching_class_id', $lockedClass->id)
                    ->where('application_id', $application->id)
                    ->where('status', 'selected')
                    ->exists();

                if ($alreadySelected) {
                    throw new \RuntimeException('Anda sudah memilih kelas ini.');
                }

                if ($currentCount >= $lockedClass->assistant_quota) {
                    throw new \RuntimeException('Kuota asisten untuk kelas ini sudah penuh.');
                }

                // Cek bentrok jadwal pada hari yang sama di periode yang sama
                $existingAssignments = ClassAssignment::with('teachingClass')
                    ->where('application_id', $application->id)
                    ->where('status', 'selected')
                    ->get();

                foreach ($existingAssignments as $assignment) {
                    $other = $assignment->teachingClass;
                    if (
                        $other->recruitment_period_id === $lockedClass->recruitment_period_id
                        && $other->day_of_week === $lockedClass->day_of_week
                        && $other->start_time < $lockedClass->end_time
                        && $other->end_time > $lockedClass->start_time
                    ) {
                        throw new \RuntimeException("Jadwal bentrok dengan kelas {$other->course_name} ({$other->class_code}) pada hari {$other->day_of_week}.");
                    }
                }

                ClassAssignment::updateOrCreate(
                    [
                        'teaching_class_id' => $lockedClass->id,
                        'application_id' => $application->id,
                    ],
                    [
                        'status' => 'selected',
                        'assigned_at' => now(),
                    ]
                );
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['class' => $e->getMessage()]);
        }

        return back()->with('status', 'Kelas mengajar berhasil dipilih.');
    }

    public function cancelClass(Request $request, ClassAssignment $assignment): RedirectResponse
    {
        if ($assignment->application->user_id !== $request->user()->id) {
            abort(403);
        }

        $assignment->update(['status' => 'cancelled']);

        return back()->with('status', 'Pilihan kelas berhasil dibatalkan.');
    }
}
