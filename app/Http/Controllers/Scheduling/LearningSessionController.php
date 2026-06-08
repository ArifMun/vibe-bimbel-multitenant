<?php

namespace App\Http\Controllers\Scheduling;

use App\Http\Controllers\Controller;
use App\Http\Requests\LearningSessionRequest;
use App\Http\Requests\LearningSessionStatusRequest;
use App\Models\Branch;
use App\Models\ClassSchedule;
use App\Models\LearningSession;
use App\Models\Room;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LearningSessionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $sessions = LearningSession::query()
            ->with(['studyClass', 'subject', 'tutor', 'room', 'branch'])
            ->forCurrentTenant()
            ->when(
                ! $request->user()?->hasPermission('schedules.manage') && $request->user()?->tutor,
                fn ($query) => $query->where('tutor_id', $request->user()->tutor->id),
            )
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('topic', 'like', '%'.$search.'%')
                ->orWhereHas('studyClass', fn ($query) => $query
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%'))))
            ->orderByDesc('session_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('scheduling.sessions.index', compact('sessions', 'search'));
    }

    public function create(): View
    {
        return view('scheduling.sessions.create', $this->formData());
    }

    public function store(LearningSessionRequest $request): RedirectResponse
    {
        LearningSession::query()->create($request->validated());

        return redirect()->route('scheduling.sessions.index')->with('success', 'Sesi berhasil dibuat.');
    }

    public function edit(LearningSession $session): View
    {
        $this->ensureCurrentTenant($session);

        return view('scheduling.sessions.edit', array_merge($this->formData(), ['session' => $session]));
    }

    public function update(LearningSessionRequest $request, LearningSession $session): RedirectResponse
    {
        $this->ensureCurrentTenant($session);
        $session->update($request->validated());

        return redirect()->route('scheduling.sessions.index')->with('success', 'Sesi berhasil diperbarui.');
    }

    public function destroy(LearningSession $session): RedirectResponse
    {
        $this->ensureCurrentTenant($session);
        $session->delete();

        return redirect()->route('scheduling.sessions.index')->with('success', 'Sesi berhasil dihapus.');
    }

    public function updateStatus(LearningSessionStatusRequest $request, LearningSession $session): RedirectResponse
    {
        $this->ensureCurrentTenant($session);
        $session->update($request->validated());

        return redirect()->route('scheduling.sessions.index')->with('success', 'Status sesi berhasil diperbarui.');
    }

    private function formData(): array
    {
        return [
            'statuses' => LearningSession::STATUSES,
            'schedules' => ClassSchedule::query()
                ->with('studyClass')
                ->forCurrentTenant()
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
                ->mapWithKeys(fn (ClassSchedule $schedule) => [$schedule->id => $schedule->dayName().' - '.$schedule->studyClass?->name.' ('.$schedule->start_time.'-'.$schedule->end_time.')'])
                ->prepend('Tanpa jadwal acuan', '')
                ->all(),
            'branches' => Branch::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'classes' => StudyClass::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'rooms' => Room::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'subjects' => Subject::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'tutors' => Tutor::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
        ];
    }

    private function ensureCurrentTenant(LearningSession $session): void
    {
        abort_if($session->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
