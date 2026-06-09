<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\SelfAttendanceRequest;
use App\Models\AttendanceRecord;
use App\Models\LearningSession;
use App\Services\GeolocationDistance;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SelfAttendanceController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()?->student;
        abort_if(! $student, 403, 'Akun ini belum tertaut ke data siswa.');

        $sessions = LearningSession::query()
            ->with(['studyClass', 'subject', 'branch', 'attendanceRecords' => fn ($query) => $query->where('student_id', $student->id)])
            ->forCurrentTenant()
            ->whereHas('studyClass.students', fn ($query) => $query->where('students.id', $student->id))
            ->whereDate('session_date', now()->toDateString())
            ->orderBy('start_time')
            ->get();

        return view('attendance.self.index', compact('student', 'sessions'));
    }

    public function store(SelfAttendanceRequest $request, LearningSession $session, GeolocationDistance $distance): RedirectResponse
    {
        $student = $request->user()?->student;
        abort_if(! $student, 403, 'Akun ini belum tertaut ke data siswa.');
        abort_if($session->tenant_id !== $request->user()?->tenant_id, 404);
        abort_if(! $session->studyClass()->whereHas('students', fn ($query) => $query->where('students.id', $student->id))->exists(), 403, 'Kamu bukan peserta kelas untuk sesi ini.');

        if ($session->status !== 'ongoing') {
            return back()->with('error', 'Presensi hanya bisa dilakukan saat status sesi Berlangsung.');
        }

        $session->load('branch');
        $branch = $session->branch;
        abort_if(! $branch || ! $branch->latitude || ! $branch->longitude, 422, 'Lokasi cabang pada sesi ini belum lengkap.');

        $data = $request->validated();
        $distanceMeters = $distance->meters(
            (float) $data['latitude'],
            (float) $data['longitude'],
            (float) $branch->latitude,
            (float) $branch->longitude,
        );
        $withinRadius = $distanceMeters <= ($branch->attendance_radius_meters ?? 100);

        if (! $withinRadius) {
            return back()->with('error', 'Lokasi kamu berada di luar radius presensi cabang. Jarak terdeteksi '.$distanceMeters.' meter.');
        }

        AttendanceRecord::query()->updateOrCreate(
            [
                'tenant_id' => $request->user()->tenant_id,
                'learning_session_id' => $session->id,
                'student_id' => $student->id,
            ],
            [
                'recorded_by' => $request->user()->id,
                'status' => 'present',
                'checked_in_at' => now(),
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'distance_meters' => $distanceMeters,
                'within_radius' => true,
            ],
        );

        return redirect()->route('attendance.self.index')->with('success', 'Presensi berhasil. Jarak kamu '.$distanceMeters.' meter dari cabang.');
    }
}
