<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\user;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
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
        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Soft-delete the user's account.
     *
     * The DB row is kept (so orders and payments stay intact). We just make the
     * account impossible to sign into: the login is suffixed with "_deleted" and
     * the password is overwritten with a non-hashed sentinel value.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'login' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value !== $request->user()->login) {
                        $fail('Неверный логин. Введите ваш текущий логин для подтверждения.');
                    }
                },
            ],
        ]);

        $user = $request->user();

        Auth::logout();

        // Use the query builder so the "hashed" cast is bypassed and the sentinel
        // password is stored as plain text (nobody can authenticate with it).
        user::where('userID', $user->userID)->update([
            'login'    => $user->login . '_deleted',
            'password' => 'deletedAccountPassword',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
