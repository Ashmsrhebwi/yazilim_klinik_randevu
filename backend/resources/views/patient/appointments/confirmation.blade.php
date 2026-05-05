<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking Confirmed') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-center">
                    <div class="h-20 w-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ __('Appointment Secured!') }}</h3>
                    <p class="text-gray-500 mb-8">{{ __('Your appointment has been successfully booked and confirmed.') }}</p>

                    <div class="bg-gray-50 rounded-xl p-6 mb-8 max-w-md mx-auto text-left">
                        <div class="mb-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ __('Provider') }}</span>
                            <p class="text-lg font-bold text-gray-900">{{ $appointment->provider->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->provider->clinic_name }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ __('Date') }}</span>
                                <p class="text-gray-900 font-medium">{{ $appointment->availableTime->date->format('M j, Y') }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ __('Time') }}</span>
                                <p class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($appointment->availableTime->start_time)->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('View My Dashboard') }}
                        </a>
                        <a href="{{ route('patient.providers.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            {{ __('Book Another') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
