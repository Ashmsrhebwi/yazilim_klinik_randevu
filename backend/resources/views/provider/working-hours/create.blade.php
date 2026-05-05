<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Generate Time Slots') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <form action="{{ route('provider.working-hours.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 pb-8 border-b">
                            <!-- Date Range -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('1. Date Range') }}</h3>
                                <div class="space-y-4">
                                    <div>
                                        <x-input-label for="start_date" :value="__('Start Date')" />
                                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', now()->format('Y-m-d'))" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
                                    </div>
                                    <div>
                                        <x-input-label for="end_date" :value="__('End Date')" />
                                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', now()->addDays(7)->format('Y-m-d'))" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
                                    </div>
                                </div>
                            </div>

                            <!-- Days of Week -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('2. Repeat On') }}</h3>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $index => $day)
                                        <label class="inline-flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                            <input type="checkbox" name="days_of_week[]" value="{{ $index }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ in_array($index, old('days_of_week', [1,2,3,4,5])) ? 'checked' : '' }}>
                                            <span class="ml-2 text-sm text-gray-600">{{ $day }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('days_of_week')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <!-- Time Range -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('3. Daily Hours') }}</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="start_time" :value="__('Start Time')" />
                                        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time', '09:00')" required />
                                    </div>
                                    <div>
                                        <x-input-label for="end_time" :value="__('End Time')" />
                                        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time', '17:00')" required />
                                    </div>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                                <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
                            </div>

                            <!-- Duration -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('4. Slot Duration') }}</h3>
                                <div class="flex gap-4">
                                    @foreach([15, 30, 60] as $min)
                                        <label class="flex-grow">
                                            <input type="radio" name="slot_duration" value="{{ $min }}" class="peer sr-only" {{ old('slot_duration', 30) == $min ? 'checked' : '' }}>
                                            <div class="cursor-pointer p-4 border rounded-lg text-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:ring-1 peer-checked:ring-indigo-600 hover:bg-gray-50">
                                                <span class="block text-lg font-black text-gray-900">{{ $min }}</span>
                                                <span class="text-xs text-gray-500 uppercase font-bold">{{ __('Minutes') }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('slot_duration')" />
                            </div>
                        </div>

                        <div class="bg-indigo-50 p-6 rounded-xl border border-indigo-100 flex items-center justify-between">
                            <div class="text-indigo-800">
                                <h4 class="font-bold text-sm">{{ __('Note') }}</h4>
                                <p class="text-xs">{{ __('New slots will not be generated if they conflict with existing ones.') }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <a href="{{ route('provider.working-hours.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                                    {{ __('Cancel') }}
                                </a>
                                <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                                    {{ __('Generate Slots Now') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
