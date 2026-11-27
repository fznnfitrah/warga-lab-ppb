<?php

namespace App\Http\Controllers;

use App\Models\Quota;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecruitmentPeriodController extends Controller
{
    public function index(): View
    {
        $periods = RecruitmentPeriod::with('quotas')->latest()->get();

        return view('periods.index', compact('periods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:50'],
            'academic_year' => ['nullable', 'string', 'max:50'],
            'registration_start' => ['nullable', 'date'],
            'registration_end' => ['nullable', 'date', 'after_or_equal:registration_start'],
            'status' => ['required', 'in:draft,open,closed'],
            'notes' => ['nullable', 'string'],
        ]);

        RecruitmentPeriod::create($validated);

        return back()->with('status', 'Periode rekrutmen berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, RecruitmentPeriod $period): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $period->update($validated);

        return back()->with('status', 'Status periode berhasil diperbarui.');
    }

    public function storeQuota(Request $request, RecruitmentPeriod $period): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'target_count' => ['required', 'integer', 'min:0'],
            'approved_count' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $period->quotas()->create($validated);

        return back()->with('status', 'Kuota berhasil ditambahkan.');
    }

    public function updateQuota(Request $request, Quota $quota): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'target_count' => ['required', 'integer', 'min:0'],
            'approved_count' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $quota->update($validated);

        return back()->with('status', 'Kuota berhasil diperbarui.');
    }
}
