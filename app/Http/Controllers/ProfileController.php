<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.index');
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($user->photo_path) {
                Storage::disk('public')->delete($user->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('profile-photos', 'public');
        }

        unset($data['photo']);

        $user->update($data);

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profile berhasil diperbarui.');
    }

    public function destroyPhoto(): RedirectResponse
    {
        $user = request()->user();

        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
            $user->update(['photo_path' => null]);
        }

        return redirect()
            ->route('profile.index')
            ->with('success', 'Foto profile berhasil dihapus.');
    }
}
