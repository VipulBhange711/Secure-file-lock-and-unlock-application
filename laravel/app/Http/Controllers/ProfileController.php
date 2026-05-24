<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\SecurityEvent;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load(['role', 'profile']);

        $vaulted = $user->vaultRecords()->count();
        $access = SecurityEvent::query()->where('user_id', $user->id)->where('event_type', 'vault_record_unlocked')->count();
        $events = SecurityEvent::query()->where('user_id', $user->id)->count();

        return view('pages.profile', [
            'userModel' => $user,
            'stats' => [
                'vaulted' => $vaulted,
                'access' => $access,
                'events' => $events,
            ],
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        UserProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'phone' => $request->validated('phone'),
                'bio' => $request->validated('bio'),
            ],
        );

        return redirect()->route('profile.edit')->with('status', 'Profile updated successfully.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
