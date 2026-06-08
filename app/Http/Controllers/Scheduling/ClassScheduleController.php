<?php

namespace App\Http\Controllers\Scheduling;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClassScheduleRequest;
use App\Models\Branch;
use App\Models\ClassSchedule;
use App\Models\Room;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClassScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $schedules = ClassSchedule::query()
            ->with(['studyClass', 'subject', 'tutor', 'room', 'branch'])
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->whereHas('studyClass', fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('scheduling.schedules.index', compact('schedules', 'search'));
    }

    public function create(): View
    {
        return view('scheduling.schedules.create', $this->formData());
    }

    public function store(ClassScheduleRequest $request): RedirectResponse
    {
        ClassSchedule::query()->create($request->validated());

        return redirect()->route('scheduling.schedules.index')->with('success', 'Jadwal berhasil dibuat.');
    }

    public function edit(ClassSchedule $schedule): View
    {
        $this->ensureCurrentTenant($schedule);

        return view('scheduling.schedules.edit', array_merge($this->formData(), ['schedule' => $schedule]));
    }

    public function update(ClassScheduleRequest $request, ClassSchedule $schedule): RedirectResponse
    {
        $this->ensureCurrentTenant($schedule);
        $schedule->update($request->validated());

        return redirect()->route('scheduling.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(ClassSchedule $schedule): RedirectResponse
    {
        $this->ensureCurrentTenant($schedule);
        $schedule->delete();

        return redirect()->route('scheduling.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'days' => ClassSchedule::DAYS,
            'branches' => Branch::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'classes' => StudyClass::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'rooms' => Room::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'subjects' => Subject::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'tutors' => Tutor::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
        ];
    }

    private function ensureCurrentTenant(ClassSchedule $schedule): void
    {
        abort_if($schedule->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
