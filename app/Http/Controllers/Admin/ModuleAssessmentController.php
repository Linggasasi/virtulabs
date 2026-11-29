<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModuleAssessmentRequest;
use App\Models\ModuleAssessment;
use App\Services\VirtuLabCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModuleAssessmentController extends Controller
{
    public function index(VirtuLabCatalog $catalog): View
    {
        return view('admin.assessments.index', [
            'assessments' => ModuleAssessment::query()
                ->orderBy('module_slug')
                ->orderBy('type')
                ->orderBy('id')
                ->paginate(20),
            'modules' => $catalog->all(),
        ]);
    }

    public function create(VirtuLabCatalog $catalog): View
    {
        return view('admin.assessments.form', [
            'assessment' => null,
            'modules' => $catalog->all(),
        ]);
    }

    public function store(ModuleAssessmentRequest $request): RedirectResponse
    {
        ModuleAssessment::query()->create($request->validated());

        return redirect()
            ->route('admin.assessments.index')
            ->with('status', 'Soal evaluasi berhasil ditambahkan.');
    }

    public function edit(ModuleAssessment $assessment, VirtuLabCatalog $catalog): View
    {
        return view('admin.assessments.form', [
            'assessment' => $assessment,
            'modules' => $catalog->all(),
        ]);
    }

    public function update(ModuleAssessmentRequest $request, ModuleAssessment $assessment): RedirectResponse
    {
        $assessment->update($request->validated());

        return redirect()
            ->route('admin.assessments.index')
            ->with('status', 'Soal evaluasi berhasil diperbarui.');
    }

    public function destroy(ModuleAssessment $assessment): RedirectResponse
    {
        $assessment->delete();

        return redirect()
            ->route('admin.assessments.index')
            ->with('status', 'Soal evaluasi berhasil dihapus.');
    }
}
