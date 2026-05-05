<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Appointment Details') }}
            </h2>
            <a href="{{ route('patient.appointments.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">
                &larr; {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Status Banner -->
                <div class="p-6 {{ $appointment->status === 'confirmed' ? 'bg-green-50 border-b border-green-100' : 'bg-red-50 border-b border-red-100' }}">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="flex h-3 w-3 relative mr-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ $appointment->status === 'confirmed' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 {{ $appointment->status === 'confirmed' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            </span>
                            <span class="text-lg font-bold {{ $appointment->status === 'confirmed' ? 'text-green-800' : 'text-red-800' }}">
                                {{ __('Status') }}: {{ ucfirst($appointment->status) }}
                            </span>
                        </div>
                        <span class="text-sm text-gray-500">
                            ID: #{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        
                        <!-- Left: Info -->
                        <div>
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">{{ __('Provider Information') }}</h3>
                            <div class="flex items-center mb-6">
                                <div class="h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-xl font-bold text-indigo-600">{{ substr($appointment->provider->user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-gray-900">{{ $appointment->provider->user->name }}</p>
                                    <p class="text-sm text-indigo-600 font-medium">{{ $appointment->provider->specialization }}</p>
                                    <p class="text-xs text-gray-500">{{ $appointment->provider->clinic_name }}</p>
                                </div>
                            </div>

                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">{{ __('Date & Time') }}</h3>
                            <div class="space-y-2 mb-8">
                                <div class="flex items-center text-gray-700">
                                    <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $appointment->availableTime->date->format('l, F j, Y') }}
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ \Carbon\Carbon::parse($appointment->availableTime->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($appointment->availableTime->end_time)->format('h:i A') }}
                                </div>
                            </div>
                        </div>

                        <!-- Right: Notes & Actions -->
                        <div>
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">{{ __('Notes') }}</h3>
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 italic text-gray-600 mb-8">
                                {{ $appointment->notes ?? __('No notes provided for this appointment.') }}
                            </div>

                            @if($appointment->status === 'confirmed' && $appointment->availableTime->date->isFuture())
                                <div class="space-y-3">
                                    <a href="{{ route('patient.appointments.edit', $appointment->id) }}" class="inline-flex items-center justify-center w-full px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 active:bg-amber-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('Reschedule Appointment') }}
                                    </a>
                                    
                                    <form action="{{ route('patient.appointments.cancel', $appointment->id) }}" method="POST" class="w-full" onsubmit="return confirm('{{ __('Are you sure you want to cancel this appointment?') }}')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center w-full px-4 py-2 bg-white border border-red-300 rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest shadow-sm hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            {{ __('Cancel Appointment') }}
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
