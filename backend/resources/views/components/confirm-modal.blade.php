@props(['id', 'title', 'message', 'type' => 'danger', 'confirmText' => __('Evet, Onayla'), 'cancelText' => __('Vazgeç')])

<div x-show="openModal === '{{ $id }}'" 
     class="fixed inset-0 z-[60] overflow-y-auto" 
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    
    <div class="flex items-center justify-center min-h-screen p-4">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" @click="openModal = null"></div>

        <!-- Modal Content -->
        <div class="relative bg-white rounded-[2.5rem] shadow-2xl max-w-md w-full p-8 transform transition-all overflow-hidden"
             x-show="openModal === '{{ $id }}'"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95">
            
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full {{ $type === 'danger' ? 'bg-rose-50 text-rose-600' : 'bg-indigo-50 text-indigo-600' }} mb-6">
                    @if($type === 'danger')
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    @else
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @endif
                </div>
                
                <h3 class="text-2xl font-black text-slate-900 mb-2">{{ $title }}</h3>
                <p class="text-slate-500 font-medium px-4 mb-8">{{ $message }}</p>

                <div class="flex flex-col gap-3">
                    {{ $slot }}
                    <button @click="openModal = null" class="w-full py-4 text-slate-400 font-bold hover:text-slate-600 transition">
                        {{ $cancelText }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
