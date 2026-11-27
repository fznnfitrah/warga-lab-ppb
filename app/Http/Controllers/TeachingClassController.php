<?php

namespace App\Http\Controllers;

use App\Actions\TeachingClasses\CancelClassAssignment;
use App\Actions\TeachingClasses\SelectTeachingClass;
use App\Enums\AcceptanceConfirmation;
use App\Enums\AssessmentStatus;
use App\Enums\ClassAssignmentStatus;
use App\Exceptions\ClassSelectionException;
use App\Http\Requests\TeachingClass\SelectTeachingClassRequest;
use App\Http\Requests\TeachingClass\StoreTeachingClassRequest;
use App\Models\Application;
use App\Models\ClassAssignment;
use App\Models\RecruitmentPeriod;
use App\Models\TeachingClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeachingClassController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', TeachingClass::class);

        $user = $request->user();
        $periods = RecruitmentPeriod::with([
            'teachingClasses.activeAssignments.application.user',
        ])->latest()->get();

        if ($user->isStaff()) {
            return view('classes.index', [
                'periods' => $periods,
                'confirmedApplications' => collect(),
                'myAssignments' => collect(),
            ]);
        }

        if ($user->isCandidate()) {
            $confirmedApplications = Application::with(['period', 'assessment', 'classAssignments.teachingClass'])
                ->where('user_id', $user->id)
                ->whereHas('assessment', function ($query) {
                    $query->where('final_status', AssessmentStatus::Accepted->value)
                        ->where('acceptance_confirmation', AcceptanceConfirmation::Confirmed->value);
                })
                ->latest()
                ->get();

            $myAssignments = ClassAssignment::with(['teachingClass.period', 'application'])
                ->where('status', ClassAssignmentStatus::Selected->value)
                ->whereHas('application', fn ($query) => $query->where('user_id', $user->id))
                ->get();

            return view('classes.index', compact('periods', 'confirmedApplications', 'myAssignments'));
        }

        abort(403);
    }

    public function store(StoreTeachingClassRequest $request): RedirectResponse
    {
        $this->authorize('create', TeachingClass::class);

        TeachingClass::create($request->validated());

        return back()->with('status', 'Kelas mengajar berhasil ditambahkan.');
    }

    public function selectClass(
        SelectTeachingClassRequest $request,
        TeachingClass $teachingClass,
        SelectTeachingClass $selectTeachingClass
    ): RedirectResponse {
        $application = Application::with('assessment')
            ->where('id', $request->validated('application_id'))
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $this->authorize('select', [$teachingClass, $application]);

        try {
            $selectTeachingClass($application, $teachingClass);
        } catch (ClassSelectionException $exception) {
            return back()->withErrors(['class' => $exception->getMessage()]);
        }

        return back()->with('status', 'Kelas mengajar berhasil dipilih.');
    }

    public function cancelClass(
        ClassAssignment $assignment,
        CancelClassAssignment $cancelClassAssignment
    ): RedirectResponse {
        $this->authorize('cancel', $assignment);

        $cancelClassAssignment($assignment);

        return back()->with('status', 'Pilihan kelas berhasil dibatalkan.');
    }
}
