<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\TutorRequest;
use App\Models\Tutor;
use App\Services\ProfileUserAccountService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $tutors = Tutor::query()
            ->forCurrentTenant()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%')
                        ->orWhere('specialization', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master-data.tutors.index', compact('tutors', 'search'));
    }

    public function create(): View
    {
        return view('master-data.tutors.create', $this->formData());
    }

    public function store(TutorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $loginEmail = $data['login_email'] ?? null;
        $loginPassword = $data['login_password'] ?? null;
        unset($data['login_email'], $data['login_password']);

        if ($loginEmail && $loginPassword) {
            $data['user_id'] = app(ProfileUserAccountService::class)
                ->createLoginUser($request->user()->tenant_id, $data['name'], $loginEmail, $loginPassword, 'tutor')
                ->id;
        }

        Tutor::query()->create($data);

        return redirect()->route('master-data.tutors.index')->with('success', 'Tutor berhasil dibuat.');
    }

    public function edit(Tutor $tutor): View
    {
        $this->ensureCurrentTenant($tutor);

        return view('master-data.tutors.edit', array_merge($this->formData($tutor), compact('tutor')));
    }

    public function update(TutorRequest $request, Tutor $tutor): RedirectResponse
    {
        $this->ensureCurrentTenant($tutor);

        $data = $request->validated();
        $loginEmail = $data['login_email'] ?? null;
        $loginPassword = $data['login_password'] ?? null;
        unset($data['login_email'], $data['login_password']);

        if ($loginEmail && $loginPassword) {
            $data['user_id'] = app(ProfileUserAccountService::class)
                ->createLoginUser($request->user()->tenant_id, $data['name'], $loginEmail, $loginPassword, 'tutor')
                ->id;
        }

        $tutor->update($data);

        return redirect()->route('master-data.tutors.index')->with('success', 'Tutor berhasil diperbarui.');
    }

    public function destroy(Tutor $tutor): RedirectResponse
    {
        $this->ensureCurrentTenant($tutor);

        $tutor->delete();

        return redirect()->route('master-data.tutors.index')->with('success', 'Tutor berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(?Tutor $tutor = null): array
    {
        return [
            'users' => app(ProfileUserAccountService::class)
                ->availableUserOptions(auth()->user()?->tenant_id, $tutor),
        ];
    }

    private function ensureCurrentTenant(Tutor $tutor): void
    {
        abort_if($tutor->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
