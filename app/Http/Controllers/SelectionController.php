<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Assessment;
use App\Models\RecruitmentPeriod;
use App\Models\TestSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ClassAssignment;
use Illuminate\Support\Facades\DB;

class SelectionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $periods = RecruitmentPeriod::with('testSchedules')->latest()->get();

        if ($user->hasRole('calon_asisten')) {
            $myApplications = Application::with(['period.testSchedules', 'assessment'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('selection.index', compact('periods', 'myApplications'));
        }

        $eligibleApplications = Application::with(['user', 'period', 'assessment'])
            ->where('admin_status', 'passed')
            ->latest()
            ->get();

        return view('selection.index', compact('periods', 'eligibleApplications'));
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recruitment_period_id' => ['required', 'exists:recruitment_periods,id'],
            'title' => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
        ]);

        TestSchedule::create($validated);

        return back()->with('status', 'Jadwal tes berhasil ditambahkan.');
    }

    public function saveAssessment(Request $request, Application $application): RedirectResponse
    {
        if ($application->admin_status !== 'passed') {
            return back()->withErrors(['assessment' => 'Penilaian hanya untuk peserta yang lolos seleksi administrasi.']);
        }

        $validated = $request->validate([
            'attended_all_tests' => ['nullable', 'boolean'],
            'technical_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'teaching_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'interview_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_status' => ['required', 'in:pending,accepted,rejected'],
            'evaluator_notes' => ['nullable', 'string'],
        ]);

        // Jika final_score tidak diisi manual tetapi nilai komponen ada, hitung rata-rata sederhana
        $finalScore = $validated['final_score'] ?? null;
        if ($finalScore === null) {
            $scores = array_filter([
                $validated['technical_score'] ?? null,
                $validated['teaching_score'] ?? null,
                $validated['interview_score'] ?? null,
            ], fn($v) => $v !== null);

            if (count($scores) > 0) {
                $finalScore = round(array_sum($scores) / count($scores), 2);
            }
        }

        $assessment = Assessment::firstOrNew(['application_id' => $application->id]);
        $assessment->attended_all_tests = $request->boolean('attended_all_tests');
        $assessment->technical_score = $validated['technical_score'] ?? null;
        $assessment->teaching_score = $validated['teaching_score'] ?? null;
        $assessment->interview_score = $validated['interview_score'] ?? null;
        $assessment->final_score = $finalScore;
        $assessment->final_status = $validated['final_status'];
        $assessment->evaluator_notes = $validated['evaluator_notes'] ?? null;

        if ($validated['final_status'] !== 'accepted') {
            $assessment->acceptance_confirmation = 'pending';
            $assessment->confirmed_at = null;
        }

        $assessment->save();

        return back()->with('status', 'Nilai dan hasil seleksi peserta berhasil disimpan.');
    }

    public function confirmAcceptance(Request $request, Assessment $assessment): RedirectResponse
    {
        $assessment->loadMissing('application');

        if (! $assessment->application || $assessment->application->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($assessment->application->admin_status !== 'passed') {
            return back()->withErrors(['confirmation' => 'Konfirmasi hanya tersedia untuk peserta yang lolos seleksi administrasi.']);
        }

        if ($assessment->final_status !== 'accepted') {
            return back()->withErrors(['confirmation' => 'Konfirmasi hanya tersedia untuk peserta dengan status diterima.']);
        }

        $validated = $request->validate([
            'acceptance_confirmation' => ['required', 'in:confirmed,declined'],
        ]);

        DB::transaction(function () use ($assessment, $validated) {
            $assessment->update([
                'acceptance_confirmation' => $validated['acceptance_confirmation'],
                'confirmed_at' => now(),
            ]);

            if ($validated['acceptance_confirmation'] === 'declined') {
                ClassAssignment::where('application_id', $assessment->application_id)
                    ->where('status', 'selected')
                    ->update(['status' => 'cancelled']);
            }
        });

        return back()->with('status', 'Konfirmasi status kelulusan berhasil disimpan.');
    }
}
