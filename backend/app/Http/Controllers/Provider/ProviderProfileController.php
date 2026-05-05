<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProviderProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderProfileController extends Controller
{
    /**
     * Show the provider-specific profile edit form.
     */
    public function edit(Request $request): View
    {
        return view('provider.profile.edit', [
            'user' => $request->user(),
            'provider' => $request->user()->provider ?? abort(404),
        ]);
    }

    /**
     * Update the provider's professional profile.
     */
    public function update(UpdateProviderProfileRequest $request): RedirectResponse
    {
        $provider = $request->user()->provider;

        if (!$provider) {
            return back()->withErrors(['error' => 'Provider profile not found.']);
        }

        $provider->update($request->validated());

        return redirect()->route('profile.show')->with('status', 'provider-profile-updated');
    }
}
