<?php

namespace App\Http\Controllers;

use App\Models\ContentPlan;
use Illuminate\Http\Request;

class ContentPlanController extends Controller
{
    private const STATUSES = [
        'Ide',
        'Proses Produksi',
        'Review Admin',
        'Siap Posting',
        'Sudah Posting',
    ];

    public function index()
    {
        $contentPlans = ContentPlan::orderBy('planned_posting_date', 'desc')->get();

        return view('content_plans.index', [
            'contentPlans' => $contentPlans,
        ]);
    }

    public function create()
    {
        return view('content_plans.create', [
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateContentPlan($request);

        ContentPlan::create($validated);

        return redirect()
            ->route('content-plans.index')
            ->with('status', 'Rencana konten berhasil dibuat.');
    }

    public function edit(ContentPlan $contentPlan)
    {
        return view('content_plans.edit', [
            'contentPlan' => $contentPlan,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, ContentPlan $contentPlan)
    {
        $validated = $this->validateContentPlan($request);

        $contentPlan->update($validated);

        return redirect()
            ->route('content-plans.index')
            ->with('status', 'Rencana konten berhasil diperbarui.');
    }

    public function destroy(ContentPlan $contentPlan)
    {
        $contentPlan->delete();

        return redirect()
            ->route('content-plans.index')
            ->with('status', 'Rencana konten berhasil dihapus.');
    }

    private function validateContentPlan(Request $request): array
    {
        return $request->validate([
            'team_id' => ['required', 'integer', 'min:1'],
            'user_id' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'platform' => ['required', 'string', 'max:100'],
            'planned_posting_date' => ['required', 'date'],
            'status' => ['required', 'in:' . implode(',', self::STATUSES)],
            'caption' => ['nullable', 'string'],
            'media_url' => ['nullable', 'string', 'max:2048'],
        ]);
    }
}
