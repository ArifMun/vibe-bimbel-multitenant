<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\LearningMaterialRequest;
use App\Models\LearningMaterial;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LearningMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $materials = LearningMaterial::query()->with(['studyClass', 'subject', 'tutor'])->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->latest()->paginate(10)->withQueryString();

        return view('learning.materials.index', compact('materials', 'search'));
    }

    public function create(): View
    {
        return view('learning.materials.create', $this->formData());
    }

    public function store(LearningMaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('learning-materials', 'public');
        }
        unset($data['file']);
        $data['created_by'] = $request->user()->id;
        LearningMaterial::query()->create($data);

        return redirect()->route('learning.materials.index')->with('success', 'Materi berhasil dibuat.');
    }

    public function edit(LearningMaterial $material): View
    {
        $this->ensureTenant($material);

        return view('learning.materials.edit', array_merge($this->formData(), compact('material')));
    }

    public function update(LearningMaterialRequest $request, LearningMaterial $material): RedirectResponse
    {
        $this->ensureTenant($material);
        $data = $request->validated();
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('learning-materials', 'public');
        }
        unset($data['file']);
        $material->update($data);

        return redirect()->route('learning.materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(LearningMaterial $material): RedirectResponse
    {
        $this->ensureTenant($material);
        $material->delete();

        return redirect()->route('learning.materials.index')->with('success', 'Materi berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'classes' => StudyClass::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'subjects' => Subject::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'tutors' => Tutor::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
        ];
    }

    private function ensureTenant(LearningMaterial $material): void
    {
        abort_if($material->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
