<?php

namespace App\Http\Controllers;

use App\Actions\Applications\VerifyApplicationAdmin;
use App\Enums\AdminStatus;
use App\Enums\RecruitmentPeriodStatus;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Http\Requests\Application\ToggleHardcopyRequest;
use App\Http\Requests\Application\VerifyApplicationAdminRequest;
use App\Models\Application;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Application::class);

        $user = $request->user();

        if ($user->isStaff()) {
            $applications = Application::with(['user', 'period', 'verifier'])
                ->latest()
                ->get();

            return view('applications.index', compact('applications'));
        }

        if ($user->isCandidate()) {
            $openPeriods = RecruitmentPeriod::where('status', RecruitmentPeriodStatus::Open->value)
                ->latest()
                ->get();

            $myApplications = Application::with('period')
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('applications.index', compact('openPeriods', 'myApplications'));
        }

        abort(403);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $this->authorize('create', Application::class);

        $validated = $request->validated();
        $period = RecruitmentPeriod::findOrFail($validated['recruitment_period_id']);

        if ($period->status !== RecruitmentPeriodStatus::Open) {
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
            'admin_status' => AdminStatus::Pending,
        ]);

        return back()->with('status', 'Pendaftaran berhasil dikirim. Menunggu verifikasi administrasi.');
    }

    public function verifyAdmin(
        VerifyApplicationAdminRequest $request,
        Application $application,
        VerifyApplicationAdmin $verifyApplicationAdmin
    ): RedirectResponse {
        $this->authorize('verify', $application);

        $validated = $request->validated();

        $verifyApplicationAdmin(
            $application,
            AdminStatus::from($validated['admin_status']),
            $validated['admin_notes'] ?? null,
            $request->user()
        );

        return back()->with('status', 'Status seleksi administrasi berhasil diperbarui.');
    }

    public function toggleHardcopy(
        ToggleHardcopyRequest $request,
        Application $application
    ): RedirectResponse {
        $this->authorize('toggleHardcopy', $application);

        if ($application->admin_status !== AdminStatus::Passed) {
            return back()->withErrors(['hardcopy' => 'Status hardcopy hanya dapat dicatat untuk peserta yang lolos administrasi.']);
        }

        $submitted = $request->boolean('hardcopy_submitted');

        $application->update([
            'hardcopy_submitted' => $submitted,
            'hardcopy_submitted_at' => $submitted ? now() : null,
        ]);

        return back()->with('status', 'Status penyerahan berkas hardcopy berhasil diperbarui.');
    }
}
