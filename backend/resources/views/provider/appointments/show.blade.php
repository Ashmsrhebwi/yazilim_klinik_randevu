<x-provider-layout>
    <div class="mb-8">
        <a href="{{ route('provider.appointments.index') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-indigo-600 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            {{ __('Randevu Listesine Dön') }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Appointment & Patient Details -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                <div class="flex items-center justify-between mb-8 pb-6 border-b border-slate-50">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 block">{{ __('Randevu No') }}</span>
                        <h2 class="text-2xl font-black text-slate-900">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</h2>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 block">{{ __('Mevcut Durum') }}</span>
                        <x-status-badge :status="$appointment->status" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="h-12 w-12 bg-indigo-50 rounded-2xl flex items-center justify-center flex-shrink-0 text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('Randevu Tarihi') }}</h4>
                            <p class="text-lg font-black text-slate-900">{{ $appointment->availableTime->date->format('l, d F Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0 text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('Randevu Saati') }}</h4>
                            <p class="text-lg font-black text-slate-900">{{ substr($appointment->availableTime->start_time, 0, 5) }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">{{ __('Hasta Notları') }}</h4>
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 italic text-slate-600">
                        {{ $appointment->notes ?? __('Hasta herhangi bir not eklememiş.') }}
                    </div>
                </div>
            </div>

            <!-- Status Logs -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                <h3 class="text-lg font-black text-slate-900 mb-8">{{ __('İşlem Geçmişi') }}</h3>
                <div class="space-y-6">
                    @forelse($appointment->statusLogs ?? [] as $log)
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="h-3 w-3 bg-indigo-600 rounded-full"></div>
                                <div class="flex-grow w-0.5 bg-slate-100 my-1"></div>
                            </div>
                            <div class="pb-6">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm font-black text-slate-900">{{ ucfirst($log->new_status) }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-slate-500">{{ $log->reason ?? __('Durum güncellendi.') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400 text-sm italic">{{ __('Henüz bir işlem kaydı bulunmuyor.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar: Patient Info & Actions -->
        <div class="space-y-8">
            <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-100">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-16 w-16 bg-white/20 rounded-2xl flex items-center justify-center font-black text-2xl">
                        {{ substr($appointment->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-black text-xl">{{ $appointment->user->name }}</h3>
                        <p class="text-indigo-100 text-sm font-medium opacity-80">{{ __('Hasta') }}</p>
                    </div>
                </div>
                
                <div class="space-y-4 pt-6 border-t border-white/10">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span class="text-sm font-bold">{{ $appointment->user->phone ?? __('Telefon yok') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-sm font-bold break-all">{{ $appointment->user->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Form -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                <h3 class="text-lg font-black text-slate-900 mb-6">{{ __('Durumu Güncelle') }}</h3>
                @if($appointment->status === 'cancelled')
                    <div class="p-4 bg-rose-50 border border-rose-100 rounded-2xl">
                        <p class="text-sm font-bold text-rose-700 text-center">{{ __('Bu randevu iptal edilmiştir.') }}</p>
                    </div>
                @else
                    <form action="{{ route('provider.appointments.update-status', $appointment->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <select name="status" class="w-full py-3.5 bg-slate-50 border-transparent focus:border-indigo-600 focus:bg-white focus:ring-0 rounded-2xl transition font-bold text-slate-700">
                                <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>{{ __('Onayla') }}</option>
                                <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>{{ __('Tamamlandı İşaretle') }}</option>
                                <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>{{ __('İptal Et') }}</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 active:scale-95">
                            {{ __('Değişiklikleri Kaydet') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-provider-layout>
