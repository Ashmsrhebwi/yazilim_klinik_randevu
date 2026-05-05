<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Schedule with') }} {{ $provider->user->name }}
            </h2>
            <a href="{{ route('patient.providers.show', $provider->id) }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">
                &larr; {{ __('Back to Profile') }}
            </a>
        </div>
    </x-slot>

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-day.has-slots {
            background: #eef2ff;
            border-color: #6366f1;
            font-weight: bold;
            color: #4338ca;
        }
        .flatpickr-day.has-slots:hover {
            background: #6366f1;
            color: white;
        }
        .flatpickr-calendar {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Calendar Selection -->
                <div class="lg:col-span-4">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg sticky top-6">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('Select a Date') }}</h3>
                            <div id="calendar-inline"></div>
                            
                            <div class="mt-6 p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                                <div class="flex items-center text-sm text-indigo-700">
                                    <div class="h-3 w-3 bg-indigo-600 rounded-full mr-2"></div>
                                    <span>{{ __('Highlighted dates have available slots') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Slots Display -->
                <div class="lg:col-span-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg min-h-[500px]">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 id="selected-date-title" class="text-lg font-bold text-gray-900">
                                    {{ __('Available Slots') }}
                                </h3>
                                <div id="loading-spinner" class="hidden">
                                    <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                            </div>

                            <div id="slots-wrapper">
                                @include('patient.available-times._slots-list', ['groupedSlots' => $groupedSlots])
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const providerId = {{ $provider->id }};
            let availableDates = [];

            // Fetch available dates first
            fetch(`/patient/providers/${providerId}/available-dates`)
                .then(response => response.json())
                .then(dates => {
                    availableDates = dates;
                    initCalendar();
                });

            function initCalendar() {
                flatpickr("#calendar-inline", {
                    inline: true,
                    minDate: "today",
                    maxDate: new Date().fp_incr(60), // 60 days ahead
                    dateFormat: "Y-m-d",
                    defaultDate: "{{ $initialDate }}",
                    onDayCreate: function(dObj, dStr, fp, dayElem) {
                        const dateStr = dayElem.dateObj.toISOString().split('T')[0];
                        if (availableDates.includes(dateStr)) {
                            dayElem.classList.add("has-slots");
                        }
                    },
                    onChange: function(selectedDates, dateStr) {
                        loadSlots(dateStr);
                    }
                });
            }

            function loadSlots(date) {
                const wrapper = document.getElementById('slots-wrapper');
                const spinner = document.getElementById('loading-spinner');
                const title = document.getElementById('selected-date-title');

                spinner.classList.remove('hidden');
                wrapper.style.opacity = '0.5';

                fetch(`/patient/providers/${providerId}/available-times?date=${date}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    wrapper.innerHTML = data.html;
                    wrapper.style.opacity = '1';
                    spinner.classList.add('hidden');
                    
                    const dateObj = new Date(date);
                    title.textContent = `Slots for ${dateObj.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })}`;
                });
            }
        });
    </script>
</x-app-layout>
