<div x-data="{ 
        toasts: [],
        add(toast) {
            this.toasts.push({
                id: Date.now(),
                ...toast
            });
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== toast.id);
            }, 3000);
        }
    }" 
    @notify.window="add($event.detail)"
    class="fixed top-6 right-6 z-[100] space-y-4 max-w-sm w-full">
    
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="true" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full opacity-0"
             x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0 opacity-100"
             x-transition:leave-end="translate-x-full opacity-0"
             :class="{
                'bg-emerald-600': toast.type === 'success',
                'bg-rose-600': toast.type === 'error',
                'bg-blue-600': toast.type === 'info',
                'bg-amber-600': toast.type === 'warning'
             }"
             class="p-4 rounded-2xl shadow-2xl flex items-center gap-4 text-white">
            
            <div class="h-10 w-10 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <template x-if="toast.type === 'success'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </template>
            </div>
            
            <div>
                <p class="text-sm font-black" x-text="toast.message"></p>
            </div>
        </div>
    </template>
</div>

@if(session('success'))
    <div x-init="$nextTick(() => { $dispatch('notify', { type: 'success', message: '{{ session('success') }}' }) })"></div>
@endif

@if(session('error'))
    <div x-init="$nextTick(() => { $dispatch('notify', { type: 'error', message: '{{ session('error') }}' }) })"></div>
@endif
