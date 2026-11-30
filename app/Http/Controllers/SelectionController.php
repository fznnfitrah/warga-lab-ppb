<?php

namespace App\Http\Controllers;

use App\Actions\Selection\ConfirmAcceptance;
use App\Actions\Selection\SaveAssessment;
use App\Enums\AcceptanceConfirmation;
use App\Enums\AdminStatus;
use App\Enums\AssessmentStatus;
use App\Http\Requests\Selection\ConfirmAcceptanceRequest;
use App\Http\Requests\Selection\SaveAssessmentRequest;
use App\Http\Requests\Selection\StoreTestScheduleRequest;
use App\Models\Application;
use App\Models\Assessment;
use App\Models\RecruitmentPeriod;
use App\Models\TestSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SelectionController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Application::class);

        $user = $request->user();

        if ($user->isStaff()) {
            $periods = RecruitmentPeriod::with('testSchedules')->latest()->get();

            $eligibleApplications = Application::with(['user', 'period', 'assessment'])
                ->where('admin_status', AdminStatus::Passed->value)
                ->latest()
                ->get();

            return view('selection.index', compact('periods', 'eligibleApplications'));
        }

        if ($user->isCandidate()) {
            $periods = RecruitmentPeriod::with('testSchedules')
                ->whereHas('applications', fn ($query) => $query->where('user_id', $user->id))
                ->latest()
                ->get();

            $myApplications = Application::with(['period.testSchedules', 'assessment'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('selection.index', compact('periods', 'myApplications'));
        }

        abort(403);
    }

    public function storeSchedule(StoreTestScheduleRequest $request): RedirectResponse
    {
        $this->authorize('create', TestSchedule::class);

        TestSchedule::create($request->validated());

        return back()->with('status', 'Jadwal tes berhasil ditambahkan.');
    }

    public function saveAssessment(
        SaveAssessmentRequest $request,
        Application $application,
        SaveAssessment $saveAssessment
    ): RedirectResponse {
        $this->authorize('assess', $application);

        if ($application->admin_status !== AdminStatus::Passed) {
            return back()->withErrors(['assessment' => 'Penilaian hanya untuk peserta yang lolos seleksi administrasi.']);
        }

        $saveAssessment($application, $request->validated());

        return back()->with('status', 'Nilai dan hasil seleksi peserta berhasil disimpan.');
    }

    public function confirmAcceptance(
        ConfirmAcceptanceRequest $request,
        Assessment $assessment,
        ConfirmAcceptance $confirmAcceptance
    ): RedirectResponse {
        $this->authorize('confirm', $assessment);

        $application = $assessment->application;

        if ($application->admin_status !== AdminStatus::Passed) {
            return back()->withErrors(['confirmation' => 'Konfirmasi hanya tersedia untuk peserta yang lolos seleksi administrasi.']);
        }

        if ($assessment->final_status !== AssessmentStatus::Accepted) {
            return back()->withErrors(['confirmation' => 'Konfirmasi hanya tersedia untuk peserta dengan status diterima.']);
        }

        $confirmation = AcceptanceConfirmation::from($request->validated('acceptance_confirmation'));

        $confirmAcceptance($assessment, $confirmation);

        return back()->with('status', 'Konfirmasi status kelulusan berhasil disimpan.');
    }
}
