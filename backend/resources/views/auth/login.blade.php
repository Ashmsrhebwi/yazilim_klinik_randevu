<x-guest-layout>
    <div class="page-shell">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-brand">ClinicPro</div>
                <h1 class="auth-title">Sign in to your account</h1>
                <p class="auth-copy">Enter your email and password to access the ClinicPro dashboard.</p>
            </div>

            <x-auth-session-status class="session-status" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="input-error" />
                </div>

                <div class="form-group">
                    <div class="form-label-row">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        @if (Route::has('password.request'))
                            <a class="form-link" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                        @endif
                    </div>
                    <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="input-error" />
                </div>

                <div class="form-checkbox">
                    <label for="remember_me" class="checkbox-label">
                        <input id="remember_me" type="checkbox" name="remember" class="checkbox-input" />
                        <span>{{ __('Keep me signed in') }}</span>
                    </label>
                </div>

                <div class="form-group">
                    <button type="submit" class="primary-btn">{{ __('Sign In') }}</button>
                </div>

                <p class="form-footer">
                    {{ __("Don't have an account?") }}
                    <a href="{{ route('register') }}" class="link-primary">{{ __('Register') }}</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
