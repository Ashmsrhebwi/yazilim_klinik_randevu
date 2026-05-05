<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('All Notifications') }}
            </h2>
            @if(Auth::user()->unreadNotifications->isNotEmpty())
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <x-secondary-button type="submit">
                        {{ __('Mark all as read') }}
                    </x-secondary-button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($notifications->isEmpty())
                        <div class="text-center py-12">
                            <p class="text-gray-500">{{ __('No notifications yet.') }}</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($notifications as $notification)
                                <div class="p-4 rounded-lg border {{ $notification->read_at ? 'bg-gray-50 border-gray-100' : 'bg-white border-indigo-100 shadow-sm' }} flex items-start gap-4">
                                    <div class="flex-shrink-0 mt-1">
                                        @php $type = $notification->data['type'] ?? 'info'; @endphp
                                        <div class="h-10 w-10 rounded-full flex items-center justify-center 
                                            {{ $type === 'success' ? 'bg-green-100 text-green-600' : 
                                               ($type === 'danger' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600') }}">
                                            @if($type === 'success')
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            @elseif($type === 'danger')
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            @else
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <div class="flex items-center justify-between mb-1">
                                            <h4 class="font-bold text-gray-900">{{ $notification->data['title'] }}</h4>
                                            <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">{{ $notification->data['message'] }}</p>
                                        
                                        @if(!$notification->read_at)
                                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-xs font-bold text-indigo-600 hover:underline">
                                                    {{ isset($notification->data['action_url']) ? __('View Details') : __('Mark as read') }}
                                                </button>
                                            </form>
                                        @elseif(isset($notification->data['action_url']))
                                            <a href="{{ $notification->data['action_url'] }}" class="text-xs font-bold text-gray-400 hover:text-indigo-600">
                                                {{ __('View Again') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-8">
                            {{ $notifications->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
