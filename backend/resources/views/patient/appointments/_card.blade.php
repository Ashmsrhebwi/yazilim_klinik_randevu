<div class="card card-hover">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 bg-primary-light rounded-2xl flex items-center justify-center font-bold text-primary">
                {{ substr($appointment->provider->user->name, 0, 1) }}
            </div>
            <div>
                <h4 class="font-bold text-slate-900">{{ $appointment->provider->user->name }}</h4>
                <p class="text-xs font-bold text-primary uppercase tracking-widest">{{ $appointment->provider->specialization }}</p>
            </div>
        </div>
        <x-status-badge :status="$appointment->status" />
    </div>

    <div class="bg-slate-50 rounded-2xl p-4 mb-6 grid grid-cols-2 gap-4 border border-border">
        <div>
            <span class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-1">{{ __('Tarih') }}</span>
            <span class="text-sm font-bold text-slate-900">{{ $appointment->availableTime->date->format('d M Y') }}</span>
        </div>
        <div>
            <span class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-1">{{ __('Saat') }}</span>
            <span class="text-sm font-bold text-slate-900">{{ substr($appointment->availableTime->start_time, 0, 5) }}</span>
        </div>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('patient.appointments.show', $appointment->id) }}" class="btn btn-primary flex-grow text-center py-3">
            {{ __('Detaylar') }}
        </a>
        @if($appointment->status === 'confirmed' && $appointment->availableTime->date->isFuture())
            <form action="{{ route('patient.appointments.cancel', $appointment->id) }}" method="POST" class="contents">
                @csrf
                <button type="submit" class="btn btn-danger px-4" onclick="return confirm('{{ __('Bu randevuyu iptal etmek istediğinize emin misiniz?') }}')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
            </form>
        @endif
    </div>
</div>
