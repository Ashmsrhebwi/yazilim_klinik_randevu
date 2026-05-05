<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reschedule Appointment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Current Appointment Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-amber-100">
                        <div class="p-6 bg-amber-50 border-b border-amber-100">
                            <h3 class="font-bold text-amber-800">{{ __('Current Selection') }}</h3>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ __('With') }}</span>
                                <p class="font-bold text-gray-900">{{ $appointment->provider->user->name }}</p>
                            </div>
                            <div class="mb-4">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ __('Current Date') }}</span>
                                <p class="text-gray-900">{{ $appointment->availableTime->date->format('l, F j') }}</p>
                            </div>
                            <div class="mb-6">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ __('Current Time') }}</span>
                                <p class="text-gray-900">{{ \Carbon\Carbon::parse($appointment->availableTime->start_time)->format('h:i A') }}</p>
                            </div>
                            <div class="p-3 bg-blue-50 text-blue-700 text-xs rounded border border-blue-100">
                                {{ __('Rescheduling will release your current time slot back to the clinic.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Slots Selection -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">{{ __('Select a New Time Slot') }}</h3>

                            @if($alternativeSlots->isEmpty())
                                <div class="p-12 text-center bg-gray-50 rounded-lg">
                                    <p class="text-gray-500">{{ __('No other slots available for this provider in the next 7 days.') }}</p>
                                </div>
                            @else
                                <form action="{{ route('patient.appointments.update', $appointment->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="space-y-6">
                                        @foreach($alternativeSlots as $date => $slots)
                                            <div>
                                                <h4 class="text-sm font-bold text-gray-500 mb-3 border-b pb-1">
                                                    {{ \Carbon\Carbon::parse($date)->format('l, F j') }}
                                                </h4>
                                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                                    @foreach($slots as $slot)
                                                        @if($slot->id !== $appointment->available_time_id)
                                                            <label class="relative">
                                                                <input type="radio" name="new_available_time_id" value="{{ $slot->id }}" class="peer sr-only" required>
                                                                <div class="cursor-pointer p-3 border border-gray-200 rounded-lg text-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:ring-1 peer-checked:ring-indigo-600 hover:bg-gray-50 transition-all duration-200">
                                                                    <span class="text-sm font-bold text-gray-900">{{ substr($slot->start_time, 0, 5) }}</span>
                                                                </div>
                                                            </label>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mt-12 flex items-center justify-end gap-4 border-t pt-6">
                                        <a href="{{ route('patient.appointments.show', $appointment->id) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                                            {{ __('Nevermind, keep current') }}
                                        </a>
                                        <x-primary-button class="bg-amber-600 hover:bg-amber-700" onclick="return confirm('{{ __('Are you sure you want to reschedule this appointment?') }}')">
                                            {{ __('Confirm Reschedule') }}
                                        </x-primary-button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
