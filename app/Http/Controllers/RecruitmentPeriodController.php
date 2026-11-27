<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recruitment\StoreQuotaRequest;
use App\Http\Requests\Recruitment\StoreRecruitmentPeriodRequest;
use App\Http\Requests\Recruitment\UpdateQuotaRequest;
use App\Http\Requests\Recruitment\UpdateRecruitmentPeriodStatusRequest;
use App\Models\Quota;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecruitmentPeriodController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', RecruitmentPeriod::class);

        $periods = RecruitmentPeriod::with('quotas')->latest()->get();

        return view('periods.index', compact('periods'));
    }

    public function store(StoreRecruitmentPeriodRequest $request): RedirectResponse
    {
        $this->authorize('create', RecruitmentPeriod::class);

        RecruitmentPeriod::create($request->validated());

        return back()->with('status', 'Periode rekrutmen berhasil ditambahkan.');
    }

    public function updateStatus(
        UpdateRecruitmentPeriodStatusRequest $request,
        RecruitmentPeriod $period
    ): RedirectResponse {
        $this->authorize('update', $period);

        $period->update($request->validated());

        return back()->with('status', 'Status periode berhasil diperbarui.');
    }

    public function storeQuota(StoreQuotaRequest $request, RecruitmentPeriod $period): RedirectResponse
    {
        $this->authorize('create', Quota::class);

        $period->quotas()->create($request->validated());

        return back()->with('status', 'Kuota berhasil ditambahkan.');
    }

    public function updateQuota(UpdateQuotaRequest $request, Quota $quota): RedirectResponse
    {
        $this->authorize('update', $quota);

        $quota->update($request->validated());

        return back()->with('status', 'Kuota berhasil diperbarui.');
    }
}
