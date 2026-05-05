<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\HashService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $hashService = app(HashService::class);

        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) use ($request, $hashService): void {
                    if (! is_string($value) || ! $hashService->verify($value, $request->user()->getAuthPassword())) {
                        $fail(__('validation.current_password'));
                    }
                },
            ],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return back()->with('status', 'password-updated');
    }
}
