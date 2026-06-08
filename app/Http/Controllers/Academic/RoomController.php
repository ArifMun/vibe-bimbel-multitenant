<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomRequest;
use App\Models\Branch;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $rooms = Room::query()
            ->with('branch')
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('academic.rooms.index', compact('rooms', 'search'));
    }

    public function create(): View
    {
        return view('academic.rooms.create', $this->formData());
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        Room::query()->create($request->validated());

        return redirect()->route('academic.rooms.index')->with('success', 'Ruangan berhasil dibuat.');
    }

    public function edit(Room $room): View
    {
        $this->ensureCurrentTenant($room);

        return view('academic.rooms.edit', array_merge($this->formData(), compact('room')));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $this->ensureCurrentTenant($room);
        $room->update($request->validated());

        return redirect()->route('academic.rooms.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->ensureCurrentTenant($room);
        $room->delete();

        return redirect()->route('academic.rooms.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'branches' => Branch::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
        ];
    }

    private function ensureCurrentTenant(Room $room): void
    {
        abort_if($room->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
