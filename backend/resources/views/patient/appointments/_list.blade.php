@if($appointments->isEmpty())
    <div class="text-center py-12">
        <p class="text-gray-500">{{ __('No appointments found in this section.') }}</p>
    </div>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Provider') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date & Time') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($appointments as $appointment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ $appointment->provider->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $appointment->provider->clinic_name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $appointment->availableTime->date->format('M j, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment->availableTime->start_time)->format('h:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $appointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            <a href="{{ route('patient.appointments.show', $appointment->id) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Details') }}</a>
                            
                            @if($type === 'upcoming')
                                <a href="{{ route('patient.appointments.edit', $appointment->id) }}" class="text-amber-600 hover:text-amber-900">{{ __('Reschedule') }}</a>
                                <form action="{{ route('patient.appointments.cancel', $appointment->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to cancel this appointment?') }}')">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Cancel') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $appointments->appends(['tab' => $type])->links() }}
    </div>
@endif
