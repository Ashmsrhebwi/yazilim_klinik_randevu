<x-guest-layout>
    <div class="page-shell">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-brand">ClinicPro</div>
                <h1 class="auth-title">Create your account</h1>
                <p class="auth-copy">Sign up to manage appointments, providers, and availability in one clean dashboard.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" x-data="{ role: '{{ old('role', 'patient') }}' }" class="auth-form">
                @csrf

                <div class="form-group">
                    <label class="form-label">{{ __('I am a...') }}</label>
                    <div class="radio-tabs">
                        <label class="tab-option">
                            <input type="radio" name="role" value="patient" x-model="role" class="tab-radio" {{ old('role', 'patient') === 'patient' ? 'checked' : '' }}>
                            <div class="tab-content" :class="role === 'patient' ? 'active' : ''">{{ __('Patient') }}</div>
                        </label>
                        <label class="tab-option">
                            <input type="radio" name="role" value="provider" x-model="role" class="tab-radio" {{ old('role') === 'provider' ? 'checked' : '' }}>
                            <div class="tab-content" :class="role === 'provider' ? 'active' : ''">{{ __('Provider') }}</div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('role')" class="input-error" />
                </div>

                <div class="form-group">
                    <label for="name" class="form-label">{{ __('Full Name') }}</label>
                    <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" />
                    <x-input-error :messages="$errors->get('name')" class="input-error" />
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="john@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="input-error" />
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">{{ __('Phone Number') }}</label>
                    <input id="phone" class="form-input" type="text" name="phone" value="{{ old('phone') }}" required placeholder="05XXXXXXXXX" />
                    <x-input-error :messages="$errors->get('phone')" class="input-error" />
                </div>

                <div x-show="role === 'provider'" class="form-group" x-cloak>
                    <label for="specialization" class="form-label">{{ __('Specialization') }}</label>
                    <select id="specialization" name="specialization" class="form-input">
                        <option value="">{{ __('Select specialization') }}</option>
                        <option value="Kardiyoloji">{{ __('Kardiyoloji') }}</option>
                        <option value="Diş Hekimliği">{{ __('Diş Hekimliği') }}</option>
                        <option value="Göz Hastalıkları">{{ __('Göz Hastalıkları') }}</option>
                        <option value="Dahiliye">{{ __('Dahiliye') }}</option>
                        <option value="Genel Cerrahi">{{ __('Genel Cerrahi') }}</option>
                    </select>
                    <x-input-error :messages="$errors->get('specialization')" class="input-error" />
                </div>

                <div x-show="role === 'provider'" class="form-group" x-cloak>
                    <label for="clinic_name" class="form-label">{{ __('Clinic Name') }}</label>
                    <input id="clinic_name" class="form-input" type="text" name="clinic_name" value="{{ old('clinic_name') }}" placeholder="City Hospital" />
                    <x-input-error :messages="$errors->get('clinic_name')" class="input-error" />
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                        <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    </div>
                </div>
                <x-input-error :messages="$errors->get('password')" class="input-error" />

                <div class="form-group">
                    <button type="submit" class="primary-btn">{{ __('Create Account') }}</button>
                </div>

                <p class="form-footer">
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}" class="link-primary">{{ __('Login') }}</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
