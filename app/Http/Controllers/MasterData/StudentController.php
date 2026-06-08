<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Services\ProfileUserAccountService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $students = Student::query()
            ->with('parents')
            ->forCurrentTenant()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%')
                        ->orWhere('school_origin', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master-data.students.index', compact('students', 'search'));
    }

    public function create(): View
    {
        return view('master-data.students.create', $this->formData());
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $parents = $data['parent_ids'] ?? [];
        $loginEmail = $data['login_email'] ?? null;
        $loginPassword = $data['login_password'] ?? null;
        unset($data['parent_ids'], $data['relationship'], $data['login_email'], $data['login_password']);

        if ($loginEmail && $loginPassword) {
            $data['user_id'] = app(ProfileUserAccountService::class)
                ->createLoginUser($request->user()->tenant_id, $data['name'], $loginEmail, $loginPassword, 'siswa')
                ->id;
        }

        $student = Student::query()->create($data);
        $this->syncParents($student, $parents, $request->validated('relationship'));

        return redirect()->route('master-data.students.index')->with('success', 'Siswa berhasil dibuat.');
    }

    public function edit(Student $student): View
    {
        $this->ensureCurrentTenant($student);

        return view('master-data.students.edit', array_merge($this->formData($student), [
            'student' => $student->load('parents'),
        ]));
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $this->ensureCurrentTenant($student);

        $data = $request->validated();
        $parents = $data['parent_ids'] ?? [];
        $loginEmail = $data['login_email'] ?? null;
        $loginPassword = $data['login_password'] ?? null;
        unset($data['parent_ids'], $data['relationship'], $data['login_email'], $data['login_password']);

        if ($loginEmail && $loginPassword) {
            $data['user_id'] = app(ProfileUserAccountService::class)
                ->createLoginUser($request->user()->tenant_id, $data['name'], $loginEmail, $loginPassword, 'siswa')
                ->id;
        }

        $student->update($data);
        $this->syncParents($student, $parents, $request->validated('relationship'));

        return redirect()->route('master-data.students.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->ensureCurrentTenant($student);

        $student->delete();

        return redirect()->route('master-data.students.index')->with('success', 'Siswa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(?Student $student = null): array
    {
        return [
            'users' => app(ProfileUserAccountService::class)
                ->availableUserOptions(auth()->user()?->tenant_id, $student),
            'parents' => ParentProfile::query()
                ->forCurrentTenant()
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
        ];
    }

    /**
     * @param  list<int|string>  $parents
     */
    private function syncParents(Student $student, array $parents, ?string $relationship): void
    {
        $payload = collect($parents)
            ->filter()
            ->mapWithKeys(fn ($parentId) => [$parentId => ['relationship' => $relationship]])
            ->all();

        $student->parents()->sync($payload);
    }

    private function ensureCurrentTenant(Student $student): void
    {
        abort_if($student->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
