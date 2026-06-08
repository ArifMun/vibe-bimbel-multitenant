<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRecordRequest;
use App\Models\AttendanceRecord;
use App\Models\LearningSession;
use App\Models\Student;
use App\Services\GeolocationDistance;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttendanceRecordController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $records = AttendanceRecord::query()
            ->with(['learningSession.studyClass', 'learningSession.branch', 'student', 'recorder'])
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query
                ->whereHas('student', fn ($query) => $query
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%'))
                ->orWhereHas('learningSession', fn ($query) => $query
                    ->where('topic', 'like', '%'.$search.'%')))
            ->latest('checked_in_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('attendance.records.index', compact('records', 'search'));
    }

    public function create(): View
    {
        return view('attendance.records.create', $this->formData());
    }

    public function store(AttendanceRecordRequest $request, GeolocationDistance $distance): RedirectResponse
    {
        $data = $this->prepareRecordData($request->validated(), $distance);
        AttendanceRecord::query()->updateOrCreate(
            [
                'tenant_id' => $request->user()->tenant_id,
                'learning_session_id' => $data['learning_session_id'],
                'student_id' => $data['student_id'],
            ],
            $data,
        );

        return redirect()->route('attendance.records.index')->with('success', 'Presensi berhasil disimpan.');
    }

    public function edit(AttendanceRecord $record): View
    {
        $this->ensureCurrentTenant($record);

        return view('attendance.records.edit', array_merge($this->formData(), ['record' => $record]));
    }

    public function update(AttendanceRecordRequest $request, AttendanceRecord $record, GeolocationDistance $distance): RedirectResponse
    {
        $this->ensureCurrentTenant($record);
        $record->update($this->prepareRecordData($request->validated(), $distance));

        return redirect()->route('attendance.records.index')->with('success', 'Presensi berhasil diperbarui.');
    }

    public function destroy(AttendanceRecord $record): RedirectResponse
    {
        $this->ensureCurrentTenant($record);
        $record->delete();

        return redirect()->route('attendance.records.index')->with('success', 'Presensi berhasil dihapus.');
    }

    private function prepareRecordData(array $data, GeolocationDistance $distance): array
    {
        $session = LearningSession::query()
            ->with('branch')
            ->forCurrentTenant()
            ->findOrFail($data['learning_session_id']);

        $data['checked_in_at'] = $data['checked_in_at'] ?? now();
        $data['recorded_by'] = auth()->id();

        if ($session->branch && isset($data['latitude'], $data['longitude']) && $session->branch->latitude && $session->branch->longitude) {
            $data['distance_meters'] = $distance->meters(
                (float) $data['latitude'],
                (float) $data['longitude'],
                (float) $session->branch->latitude,
                (float) $session->branch->longitude,
            );
            $data['within_radius'] = $data['distance_meters'] <= ($session->branch->attendance_radius_meters ?? 100);
        }

        return $data;
    }

    private function formData(): array
    {
        return [
            'statuses' => AttendanceRecord::STATUSES,
            'sessions' => LearningSession::query()
                ->with('studyClass')
                ->forCurrentTenant()
                ->orderByDesc('session_date')
                ->get()
                ->mapWithKeys(fn (LearningSession $session) => [$session->id => $session->session_date?->format('d M Y').' - '.$session->studyClass?->name.' ('.substr($session->start_time, 0, 5).')'])
                ->all(),
            'students' => Student::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
        ];
    }

    private function ensureCurrentTenant(AttendanceRecord $record): void
    {
        abort_if($record->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
