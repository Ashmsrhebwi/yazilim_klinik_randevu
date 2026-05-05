<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 hover:shadow-md transition-shadow duration-200">
    <div class="p-6">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $provider->user->name }}</h3>
                <p class="text-sm font-medium text-indigo-600 mb-2">{{ $provider->specialization }}</p>
                <div class="flex items-center text-sm text-gray-500">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    {{ $provider->clinic_name }}
                </div>
            </div>
            <div class="flex-shrink-0">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    {{ __('Available Now') }}
                </span>
            </div>
        </div>
        
        <div class="mt-4">
            <p class="text-sm text-gray-600 line-clamp-2">
                {{ $provider->description ?? __('No description provided.') }}
            </p>
        </div>

        <div class="mt-6">
            <a href="{{ route('patient.providers.show', $provider->id) }}" class="inline-flex items-center justify-center w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('View Details & Book') }}
            </a>
        </div>
    </div>
</div>
