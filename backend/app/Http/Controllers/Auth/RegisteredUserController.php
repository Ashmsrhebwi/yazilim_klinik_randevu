<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Provider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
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
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'regex:/^(\+90|0)5[0-9]{9}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:patient,provider'],
            // Provider specific validation
            'specialization' => ['required_if:role,provider', 'nullable', 'string', 'max:255'],
            'clinic_name' => ['required_if:role,provider', 'nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        if ($request->role === 'provider') {
            Provider::create([
                'user_id' => $user->id,
                'specialization' => $request->specialization,
                'clinic_name' => $request->clinic_name,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        // Role-based redirection handled by authenticated() in AuthenticatedSessionController
        // but for fresh registration we can do it here or let the default dashboard route handle it
        return match ($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'provider' => redirect()->route('provider.dashboard'),
            'patient'  => redirect()->route('patient.dashboard'),
            default    => redirect()->intended(route('dashboard')),
        };
    }
}
