<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:30'],
            'surname' => ['required', 'string', 'max:55'],
            'patronymic' => ['nullable', 'string', 'max:55'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:100', 'unique:user,email'],
            'phone' => ['nullable', 'string', 'regex:/^[+]7[0-9]{10}$/'],
            'login' => ['required', 'string', 'max:50', 'unique:user,login'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'phone.regex' => 'Телефон должен быть в формате +70000000000 (10 цифр после +7).',
        ]);

        $user = User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'patronymic' => $request->patronymic,
            'email' => $request->email,
            'phone' => $request->phone,
            'login' => $request->login,
            'password' => $request->password,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('catalog.index', absolute: false));
    }
}
