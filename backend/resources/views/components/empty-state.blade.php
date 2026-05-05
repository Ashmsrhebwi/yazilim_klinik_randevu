<div class="text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
    <div class="h-20 w-20 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
        <svg class="h-10 w-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
        </svg>
    </div>
    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $title }}</h3>
    <p class="text-slate-500 mb-8 max-w-sm mx-auto">{{ $message }}</p>
    @if(isset($action))
        {{ $action }}
    @endif
</div>
