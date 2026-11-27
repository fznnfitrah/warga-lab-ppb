<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ClassAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $openPeriods = RecruitmentPeriod::where('status', 'open')->latest()->get();

        if ($user->hasRole('calon_asisten')) {
            $myApplications = Application::with('period')
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('applications.index', compact('openPeriods', 'myApplications'));
        }

        $applications = Application::with(['user', 'period', 'verifier'])
            ->latest()
            ->get();

        return view('applications.index', compact('openPeriods', 'applications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $periodId = $request->input('recruitment_period_id');

        $validated = $request->validate([
            'recruitment_period_id' => ['required', 'exists:recruitment_periods,id'],
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('applications', 'nim')->where(
                    fn($query) => $query->where('recruitment_period_id', $periodId)
                ),
            ],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'portfolio_or_link' => ['nullable', 'url', 'max:255'],
            'motivation' => ['nullable', 'string'],
        ]);

        $period = RecruitmentPeriod::findOrFail($validated['recruitment_period_id']);
        if ($period->status !== 'open') {
            return back()->withErrors(['recruitment_period_id' => 'Periode pendaftaran ini sedang tidak dibuka.']);
        }

        $alreadyExists = Application::where('user_id', $request->user()->id)
            ->where('recruitment_period_id', $period->id)
            ->exists();

        if ($alreadyExists) {
            return back()->withErrors(['recruitment_period_id' => 'Anda sudah mendaftar pada periode ini.']);
        }

        Application::create([
            'user_id' => $request->user()->id,
            'recruitment_period_id' => $period->id,
            'nim' => $validated['nim'],
            'angkatan' => $validated['angkatan'],
            'phone' => $validated['phone'] ?? null,
            'portfolio_or_link' => $validated['portfolio_or_link'] ?? null,
            'motivation' => $validated['motivation'] ?? null,
            'admin_status' => 'pending',
        ]);

        return back()->with('status', 'Pendaftaran berhasil dikirim. Menunggu verifikasi administrasi.');
    }

    public function verifyAdmin(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'admin_status' => ['required', 'in:pending,passed,failed'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $application, $validated) {
            $isFailed = $validated['admin_status'] === 'failed';
            $keepHardcopy = $validated['admin_status'] === 'passed' && $application->hardcopy_submitted;

            $application->update([
                'admin_status' => $validated['admin_status'],
                'admin_notes' => $validated['admin_notes'] ?? null,
                'hardcopy_submitted' => $keepHardcopy,
                'hardcopy_submitted_at' => $keepHardcopy ? $application->hardcopy_submitted_at : null,
                'verified_at' => now(),
                'verified_by' => $request->user()->id,
            ]);

            if ($isFailed) {
                $application->assessment?->update([
                    'acceptance_confirmation' => 'pending',
                    'confirmed_at' => null,
                ]);

                ClassAssignment::where('application_id', $application->id)
                    ->where('status', 'selected')
                    ->update(['status' => 'cancelled']);
            }
        });

        return back()->with('status', 'Status seleksi administrasi berhasil diperbarui.');
    }

    public function toggleHardcopy(Request $request, Application $application): RedirectResponse
    {
        if ($application->admin_status !== 'passed') {
            return back()->withErrors(['hardcopy' => 'Status hardcopy hanya dapat dicatat untuk peserta yang lolos administrasi.']);
        }

        $submitted = $request->boolean('hardcopy_submitted');

        $application->update([
            'hardcopy_submitted' => $submitted,
            'hardcopy_submitted_at' => $submitted ? now() : null,
            'verified_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Status penyerahan berkas hardcopy berhasil diperbarui.');
    }
}
