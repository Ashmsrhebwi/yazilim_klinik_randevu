<x-patient-layout>
    <div class="max-w-3xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold">{{ __('Confirm Your Appointment') }}</h1>
            <p class="text-text-muted">{{ __('Please review the details below before confirming your booking.') }}</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="card p-8">
            <div class="flex items-center mb-8 pb-6 border-b border-border">
                <div class="h-16 w-16 bg-primary-light rounded-2xl flex items-center justify-center mr-4">
                    <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">{{ $slot->provider->user->name }}</h3>
                    <p class="text-sm font-medium text-text-muted">{{ $slot->provider->clinic_name }} - {{ $slot->provider->specialization }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="p-4 bg-slate-50 rounded-xl border border-border">
                    <span class="block text-xs font-bold text-text-muted uppercase tracking-wider mb-1">{{ __('Date') }}</span>
                    <span class="text-slate-900 font-bold">{{ $slot->date->format('l, F j, Y') }}</span>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-border">
                    <span class="block text-xs font-bold text-text-muted uppercase tracking-wider mb-1">{{ __('Time') }}</span>
                    <span class="text-slate-900 font-bold">{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}</span>
                </div>
            </div>

            <form action="{{ route('patient.appointments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="available_time_id" value="{{ $slot->id }}">

                <div class="mb-6">
                    <label for="notes" class="form-label font-bold text-slate-700 mb-2 block">{{ __('Notes for the Provider (Optional)') }}</label>
                    <textarea id="notes" name="notes" class="form-control w-full p-4 rounded-xl border border-border focus:ring-2 focus:ring-primary/20 outline-none transition" rows="4" placeholder="Symptoms, reason for visit, etc.">{{ old('notes') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-end gap-4">
                    <a href="{{ route('patient.providers.available-times', $slot->provider_id) }}" class="btn btn-secondary w-full sm:w-auto text-center">
                        {{ __('Change Time') }}
                    </a>
                    <button type="submit" class="btn btn-primary w-full sm:w-auto text-center">
                        {{ __('Confirm Booking') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-patient-layout>
