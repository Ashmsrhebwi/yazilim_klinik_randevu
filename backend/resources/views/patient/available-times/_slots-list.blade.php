<div id="slots-container" class="space-y-4">
    @if($groupedSlots->isEmpty())
        <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-lg p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('No slots available') }}</h3>
            <p class="mt-1 text-sm text-gray-500">{{ __('Please select another date from the calendar.') }}</p>
        </div>
    @else
        @foreach($groupedSlots as $date => $slots)
            <div class="mb-6">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 flex items-center">
                    <span class="mr-2">{{ \Carbon\Carbon::parse($date)->format('l, F j') }}</span>
                    <div class="flex-grow h-px bg-gray-100"></div>
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($slots as $slot)
                        @include('patient.available-times._slot-card', ['slot' => $slot])
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>
